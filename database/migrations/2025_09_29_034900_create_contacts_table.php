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
        Schema::create('contacts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('mobile',15)->nullable()->comment('موبايل');
            $table->string('address',100)->nullable()->comment('عنوان');
            $table->string('watsapp',15)->nullable()->comment('واتساب');
            $table->string('email',150)->nullable()->comment('ايميل');
            $table->string('facebook',150)->nullable()->comment('فيسبوك');
            $table->string('twitter',150)->nullable()->comment('تويتر');
            $table->string('linkdn',150)->nullable()->comment('لينكدان');
            $table->string('google',150)->nullable()->comment('جوجل');
            $table->string('youtube',150)->nullable()->comment('يوتيوب');
            $table->string('instagram',150)->nullable()->comment('انستجرام');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
