<?php
namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Membuat base query untuk Leads dan Deals
        $leadQuery = Lead::query();
        $dealQuery = Deal::query();

        // 1. Hitung Total Deal (Jumlah Transaksi)
        $totalDeal = $dealQuery->count();

        // 2. Hitung Total Omzet (Jumlah Nominal Finansial)
        $totalOmzet = $dealQuery->sum('revenue');

        // Metrik tambahan untuk melengkapi dashboard overview
        $totalLeads = $leadQuery->count();
        /**
         * 3. Grafik Penjualan (Dinamis dari Database)
         * Mengambil total omzet per bulan di tahun berjalan saat ini
         */
        $salesData = $dealQuery->select(
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('SUM(revenue) as total_omzet')
            )
            ->whereYear('transaction_date', date('Y'))
            ->groupBy(DB::raw('MONTH(transaction_date)'))
            ->pluck('total_omzet', 'month')
            ->toArray();

        // Susun struktur data agar pas dengan format Chart.js di frontend (Januari - Desember)
        $monthsName = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = $monthsName[$i - 1];
            // Jika di bulan tersebut tidak ada transaksi, otomatis diisi nilai 0
            $chartData[] = $salesData[$i] ?? 0; 
        }

        // Lempar semua data ke view dashboard.blade.php
        return view('dashboard', compact(
            'totalDeal', 
            'totalOmzet', 
            'totalLeads', 
            'chartLabels', 
            'chartData'
        ));
    }
}