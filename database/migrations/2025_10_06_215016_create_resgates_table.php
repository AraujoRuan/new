<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resgates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parceiro_id')->constrained()->onDelete('cascade');
            $table->foreignId('premio_id')->constrained()->onDelete('cascade');
            $table->integer('pontos_gastos');
            $table->string('status')->default('pendente'); // pendente, processando, entregue, cancelado
            $table->text('observacao')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resgates');
    }
};