<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - GourmetGo</title>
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
        <div class="max-w-md mx-auto mt-12 bg-white p-8 rounded-xl shadow-lg">
            <h2 class="text-4xl text-center mb-6">Acesso Restrito</h2>
            <?php if(isset($_GET['erro'])): ?><p class="text-red-500 text-center mb-4"><?= htmlspecialchars($_GET['erro']) ?></p><?php endif; ?>
            <form action="admin_acoes.php" method="POST">
                <input type="hidden" name="acao" value="login">
                <div class="mb-4">
                    <label for="usuario" class="block text-gray-700 mb-1">Usuário</label>
                    <input type="text" id="usuario" name="usuario" required class="w-full p-3 border rounded-lg">
                </div>
                <div class="mb-6">
                    <label for="senha" class="block text-gray-700 mb-1">Senha</label>
                    <input type="password" id="senha" name="senha" required class="w-full p-3 border rounded-lg">
                </div>
                <button type="submit" class="bg-[var(--secondary)] text-white w-full py-3 rounded-lg font-bold">Entrar</button>
            </form>
        </div>
    </main>
</body>
</html>