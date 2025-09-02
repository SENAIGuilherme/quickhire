<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('contratantes', function (Blueprint $table) {
            $table->id(); // mesmo ID de cliente
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->string('company');
            $table->string('cnpj')->unique();
            $table->string('role')->nullable();
            $table->string('department')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('contratantes');
    }
};
