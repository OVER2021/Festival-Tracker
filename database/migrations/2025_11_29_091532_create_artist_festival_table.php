<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('artist_festival', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('artist_id');
            $table->unsignedBigInteger('festival_id');
            $table->timestamps();
            $table->unique(['artist_id', 'festival_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_festival');
    }
};
