<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        // ── DATA INVOICE ──────────────────────────────────────────
        $penjualans = Penjualan::with('details')
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderByDesc('tanggal')
            ->get();

        $totalPendapatan  = $penjualans->sum('total');
        $totalCash        = $penjualans->where('metode_bayar', 'cash')->sum('total');
        $totalTransfer    = $penjualans->where('metode_bayar', 'transfer')->sum('total');
        $jumlahInvoice    = $penjualans->count();
        $belumUploadBukti = $penjualans->where('metode_bayar', 'transfer')->whereNull('bukti_transfer')->count();

        $pendapatanHarian = $penjualans->groupBy(fn ($p) => $p->tanggal->format('Y-m-d'))
            ->map(fn ($items, $tanggal) => [
                'tanggal'  => Carbon::parse($tanggal),
                'cash'     => $items->where('metode_bayar', 'cash')->sum('total'),
                'transfer' => $items->where('metode_bayar', 'transfer')->sum('total'),
                'total'    => $items->sum('total'),
            ])->values();

        $invoiceDp    = $penjualans->where('status_bayar', 'dp')->values();
        $totalDp      = $invoiceDp->sum('dp');
        $totalPiutang = $invoiceDp->sum('sisa');
        $jumlahDp     = $invoiceDp->count();

        // ── DATA KAS ──────────────────────────────────────────────
        $transaksiKas = Kas::latest('tanggal')->latest('id')->paginate(20);
        $totalMasuk   = Kas::where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar  = Kas::where('tipe', 'keluar')->sum('jumlah');
        $saldo        = $totalMasuk - $totalKeluar;

        // Tab aktif (invoice / kas)
        $activeTab = $request->get('tab', 'invoice');

        return view('admin-keuangan.index', compact(
            'bulan', 'tahun', 'penjualans',
            'totalPendapatan', 'totalCash', 'totalTransfer',
            'jumlahInvoice', 'belumUploadBukti', 'pendapatanHarian',
            'invoiceDp', 'totalDp', 'totalPiutang', 'jumlahDp',
            'transaksiKas', 'totalMasuk', 'totalKeluar', 'saldo',
            'activeTab'
        ));
    }

    public function uploadBukti(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($penjualan->bukti_transfer) {
            \Storage::disk('public')->delete($penjualan->bukti_transfer);
        }

        $path = $request->file('bukti_transfer')->store('bukti-transfer', 'public');
        $penjualan->update(['bukti_transfer' => $path]);

        return redirect()->route('admin-keuangan.index', ['tab' => 'invoice'])
            ->with('success', 'Bukti transfer berhasil diupload.');
    }

    public function kasPdf(Request $request)
    {
        $bulan = $request->get('bulan', date('n'));
        $tahun = $request->get('tahun', date('Y'));

        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        $transaksi   = Kas::whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')->orderBy('id')->get();

        $totalMasuk  = $transaksi->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = $transaksi->where('tipe', 'keluar')->sum('jumlah');
        $saldo       = $totalMasuk - $totalKeluar;
        $bulanLabel  = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');

        $pdf = Pdf::loadView('pdf.kas', compact(
            'transaksi', 'totalMasuk', 'totalKeluar', 'saldo', 'bulanLabel'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('kas-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.pdf');
    }
}
