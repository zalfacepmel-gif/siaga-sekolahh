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
    Schema::create('facilities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')
              ->constrained()
              ->restrictOnDelete();

        $table->string('name', 150);
        $table->string('location', 150);
        $table->text('description')->nullable();
        $table->string('condition')->default('baik');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('facilities');
}

};
