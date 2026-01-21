<div>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    @forelse($this->produtos() as $produto)
        <div class="carrinho-cards" style="margin-bottom: 10px;">
            <div class="carrinho-card">
          <div class="img-box">
            <img src="{{ $produto->pic_name }}">
          </div>
          <div class="info">
            <h3>{{ $produto->nome }}</h3>
            <p class="categoria">{{ $produto->categoria }}</p>
            <p class="preco">{{ $produto->preco }}</p>
          </div>
          <button wire:click="addItem({{$produto->id}})" class="btn-add">
              @if(array_key_exists($produto->id, $this->carrinho))
                  Remover Item
              @else
                  Adicionar Item
              @endif
          </button>
        </div>
        </div>
    @empty
        <p>Sem produtos ainda</p>
    @endforelse
    
    <div wire:click="comprar()" class="fab" id="fab">🛒<span id="contador">{{ count($this->carrinho) }}</span></div>
</div>


