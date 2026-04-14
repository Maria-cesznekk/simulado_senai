<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Lista de Produtos</h3>
        <a href="/produtos/create" class="btn btn-primary">Novo Produto</a>
    </div>

    @if(session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- BUSCA -->
    <div class="mb-3">
        <input type="text"
               class="form-control"
               placeholder="Buscar produto..."
               wire:model.live="search">
    </div>

    <!-- TABELA -->
    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produtos as $produto)
                <tr>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->descricao }}</td>
                    <td>R$ {{ $produto->preco }}</td>
                    <td>{{ $produto->quantidade_estoque }}</td>

                    <td>
                        <a href="/produtos/edit/{{ $produto->id }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <button class="btn btn-danger btn-sm"
                                wire:click="delete({{ $produto->id }})">
                            Excluir
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Nenhum produto encontrado
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>