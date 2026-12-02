<?php
/* Author: Tyrese Morgan | Description: Store validated contact messages for administration. */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            // Use a signed integer for the message ID.
            $table->integer('id')->autoIncrement();
            $table->string('name', 64);
            $table->string('subject', 64);
            $table->string('message', 1000);
            $table->string('email', 254);
            // Record when the message was submitted.
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
