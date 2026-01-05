<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('antrian', function (Blueprint $table) {
            // PRIMARY KEY dan AUTO_INCREMENT (Antrian_ID)
            $table->id('antrian_id'); // Ini otomatis membuat integer, unsigned, dan PRIMARY KEY

            // Kolom untuk nomor antrian (varchar(10))
            $table->string('nomor_antrian', 10)->nullable();

            // Kolom status (ENUM dengan nilai default 'waiting')
            $table->enum('status', ['waiting', 'calling', 'done', 'missed'])->default('waiting');

            // Kita tidak menggunakan timestamps di Model, jadi kita tidak menambahkannya di sini.
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrian');
    }
};
