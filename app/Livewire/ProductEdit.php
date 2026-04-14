<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CadastroRoupa;

class ProductEdit extends Component
{
    public $produto_id;
    public $nome;
    public $descricao;
    public $preco;
    public $quantidade_estoque;
    public $estoque_minimo;

    public function mount($id)
    {
        $produto = CadastroRoupa::findOrFail($id);

        $this->produto_id = $produto->id;
        $this->nome = $produto->nome;
        $this->descricao = $produto->descricao;
        $this->preco = $produto->preco;
        $this->quantidade_estoque = $produto->quantidade_estoque;
        $this->estoque_minimo = $produto->estoque_minimo;
    }

    public function update()
    {
        $this->validate([
            'nome' => 'required|string',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric',
            'quantidade_estoque' => 'required|integer',
            'estoque_minimo' => 'required|integer',
        ]);

        $produto = CadastroRoupa::findOrFail($this->produto_id);

        $produto->update([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'preco' => $this->preco,
            'quantidade_estoque' => $this->quantidade_estoque,
            'estoque_minimo' => $this->estoque_minimo,
        ]);

        session()->flash('success', 'Produto atualizado com sucesso!');
    }

    public function render()
    {
        return view('livewire.product-edit');
    }
}