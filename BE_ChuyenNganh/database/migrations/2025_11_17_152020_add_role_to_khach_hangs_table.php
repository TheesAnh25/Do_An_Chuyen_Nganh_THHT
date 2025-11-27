<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('khach_hang', function (Blueprint $table) {
        // Thêm cột role, mặc định là 0 (Học viên)
        $table->integer('role')->default(0)->comment('0: Học viên, 1: Admin');
    });
}

public function down()
{
    Schema::table('khach_hang', function (Blueprint $table) {
        $table->dropColumn('role');
    });
}
};
