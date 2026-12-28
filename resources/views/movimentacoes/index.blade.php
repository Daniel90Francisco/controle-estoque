<h1>Histórico de Movimentações</h1>

<a href="{{ route('movimentacoes.create') }}">
    Registrar Movimentação
</a>

<br>

<a href="{{ route('produtos.index') }}">
    Voltar para Produtos
</a>

<br>

<a href="{{ route('dashboard') }}">
    Voltar ao Dashboard
</a>

<h2>Filtros de movimentações</h2>

@foreach ($errors->all() as $erro)
    <p>{{ $erro }}</p>
@endforeach

<form method="GET" action="{{ route('movimentacoes.index') }}">

    <label for="produto_id">Produto:</label>

    <select name="produto_id" id="produto_id">
        <option value="">Todos os produtos</option>

        @foreach ($produtos as $produto)
            <option value="{{ $produto->id }}"
                @selected(request('produto_id') == $produto->id)>
                {{ $produto->nome }}
            </option>
        @endforeach
    </select>

    <label for="tipo">Tipo:</label>

    <select name="tipo" id="tipo">
        <option value="">Todos os tipos</option>

        <option value="entrada"
            @selected(request('tipo') === 'entrada')>
            Entrada
        </option>

        <option value="saida"
            @selected(request('tipo') === 'saida')>
            Saída
        </option>
    </select>

    <label for="user_id">Responsável:</label>

    <select name="user_id" id="user_id">
    <option value="">Todos os usuários</option>

    @foreach ($usuarios as $usuario)
        <option value="{{ $usuario->id }}"
            @selected(request('user_id') == $usuario->id)>
            {{ $usuario->name }}
        </option>
    @endforeach
    </select>

    <label for="data_inicio">Data inicial:</label>

    <input type="date" name="data_inicio" id="data_inicio" value="{{ request('data_inicio') }}">

    <label for="data_fim">Data final:</label>

    <input type="date" name="data_fim" id="data_fim" value="{{ request('data_fim') }}">

    <button type="submit">Filtrar</button>

    <a href="{{ route('movimentacoes.index') }}">
        Limpar filtros
    </a>

</form>

<hr>

<hr>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Responsável</th>
            <th>Observação</th>
            <th>Data e Hora</th>
            <th>Ações</th>
        </tr>
    </thead>


    <tbody>
        @forelse ($movimentacoes as $movimentacao)
            <tr>
                <td>{{ $movimentacao->id }}</td>
                <td>{{ $movimentacao->produto->nome }}</td>
                <td>
                    {{ $movimentacao->tipo === 'entrada' ? 'Entrada' : 'Saída' }}
                </td>
                <td>{{ $movimentacao->quantidade }}</td>
                <td>{{ $movimentacao->usuario->name }}</td>
                <td>{{ $movimentacao->observacao ?? '-' }}</td>
                <td>
                    {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                </td>
                <td> 
                    <a href="{{ route('movimentacoes.show', $movimentacao) }}"> Detalhes </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">
                    Nenhuma movimentação registrada.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
