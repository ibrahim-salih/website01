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
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('section_id')->unsigned()->nullable()->comment('القسم');
            $table->bigInteger('admin_id')->unsigned()->nullable()->comment('بواسطة');
            $table->string('title')->unique()->nullable()->comment('عنوان ');
            $table->string('slug')->unique()->nullable()->comment('سلوج');
            $table->string('image')->nullable()->comment('صورة');
            $table->string('files')->nullable()->comment('المرفقات');
            $table->longText('description')->nullable()->comment('وصف ');
            $table->enum('status',['active','inactive'])->default('active')->comment('التفعيل');
            $table->bigInteger('view')->default(0)->comment('مشاهدات ');
            $table->text('meta_description')->nullable()->comment('كلمات مفتاحية');
            $table->text('meta_keywords')->nullable()->comment('كلمات مفتاحية');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('section_id')->references('id')->on('sections')->onDelete('SET NULL');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
