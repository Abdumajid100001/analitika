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
        Schema::create('library_materials', function (Blueprint $table) {
    $table->id();
    $table->unsignedSmallInteger('row_number');
    $table->string('name')->nullable();
    $table->integer('quantity')->nullable();
    $table->string('school_number')->nullable();
    $table->string('director')->nullable();
    $table->foreignId('user_id')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('library_materials');
    }
};
