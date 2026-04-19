<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('password'); // active, banned
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->string('moderation_status')->default('pending')->after('status'); // pending, approved, rejected
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('moderation_status');
        });
    }
};
