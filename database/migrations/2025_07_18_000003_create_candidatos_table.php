<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('candidatos', function (Blueprint $table) {
            $table->id(); // mesmo ID de cliente
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            // Campos específicos de candidato (nenhum ainda, mas pronto para expandir)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('candidatos');
    }
};
