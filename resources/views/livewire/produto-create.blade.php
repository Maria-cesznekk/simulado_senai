<div class="container mt-4">

    <div class="card p-4">

        <h3 class="mb-3">Cadastrar Produto</h3>

        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="store">

            <div class="mb-3">
                <label>Nome</label>
                <input type="text" class="form-control" wire:model="nome">
                @error('nome') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Descrição</label>
                <textarea class="form-control" wire:model="descricao"></textarea>
            </div>

            <div class="mb-3">
                <label>Preço</label>
                <input type="text" class="form-control" wire:model="preco">
                @error('preco') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Quantidade em Estoque</label>
                <input type="number" class="form-control" wire:model="quantidade_estoque">
                @error('quantidade_estoque') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Estoque Mínimo</label>
                <input type="number" class="form-control" wire:model="estoque_minimo">
                @error('estoque_minimo') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button class="btn btn-primary w-100">Salvar Produto</button>

        </form>

    </div>

</div>