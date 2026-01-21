<div>
    <link rel="stylesheet" href="<?php echo e(asset('css/finalizar.css')); ?>">
    
     <div class="total" id="valorTotal">Total: <?php echo e($this->venda->total); ?> Kz</div>

  <div class="acoes" style="margin-bottom:10px;">
    <button wire:click='encomendar' class="btn encomendar">Encomendar</button>
    <button class="btn reservar" onclick="finalizar('reserva')">Reservar</button>
    <button class="btn limpar" onclick="limparCarrinho()">Limpar Carrinho</button>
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $this->itens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><img src="<?php echo e($item->produto->pic_name); ?>" alt="<?php echo e($item->produto->name); ?>"><?php echo e($item->produto->nome); ?></td>
                <td><?php echo e($item->produto->preco); ?></td>
                <td><input type="number" min="1" max="20" value="<?php echo e($item->quantidade); ?>"/></td>
                <td><?php echo e($item->subtotal); ?></td>
               <td>
    <button 
        onclick="confirm('Tem certeza que quer remover este item?') || event.stopImmediatePropagation()" 
        wire:click="remover(<?php echo e($item->id); ?>)" 
        class="btn remover">
        Remover
    </button>
</td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody>
  </table>
</div>
<?php /**PATH /storage/emulated/0/Download/App-Mara/app/resources/views/livewire/finalizar-page.blade.php ENDPATH**/ ?>