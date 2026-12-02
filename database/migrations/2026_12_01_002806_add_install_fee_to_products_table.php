<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Menyimpan tarif ongkos pasang default per produk
            $table->integer('install_fee')->default(0)->after('wholesale_price');
            // Menyimpan keterangan ongkos fleksibel (khusus kampas belakang 10rb-15rb)
            $table->integer('max_install_fee')->nullable()->after('install_fee');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['install_fee', 'max_install_fee']);
        });
    }
};