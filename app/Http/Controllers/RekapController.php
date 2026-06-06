<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $penjualans = Penjualan::with(['customer', 'user'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();

        $rekapHarian = $penjualans->groupBy(function ($item) {
            return $item->tanggal->format('Y-m-d');
        })->map(function ($items, $tanggal) {
            return [
                'tanggal' => Carbon::parse($tanggal),
                'jumlah_transaksi' => $items->count(),
                'total' => $items->sum('total'),
            ];
        })->values();

        $totalPenjualan = $penjualans->sum('total');
        $totalTransaksi = $penjualans->count();
        $rataRata = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;

        $produkTerlaris = DB::table('penjualan_details')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->join('products', 'penjualan_details.product_id', '=', 'products.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
            ->select(
                'products.nama',
                'products.kode',
                DB::raw('SUM(penjualan_details.qty) as total_qty'),
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan')
            )
            ->groupBy('products.id', 'products.nama', 'products.kode')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('rekap.index', compact(
            'bulan',
            'tahun',
            'rekapHarian',
            'totalPenjualan',
            'totalTransaksi',
            'rataRata',
            'produkTerlaris'
        ));
    }
}
