<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('type', 30);
            $table->string('genre', 120);
            $table->text('synopsis');
            $table->decimal('rating', 3, 1)->default(0);
            // episode (Anime), duration minutes (Movie), seasons (Drama), chapters (Manga), volumes (Light Novel)
            $table->unsignedInteger('extra_value');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('media'); }
};
