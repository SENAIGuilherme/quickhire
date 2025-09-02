<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('amizades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('amigo_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['pendente', 'aceito'])->default('pendente');
            $table->timestamps();
            $table->unique(['user_id', 'amigo_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('amizades');
    }
};
