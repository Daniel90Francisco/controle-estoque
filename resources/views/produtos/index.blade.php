<h1>Lista de Produtos</h1>

@auth
    <p>Bem-vindo, {{ Auth::user()->name }}!</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">Sair</button>
    </form>
@endauth

<a href="{{ route('movimentacoes.create') }}">
    Registrar Movimentação
</a>

<a href="{{ route('produtos.create') }}">
    Cadastrar Produto
</a>

<hr>
@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif
@foreach ($produtos as $produto)
    {{ $produto->id }} -
    {{ $produto->nome }} -
    {{ $produto->codigo }} -
    {{ $produto->categoria->nome }} -
    R$ {{ $produto->preco_venda }} -
    Estoque: {{ $produto->quantidade }}
    <a href="{{ route('produtos.show', $produto) }}">
    Detalhes</a>
    <a href="{{ route('produtos.edit', $produto) }}">
    Editar</a>
    Status: {{ $produto->ativo ? 'Ativo' : 'Inativo' }}

@if ($produto->ativo)
    <form method="POST" action="{{ route('produtos.destroy', $produto) }}">
        @csrf
        @method('DELETE')

        <button type="submit">Desativar</button>
    </form>
@endif

<hr>

    <br>
@endforeach
