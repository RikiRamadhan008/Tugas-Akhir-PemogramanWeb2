<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id_transaksi', 20)->primary();
            $table->string('id_pelanggan', 10)->index('idx_transaksi_pelanggan');
            $table->string('id_layanan', 10)->nullable()->index('idx_transaksi_layanan');
            $table->string('jenis_laundry', 100);
            $table->decimal('berat', 5, 2);
            $table->decimal('harga_per_kg', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->date('tgl_masuk')->index('idx_transaksi_tgl_masuk');
            $table->date('tgl_selesai')->nullable();
            $table->enum('status', ['Proses', 'Dicuci', 'Disetrika', 'Selesai', 'Sudah Diambil'])
                ->default('Proses')
                ->index('idx_transaksi_status');
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->foreign('id_pelanggan', 'fk_transaksi_pelanggan')
                ->references('id_pelanggan')
                ->on('pelanggan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_layanan', 'fk_transaksi_layanan')
                ->references('id_layanan')
                ->on('layanan')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
