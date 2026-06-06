<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'penjualan_id',
        'produk',
        'qty',
        'harga',
        'subtotal',
        'biaya_produksi',
        'biaya_aksesori',
    ];

    protected $casts = [
        'harga'          => 'decimal:2',
        'subtotal'       => 'decimal:2',
        'biaya_produksi' => 'decimal:2',
        'biaya_aksesori' => 'decimal:2',
    ];

    // Keuntungan per item
    public function getKeuntunganAttribute(): float
    {
        return (float) $this->subtotal - (float) $this->biaya_produksi - (float) $this->biaya_aksesori;
    }

    // Margin %
    public function getMarginAttribute(): float
    {
        if ((float) $this->subtotal == 0) return 0;
        return round($this->keuntungan / (float) $this->subtotal * 100, 1);
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
