<h1>Dashboard - Controle de Estoque</h1>

<p>Bem-vindo, {{ Auth::user()->name }}!</p>

<hr>

<a href="{{ route('categorias.index') }}">Categorias</a>

<a href="{{ route('produtos.index') }}">Produtos</a>

<a href="{{ route('movimentacoes.index') }}">Movimentações</a>

<hr>

<h2>Resumo do Estoque</h2>

<p>Produtos ativos: {{ $totalProdutos }}</p>

<p>Categorias cadastradas: {{ $totalCategorias }}</p>

<p>Unidades em estoque: {{ $totalUnidades }}</p>

<p>Produtos com estoque baixo: {{ $estoqueBaixo }}</p>

<hr>

<h2>Resumo Financeiro</h2>

<p>Valor de custo: R$ {{ number_format($valorCusto, 2, ',', '.') }}</p>

<p>Valor potencial de venda: R$ {{ number_format($valorVenda, 2, ',', '.') }}</p>

<p>Lucro bruto potencial: R$ {{ number_format($lucroPotencial, 2, ',', '.') }}</p>

<hr>

<h2>Produtos que precisam de reposição</h2>

<table border="1">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Código</th>
            <th>Estoque atual</th>
            <th>Estoque mínimo</th>
            <th>Situação</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($produtosEstoqueBaixo as $produto)
            <tr>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->codigo }}</td>
                <td>{{ $produto->quantidade }}</td>
                <td>{{ $produto->estoque_minimo }}</td>

                <td>
                    @if ($produto->quantidade == 0)
                        Sem estoque
                    @else
                        Estoque baixo
                    @endif
                </td>

                <td>
                    <a href="{{ route('produtos.show', $produto) }}">
                        Detalhes
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    Nenhum produto precisa de reposição.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<hr>

<h2>Movimentações Recentes</h2>

<table border="1">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Responsável</th>
            <th>Data e hora</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($movimentacoesRecentes as $movimentacao)
            <tr>
                <td>{{ $movimentacao->produto->nome }}</td>

                <td>{{ ucfirst($movimentacao->tipo) }}</td>

                <td>
                    @if ($movimentacao->tipo === 'entrada')
                        +{{ $movimentacao->quantidade }}
                    @else
                        -{{ $movimentacao->quantidade }}
                    @endif
                </td>

                <td>{{ $movimentacao->usuario->name }}</td>

                <td>
                    {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                </td>

                <td>
                    <a href="{{ route('movimentacoes.show', $movimentacao) }}">
                        Detalhes
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    Nenhuma movimentação registrada.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<p>
    <a href="{{ route('movimentacoes.index') }}">
        Ver histórico completo
    </a>
</p>

<hr>

<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">Sair</button>
</form>