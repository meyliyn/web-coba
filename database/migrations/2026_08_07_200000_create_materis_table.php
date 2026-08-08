<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('judul');
            $table->string('kelas', 10)->default('10'); // 10, 11, 12 or X, XI, XII
            $table->text('deskripsi')->nullable();
            $table->string('icon', 50)->default('📚');
            $table->string('color', 100)->default('from-violet-600 to-indigo-600');
            $table->json('sub')->nullable(); // array of bullet points
            $table->json('sections')->nullable(); // array of [{icon, judul, isi}]
            $table->string('video_url')->nullable();
            $table->string('simulasi_key')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
