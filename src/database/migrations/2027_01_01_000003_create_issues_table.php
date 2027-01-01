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
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained('journals')->restrictOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->unsignedInteger('volume');
            $table->unsignedInteger('number');
            $table->unsignedSmallInteger('year');
            $table->date('published_date')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('pdf_url')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->unique(['journal_id', 'volume', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
