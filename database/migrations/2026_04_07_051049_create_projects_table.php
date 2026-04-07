<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique(); // For clean URLs like /project/my-app
        $table->text('description');
        $table->json('tech_stack')->nullable(); // To store arrays like ['Laravel', 'Tailwind']
        $table->string('github_link')->nullable();
        $table->string('live_link')->nullable();
        $table->string('image_path')->nullable(); // For your project screenshots
        $table->boolean('is_featured')->default(false); // To pin best projects to the top
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
