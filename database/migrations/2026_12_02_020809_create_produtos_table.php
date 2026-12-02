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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            // Relacionamento com categorias
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();
            // Informaoees do produto
            $table->string('nome');
            $table->string('codigo')->unique();
            $table->text('descricao')->nullable();
            // Valores financeiros
            $table->decimal('preco_compra', 10, 2);
            $table->decimal('preco_venda', 10, 2);
            // Controle de estoque
            $table->unsignedInteger('quantidade')->default(0);
            $table->unsignedInteger('estoque_minimo')->default(0);
            // Situacao do produto
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
