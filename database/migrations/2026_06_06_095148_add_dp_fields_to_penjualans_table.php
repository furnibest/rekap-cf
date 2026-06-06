<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDpFieldsToPenjualansTable extends Migration
{
    public function up()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->enum('status_bayar', ['dp', 'lunas'])->default('lunas')->after('total');
            $table->decimal('dp', 15, 2)->default(0)->after('status_bayar');
            $table->decimal('sisa', 15, 2)->default(0)->after('dp');
        });
    }

    public function down()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropColumn(['status_bayar', 'dp', 'sisa']);
        });
    }
}
