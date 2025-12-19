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
       Schema::create('answerkeys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('subject');
            $table->unsignedTinyInteger('question_count');
            $table->enum('answer_type', ['boolean', 'abcd', 'abcde']);            
            // Nova coluna para armazenar o gabarito dinâmico
            $table->json('responses');             
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answerkeys');
    }
};
