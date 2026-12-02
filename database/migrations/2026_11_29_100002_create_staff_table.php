<?php
/* Author: Tyrese Morgan | Description: Create the staff table and contact details. */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            // Use a signed integer for the staff ID.
            $table->integer('id')->autoIncrement();
            $table->string('name', 64);
            $table->string('position', 64);
            $table->string('phone', 14);
            $table->string('email', 254);
            $table->string('photo', 128);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
