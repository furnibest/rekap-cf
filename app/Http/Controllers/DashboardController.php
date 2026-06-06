<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now          = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth   = $now->copy()->endOfMonth();

        // ── INVOICE BULAN INI ──────────────────────────────────────
        $penjualanBulanIni = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->get();

        $totalPenjualanBulanIni = $penjualanBulanIni->sum('total');
        $totalInvoice           = $penjualanBulanIni->count();

        // ── PIUTANG (DP BELUM LUNAS) ───────────────────────────────
        $invoiceDpBelumLunas = Penjualan::where('status', 'selesai')
            ->where('status_bayar', 'dp')
            ->get();
        $totalPiutang  = $invoiceDpBelumLunas->sum('sisa');
        $jumlahPiutang = $invoiceDpBelumLunas->count();

        // ── KAS ────────────────────────────────────────────────────
        $saldoKas    = Kas::where('tipe', 'masuk')->sum('jumlah')
                     - Kas::where('tipe', 'keluar')->sum('jumlah');

        $pengeluaranBulanIni = Kas::where('tipe', 'keluar')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        // ── GRAFIK HARIAN ──────────────────────────────────────────
        $grafikHarian = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->select('tanggal', DB::raw('SUM(total) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labelsHarian = $grafikHarian->map(fn ($r) => Carbon::parse($r->tanggal)->format('d/m'))->values();
        $dataHarian   = $grafikHarian->pluck('total')->values();

        // ── GRAFIK BULANAN ─────────────────────────────────────────
        $grafikBulanan = Penjualan::where('status', 'selesai')
            ->whereYear('tanggal', $now->year)
            ->get()
            ->groupBy(fn ($p) => (int) $p->tanggal->format('m'))
            ->map(fn ($items) => $items->sum('total'));

        $namaBulan    = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labelsBulanan = [];
        $dataBulanan   = [];
        for ($m = 1; $m <= 12; $m++) {
            $labelsBulanan[] = $namaBulan[$m];
            $dataBulanan[]   = (float) ($grafikBulanan->get($m, 0));
        }

        // ── 5 PIUTANG TERLAMA ──────────────────────────────────────
        $piutangTerlama = Penjualan::where('status', 'selesai')
            ->where('status_bayar', 'dp')
            ->orderBy('tanggal')
            ->limit(5)
            ->get();

        // ── TRANSAKSI KAS TERAKHIR ─────────────────────────────────
        $kasAktivitasTerakhir = Kas::latest('tanggal')->latest('id')->limit(5)->get();

        return view('dashboard', compact(
            'totalPenjualanBulanIni', 'totalInvoice',
            'totalPiutang', 'jumlahPiutang',
            'saldoKas', 'pengeluaranBulanIni',
            'labelsHarian', 'dataHarian',
            'labelsBulanan', 'dataBulanan',
            'piutangTerlama', 'kasAktivitasTerakhir'
        ));
    }
}
