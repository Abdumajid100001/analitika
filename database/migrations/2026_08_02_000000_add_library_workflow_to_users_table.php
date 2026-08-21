<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('librarian')->after('password');
            $table->string('registration_status')->default('pending')->after('role');
            $table->string('study_language')->nullable()->after('registration_status');
            $table->timestamp('approved_at')->nullable()->after('study_language');
            $table->boolean('onboarding_seen')->default(false)->after('approved_at');
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'registration_status', 'study_language', 'approved_at', 'onboarding_seen']);
        });
    }
};
