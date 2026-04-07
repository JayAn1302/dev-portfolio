<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('experiences', function (Blueprint $table) {
        $table->id();
        $table->string('company');
        $table->string('job_title');
        $table->date('start_date');
        $table->date('end_date')->nullable(); // Nullable because you might still work there
        $table->boolean('is_current')->default(false);
        $table->text('description'); // What you achieved
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
