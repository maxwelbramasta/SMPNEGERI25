<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_loans') && ! Schema::hasColumn('inventory_loans', 'rencana_kembali')) {
            Schema::table('inventory_loans', function (Blueprint $table): void {$table->dateTime('rencana_kembali')->nullable()->after('tanggal_pinjam')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('inventory_loans') && Schema::hasColumn('inventory_loans', 'rencana_kembali')) {
            Schema::table('inventory_loans', function (Blueprint $table): void {$table->dropColumn('rencana_kembali');
            });
        }
    }
};