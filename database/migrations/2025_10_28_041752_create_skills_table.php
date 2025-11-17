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
        Schema::create('skills', function (Blueprint $table) {
             $table->bigIncrements('id');
             $table->string('title')->unique()->nullable()->comment('عنوان ');
             $table->string('image')->nullable()->comment('صورة');
             $table->string('total')->nullable()->comment('النسبة');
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
        Schema::dropIfExists('skills');
    }
};
