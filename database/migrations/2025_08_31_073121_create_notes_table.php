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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            
        $table->unsignedBigInteger('eleve_id');
        $table->unsignedBigInteger('cours_id');
        $table->decimal('note', 4, 2); // Ex: 15.50
        

        $table->foreign('eleve_id')->references('id')->on('eleves')->onDelete('cascade');
        $table->foreign('cours_id')->references('id')->on('cours')->onDelete('cascade');
    
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
