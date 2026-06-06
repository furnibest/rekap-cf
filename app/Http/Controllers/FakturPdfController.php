<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Barryvdh\DomPDF\Facade\Pdf;

class FakturPdfController extends Controller
{
    public function __invoke(Penjualan $penjualan)
    {
        $penjualan->load('details');

        $pdf = Pdf::loadView('pdf.faktur', compact('penjualan'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('invoice-' . $penjualan->no_faktur . '.pdf');
    }
}
