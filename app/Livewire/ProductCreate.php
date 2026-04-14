<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CadastroRoupa;


class ProductCreate extends Component
{
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade_estoque;
    public $estoque_minimo;

    public function store()
    {
        $this->validate([
            'nome' => 'required|string',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric',
            'quantidade_estoque' => 'required|integer',
            'estoque_minimo' => 'required|integer',
        ]);

        CadastroRoupa::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade_estoque' => $this->quantidade_estoque,
            'estoque_minimo' => $this->estoque_minimo,
        ]);

        session()->flash('success', 'Produto cadastrado com sucesso!');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.product-create');
    }
}