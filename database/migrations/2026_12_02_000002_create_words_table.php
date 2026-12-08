<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->string('indonesia')->index();
            $table->string('banjar_kuala')->index();
            $table->string('banjar_hulu')->nullable()->index(); // kosong = sama dengan Banjar Kuala
            $table->string('kategori')->index();
            $table->string('contoh_indonesia')->nullable();
            $table->string('contoh_banjar')->nullable();
            $table->timestamps();

            $table->unique(['indonesia', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
