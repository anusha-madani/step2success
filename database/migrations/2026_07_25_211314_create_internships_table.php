<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('company');
        $table->string('location');
        $table->string('type')->default('Remote'); // Remote, Full-time, Part-time
        $table->string('category');
        $table->text('description');
        $table->text('requirements')->nullable();
        $table->string('linkedin_link');
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
