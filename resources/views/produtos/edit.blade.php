<h1>Editar Produto</h1>

<form method="POST" action="{{ route('produtos.update', $produto) }}">
    @csrf
    @method('PUT')

    Nome:
    <input name="nome" value="{{ $produto->nome }}" required>
    <br>

    Categoria:
    <select name="categoria_id" required>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ $produto->categoria_id == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>
    <br>

    Código:
    <input name="codigo" value="{{ $produto->codigo }}" required>
    <br>

    Descrição:
    <input name="descricao" value="{{ $produto->descricao }}">
    <br>

    Preço de compra:
    <input type="number" name="preco_compra"
        step="0.01" min="0" value="{{ $produto->preco_compra }}" required>
    <br>

    Preço de venda:
    <input type="number" name="preco_venda"
        step="0.01" min="0" value="{{ $produto->preco_venda }}" required>
    <br>

    Estoque mínimo:
    <input type="number" name="estoque_minimo"
        min="0" value="{{ $produto->estoque_minimo }}" required>
    <br>

    <button type="submit">Salvar Alterações</button>
</form>
