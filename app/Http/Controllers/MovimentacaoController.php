<?php

namespace App\Http\Controllers;

use App\Models\Movimentacao;
use Illuminate\Http\Request;
use App\Models\Produto;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class MovimentacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $movimentacoes = Movimentacao::with(['produto', 'usuario'])
        ->orderBy('created_at', 'desc')
        ->orderBy('id', 'desc')
        ->get();

    return view('movimentacoes.index', compact('movimentacoes'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $produtos = Produto::where('ativo', true)->get();

    return view('movimentacoes.create', compact('produtos'));
    } 

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $dados = $request->validate([
        'produto_id' => 'required|exists:produtos,id',
        'tipo' => 'required|in:entrada,saida',
        'quantidade' => 'required|integer|min:1|max:4294967295',
        'observacao' => 'nullable|string'
    ]);

    DB::transaction(function () use ($dados, $request) {

        $produto = Produto::lockForUpdate()
            ->findOrFail($dados['produto_id']);

        if (!$produto->ativo) {
            throw ValidationException::withMessages([
                'produto_id' => 'Este produto está inativo.'
            ]);
        }

        if ($dados['tipo'] === 'entrada') {
            if ($dados['quantidade'] > 4294967295 - $produto->quantidade) {
                throw ValidationException::withMessages([
                    'quantidade' => 'Limite de estoque excedido.'
                ]);
            }

            $produto->quantidade += $dados['quantidade'];
        } else {
            if ($produto->quantidade < $dados['quantidade']) {
                throw ValidationException::withMessages([
                    'quantidade' => 'Estoque insuficiente.'
                ]);
            }

            $produto->quantidade -= $dados['quantidade'];
        }

        $produto->save();

        Movimentacao::create([
            'produto_id' => $produto->id,
            'user_id' => $request->user()->id,
            'tipo' => $dados['tipo'],
            'quantidade' => $dados['quantidade'],
            'observacao' => $dados['observacao'] ?? null
        ]);
    });

    return redirect()->route('movimentacoes.create')
        ->with('sucesso', 'Movimentação registrada com sucesso!');
}

    /**
     * Display the specified resource.
     */
    public function show(Movimentacao $movimentacao)
{
    $movimentacao->load(['produto', 'usuario']);

    return view('movimentacoes.show', compact('movimentacao'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movimentacao $movimentacao)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movimentacao $movimentacao)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movimentacao $movimentacao)
    {
        //
    }
}
