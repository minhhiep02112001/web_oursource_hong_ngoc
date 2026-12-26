<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Điểm đến: Huế, Hội An...
        Schema::create('st_destinations', function (Blueprint $table) {
            $table->id();
            $this->contentColumns($table);
        });

        // Khu vực trong một điểm đến: Đại Nội, chợ Đông Ba...
        Schema::create('st_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('st_destinations')->restrictOnDelete();
            $table->string('title');
            $table->string('note')->nullable();
            $table->integer('position')->default(0);
            $table->tinyInteger('is_status')->default(1);
            $table->timestamps();
        });

        // Điểm tham quan
        Schema::create('st_attractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('st_destinations')->restrictOnDelete();
            $this->contentColumns($table);
            $table->string('address')->nullable();
            $table->string('open_hours')->nullable();
            $table->string('ticket_price')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
        });

        Schema::create('st_food_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->integer('position')->default(0);
            $table->tinyInteger('is_status')->default(1);
            $table->timestamps();
        });

        Schema::create('st_foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('st_destinations')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('st_food_categories')->restrictOnDelete();
            $this->contentColumns($table);
            $table->string('tag')->nullable();        // nhãn trên ảnh, bỏ trống thì dùng tên danh mục
            $table->string('highlight')->nullable();  // dòng nhỏ dưới thẻ: "🍜 Món đặc trưng"
            $table->unsignedInteger('price_min')->nullable();
            $table->unsignedInteger('price_max')->nullable();
            $table->json('images')->nullable();
        });

        // Quán ăn
        Schema::create('st_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('st_destinations')->restrictOnDelete();
            $table->foreignId('area_id')->nullable()->constrained('st_areas')->nullOnDelete();
            $this->contentColumns($table);
            $table->string('address');
            $table->string('phone', 30)->nullable();
            $table->string('open_hours')->nullable();
            $table->unsignedInteger('price_min')->nullable();
            $table->unsignedInteger('price_max')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->json('images')->nullable();
        });

        // Quán nào bán món nào
        Schema::create('st_food_place', function (Blueprint $table) {
            $table->foreignId('food_id')->constrained('st_foods')->cascadeOnDelete();
            $table->foreignId('place_id')->constrained('st_places')->cascadeOnDelete();
            $table->primary(['food_id', 'place_id']);
        });

        Schema::create('st_tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('st_destinations')->restrictOnDelete();
            $this->contentColumns($table);
            $table->string('duration')->nullable();
        });

        // Các chặng của một tour
        Schema::create('st_tour_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('st_tours')->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained('st_places')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('time_start', 5)->nullable();
            $table->string('time_end', 5)->nullable();
            $table->integer('position')->default(0);
            $table->timestamps();
        });

        // Quán đăng ký hợp tác từ trang ngoài
        Schema::create('st_partner_requests', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name');
            $table->string('contact_name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->text('message')->nullable();
            $table->tinyInteger('is_status')->default(0)->index(); // 0 mới, 1 đã liên hệ, 2 đã hợp tác, 3 từ chối
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    // Các cột chung của nội dung có trang chi tiết
    private function contentColumns(Blueprint $table)
    {
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('description', 500)->nullable();
        $table->longText('content')->nullable();
        $table->string('thumbnail', 500)->nullable();
        $table->integer('position')->default(0);
        $table->tinyInteger('is_featured')->default(0);
        $table->tinyInteger('is_status')->default(1);
        $table->unsignedInteger('viewed')->default(0);
        $table->string('meta_title')->nullable();
        $table->string('meta_description', 500)->nullable();
        $table->timestamps();
        $table->index(['is_status', 'is_featured', 'position']);
    }

    public function down()
    {
        foreach (['partner_requests', 'tour_stops', 'tours', 'food_place', 'places', 'foods', 'food_categories', 'attractions', 'areas', 'destinations'] as $name) {
            Schema::dropIfExists("st_$name");
        }
    }
};
