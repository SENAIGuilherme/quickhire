<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToVagasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vagas', function (Blueprint $table) {
            $table->enum('tipo_contrato', ['CLT', 'PJ', 'Estágio', 'Freelancer', 'Temporário'])->default('CLT')->after('nivel');
            $table->decimal('salario_min', 10, 2)->nullable()->after('tipo_contrato');
            $table->decimal('salario_max', 10, 2)->nullable()->after('salario_min');
            $table->enum('regime_trabalho', ['Presencial', 'Remoto', 'Híbrido'])->default('Presencial')->after('salario_max');
            $table->text('beneficios')->nullable()->after('regime_trabalho');
            $table->text('requisitos')->nullable()->after('beneficios');
            $table->date('data_limite')->nullable()->after('requisitos');
            $table->enum('status', ['ativa', 'pausada', 'encerrada'])->default('ativa')->after('data_limite');
            $table->foreignId('contratante_id')->nullable()->constrained('contratantes')->onDelete('cascade')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vagas', function (Blueprint $table) {
            $table->dropForeign(['contratante_id']);
            $table->dropColumn([
                'tipo_contrato',
                'salario_min',
                'salario_max',
                'regime_trabalho',
                'beneficios',
                'requisitos',
                'data_limite',
                'status',
                'contratante_id'
            ]);
        });
    }
}
