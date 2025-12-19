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
        Schema::create('good_discards', function (Blueprint $table) {
            $table->id();
            
            // Chave estrangeira para o bem descartado
            $table->foreignId('good_id')->constrained()->onDelete('cascade');
            
            // Chave estrangeira para o usuário que realizou o descarte
            // Assumindo que você usa o Model 'User'
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); 
            
            // Campo para armazenar o motivo do descarte
            $table->string('reason', 100); 
            
            // Campo para armazenar a data e hora do descarte
            $table->timestamp('discarded_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('good_discards');
    }
};