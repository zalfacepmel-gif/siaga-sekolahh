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
    Schema::create('complaints', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->restrictOnDelete();

        $table->foreignId('facility_id')
              ->constrained()
              ->restrictOnDelete();

        $table->string('title', 150);
        $table->text('description');
        $table->string('photo')->nullable();

        $table->enum('severity', [
            'ringan',
            'sedang',
            'berat'
        ])->default('sedang');

        $table->enum('status', [
            'menunggu',
            'diverifikasi',
            'diproses',
            'selesai',
            'ditolak'
        ])->default('menunggu');

        $table->text('admin_note')->nullable();

        $table->foreignId('verified_by')
              ->nullable()
              ->constrained('users')
              ->nullOnDelete();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('complaints');
}

};
