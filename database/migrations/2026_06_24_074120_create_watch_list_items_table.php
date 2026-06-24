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
        Schema::create('watch_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('imdb_id')->index();
            $table->string('title', 255);
            $table->string('year', 10)->nullable();
            $table->string('poster')->nullable();
            $table->text('plot')->nullable();
            $table->string('genre')->nullable();
            $table->string('runtime')->nullable();
            $table->string('director')->nullable();
            $table->string('writer')->nullable();
            $table->string('actors')->nullable();
            $table->string('language', 128)->nullable();
            $table->string('awards')->nullable();
            $table->decimal('imdb_rating', 3, 1)->nullable();

            $table->string('status', 20)->default('to_watch');
            $table->decimal('personal_rating', 3, 1)->nullable();
            $table->text('note')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_list_items');
    }
};
