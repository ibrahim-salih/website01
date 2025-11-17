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
        Schema::create('posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('calender_id')->unsigned()->nullable()->comment('calender');
            $table->bigInteger('user_id')->unsigned()->nullable()->comment('العميل');
            $table->bigInteger('admin_id')->unsigned()->nullable()->comment('admin');
            $table->string('title')->unique()->nullable()->comment('عنوان ');
            $table->longText('description')->nullable()->comment('وصف ');
            $table->string('video')->nullable()->comment('video');
            $table->string('images')->nullable()->comment('صورة');
            $table->enum('type',['facebook','instgram','tiktok','snap','linkdin','x'])->nullable()->comment('المنصة');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
            $table->foreign('calender_id')->references('id')->on('calenders')->onDelete('SET NULL');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
