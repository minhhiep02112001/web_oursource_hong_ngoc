<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Đánh giá của khách về quán ăn
        Schema::create('st_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('place_id')->constrained('st_places')->cascadeOnDelete();
            $table->string('name', 100);
            $table->unsignedTinyInteger('rating'); // 1 đến 5 sao
            $table->text('content');
            $table->tinyInteger('is_status')->default(0); // 0 chờ duyệt, 1 đang hiện, 2 đã ẩn
            $table->timestamps();
            $table->index(['place_id', 'is_status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('st_reviews');
    }
};
