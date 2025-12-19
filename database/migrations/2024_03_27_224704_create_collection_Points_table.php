<?php

use App\Models\Category;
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
    Schema::create('collection_points', function (Blueprint $table) {
        $table->id();
        $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

        $table->string('title')->nullable();
        $table->string('image', 300)->nullable();
        $table->text('description')->nullable();
        $table->text('material')->nullable();

        $table->string('zipcode', 20)->nullable();
        $table->string('address', 300)->nullable();
        $table->string('number', 20)->nullable();
        $table->string('district', 255)->nullable();
        $table->string('city', 255)->nullable();
        $table->string('state', 2)->nullable(); // UF em 2 letras

        $table->string('whatsapp', 20)->nullable();
        $table->boolean('is_visible')->default(1);
        $table->boolean('home_pickup')->default(0);

        $table->softDeletes();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collectors');
    }
};
