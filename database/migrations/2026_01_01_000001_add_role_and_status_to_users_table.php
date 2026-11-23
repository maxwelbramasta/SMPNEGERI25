<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('role', 30)->default('operator');
                $table->string('nip', 50)->nullable();
                $table->string('jabatan', 120)->nullable();
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();
            });
            return;
        }

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role', 30)->default('operator')->change();
            });
        } else {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role', 30)->default('operator')->after('password');
            });
        }

        if (! Schema::hasColumn('users', 'nip')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('nip', 50)->nullable()->after('role');
            });
        }

        if (! Schema::hasColumn('users', 'jabatan')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('jabatan', 120)->nullable()->after('nip');
            });
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_active')->default(true)->after('jabatan');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $columnsToDrop = [];
        foreach (['role', 'nip', 'jabatan', 'is_active'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                $columnsToDrop[] = $column;
            }
        }

        if ($columnsToDrop !== []) {
            Schema::table('users', function (Blueprint $table) use ($columnsToDrop): void {
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};