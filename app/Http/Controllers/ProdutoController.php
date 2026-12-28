<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $filtros = $request->validate([
        'busca' => 'nullable|string|max:255',
        'categoria_id' => 'nullable|exists:categorias,id',
        'ativo' => 'nullable|in:0,1',
        'estoque' => 'nullable|in:normal,baixo,zerado'
    ]);

    $consulta = Produto::with('categoria');

    if (!empty($filtros['busca'])) {
        $busca = $filtros['busca'];

        $consulta->where(function ($query) use ($busca) {
            $query->where('nome', 'like', '%' . $busca . '%')
                ->orWhere('codigo', 'like', '%' . $busca . '%');
        });
    }

    if (!empty($filtros['categoria_id'])) {
        $consulta->where('categoria_id', $filtros['categoria_id']);
    }

    if (isset($filtros['ativo'])) {
        $consulta->where('ativo', $filtros['ativo']);
    }

    if (!empty($filtros['estoque'])) {
        switch ($filtros['estoque']) {
            case 'normal':
                $consulta->whereColumn(
                    'quantidade', '>', 'estoque_minimo'
                );
                break;

            case 'baixo':
                $consulta->where('quantidade', '>', 0)
                    ->whereColumn(
                        'quantidade', '<=', 'estoque_minimo'
                    );
                break;

            case 'zerado':
                $consulta->where('quantidade', 0);
                break;
        }
    }

    $produtos = $consulta->orderBy('nome')->get();

    $categorias = Categoria::orderBy('nome')->get();

    return view('produtos.index', compact(
        'produtos',
        'categorias'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $categorias = Categoria::all();

    return view('produtos.create', compact('categorias'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $dados = $request->validate([
        'nome' => 'required|string|max:255',
        'categoria_id' => 'required|exists:categorias,id',
        'codigo' => 'required|string|max:255|unique:produtos,codigo',
        'descricao' => 'nullable|string',
        'preco_compra' => 'required|numeric|min:0',
        'preco_venda' => 'required|numeric|min:0',
        'estoque_minimo' => 'required|integer|min:0'
    ]);

    Produto::create($dados);

    return redirect()->route('produtos.index')
        ->with('sucesso', 'Produto cadastrado com sucesso!');
}

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto)
{
    return view('produtos.show', compact('produto'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produto $produto)
{
    $categorias = Categoria::all();

    return view('produtos.edit', compact('produto', 'categorias'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produto $produto)
{
    $dados = $request->validate([
        'nome' => 'required|string|max:255',
        'categoria_id' => 'required|exists:categorias,id',
        'codigo' => 'required|string|max:255|unique:produtos,codigo,' . $produto->id,
        'descricao' => 'nullable|string',
        'preco_compra' => 'required|numeric|min:0',
        'preco_venda' => 'required|numeric|min:0',
        'estoque_minimo' => 'required|integer|min:0'
    ]);

    $produto->update($dados);

    return redirect()->route('produtos.show', $produto)
        ->with('sucesso', 'Produto atualizado com sucesso!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto)
{
    $produto->ativo = false;
    $produto->save();

    return redirect()->route('produtos.index')
        ->with('sucesso', 'Produto desativado com sucesso!');
}
}
