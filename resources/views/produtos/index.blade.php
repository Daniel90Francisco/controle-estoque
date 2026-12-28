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

<br>

<a href="{{ route('produtos.create') }}">
    Cadastrar Produto
</a>

<br>

<a href="{{ route('dashboard') }}">
    Voltar ao Dashboard
</a>

<h2>Filtros de produtos</h2>

@foreach ($errors->all() as $erro)
    <p>{{ $erro }}</p>
@endforeach

<form method="GET" action="{{ route('produtos.index') }}">

    <label for="busca">Buscar:</label>

    <input type="text"
        name="busca"
        id="busca"
        placeholder="Nome ou código"
        value="{{ request('busca') }}">

    <label for="categoria_id">Categoria:</label>

    <select name="categoria_id" id="categoria_id">
        <option value="">Todas as categorias</option>

        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                @selected(request('categoria_id') == $categoria->id)>
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>

    <label for="ativo">Situação:</label>

    <select name="ativo" id="ativo">
        <option value="">Todas</option>

        <option value="1"
            @selected(request('ativo') === '1')>
            Ativos
        </option>

        <option value="0"
            @selected(request('ativo') === '0')>
            Inativos
        </option>
    </select>

    <label for="estoque">Estoque:</label>

    <select name="estoque" id="estoque">
        <option value="">Todas as condições</option>

        <option value="normal"
            @selected(request('estoque') === 'normal')>
            Estoque normal
        </option>

        <option value="baixo"
            @selected(request('estoque') === 'baixo')>
            Estoque baixo
        </option>

        <option value="zerado"
            @selected(request('estoque') === 'zerado')>
            Sem estoque
        </option>
    </select>

    <button type="submit">Filtrar</button>

    <a href="{{ route('produtos.index') }}">
        Limpar filtros
    </a>

</form>

<p>Produtos encontrados: {{ $produtos->count() }}</p>

<hr>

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
