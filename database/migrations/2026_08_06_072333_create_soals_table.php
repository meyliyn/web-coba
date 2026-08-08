<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soals', function (Blueprint $table) {
            $table->id();
            $table->string('tipe')->default('sumatif'); // sumatif | latihan
            $table->integer('nomor')->default(1);
            $table->text('pertanyaan');
            $table->json('opsi'); // array 4 pilihan
            $table->integer('jawaban_benar'); // index 0-3
            $table->text('penjelasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soals');
    }
};
