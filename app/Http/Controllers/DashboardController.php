<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use App\Models\Movimentacao;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProdutos = Produto::where('ativo', true)->count();

        $totalCategorias = Categoria::count();

        $totalUnidades = Produto::sum('quantidade');

        $produtosEstoqueBaixo = Produto::where('ativo', true)
        ->whereColumn('quantidade', '<=', 'estoque_minimo')
        ->orderBy('quantidade', 'asc')
        ->get();

        $estoqueBaixo = $produtosEstoqueBaixo->count();

        $valorCusto = Produto::selectRaw(
            'SUM(quantidade * preco_compra) as total'
        )->value('total') ?? 0;

        $valorVenda = Produto::selectRaw(
            'SUM(quantidade * preco_venda) as total'
        )->value('total') ?? 0;

        $lucroPotencial = $valorVenda - $valorCusto;

        $movimentacoesRecentes = Movimentacao::with(['produto', 'usuario'])
        ->orderBy('created_at', 'desc')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();

        return view('dashboard', compact(
            'totalProdutos',
            'totalCategorias',
            'totalUnidades',
            'estoqueBaixo',
            'valorCusto',
            'valorVenda',
            'lucroPotencial',
            'produtosEstoqueBaixo',
            'movimentacoesRecentes'
        ));
    }
}
