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
    Schema::create('ads', function (Blueprint $table) {
        $table->id();
        $table->enum('location', [
            'header', 
            'sidebar', 
            'article_top', 
            'article_middle', 
            'article_bottom', 
            'footer'
        ]);
        $table->string('image_url')->nullable();
        $table->string('link')->nullable();
        $table->longText('script_code')->nullable(); // for Google AdSense, etc
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
