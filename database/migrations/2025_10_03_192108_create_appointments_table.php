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
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->string('first_name');
        $table->string('last_name');
        $table->date('dob')->nullable();
        $table->enum('sex', ['M','F','O'])->nullable();
        $table->string('email')->nullable()->index();
        $table->string('phone')->nullable();
        $table->string('curp')->nullable()->unique();
        $table->text('address')->nullable();
        $table->softDeletes(); // <—
        $table->timestamps();
    });
}
public function down(): void
{
    Schema::dropIfExists('patients');
}

};
