<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    // Lógica de Login
    if ($acao === 'login') {
        $usuario = trim($_POST['usuario']);
        $senha = $_POST['senha'];

        // Credenciais fixas para o admin
        $admin_usuario_correto = 'admin';
        $admin_senha_correta = 'admin';

        if ($usuario === $admin_usuario_correto && $senha === $admin_senha_correta) {
            $_SESSION['admin_logado'] = true;
            header('Location: admin.php');
            exit;
        } else {
            header('Location: admin_login.php?erro=Credenciais inválidas.');
            exit;
        }
    }

    // A partir daqui, todas as ações exigem que o admin esteja logado
    if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
        die('Acesso negado.');
    }

    $id = (int)($_POST['id'] ?? 0);

    switch ($acao) {
        case 'adicionar':
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, categoria, imagem_url) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['categoria'], $_POST['imagem_url']]);
            break;
        case 'editar':
            $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, categoria = ?, imagem_url = ? WHERE id = ?");
            $stmt->execute([$_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['categoria'], $_POST['imagem_url'], $id]);
            break;
        case 'apagar':
            $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
            $stmt->execute([$id]);
            break;
    }
}

// Lógica de Logout
if (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
    unset($_SESSION['admin_logado']);
    session_destroy();
    header('Location: index.php');
    exit;
}

header('Location: admin.php');
exit;
?>