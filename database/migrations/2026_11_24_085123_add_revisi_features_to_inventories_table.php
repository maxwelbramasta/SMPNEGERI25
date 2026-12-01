<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom kategori_aset (Sarana/Prasarana) & masa_aus (tahun) di tabel inventories
        Schema::table('inventories', function (Blueprint $table): void {
            if (! Schema::hasColumn('inventories', 'kategori_aset')) {
                $table->enum('kategori_aset', ['Sarana', 'Prasarana'])->default('Sarana')->after('kib_type')->index();
            }
            if (! Schema::hasColumn('inventories', 'masa_aus')) {
                $table->unsignedSmallInteger('masa_aus')->default(5)->after('tahun_perolehan');
            }
        });

        // Isi otomatis kategori_aset untuk data lama berdasarkan KIB
        DB::table('inventories')->whereIn('kib_type', ['A', 'C', 'D', 'F'])->update(['kategori_aset' => 'Prasarana']);
        DB::table('inventories')->whereIn('kib_type', ['B', 'E'])->update(['kategori_aset' => 'Sarana']);

        // 2. Tabel Kode Unik per Unit Barang (melacak unit spesifik yang rusak / dipinjam)
        if (! Schema::hasTable('inventory_units')) {
            Schema::create('inventory_units', function (Blueprint $table): void {
                $table->id();$table->foreignId('inventory_id')->constrained('inventories')->cascadeOnDelete();
                $table->unsignedInteger('unit_number');$table->string('kode_unit', 100)->unique();
                $table->enum('kondisi', ['B', 'KB', 'RB'])->default('B')->index();$table->enum('status_pinjam', ['Tersedia', 'Dipinjam'])->default('Tersedia')->index();
                $table->text('catatan_unit')->nullable();$table->timestamps();
            });
        }

        // 3. Tabel Peminjaman & Pengembalian Unit Barang
        if (! Schema::hasTable('inventory_loans')) {
            Schema::create('inventory_loans', function (Blueprint $table): void {
                $table->id();$table->foreignId('inventory_id')->constrained('inventories')->cascadeOnDelete();
                $table->foreignId('inventory_unit_id')->constrained('inventory_units')->cascadeOnDelete();$table->string('nama_peminjam', 150);
                $table->string('jabatan_peminjam', 120)->nullable();$table->string('keperluan', 255)->nullable();
                $table->dateTime('tanggal_pinjam');$table->dateTime('tanggal_kembali')->nullable();
                $table->enum('kondisi_sebelum', ['B', 'KB', 'RB'])->default('B');$table->enum('kondisi_sesudah', ['B', 'KB', 'RB'])->nullable();
                $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam')->index();$table->text('catatan')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();$table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_loans');
        Schema::dropIfExists('inventory_units');

        Schema::table('inventories', function (Blueprint $table): void {
            if (Schema::hasColumn('inventories', 'masa_aus')) {
                $table->dropColumn('masa_aus');
            }
            if (Schema::hasColumn('inventories', 'kategori_aset')) {
                $table->dropColumn('kategori_aset');
            }
        });
    }
};