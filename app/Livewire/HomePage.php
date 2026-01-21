<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Route;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Livewire\Computed;
use App\Models\Produto;
use App\Models\Likes;
use App\Models\Venda;
use App\Models\ItemVenda;

class HomePage extends Component
{
    
    use WithPagination;

    public $filter = ""; //Filter by categories
    protected $paginationTheme = 'tailwind';
   
   public function mount(){
       auth()->attempt([
       'email'=>'test@example.com',
       'password'=>'test pass'
        ]);
   }
    #[Computed()]
    public function produtos(){
        return Produto::where('categoria', 'like', '%' . $this->filter . '%')
        ->paginate(10);
    }

    public function comprar(Produto $produto)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
    
        DB::transaction(function () use ($produto, &$venda) {
            $venda = Venda::create([
                'user_id' => auth()->id(),
                'total' => $produto->preco,
                'estado' => 'EM ESPERA'
            ]);
    
            ItemVenda::create([
                'produto_id' => $produto->id,
                'venda_id' => $venda->id,
                'quantidade' => 1,
                'subtotal' => $produto->preco
            ]);
        });
    
        return redirect()->route('finalizar', ['id' => $venda->id]);
    }

    
    // Add like function
    public function like(Produto $produto){
        $user = auth()->user();
        $like = Likes::where('produto_id', $produto->id)
            ->where('user_id', $user->id)
            ->first();
    
        if($like){
            $like->delete(); // Unlike if exists
            $produto->like_count -= 1;
        } else {
            Likes::create([
                'user_id' => $user->id,
                'produto_id' => $produto->id
            ]);
            $produto->like_count += 1;
        }
         $produto->update();
    }

    
    public function render()
    {
        return view('livewire.home-page');
    }
}