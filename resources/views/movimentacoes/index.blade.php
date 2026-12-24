<h1>Histórico de Movimentações</h1>

<a href="{{ route('movimentacoes.create') }}">
    Registrar Movimentação
</a>

<br>

<a href="{{ route('produtos.index') }}">
    Voltar para Produtos
</a>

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
