<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('image_embeddings', function (Blueprint $table) {
            $table->id();
            $table->string('image_id')->index();
            $table->json('embedding');
            $table->string('model_version')->default('clip-vit-b-32');
            $table->timestamps();
            
            $table->foreign('image_id')->references('image_id')->on('images')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('image_embeddings');
    }
};