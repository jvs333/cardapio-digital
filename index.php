<?php
require_once 'db.php';

// Busca todos os produtos do banco de dados
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Digital - GourmetGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Lobster&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #E57C23; --secondary: #242220; --background: #F8F1E5; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--background); }
        h1, h2, h3, h4, h5, h6 { font-family: 'Lobster', cursive; color: var(--secondary); }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container mx-auto p-8">
        <div class="text-center mb-12">
            <h2 class="text-5xl mb-2">O nosso Menu</h2>
            <p class="text-gray-600 text-lg">Sabores autênticos, preparados na hora para você.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($produtos as $produto): ?>
                <article class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                    <img src="<?= htmlspecialchars($produto['imagem_url']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>" class="w-full h-56 object-cover">
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-3xl mb-2"><?= htmlspecialchars($produto['nome']) ?></h3>
                        <p class="text-gray-600 flex-grow"><?= htmlspecialchars($produto['descricao']) ?></p>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-2xl font-bold text-[var(--secondary)]">R$<?= number_format($produto['preco'], 2, ',', '.') ?></span>
                            <form action="carrinho_acoes.php" method="POST">
                                <input type="hidden" name="acao" value="adicionar">
                                <input type="hidden" name="id_produto" value="<?= $produto['id'] ?>">
                                <button type="submit" class="bg-[var(--primary)] text-white font-bold py-2 px-4 rounded-lg hover:bg-opacity-90 transition">Adicionar</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>