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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('fullname')->unique()->nullable()->comment('الاسم');
            $table->string('image')->comment('صورة');
            $table->string('link')->nullable()->comment('رابط');
            $table->string('job')->nullable()->comment('الوظيفة');
            $table->string('country')->nullable()->comment('البلد');
            $table->string('description')->nullable()->comment('وصف');
            $table->string('faceLink')->nullable()->comment('فيس');
            $table->string('twLink')->nullable()->comment('تويتر');
            $table->string('linLink')->nullable()->comment('لينك');
            $table->string('mobile')->nullable()->comment('تليفون');
            $table->enum('status',['active','inactive'])->default('active')->comment('التفعيل');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
