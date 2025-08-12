<?php
require_once 'db.php';

// Protege a página: se o admin não estiver logado, redireciona para o login
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: admin_login.php?erro=Acesso negado.');
    exit;
}

// Lógica para buscar o produto a ser editado
$produto_para_editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$_GET['editar']]);
    $produto_para_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Busca todos os produtos para a tabela
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Cardápio Digital</title>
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
        <h2 class="text-4xl mb-8">Painel de Admin</h2>
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl mb-4"><?= $produto_para_editar ? 'Editar Produto' : 'Adicionar Produto' ?></h3>
                <form action="admin_acoes.php" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?= $produto_para_editar['id'] ?? '' ?>">
                    <div><label for="nome" class="block mb-1">Nome</label><input type="text" name="nome" value="<?= htmlspecialchars($produto_para_editar['nome'] ?? '') ?>" required class="w-full p-2 border rounded-lg"></div>
                    <div><label for="categoria" class="block mb-1">Categoria</label><input type="text" name="categoria" value="<?= htmlspecialchars($produto_para_editar['categoria'] ?? '') ?>" required class="w-full p-2 border rounded-lg"></div>
                    <div><label for="preco" class="block mb-1">Preço (R$)</label><input type="number" name="preco" step="0.01" value="<?= htmlspecialchars($produto_para_editar['preco'] ?? '') ?>" required class="w-full p-2 border rounded-lg"></div>
                    <div><label for="descricao" class="block mb-1">Descrição</label><textarea name="descricao" rows="3" class="w-full p-2 border rounded-lg"><?= htmlspecialchars($produto_para_editar['descricao'] ?? '') ?></textarea></div>
                    <div><label for="imagem_url" class="block mb-1">URL da Imagem</label><input type="url" name="imagem_url" value="<?= htmlspecialchars($produto_para_editar['imagem_url'] ?? '') ?>" class="w-full p-2 border rounded-lg"></div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" name="acao" value="<?= $produto_para_editar ? 'editar' : 'adicionar' ?>" class="bg-[var(--primary)] text-white font-bold py-2 px-6 rounded-lg">Salvar</button>
                        <?php if ($produto_para_editar): ?>
                        <a href="admin.php" class="bg-gray-500 text-white font-bold py-2 px-6 rounded-lg">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl mb-4">Gerir Produtos</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="border-b"><tr><th class="p-2">Produto</th><th class="p-2">Preço</th><th class="p-2">Ações</th></tr></thead>
                        <tbody>
                            <?php foreach ($produtos as $produto): ?>
                            <tr class="border-b">
                                <td class="p-2 font-semibold"><?= htmlspecialchars($produto['nome']) ?></td>
                                <td class="p-2">R$<?= number_format($produto['preco'], 2, ',', '.') ?></td>
                                <td class="p-2 flex gap-2">
                                    <a href="admin.php?editar=<?= $produto['id'] ?>" class="text-blue-600">Editar</a>
                                    <form action="admin_acoes.php" method="POST" onsubmit="return confirm('Tem a certeza que deseja apagar este produto?');">
                                        <input type="hidden" name="acao" value="apagar">
                                        <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                        <button type="submit" class="text-red-600">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>