<div>
    <link rel="stylesheet" href="{{ asset('css/encomendas.css') }}">
            
<button class="new-order">➕ Nova Encomenda</button>

<div class="filters">
  <button class="active" onclick="filterStatus('all',this)">Todas</button>
  <button onclick="filterStatus('Pendente',this)">Pendentes</button>
  <button onclick="filterStatus('Recebido',this)">Recebidas</button>
  <button onclick="filterStatus('Cancelado',this)">Canceladas</button>
</div>

<div class="table-box">
  <table>
    <thead>
      <tr>
        <th>#</th><th>Itens</th><th>Total</th><th>Data</th><th>Estado</th><th>Ações</th>
      </tr>
    </thead>
    <tbody id="orders">
        @forelse($this->encomendas() as $encomenda)
            <tr data-status='{{ $encomenda->estado }}'>
                <td>{{ $encomenda->id }}</td>
                <td>{{ $this->itens($encomenda->venda) }}</td>
                <td>{{ $encomenda->venda->total }}</td>
                <td>{{ $encomenda->created_at }}</td>
                        <td><span class="status pendente">{{ $encomenda->estado }}</span></td>
            <td class="actions">
                <button wire:click="ver({{ $encomenda->id }})"  class="btn ver">Ver</button>
                @if($encomenda->estado == "Pendente")
                    <button wire:click="confirmar({{ $encomenda->id }})" class="btn confirmar">Confirmar</button>
                  <button wire:click="cancelar({{ $encomenda->id }})"  class="btn cancelar">Cancelar</button>
                @else
                    <button wire:click="pedir({{ $encomenda->id }})"  class="btn confirmar">Pedir novamente</button>
                    <button wire:click="apagar({{ $encomenda->id }})"  class="btn cancelar">Apagar</button>
                @endif
             </td>
            </tr>
        @empty
        
        @endforelse
    </tbody>
  </table>
</div>


<script>
function filterStatus(status,btn){
  document.querySelectorAll('.filters button').forEach(b=>b.classList.remove('active'))
  btn.classList.add('active')
  document.querySelectorAll('#orders tr').forEach(r=>{
    r.style.display = (status==='all'||r.dataset.status===status)?'':'none'
  })
}
</script>
</div>