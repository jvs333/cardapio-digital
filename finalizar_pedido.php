<?php
require_once 'db.php';

$numero_mesa = $_POST['numero_mesa'] ?? 'não informada';

// Limpa o carrinho após o pedido
unset($_SESSION['carrinho']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Enviado - GourmetGo</title>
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
    <main class="container mx-auto p-8 text-center">
        <div class="max-w-2xl mx-auto bg-white p-12 rounded-xl shadow-lg">
            <h2 class="text-4xl text-green-600 mb-4">Pedido Enviado com Sucesso!</h2>
            <p class="text-gray-700 text-lg mb-8">O seu pedido foi enviado para a cozinha e em breve será entregue na mesa <b class="text-[var(--primary)]"><?= htmlspecialchars($numero_mesa) ?></b>.</p>
            <a href="index.php" class="bg-[var(--primary)] text-white font-bold py-3 px-8 rounded-lg">Fazer Novo Pedido</a>
        </div>
    </main>
</body>
</html>