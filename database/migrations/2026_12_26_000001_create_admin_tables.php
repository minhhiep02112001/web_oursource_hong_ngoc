<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('st_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('st_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('st_log_action', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('uid')->nullable()->index();
            $table->string('action', 20);
            $table->string('module', 60);
            $table->unsignedBigInteger('module_id')->nullable();
            $table->string('note')->nullable();
            $table->longText('data')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('time')->nullable();
            $table->index(['module', 'module_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('st_log_action');
        Schema::dropIfExists('st_settings');
        Schema::dropIfExists('st_users');
    }
};
