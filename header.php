<header class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.php"><h1 class="text-4xl text-[var(--primary)]" style="font-family: 'Lobster', cursive;">GourmetGo</h1></a>
        <nav class="flex items-center space-x-6">
            <a href="index.php" class="text-lg text-gray-700 hover:text-[var(--primary)]">Cardápio</a>
            <a href="carrinho.php" class="relative text-gray-700 hover:text-[var(--primary)]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                <?php 
                $total_itens = 0;
                if (!empty($_SESSION['carrinho'])) {
                    foreach ($_SESSION['carrinho'] as $item) {
                        $total_itens += $item['quantidade'];
                    }
                }
                if ($total_itens > 0): ?>
                <span class="absolute -top-2 -right-3 bg-[var(--primary)] text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center"><?= $total_itens ?></span>
                <?php endif; ?>
            </a>
            <div class="pl-4 border-l flex items-center space-x-4">
                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="font-semibold text-gray-700">Olá, <?= htmlspecialchars($_SESSION['usuario']['nome']) ?>!</span>
                    <?php if ($_SESSION['usuario']['is_admin']): ?>
                        <a href="admin.php" class="text-sm font-bold text-[var(--primary)] hover:underline">Painel Admin</a>
                    <?php endif; ?>
                    <a href="auth.php?acao=logout" class="text-sm text-gray-500 hover:text-[var(--primary)]">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="text-gray-700 hover:text-[var(--primary)]">Login</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>
