<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kata yang sudah ditandai "hafal" oleh pengguna
        Schema::create('learned_words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('word_id')->constrained('words')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'word_id']);
        });

        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('skor');
            $table->unsignedSmallInteger('total');
            $table->timestamps();
        });

        // Riwayat aktivitas (terjemah, kuis, belajar) untuk dashboard & hari beruntun
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 20)->index(); // terjemah | kuis | belajar
            $table->string('judul');
            $table->string('info')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('quiz_results');
        Schema::dropIfExists('learned_words');
    }
};
