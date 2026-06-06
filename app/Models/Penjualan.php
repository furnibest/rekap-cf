<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_faktur',
        'tanggal',
        'customer',
        'total',
        'status_bayar',
        'dp',
        'sisa',
        'tanggal_lunas',
        'metode_bayar',
        'bukti_transfer',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'tanggal_lunas' => 'date',
        'total'         => 'decimal:2',
        'dp'            => 'decimal:2',
        'sisa'          => 'decimal:2',
    ];

    public function details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    public function getNoInvoiceAttribute()
    {
        return $this->no_faktur;
    }
}
