<h1>Cadastrar Categoria</h1>

<form method="POST" action="{{ route('categorias.store') }}">
    @csrf

    Nome:
    <input name="nome"> <br>
    Descrição:
    <input name="descricao"><br>

    <button type="submit">Cadastrar Categoria</button>
</form>