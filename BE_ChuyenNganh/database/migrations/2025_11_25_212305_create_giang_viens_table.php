<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('giang_viens', function (Blueprint $table) {
        $table->id();
        $table->string('ten_giang_vien');
        $table->string('avatar')->nullable(); // Ảnh đại diện (có thể để trống)
        $table->string('chuyen_mon')->nullable(); // Ví dụ: Backend, Frontend
        $table->string('email')->unique()->nullable();
        $table->text('mo_ta')->nullable(); // Giới thiệu ngắn
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('giang_viens');
    }
};
