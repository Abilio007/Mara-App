<div>
    <link rel="stylesheet" href="<?php echo e(asset('css/home.css')); ?>">
    <div class="produtos">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $this->produtos(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card">
            <div class="img-box">
                <img src="<?php echo e($produto->pic_name); ?>" alt="<?php echo e($produto->detalhes); ?>">
            </div>
            <h3><?php echo e($produto->nome); ?></h3>
            <p class="categoria">Categoria: <?php echo e($produto->Categoria); ?></p>
            <p class="preco"><?php echo e($produto->preco); ?> Kz</p>
            <div class="acoes">
                <button wire:click="like(<?php echo e($produto->id); ?>)" class="icon-btn like">
                    ❤️ <span><?php echo e($produto->like_count); ?></span>
                </button>
                <button class="icon-btn comment">💬</button>
                <button wire:click="comprar(<?php echo e($produto->id); ?>)" class="icon-btn buy">
                    🛒 Comprar
                </button>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>Nenhum produto encontrado 😔</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <div class="mt-4">
        <?php echo e($this->produtos()->links()); ?>

    </div>
</div>
</div>
<?php /**PATH /storage/emulated/0/Download/App-Mara/app/app/resources/views/livewire/home-page.blade.php ENDPATH**/ ?>