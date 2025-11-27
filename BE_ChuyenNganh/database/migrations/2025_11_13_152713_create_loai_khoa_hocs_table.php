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
        Schema::create('loai_khoa_hocs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_khoa_hoc');
            $table->string('hinh_anh');
            $table->text('mo_ta_ngan')->nullable();
            $table->decimal('gia', 12, 2)->default(0); // giá, ví dụ 12 chữ số, 2 số thập phân
            $table->string('trinh_do')->nullable();
            $table->string('thoi_gian')->nullable();
            $table->text('hoc_duoc_gi')->nullable();
            $table->longText('noi_dung')->nullable();
            $table->longText('mo_ta')->nullable();
            $table->string('ma_khoa_hoc')->unique()->nullable();
            $table->timestamps();

            $table->unsignedBigInteger('id_giang_vien')->nullable()->after('id');
            $table->foreign('id_giang_vien')->references('id')->on('giang_vien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loai_khoa_hocs');
    }
};
