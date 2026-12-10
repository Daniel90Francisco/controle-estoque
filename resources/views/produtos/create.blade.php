<h1>Cadastrar Produto</h1>

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

@if ($errors->any())
    @foreach ($errors->all() as $erro)
        <p>{{ $erro }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('produtos.store') }}">
    @csrf

    Nome:
    <input name="nome" required>
    <br>

    Categoria:
    <select name="categoria_id" required>
        <option value="">Selecione uma categoria</option>

        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}">
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>
    <br>

    Código:
    <input name="codigo" required>
    <br>

    Descrição:
    <input name="descricao">
    <br>

    Preço de compra:
    <input type="number" name="preco_compra" step="0.01" min="0" required>
    <br>

    Preço de venda:
    <input type="number" name="preco_venda" step="0.01" min="0" required>
    <br>

    Estoque mínimo:
    <input type="number" name="estoque_minimo" min="0" value="0" required>
    <br>

    <button type="submit">Cadastrar Produto</button>
</form>