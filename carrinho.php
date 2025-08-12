<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - GourmetGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Lobster&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #E57C23; --secondary: #242220; --background: #F8F1E5; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--background); }
        h1, h2, h3, h4, h5, h6 { font-family: 'Lobster', cursive; color: var(--secondary); }
    </style>
</head>
<body>
<?php
include 'header.php';
$subtotal = 0;
?>
<main class="container mx-auto p-8">
    <h2 class="text-5xl text-center mb-8">Carrinho de Compras</h2>
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-3xl mb-4 border-b pb-2">Seus Itens</h3>
            <?php if (empty($_SESSION['carrinho'])): ?>
                <p>O seu carrinho está vazio.</p>
            <?php else: ?>
                <?php foreach ($_SESSION['carrinho'] as $id_produto => $item): 
                    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
                    $stmt->execute([$id_produto]);
                    $produto = $stmt->fetch();
                    if ($produto) {
                        $subtotal += $produto['preco'] * $item['quantidade'];
                ?>
                <div class="flex items-center justify-between gap-4 py-4 border-b">
                    <img src="<?= htmlspecialchars($produto['imagem_url']) ?>" class="w-20 h-20 rounded-lg object-cover">
                    <div class="flex-grow">
                        <h4 class="font-bold text-xl"><?= htmlspecialchars($produto['nome']) ?></h4>
                        <p class="text-sm text-gray-500">R$<?= number_format($produto['preco'], 2, ',', '.') ?></p>
                    </div>
                    <form action="carrinho_acoes.php" method="POST" class="flex items-center gap-2">
                        <input type="hidden" name="id_produto" value="<?= $id_produto ?>">
                        <button type="submit" name="acao" value="diminuir" class="bg-gray-200 w-8 h-8 rounded-md">-</button>
                        <span class="font-bold w-8 text-center"><?= $item['quantidade'] ?></span>
                        <button type="submit" name="acao" value="aumentar" class="bg-gray-200 w-8 h-8 rounded-md">+</button>
                    </form>
                    <form action="carrinho_acoes.php" method="POST">
                        <input type="hidden" name="acao" value="remover">
                        <input type="hidden" name="id_produto" value="<?= $id_produto ?>">
                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-2xl">&times;</button>
                    </form>
                </div>
                <?php } endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg self-start sticky top-28">
            <h3 class="text-3xl mb-4 border-b pb-2">Resumo</h3>
            <?php 
            $total = $subtotal; // Sem frete para pedido na mesa
            ?>
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-xl font-bold"><span>Total:</span> <span class="text-[var(--primary)]">R$<?= number_format($total, 2, ',', '.') ?></span></div>
            </div>
            <?php if ($total > 0): ?>
            <form action="finalizar_pedido.php" method="POST" class="mt-6 border-t pt-6">
                <h4 class="text-2xl mb-4">Finalizar Pedido</h4>
                <div class="space-y-4">
                    <div>
                        <label for="numero_mesa" class="block text-sm font-medium text-gray-700">Número da Mesa</label>
                        <input type="number" id="numero_mesa" name="numero_mesa" required class="mt-1 block w-full p-2 border-gray-300 rounded-md shadow-sm" min="1">
                    </div>
                </div>
                <button type="submit" class="bg-[var(--primary)] text-white w-full py-3 mt-6 rounded-lg font-bold">Enviar Pedido para a Mesa</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>