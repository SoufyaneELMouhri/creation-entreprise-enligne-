<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('associes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creation_societe_id')->constrained('creation_societes')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->enum('type_piece', ['CIN', 'Passport', 'Permis'])->nullable(); 
            $table->string('numero_piece')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('associes');
    }
};
