<?php
/* Author: Tyrese Morgan | Description: Create the courses table and its required fields. */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            // Use a signed integer for the course ID.
            $table->integer('id')->autoIncrement();
            $table->string('code', 6)->unique();
            $table->string('name', 64);
            $table->integer('credits');
            $table->string('prerequisites', 6)->nullable();
            $table->string('description', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
