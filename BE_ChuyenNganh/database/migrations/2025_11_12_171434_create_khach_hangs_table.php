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
        Schema::create('khach_hangs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_tai_khoan');

            // --- CÁC CỘT MỚI ĐÃ ĐƯỢC THÊM ---
            // Cột Họ và Tên (phục vụ cho frontend)
            $table->string('ho_ten')->nullable();
            // Cột giới thiệu ngắn
            $table->text('gioi_thieu_ngan')->nullable();
            // Cột Ảnh đại diện
            $table->string('anh_dai_dien')->nullable();
            // ------------------------------------

            $table->string('password');
            $table->string('email');
            $table->string('so_dien_thoai');
            $table->integer('is_active')->default(0);
            $table->integer('is_block')->default(0);
            $table->integer('type_account')->default(0);
            $table->string('content_block')->nullable();
            $table->string('hash_active')->nullable();
            $table->string('hash_reset')->nullable();
            $table->bigInteger('balance')->default(0)->comment('...'); // Xóa .after('email')
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khach_hangs');
    }
};
