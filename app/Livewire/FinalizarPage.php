<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Route;
use App\Models\Produto;
use App\Models\Likes;
use App\Models\Venda;
use App\Models\ItemVenda;
use App\Models\Encomenda;

class FinalizarPage extends Component
{
    public $itens;
    public $venda;

    public function mount($id)
    {
        $this->venda = Venda::findOrFail($id);
        $this->itens = ItemVenda::where('venda_id', $this->venda->id)->get();
    }

    public function remover(ItemVenda $item)
    {
        $this->venda->total -= $item->subtotal;
        $this->venda->save();

        $item->delete();

        $this->itens = ItemVenda::where('venda_id', $this->venda->id)->get();

        if ($this->itens->count() === 0) {
            $this->venda->delete();
            return redirect()->route('home');
        }
    }

    public function encomendar()
    {
        Encomenda::create([
            'user_id' => auth()->id(),
            'venda_id' => $this->venda->id,
            'latitude' => 10.5,
            'longitude' => 12.5,
            'detalhes_local' => '',
            'estado' => 'Pendente'
        ]);

        return redirect('/encomendas');
    }

    public function alterarQuantidade(ItemVenda $itemVenda, $quantidade)
{
    $itemVenda->quantidade = $quantidade;
    $itemVenda->subtotal = $quantidade * $itemVenda->produto->preco;
    $itemVenda->save();

    $this->venda->total = ItemVenda::where('venda_id', $this->venda->id)->sum('subtotal');
    $this->venda->save();

    $this->itens = ItemVenda::where('venda_id', $this->venda->id)->get();
}

    public function render()
    {
        return view('livewire.finalizar-page');
    }
}