<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->json('data');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['school_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_forms');
    }
};
