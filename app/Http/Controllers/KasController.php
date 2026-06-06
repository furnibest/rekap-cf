<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function tambahDana(Request $request)
    {
        $request->validate([
            'jumlah'     => 'required|numeric|min:1',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kas::create([
            'tipe'       => 'masuk',
            'kategori'   => 'tambah_dana',
            'jumlah'     => $request->jumlah,
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin-keuangan.index', ['tab' => 'kas'])
            ->with('success', 'Dana berhasil ditambahkan.');
    }

    public function pengeluaran(Request $request)
    {
        $request->validate([
            'jumlah'     => 'required|numeric|min:1',
            'kategori'   => 'required|in:bahan_baku,transport,lain',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Kas::create([
            'tipe'       => 'keluar',
            'kategori'   => $request->kategori,
            'jumlah'     => $request->jumlah,
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin-keuangan.index', ['tab' => 'kas'])
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function destroy(Kas $kas)
    {
        if ($kas->penjualan_id) {
            return redirect()->route('admin-keuangan.index', ['tab' => 'kas'])
                ->with('error', 'Transaksi dari invoice tidak bisa dihapus langsung. Hapus invoicenya.');
        }

        $kas->delete();

        return redirect()->route('admin-keuangan.index', ['tab' => 'kas'])
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
