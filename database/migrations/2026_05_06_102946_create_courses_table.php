<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->unique(); // URL ke liye (e.g., frontend-development)
        $table->text('description');
        $table->string('icon'); // FontAwesome icon class (e.g., 'fa-code')
        $table->string('color_theme'); // bg color class (e.g., 'blue', 'emerald')
        $table->string('tier'); // Basic, Intermediate, Advanced
        $table->integer('duration'); // Hours
        $table->integer('credits_required')->default(1); // Jitne credit chahiyen
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
