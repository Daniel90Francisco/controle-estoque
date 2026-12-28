<?php

namespace App\Http\Controllers;

use App\Models\Movimentacao;
use Illuminate\Http\Request;
use App\Models\Produto;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class MovimentacaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $filtros = $request->validate([
        'produto_id' => 'nullable|exists:produtos,id',
        'tipo' => 'nullable|in:entrada,saida',
        'user_id' => 'nullable|exists:users,id',
        'data_inicio' => 'nullable|date_format:Y-m-d',
        'data_fim' => 'nullable|date_format:Y-m-d|after_or_equal:data_inicio'
    ]);

    $consulta = Movimentacao::with(['produto', 'usuario']);

    if (!empty($filtros['produto_id'])) {
        $consulta->where('produto_id', $filtros['produto_id']);
    }

    if (!empty($filtros['tipo'])) {
        $consulta->where('tipo', $filtros['tipo']);
    }

    if (!empty($filtros['user_id'])) {
        $consulta->where('user_id', $filtros['user_id']);
    }

    if (!empty($filtros['data_inicio'])) {
        $consulta->whereDate(
            'created_at', '>=', $filtros['data_inicio']
        );
    }

    if (!empty($filtros['data_fim'])) {
        $consulta->whereDate(
            'created_at', '<=', $filtros['data_fim']
        );
    }

    $movimentacoes = $consulta
        ->orderBy('created_at', 'desc')
        ->orderBy('id', 'desc')
        ->get();

    $produtos = Produto::orderBy('nome')->get();

    $usuarios = User::orderBy('name')->get();

    return view('movimentacoes.index', compact(
        'movimentacoes',
        'produtos',
        'usuarios'
    ));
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
