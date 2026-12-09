<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->string('id_pembayaran', 20)->primary();
            $table->string('id_transaksi', 20)->unique()->index('idx_pembayaran_transaksi');
            $table->decimal('total_bayar', 10, 2);
            $table->decimal('uang_bayar', 10, 2);
            $table->decimal('kembalian', 10, 2);
            $table->timestamp('tgl_bayar')->useCurrent();
            $table->enum('status_bayar', ['Lunas', 'Belum Lunas'])->default('Lunas');
            $table->timestamp('updated_at')->nullable();

            $table->foreign('id_transaksi', 'fk_pembayaran_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
