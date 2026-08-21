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
Schema::create('report_rows', function (Blueprint $table) {
    $table->id();
    $table->unsignedSmallInteger('row_number');
    $table->string('subject')->nullable();
    $table->integer('students_2026')->nullable();
    $table->integer('until_2020')->nullable();
    $table->integer('y2021')->nullable();  $table->integer('y2022')->nullable();
    $table->integer('y2023')->nullable();  $table->integer('y2024')->nullable();
    $table->integer('y2025')->nullable();  $table->integer('y2026')->nullable();
    $table->integer('y2027')->nullable();
    $table->integer('total_books')->nullable();
    $table->integer('excess')->nullable();
    $table->integer('stability_2026')->nullable();
    $table->integer('coverage_percent')->nullable();
    $table->string('worn_out')->nullable();
    $table->integer('students_2027')->nullable();
    $table->integer('stability_2027')->nullable();
    $table->foreignId('user_id')->nullable()->constrained('users');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_rows');
    }
};
