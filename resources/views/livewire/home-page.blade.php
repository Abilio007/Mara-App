<div>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <div class="produtos">
    @forelse($this->produtos() as $produto)
        <div class="card">
            <div class="img-box">
                <img src="{{ $produto->pic_name }}" alt="{{ $produto->detalhes }}">
            </div>
            <h3>{{ $produto->nome }}</h3>
            <p class="categoria">Categoria: {{ $produto->Categoria }}</p>
            <p class="preco">{{ $produto->preco }} Kz</p>
            <div class="acoes">
                <button wire:click="like({{ $produto->id }})" class="icon-btn like">
                    ❤️ <span>{{ $produto->like_count }}</span>
                </button>
                <button class="icon-btn comment">💬</button>
                <button wire:click="comprar({{ $produto->id }})" class="icon-btn buy">
                    🛒 Comprar
                </button>
            </div>
        </div>
    @empty
        <p>Nenhum produto encontrado 😔</p>
    @endforelse
    
    <div class="mt-4">
        {{ $this->produtos()->links() }}
    </div>
</div>
</div>
