<h1>Registrar Movimentação</h1>

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('movimentacoes.store') }}">
    @csrf

    Produto:
    <select name="produto_id" required>
        <option value="">Selecione um produto</option>

        @foreach ($produtos as $produto)
            <option value="{{ $produto->id }}">
                {{ $produto->nome }}
                - Estoque: {{ $produto->quantidade }}
            </option>
        @endforeach
    </select>
    <br>

    Tipo de movimentação:
    <select name="tipo" required>
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select>
    <br>

    Quantidade:
    <input type="number" name="quantidade" min="1" required>
    <br>

    Observação:
    <textarea name="observacao"></textarea>
    <br>

    <button type="submit">Registrar Movimentação</button>
</form>

<a href="{{ route('produtos.index') }}">Voltar</a> <br>
<a href="{{ route('movimentacoes.index') }}"> Histórico de Movimentações </a>
