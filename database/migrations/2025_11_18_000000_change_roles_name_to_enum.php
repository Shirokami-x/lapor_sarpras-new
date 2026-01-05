<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah kolom name di tabel roles menjadi ENUM
        DB::statement("ALTER TABLE roles MODIFY COLUMN name ENUM('admin', 'petugas', 'warga') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke VARCHAR
        DB::statement("ALTER TABLE roles MODIFY COLUMN name VARCHAR(255) NOT NULL");
    }
};
