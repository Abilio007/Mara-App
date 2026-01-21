<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\Produto;
use App\Models\Venda;
use App\Models\ItemVenda;

use Livewire\Computed;

class ShopPage extends Component
{
    
    public $filter = ""; //Filter by categories
    
    public $carrinho = [];
   
    #[Computed()]
    public function produtos(){
        return Produto::where('categoria', 'like', '%' . $this->filter . '%')
        ->paginate(20);
    }
    
    public function addItem(Produto $produto){
        if(array_key_exists($produto->id, $this->carrinho))
            unset($this->carrinho[$produto->id]);
        else
            $this->carrinho[$produto->id] = $produto;
    }
    
    public function comprar(){
        if (!auth()->check()) {
            return redirect()->route('login');
        }
    
        
        $venda = Venda::create([
            'user_id' => auth()->id(),
            'total' => 0.0,
            'estado' => 'EM ESPERA'
        ]);
            
        foreach ($this->carrinho as $produto){
            ItemVenda::create([
                'produto_id' => $produto->id,
                'venda_id' => $venda->id,
                'quantidade' => 1,
                'subtotal' => $produto->preco
            ]); 
            $venda->total += $produto->preco;
        }
        
        $venda->update();
    
        return redirect()->route('finalizar', ['id' => $venda->id]);
    }
    
    public function render()
    {
        return view('livewire.shop-page');
    }
}
