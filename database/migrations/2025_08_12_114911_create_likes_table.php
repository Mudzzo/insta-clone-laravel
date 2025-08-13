<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id(); // Primary key

            // Foreign key to users table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Foreign key to posts table
            $table->foreignId('post_id')->constrained()->onDelete('cascade');

            $table->timestamps(); // created_at & updated_at

            // Prevent duplicate likes by same user on same post
            $table->unique(['user_id', 'post_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
