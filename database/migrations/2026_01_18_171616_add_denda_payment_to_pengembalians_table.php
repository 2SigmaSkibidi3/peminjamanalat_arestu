<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->boolean('denda_dibayar')->default(false)->after('denda');
            $table->timestamp('tanggal_pembayaran_denda')->nullable()->after('denda_dibayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengembalians', function (Blueprint $table) {
            $table->dropColumn('denda_dibayar');
            $table->dropColumn('tanggal_pembayaran_denda');
        });
    }
};
