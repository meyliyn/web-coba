<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->foreignId('quiz_paket_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('quiz_pakets')
                  ->cascadeOnDelete();
            $table->string('grade')->nullable()->after('benar');
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\QuizPaket::class);
            $table->dropColumn(['quiz_paket_id', 'grade']);
        });
    }
};
