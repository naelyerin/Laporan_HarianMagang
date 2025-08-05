<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalLaporan = Laporan::count();
        $laporanBulanIni = Laporan::whereMonth('tanggal', now()->month)->count();
        $laporanDisetujui = Laporan::where('status', 'approved')->count();

        // Get chart data for last 6 months
        $chartData = $this->getChartData();
        
        // Get status data
        $statusData = [
            'pending' => Laporan::where('status', 'pending')->count(),
            'approved' => Laporan::where('status', 'approved')->count(),
            'rejected' => Laporan::where('status', 'rejected')->count(),
        ];

        return view('dashboard-analytics', compact(
            'totalLaporan',
            'laporanBulanIni',
            'laporanDisetujui',
            'chartData',
            'statusData'
        ));
    }

    private function getChartData()
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');
            $data[] = Laporan::whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->count();
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}