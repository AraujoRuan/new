<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pontos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parceiro_id')->constrained()->onDelete('cascade');
            $table->integer('quantidade');
            $table->string('origem'); // 'venda', 'ajuste', 'bonus'
            $table->string('pedido_numero')->nullable();
            $table->text('observacao')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pontos');
    }
};