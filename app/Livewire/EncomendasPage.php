<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Computed;
use App\Models\Produto;
use App\Models\Likes;
use App\Models\Venda;
use App\Models\ItemVenda;
use App\Models\Encomenda;

class EncomendasPage extends Component
{
    
    #[Computed()]
    public function encomendas(){
       return Encomenda::where('user_id', '=', auth()->user()->id)->get();
    }
    
    public function itens(Venda $venda){
        $itens = ItemVenda::where('venda_id', '=', $venda->id)->get();
        if(count($itens) == 1)
            return $itens[0]->produto->nome;
        return count($itens);
    }
    
    public function confirmar(Encomenda $encomenda){
        $encomenda->estado = "Recebido";
        $encomenda->update();
    }
    
    public function cancelar(Encomenda $encomenda){
        $encomenda->estado = "Cancelado";
        $encomenda->update();
    }
    
    public function pedir(Encomenda $encomenda){
        $encomenda->estado = "Pendente";
        $encomenda->update();
    }
    
    public function ver(Encomenda $encomenda){
        return redirect()->route('finalizar', ['id' => $encomenda->venda->id]);
    }
    
    public function apagar(Encomenda $encomenda){
        $encomenda->delete();
    }
    
    
    public function render()
    {
        return view('livewire.encomendas-page');
    }
}
