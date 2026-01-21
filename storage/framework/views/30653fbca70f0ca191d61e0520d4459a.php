<div>
    <link rel="stylesheet" href="<?php echo e(asset('css/encomendas.css')); ?>">
            
<button class="new-order" onclick="openModal()">➕ Nova Encomenda</button>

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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->encomendas(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $encomenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr data-status='<?php echo e($encomenda->estado); ?>'>
                <td><?php echo e($encomenda->id); ?></td>
                <td><?php echo e($this->itens($encomenda->venda)); ?></td>
                <td><?php echo e($encomenda->venda->total); ?></td>
                <td><?php echo e($encomenda->created_at); ?></td>
                        <td><span class="status pendente"><?php echo e($encomenda->estado); ?></span></td>
            <td class="actions">
                <button wire:click="ver(<?php echo e($encomenda->id); ?>)"  class="btn ver">Ver</button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($encomenda->estado == "Pendente"): ?>
                    <button wire:click="confirmar(<?php echo e($encomenda->id); ?>)" class="btn confirmar">Confirmar</button>
                  <button wire:click="cancelar(<?php echo e($encomenda->id); ?>)"  class="btn cancelar">Cancelar</button>
                <?php else: ?>
                    <button wire:click="pedir(<?php echo e($encomenda->id); ?>)"  class="btn confirmar">Pedir novamente</button>
                    <button wire:click="apagar(<?php echo e($encomenda->id); ?>)"  class="btn cancelar">Apagar</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
             </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
</div><?php /**PATH /storage/emulated/0/Download/App-Mara/app/resources/views/livewire/encomendas-page.blade.php ENDPATH**/ ?>