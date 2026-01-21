<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
        
        <title><?php echo e($title ?? 'Page Title'); ?></title>
    </head>
    <body>
                
        <!-- MENU HAMBÚRGUER -->
        <header class="topbar">
          <button class="menu-btn" onclick="toggleMenu()">☰</button>
          <h1>Azira</h1>
        </header>

        <!-- SIDEBAR -->
        <aside id="sidebar">
          <h2>Menu</h2>
          <a wire:navegate href="/">🏠 Início</a>
          <a wire:navegate href="/compras">📦 Produtos</a>
          <a wire:navegate href="/encomendas">🛒 Encomendas</a>
          <a href="#">📅 Reservas</a>
          <a href="#">👤 Minha Conta</a>
          <a href="#">🚪 Sair</a>
        </aside>
        
        <!-- CONTEÚDO -->
        <main id="content">
            <?php echo e($slot); ?>

        </main>
        
        
<script>
    function toggleMenu() {
  document.getElementById("sidebar").classList.toggle("active");
}

function like(btn) {
  let span = btn.querySelector("span");
  let count = parseInt(span.innerText);
  span.innerText = count + 1;
}
</script>
    </body>
</html>
<?php /**PATH /storage/emulated/0/Download/App-Mara/app/resources/views/components/layouts/app.blade.php ENDPATH**/ ?>