<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CadastroRoupa;

class ProductIndex extends Component
{
    public $search = '';

    public function delete($id)
    {
        CadastroRoupa::findOrFail($id)->delete();

        session()->flash('success', 'Produto excluído com sucesso!');
    }

    public function render()
    {
        $produtos = CadastroRoupa::where('nome', 'like', '%' . $this->search . '%')
            ->orWhere('descricao', 'like', '%' . $this->search . '%')
            ->orderBy('nome', 'asc')
            ->get();

        return view('livewire.product-index', [
            'produtos' => $produtos
        ]);
    }
}