<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CadastroUsuario;
use Illuminate\Support\Facades\Session;

class Login extends Component
{
    public $login;
    public $senha;

    public function entrar()
    {
        $this->validate([
            'login' => 'required',
            'senha' => 'required',
        ]);

        $usuario = CadastroUsuario::where('login', $this->login)->first();

        if (!$usuario || $usuario->senha !== $this->senha) {
            session()->flash('error', 'Login ou senha inválidos!');
            return;
        }

        Session::put('usuario_id', $usuario->id);
        Session::put('usuario_nome', $usuario->nome);

        return redirect('/dashboard');
    }

    public function render()
    {
        return view('livewire.login');
    }
}