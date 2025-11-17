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
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('siteName')->unique()->nullable()->comment('اسم الموقع');
            $table->string('logo',100)->nullable()->comment('اللوجو');
            $table->string('favicon',100)->nullable()->comment('فيف ايقون');
            $table->string('address')->unique()->nullable()->comment('العنوان');
            $table->enum('status',['online','offline'])->default('online')->comment('النشر');
            $table->text('meta_description')->nullable()->comment('كلمات مفتاحية');
            $table->text('meta_keywords')->nullable()->comment('كلمات مفتاحية');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
