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
        Schema::create('movimentacoes', function (Blueprint $table) {
            $table->id();
            // Produto movimentado
            $table->foreignId('produto_id')
                ->constrained('produtos')
                ->restrictOnDelete();
            // Usuario responsavel
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            // Dados da movimentacao
            $table->enum('tipo', ['entrada', 'saida']);
            $table->unsignedInteger('quantidade');
            $table->text('observacao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacoes');
    }
};
