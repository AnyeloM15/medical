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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete(); // FK a BIGINT
        $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
        $table->dateTime('scheduled_at')->index();
        $table->unsignedSmallInteger('duration_min')->default(30);
        $table->enum('status', ['scheduled','checked_in','cancelled','no_show','done'])->default('scheduled')->index();
        $table->string('reason')->nullable();
        $table->text('notes')->nullable();
        $table->softDeletes();
        $table->timestamps();
    });
}
public function down(): void
{
    Schema::dropIfExists('appointments');
}


};
