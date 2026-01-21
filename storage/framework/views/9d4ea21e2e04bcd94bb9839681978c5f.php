<div>
    <link rel="stylesheet" href="<?php echo e(asset('css/shop.css')); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->produtos(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="carrinho-cards" style="margin-bottom: 10px;">
            <div class="carrinho-card">
          <div class="img-box">
            <img src="<?php echo e($produto->pic_name); ?>">
          </div>
          <div class="info">
            <h3><?php echo e($produto->nome); ?></h3>
            <p class="categoria"><?php echo e($produto->categoria); ?></p>
            <p class="preco"><?php echo e($produto->preco); ?></p>
          </div>
          <button wire:click="addItem(<?php echo e($produto->id); ?>)" class="btn-add">
              <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(array_key_exists($produto->id, $this->carrinho)): ?>
                  Remover Item
              <?php else: ?>
                  Adicionar Item
              <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </button>
        </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>Sem produtos ainda</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <div wire:click="comprar()" class="fab" id="fab">🛒<span id="contador"><?php echo e(count($this->carrinho)); ?></span></div>
</div>


<?php /**PATH /storage/emulated/0/Download/App-Mara/app/app/resources/views/livewire/shop-page.blade.php ENDPATH**/ ?>