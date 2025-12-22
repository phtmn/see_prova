<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('answerkeys', function (Blueprint $table) {
        // Para armazenar os feedbacks/explicações da IA
        $table->json('feedbacks')->after('responses')->nullable();
        // Para sabermos se a IA já terminou de processar
        $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
        $table->text('error_message')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('answerkeys', function (Blueprint $table) {
            //
        });
    }
};
