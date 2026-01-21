<div>
    <link rel="stylesheet" href="{{ asset('css/finalizar.css') }}">

    <div class="total" id="valorTotal">
        Total: {{ $this->venda->total }} Kz
    </div>

    <div class="acoes" style="margin-bottom:10px;">
        <button wire:click="encomendar" class="btn encomendar">
            Encomendar
        </button>

        <button class="btn reservar" onclick="finalizar('reserva')">
            Reservar
        </button>

        <button class="btn limpar" onclick="limparCarrinho()">
            Limpar Carrinho
        </button>
    </div>

    <table id="tabelaCarrinho">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Preço Unit.</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @foreach($this->itens as $item)
                <tr>
                    <td>
                        <img 
                            src="{{ $item->produto->pic_name }}" 
                            alt="{{ $item->produto->nome }}"
                        >
                        {{ $item->produto->nome }}
                    </td>

                    <td>{{ $item->produto->preco }} Kz</td>

                    <td>
                        <input
                            type="number"
                            min="1"
                            max="20"
                            value="{{ $item->quantidade }}"
                            wire:change="alterarQuantidade({{ $item->id }}, $event.target.value)"
                        >
                    </td>

                    <td>{{ $item->subtotal }} Kz</td>

                    <td>
                        <button
                            class="btn remover"
                            onclick="if(!confirm('Tem certeza que quer remover este item?')) event.stopImmediatePropagation();"
                            wire:click="remover({{ $item->id }})"
                        >
                            Remover
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
