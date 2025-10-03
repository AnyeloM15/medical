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
    Schema::create('doctors', function (Blueprint $table) {
        $table->id(); // autoincremental
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('license_number')->unique();
        $table->string('specialty')->nullable();
        $table->string('phone')->nullable();
        $table->text('notes')->nullable();
        $table->softDeletes();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('doctors');
}

};
