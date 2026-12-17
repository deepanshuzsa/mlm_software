<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('projects')) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('project_name');
                $table->string('slug')->unique();
                $table->text('description');
                $table->longText('project_details')->nullable();
                $table->string('category', 120)->index();
                $table->string('thumbnail_image')->nullable();
                $table->json('gallery_images')->nullable();
                $table->string('demo_url', 2048);
                $table->json('technology_stack')->nullable();
                $table->boolean('is_featured')->default(false)->index();
                $table->string('status', 32)->default('draft')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
