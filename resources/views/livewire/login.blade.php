<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card p-4" style="width: 350px;">

        <h3 class="text-center mb-3">Login</h3>

        @if(session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="entrar">

            <div class="mb-3">
                <label>Login</label>
                <input type="text" class="form-control" wire:model="login">
                @error('login') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Senha</label>
                <input type="password" class="form-control" wire:model="senha">
                @error('senha') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button class="btn btn-primary w-100">Entrar</button>

        </form>

    </div>

</div>