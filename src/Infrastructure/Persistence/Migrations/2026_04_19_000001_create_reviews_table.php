<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tạo bảng reviews để lưu trữ đánh giá giữa người mua và người bán.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại: sender_id là người mua/thuê gửi đánh giá
            $table->foreignId('sender_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Khóa ngoại: receiver_id là người bán/cho thuê nhận đánh giá
            $table->foreignId('receiver_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Điểm đánh giá từ 1 đến 5 sao
            $table->tinyInteger('rating')->unsigned()->comment('Điểm từ 1 đến 5 sao');

            // Nội dung đánh giá (tùy chọn)
            $table->text('comment')->nullable()->comment('Nội dung đánh giá chi tiết');

            $table->timestamps();

            // Ràng buộc: Mỗi người mua chỉ được đánh giá một người bán DUY NHẤT MỘT LẦN
            $table->unique(['sender_id', 'receiver_id'], 'unique_review_per_pair');

            // Index trên receiver_id để tăng tốc độ truy vấn tất cả đánh giá của một seller
            $table->index('receiver_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
