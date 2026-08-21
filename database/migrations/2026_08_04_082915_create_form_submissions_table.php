<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('form_key', 30);
            $table->unsignedBigInteger('user_id');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['form_key', 'user_id']);
        });
    }

    public function down()
    {
        Schema::drop('form_submissions');
    }
};