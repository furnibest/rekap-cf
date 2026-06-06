<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('laporan-keuangan.index', $data);
    }

    public function pdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('pdf.laporan-keuangan', $data)
            ->setPaper('a4', 'portrait');

        $filename = 'laporan-keuangan-' . $data['dariTanggal']->format('Ymd') . '-' . $data['sampaiTanggal']->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    private function getReportData(Request $request)
    {
        $dariTanggal = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : Carbon::now()->startOfMonth();

        $sampaiTanggal = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : Carbon::now()->endOfMonth();

        if ($dariTanggal->gt($sampaiTanggal)) {
            [$dariTanggal, $sampaiTanggal] = [$sampaiTanggal->copy()->startOfDay(), $dariTanggal->copy()->endOfDay()];
        }

        $penjualansSelesai = Penjualan::with(['customer'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$dariTanggal, $sampaiTanggal])
            ->orderBy('tanggal')
            ->get();

        $penjualansBatal = Penjualan::where('status', 'batal')
            ->whereBetween('tanggal', [$dariTanggal, $sampaiTanggal])
            ->count();

        $totalSubtotal = $penjualansSelesai->sum('subtotal');
        $totalDiskon = $penjualansSelesai->sum('diskon');
        $totalPendapatan = $penjualansSelesai->sum('total');
        $jumlahTransaksi = $penjualansSelesai->count();

        $pendapatanPerKategori = DB::table('penjualan_details')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->join('products', 'penjualan_details.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$dariTanggal, $sampaiTanggal])
            ->select(
                'categories.nama as kategori',
                DB::raw('SUM(penjualan_details.qty) as total_qty'),
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan')
            )
            ->groupBy('categories.id', 'categories.nama')
            ->orderByDesc('total_pendapatan')
            ->get();

        $rekapHarian = $penjualansSelesai->groupBy(function ($item) {
            return $item->tanggal->format('Y-m-d');
        })->map(function ($items, $tanggal) {
            return [
                'tanggal' => Carbon::parse($tanggal),
                'jumlah_transaksi' => $items->count(),
                'subtotal' => $items->sum('subtotal'),
                'diskon' => $items->sum('diskon'),
                'total' => $items->sum('total'),
            ];
        })->values();

        return compact(
            'dariTanggal',
            'sampaiTanggal',
            'penjualansSelesai',
            'penjualansBatal',
            'totalSubtotal',
            'totalDiskon',
            'totalPendapatan',
            'jumlahTransaksi',
            'pendapatanPerKategori',
            'rekapHarian'
        );
    }
}
