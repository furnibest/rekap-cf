<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->parsePeriode($request);

        $activeTab = $request->get('tab', 'keuangan');

        // ── DATA KEUANGAN ──────────────────────────────────────────
        $penjualans = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')->get();

        $totalPenjualan  = $penjualans->sum('total');
        $totalInvoice    = $penjualans->count();
        $totalCash       = $penjualans->where('metode_bayar', 'cash')->sum('total');
        $totalTransfer   = $penjualans->where('metode_bayar', 'transfer')->sum('total');

        $rekapHarian = $penjualans->groupBy(fn ($p) => $p->tanggal->format('Y-m-d'))
            ->map(fn ($items, $tanggal) => [
                'tanggal' => Carbon::parse($tanggal),
                'jumlah'  => $items->count(),
                'total'   => $items->sum('total'),
            ])->values();

        // Laba Rugi (dari kas)
        $pengeluaran      = Kas::where('tipe', 'keluar')->whereBetween('tanggal', [$dari, $sampai])->get();
        $totalBahanBaku   = $pengeluaran->where('kategori', 'bahan_baku')->sum('jumlah');
        $totalTransport   = $pengeluaran->where('kategori', 'transport')->sum('jumlah');
        $totalLain        = $pengeluaran->where('kategori', 'lain')->sum('jumlah');
        $totalPengeluaran = $pengeluaran->sum('jumlah');

        $pendapatanKas = Kas::where('tipe', 'masuk')->where('kategori', 'pendapatan')
            ->whereBetween('tanggal', [$dari, $sampai])->sum('jumlah');
        $labaBersih = $pendapatanKas - $totalPengeluaran;

        // Piutang aktif
        $totalPiutang  = Penjualan::where('status', 'selesai')->where('status_bayar', 'dp')->sum('sisa');
        $jumlahPiutang = Penjualan::where('status', 'selesai')->where('status_bayar', 'dp')->count();

        // ── DATA PRODUK ────────────────────────────────────────────
        $laporanProduk = $this->getLaporanProduk($dari, $sampai);

        $totalKeuntunganProduk = $laporanProduk->sum('total_keuntungan');
        $totalModalProduk      = $laporanProduk->sum(fn ($p) => $p->total_biaya_produksi + $p->total_biaya_aksesori);

        return view('laporan.index', compact(
            'dari', 'sampai', 'activeTab',
            // keuangan
            'penjualans', 'totalPenjualan', 'totalInvoice', 'totalCash', 'totalTransfer',
            'rekapHarian', 'totalBahanBaku', 'totalTransport', 'totalLain', 'totalPengeluaran',
            'pendapatanKas', 'labaBersih', 'totalPiutang', 'jumlahPiutang',
            // produk
            'laporanProduk', 'totalKeuntunganProduk', 'totalModalProduk'
        ));
    }

    public function pdf(Request $request)
    {
        [$dari, $sampai] = $this->parsePeriode($request);
        $tab = $request->get('tab', 'keuangan');

        if ($tab === 'produk') {
            $laporanProduk         = $this->getLaporanProduk($dari, $sampai);
            $totalKeuntunganProduk = $laporanProduk->sum('total_keuntungan');
            $totalModalProduk      = $laporanProduk->sum(fn ($p) => $p->total_biaya_produksi + $p->total_biaya_aksesori);

            $pdf = Pdf::loadView('pdf.laporan-produk', compact(
                'dari', 'sampai', 'laporanProduk', 'totalKeuntunganProduk', 'totalModalProduk'
            ))->setPaper('a4', 'portrait');

            return $pdf->stream('laporan-produk.pdf');
        }

        // Default: laporan keuangan
        $penjualans     = Penjualan::where('status', 'selesai')->whereBetween('tanggal', [$dari, $sampai])->orderBy('tanggal')->get();
        $totalPenjualan = $penjualans->sum('total');
        $totalInvoice   = $penjualans->count();

        $pengeluaran      = Kas::where('tipe', 'keluar')->whereBetween('tanggal', [$dari, $sampai])->get();
        $totalPengeluaran = $pengeluaran->sum('jumlah');
        $pendapatanKas    = Kas::where('tipe', 'masuk')->where('kategori', 'pendapatan')->whereBetween('tanggal', [$dari, $sampai])->sum('jumlah');
        $labaBersih       = $pendapatanKas - $totalPengeluaran;

        $produkTerlaris = $this->getLaporanProduk($dari, $sampai)->take(10);

        $pdf = Pdf::loadView('pdf.laporan', compact(
            'dari', 'sampai', 'penjualans', 'totalPenjualan', 'totalInvoice',
            'pendapatanKas', 'totalPengeluaran', 'labaBersih', 'produkTerlaris'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-keuangan.pdf');
    }

    // ── HELPERS ────────────────────────────────────────────────────

    private function parsePeriode(Request $request): array
    {
        $dari   = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : Carbon::now()->startOfMonth();
        $sampai = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : Carbon::now()->endOfMonth();

        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        return [$dari, $sampai];
    }

    private function getLaporanProduk($dari, $sampai)
    {
        return PenjualanDetail::join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$dari, $sampai])
            ->select(
                'penjualan_details.produk',
                DB::raw('SUM(penjualan_details.qty) as total_qty'),
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan'),
                DB::raw('SUM(penjualan_details.biaya_produksi) as total_biaya_produksi'),
                DB::raw('SUM(penjualan_details.biaya_aksesori) as total_biaya_aksesori'),
                DB::raw('SUM(penjualan_details.subtotal - penjualan_details.biaya_produksi - penjualan_details.biaya_aksesori) as total_keuntungan')
            )
            ->groupBy('penjualan_details.produk')
            ->orderByDesc('total_keuntungan')
            ->get()
            ->map(function ($p) {
                $p->margin = $p->total_pendapatan > 0
                    ? round($p->total_keuntungan / $p->total_pendapatan * 100, 1)
                    : 0;
                return $p;
            });
    }
}
