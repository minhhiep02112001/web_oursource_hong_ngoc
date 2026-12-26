<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Đánh giá chỉ còn tên và nội dung, bỏ chấm sao
    public function up()
    {
        Schema::table('st_reviews', function (Blueprint $table) {
            $table->dropColumn('rating');
        });
    }

    public function down()
    {
        Schema::table('st_reviews', function (Blueprint $table) {
            $table->unsignedTinyInteger('rating')->default(5);
        });
    }
};
