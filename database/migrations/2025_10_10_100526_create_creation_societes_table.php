<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creation_societes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade'); 
            $table->string('activite_principale')->nullable();
            $table->text('activites')->nullable();
            $table->string('societe1')->nullable();
            $table->string('societe2')->nullable();
            $table->string('societe3')->nullable();
            $table->integer('total_parents')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creation_societes');
    }
};
