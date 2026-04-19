<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('landlord_id'); // Giả định đã có bảng users
            $blueprint->string('title');
            $blueprint->text('description');
            $blueprint->decimal('price', 15, 2);
            $blueprint->string('address');
            $blueprint->string('type'); // room, apartment, house
            $blueprint->string('status')->default('pending');
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
