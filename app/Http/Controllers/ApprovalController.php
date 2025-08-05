<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    /**
     * Show approval form
     */
    public function showApproval($id)
    {
        $laporan = Laporan::with(['user', 'approvedBy'])->findOrFail($id);
        return view('laporan.approval', compact('laporan'));
    }

    /**
     * Approve laporan
     */
    public function approve(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $request->validate([
            'feedback' => 'nullable|string|max:500',
        ]);

        $laporan->update([
            'status' => 'approved',
            'feedback' => $request->feedback,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('laporan.fitur-dosen')
            ->with('success', 'Laporan berhasil disetujui.');
    }

    /**
     * Reject laporan
     */
    public function reject(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $request->validate([
            'feedback' => 'required|string|max:500',
        ]);

        $laporan->update([
            'status' => 'rejected',
            'feedback' => $request->feedback,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('laporan.fitur-dosen')
            ->with('success', 'Laporan berhasil ditolak.');
    }

    /**
     * Reset approval status
     */
    public function reset($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $laporan->update([
            'status' => 'pending',
            'feedback' => null,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->route('laporan.fitur-dosen')
            ->with('success', 'Status laporan berhasil direset.');
    }
}