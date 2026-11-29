<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            // Keep the primary key signed to match the original SQL definition.
            $table->integer('id')->autoIncrement()->primary();
            $table->string('name', 64);
            $table->string('subject', 64);
            $table->string('message', 1000);
            $table->string('email', 254);
            // MySQL sets the submission time; the source table has no updated_at field.
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
