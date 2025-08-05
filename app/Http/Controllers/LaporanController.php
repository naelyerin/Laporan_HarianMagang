<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Exports\LaporanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Admin dan Dosen bisa lihat semua laporan
        if (in_array($user->role, ['admin', 'dosen'])) {
            $query = Laporan::with('user');
        } else {
            // Mahasiswa hanya bisa lihat laporan sendiri
            $query = Laporan::where('user_id', Auth::id());
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('tanggal', '<=', $request->date_to);
        }
        
        $laporans = $query->latest()->paginate(10);
        
        return view('laporan.index', compact('laporans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('laporan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string|max:1000',
            'keterangan' => 'nullable|string|max:500',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240', // 10MB max
        ]);

        $data = [
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'keterangan' => $request->keterangan,
        ];

        // Handle file upload
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/laporan', $filename);
            
            $data['file_path'] = 'laporan/' . $filename;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $laporan = Laporan::create($data);

        // Kirim notifikasi ke admin/dosen
        $this->sendLaporanNotification($laporan, 'created');

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $laporan = Laporan::with('user')->findOrFail($id);
        
        // Mahasiswa hanya bisa lihat laporan sendiri
        if (Auth::user()->role === 'mahasiswa' && $laporan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }
        
        return view('laporan.show', compact('laporan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        // Mahasiswa hanya bisa delete laporan sendiri
        if (Auth::user()->role === 'mahasiswa' && $laporan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus laporan ini.');
        }
        
        // Delete file if exists
        if ($laporan->file_path && Storage::exists('public/' . $laporan->file_path)) {
            Storage::delete('public/' . $laporan->file_path);
        }
        
        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Download file
     */
    public function download($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        if (!$laporan->file_path || !Storage::exists('public/' . $laporan->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }
        
        return Storage::download('public/' . $laporan->file_path, $laporan->file_name);
    }

    /**
     * Export to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        
        if (in_array($user->role, ['admin', 'dosen'])) {
            $query = Laporan::with('user');
        } else {
            $query = Laporan::where('user_id', Auth::id());
        }
        
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        
        $laporans = $query->latest()->get();
        
        $pdf = Pdf::loadView('laporan.pdf-export', compact('laporans'));
        return $pdf->download('laporan-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        
        if (in_array($user->role, ['admin', 'dosen'])) {
            $query = Laporan::with('user');
        } else {
            $query = Laporan::where('user_id', Auth::id());
        }
        
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        
        $laporans = $query->latest()->get();
        
        return Excel::download(new LaporanExport($laporans), 'laporan-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Search functionality
     */
    public function search(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        
        if (in_array($user->role, ['admin', 'dosen'])) {
            $laporans = Laporan::with('user')->search($search)->latest()->paginate(10);
        } else {
            $laporans = Laporan::where('user_id', Auth::id())->search($search)->latest()->paginate(10);
        }
        
        return view('laporan.index', compact('laporans', 'search'));
    }

    /**
     * Send notification to admin/dosen when laporan is created/updated
     */
    private function sendLaporanNotification($laporan, $action)
    {
        // Get admin and dosen users
        $adminDosenUsers = \App\Models\User::whereIn('role', ['admin', 'dosen'])->get();
        
        foreach ($adminDosenUsers as $user) {
            // You can implement email notification here
            // For now, we'll just log it
            Log::info("Laporan {$action} by user {$laporan->user->name} - Notified {$user->name}");
        }
    }

    /**
     * Dosen feature - view all laporan
     */
    public function fiturDosen(Request $request)
    {
        $query = Laporan::with('user');
        
        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        $laporans = $query->latest()->paginate(15);
        $users = \App\Models\User::all();
        
        return view('laporan.fitur-dosen', compact('laporans', 'users'));
    }
}
