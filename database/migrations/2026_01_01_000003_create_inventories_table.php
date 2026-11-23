<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventories')) {
            return;
        }

        Schema::create('inventories', function (Blueprint $table): void {
            $table->id();
            $table->enum('kib_type', ['A', 'B', 'C', 'D', 'E', 'F'])->index();
            $table->string('kode_barang', 60)->index();
            $table->string('nomor_register', 30);
            $table->string('nama_barang')->index();
            $table->string('kode_rekening_belanja', 80);
            $table->unsignedSmallInteger('tahun_perolehan')->index();
            $table->string('asal_usul', 120);
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('satuan', 40);
            $table->unsignedBigInteger('harga_satuan')->default(0);
            $table->unsignedBigInteger('total_harga')->default(0);
            $table->string('nomor_spl', 100);
            $table->date('tanggal_spl');
            $table->enum('kondisi', ['B', 'KB', 'RB'])->default('B')->index();
            $table->string('lokasi')->nullable()->index();
            $table->json('details')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};