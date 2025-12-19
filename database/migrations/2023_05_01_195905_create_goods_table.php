<?php

use App\Models\User;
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
    Schema::create('goods', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(User::class);       
        $table->enum('availability', ['Perfil', 'Achados & Perdidos', 'Ponto de Coleta', 'Outra localidade'])->nullable(); // <- NOVO
        $table->string('image', 300)->nullable();     
        $table->text('description')->nullable();
        $table->enum('goal', ['Descartar','Outro'])->nullable(); // <- atualizado
        $table->boolean('is_visible')->default(true);             
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods');
    }
};
