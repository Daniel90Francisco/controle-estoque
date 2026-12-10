<h1>Detalhes do Produto</h1>

ID: {{ $produto->id }} <br>
Nome: {{ $produto->nome }} <br>
Código: {{ $produto->codigo }} <br>
Categoria: {{ $produto->categoria->nome }} <br>
Descrição: {{ $produto->descricao }} <br>
Preço de compra: {{ $produto->preco_compra }} <br>
Preço de venda: {{ $produto->preco_venda }} <br>
Quantidade: {{ $produto->quantidade }} <br>
Estoque mínimo: {{ $produto->estoque_minimo }} <br>
Ativo: {{ $produto->ativo ? 'Sim' : 'Não' }} <br>

<a href="{{ route('produtos.index') }}">Voltar</a>
