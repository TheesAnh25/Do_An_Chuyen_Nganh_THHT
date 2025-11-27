<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bai_hocs', function (Blueprint $table) {
            $table->id();

            // 1. Tạo cột chứa khóa ngoại
            $table->unsignedBigInteger('id_khoa_hoc');

            // 2. Thiết lập liên kết (QUAN TRỌNG: Sửa đoạn này)
            $table->foreign('id_khoa_hoc')
                  ->references('id')
                  ->on('loai_khoa_hocs') // <--- PHẢI TRỎ ĐÚNG VÀO 'loai_khoa_hocs'
                  ->onDelete('cascade');

            $table->string('ten_bai_hoc');
            $table->text('tom_tat')->nullable();
            $table->longText('noi_dung')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('thu_tu')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bai_hocs');
    }
};
