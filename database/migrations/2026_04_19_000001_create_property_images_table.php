<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_images', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('property_id')->constrained('properties')->onDelete('cascade');
            $blueprint->string('path');
            $blueprint->boolean('is_primary')->default(false);
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_images');
    }
};
