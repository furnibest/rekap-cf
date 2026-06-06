<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBiayaToPenjualanDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('penjualan_details', function (Blueprint $table) {
            $table->decimal('biaya_produksi', 15, 2)->default(0)->after('subtotal');
            $table->decimal('biaya_aksesori', 15, 2)->default(0)->after('biaya_produksi');
            // keuntungan = subtotal - biaya_produksi - biaya_aksesori (dihitung di app)
        });
    }

    public function down()
    {
        Schema::table('penjualan_details', function (Blueprint $table) {
            $table->dropColumn(['biaya_produksi', 'biaya_aksesori']);
        });
    }
}
