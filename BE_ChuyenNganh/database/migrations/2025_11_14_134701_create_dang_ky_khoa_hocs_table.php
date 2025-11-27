<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('dang_ky_khoa_hocs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_khach_hang')->nullable();
            $table->unsignedBigInteger('id_khoa_hoc')->nullable();
            $table->string('ma_giao_dich', 100)->nullable()->unique();
            $table->decimal('gia_thanh_toan', 12, 2)->default(0);
            $table->string('trang_thai_thanh_toan', 50)->default('pending');
            $table->string('phuong_thuc', 50)->nullable();
            $table->timestamp('ngay_dang_ky')->nullable();
            $table->timestamps();

            $table->foreign('id_khach_hang')->references('id')->on('khach_hangs')->onDelete('set null');
            $table->foreign('id_khoa_hoc')->references('id')->on('loai_khoa_hocs')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dang_ky_khoa_hocs');
    }
};
