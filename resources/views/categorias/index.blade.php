<h1>Lista de Categorias</h1>

<a href="{{ route('categorias.create') }}">
    Cadastrar Categoria
</a>

<br>

<a href="{{ route('dashboard') }}">
    Voltar ao Dashboard
</a>

<hr>

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

@if (session('erro'))
    <p>{{ session('erro') }}</p>
@endif

@foreach ($categorias as $categoria)
    {{ $categoria->id }} -
    {{ $categoria->nome }} -
    {{ $categoria->descricao }}
    <br>
    <a href="{{ route('categorias.edit', $categoria) }}">Editar</a>
    <form method="POST" action="{{ route('categorias.destroy', $categoria) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Excluir</button>
</form>
@endforeach