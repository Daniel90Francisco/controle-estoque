<h1>Detalhes da Movimentação</h1>

ID: {{ $movimentacao->id }} <br>

Produto: {{ $movimentacao->produto->nome }} <br>

Código: {{ $movimentacao->produto->codigo }} <br>

Tipo: {{ $movimentacao->tipo === 'entrada' ? 'Entrada' : 'Saída' }} <br>

Quantidade: {{ $movimentacao->quantidade }} <br>

Responsável: {{ $movimentacao->usuario->name }} <br>

Observação: {{ $movimentacao->observacao ?? '-' }} <br>

Data e hora: {{ $movimentacao->created_at->format('d/m/Y H:i:s') }} <br>

<hr>

<a href="{{ route('movimentacoes.index') }}">
    Voltar ao Histórico
</a>
