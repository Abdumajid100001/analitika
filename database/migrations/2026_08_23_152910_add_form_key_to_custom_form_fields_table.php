<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_form_fields', function (Blueprint $table) {
            // К какой форме библиотекаря относится поле: anketa | materials
            $table->string('form_key', 30)->default('anketa')->after('id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('custom_form_fields', function (Blueprint $table) {
            $table->dropIndex(['form_key']);
            $table->dropColumn('form_key');
        });
    }
};
