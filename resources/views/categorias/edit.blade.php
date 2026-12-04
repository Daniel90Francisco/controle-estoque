<h1>Editar Categoria</h1>

<form method="POST" action="{{ route('categorias.update', $categoria) }}">
    @csrf
    @method('PUT')

    Nome:
    <input name="nome" value="{{ $categoria->nome }}">
    <br>

    Descrição:
    <input name="descricao" value="{{ $categoria->descricao }}">
    <br>

    <button type="submit">Salvar Alterações</button>
</form>
