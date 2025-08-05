<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get statistics based on user role
        if (in_array($user->role, ['admin', 'dosen'])) {
            // Admin and Dosen can see all laporan
            $totalLaporan = Laporan::count();
            $approvedLaporan = Laporan::where('status', 'approved')->count();
            $pendingLaporan = Laporan::where('status', 'pending')->count();
            $rejectedLaporan = Laporan::where('status', 'rejected')->count();
            $totalMahasiswa = User::where('role', 'mahasiswa')->count();
            
            // Recent laporan for admin/dosen (limit 5)
            $recentLaporan = Laporan::with('user')
                ->latest()
                ->limit(5)
                ->get();
        } else {
            // Mahasiswa can only see their own laporan
            $totalLaporan = Laporan::where('user_id', Auth::id())->count();
            $approvedLaporan = Laporan::where('user_id', Auth::id())->where('status', 'approved')->count();
            $pendingLaporan = Laporan::where('user_id', Auth::id())->where('status', 'pending')->count();
            $rejectedLaporan = Laporan::where('user_id', Auth::id())->where('status', 'rejected')->count();
            $totalMahasiswa = 0; // Mahasiswa don't need this stat
            
            // Recent laporan for mahasiswa (limit 5)
            $recentLaporan = Laporan::where('user_id', Auth::id())
                ->latest()
                ->limit(5)
                ->get();
        }
        
        // Additional statistics
        if (in_array($user->role, ['admin', 'dosen'])) {
            $thisWeekLaporan = Laporan::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count();
            
            $thisMonthLaporan = Laporan::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
        } else {
            $thisWeekLaporan = Laporan::where('user_id', Auth::id())->whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count();
            
            $thisMonthLaporan = Laporan::where('user_id', Auth::id())
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count();
        }
        
        // Calculate average laporan per week (last 4 weeks)
        $avgLaporanPerWeek = $totalLaporan > 0 ? round($totalLaporan / 4, 1) : 0;
        
        // Calculate completion rate
        $completionRate = $totalLaporan > 0 ? round(($approvedLaporan / $totalLaporan) * 100) : 0;
        
        return view('dashboard', compact(
            'totalLaporan',
            'approvedLaporan',
            'pendingLaporan',
            'rejectedLaporan',
            'totalMahasiswa',
            'recentLaporan',
            'thisWeekLaporan',
            'thisMonthLaporan',
            'avgLaporanPerWeek',
            'completionRate'
        ));
    }
}
