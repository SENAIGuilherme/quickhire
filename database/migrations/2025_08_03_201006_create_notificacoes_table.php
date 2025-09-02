<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificacoesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notificacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário que recebe a notificação
            $table->foreignId('remetente_id')->nullable()->constrained('users')->onDelete('cascade'); // Usuário que causou a notificação
            $table->string('tipo'); // 'conexao', 'like', 'comentario', 'candidatura'
            $table->string('titulo'); // Título da notificação
            $table->text('mensagem'); // Mensagem da notificação
            $table->json('dados')->nullable(); // Dados adicionais (IDs relacionados, etc.)
            $table->boolean('lida')->default(false); // Se foi lida ou não
            $table->timestamp('lida_em')->nullable(); // Quando foi lida
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notificacoes');
    }
}
