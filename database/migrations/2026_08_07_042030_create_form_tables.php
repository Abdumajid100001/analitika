<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->string('form_key')->index();   // anketa | omor | report | materials
            $table->string('label');               // название поля
            $table->string('type')->default('text'); // text|number|textarea|date
            $table->string('placeholder')->nullable();
            $table->boolean('required')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('form_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('field_id')->index();
            $table->text('value')->nullable();
            $table->unique(['user_id', 'field_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_values');
        Schema::dropIfExists('form_fields');
    }
};