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
        Schema::table('loai_khoa_hocs', function (Blueprint $table) {
            $table->unsignedBigInteger('giang_vien_id')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('loai_khoa_hoc', function (Blueprint $table) {
            $table->dropColumn('giang_vien_id');
        });
    }
};
