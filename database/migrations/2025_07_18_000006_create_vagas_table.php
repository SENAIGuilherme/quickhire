<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vagas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->string('empresa');
            $table->string('localizacao')->nullable();
            $table->string('nivel')->nullable();
            $table->json('skills')->nullable();
            $table->unsignedBigInteger('visualizacoes')->default(0);
            $table->unsignedBigInteger('aplicacoes')->default(0);
            $table->unsignedBigInteger('rejeicoes')->default(0);
            $table->unsignedBigInteger('qualificados')->default(0);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vagas');
    }
};
