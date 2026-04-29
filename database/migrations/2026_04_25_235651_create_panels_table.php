<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panels', function (Blueprint $table) {
            $table->id();

            // Las 3 columnas que nos faltaban:
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('background');
            $table->string('avatar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panels');
    }
};
