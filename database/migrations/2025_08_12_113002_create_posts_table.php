<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // Primary key

            // Foreign key to users table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Caption text
            $table->text('caption')->nullable();

            // Image fields
            $table->string('image_path')->nullable(); // e.g. "images/posts/abc.jpg"
            $table->string('image_url')->nullable();  // e.g. "https://example.com/abc.jpg"

            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};