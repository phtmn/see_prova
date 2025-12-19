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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relaciona com users
            $table->string('title'); // título da oferta
            $table->text('description')->nullable(); // descrição opcional
            $table->string('image')->nullable(); // caminho da imagem
            $table->date('validity_date')->nullable(); // data de validade
            $table->string('whatsapp', 20)->nullable(); // contato WhatsApp
            $table->timestamps(); // created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
