<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_danh_gias_table.php
    public function up()
    {
        Schema::create('danh_gias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_khach_hang');
            $table->unsignedBigInteger('id_khoa_hoc');
            $table->integer('so_sao')->default(5); // 1 đến 5 sao
            $table->text('noi_dung')->nullable();
            $table->timestamps();

            // Khóa ngoại (Tuỳ chỉnh theo tên bảng của bạn)
            // $table->foreign('id_khach_hang')->references('id')->on('khach_hangs');
            // $table->foreign('id_khoa_hoc')->references('id')->on('khoa_hocs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('danh_gias');
    }
};
