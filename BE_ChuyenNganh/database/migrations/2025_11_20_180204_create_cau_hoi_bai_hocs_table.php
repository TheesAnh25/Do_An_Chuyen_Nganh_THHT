<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cau_hoi_bai_hocs', function (Blueprint $table) {
            $table->id();

            // 1. Liên kết với bảng bài học
            $table->unsignedBigInteger('id_bai_hoc');
            $table->foreign('id_bai_hoc')
                  ->references('id')
                  ->on('bai_hocs') // Bảng cha là 'bai_hocs'
                  ->onDelete('cascade');

            // 2. Các cột nội dung
            $table->text('cau_hoi'); // Nội dung câu hỏi
            $table->json('lua_chon'); // Lưu đáp án A, B, C, D dạng JSON
            $table->string('dap_an_dung'); // Ví dụ: "A"

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cau_hoi_bai_hocs');
    }
};
