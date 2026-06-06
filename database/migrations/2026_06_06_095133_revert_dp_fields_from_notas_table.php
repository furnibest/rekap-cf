<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RevertDpFieldsFromNotasTable extends Migration
{
    public function up()
    {
        Schema::table('notas', function (Blueprint $table) {
            $table->dropColumn(['status_bayar', 'dp', 'sisa']);
        });
    }

    public function down()
    {
        Schema::table('notas', function (Blueprint $table) {
            $table->enum('status_bayar', ['dp', 'lunas'])->default('lunas')->after('total');
            $table->decimal('dp', 15, 2)->default(0)->after('status_bayar');
            $table->decimal('sisa', 15, 2)->default(0)->after('dp');
        });
    }
}
