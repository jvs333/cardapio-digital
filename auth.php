<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = $_POST['senha'];

        if (empty($nome) || empty($email) || empty($senha)) {
            header('Location: login.php?erro=Preencha todos os campos.');
            exit;
        }

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            header('Location: login.php?erro=Este email já está cadastrado.');
            exit;
        }

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, is_admin) VALUES (?, ?, ?, 0)");
        $stmt->execute([$nome, $email, $senha_hash]);
        
        $_SESSION['usuario'] = ['id' => $pdo->lastInsertId(), 'nome' => $nome, 'is_admin' => false];
        header('Location: index.php');
        exit;

    } elseif ($acao === 'login') {
        $usuario_login = trim($_POST['usuario']);
        $senha = $_POST['senha'];

        // LÓGICA DE LOGIN ADMIN SIMPLIFICADA
        if ($usuario_login === 'admin' && $senha === 'admin') {
            $_SESSION['usuario'] = ['id' => 0, 'nome' => 'Admin', 'is_admin' => true];
            header('Location: admin.php');
            exit;
        }

        // Lógica de login para clientes normais
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$usuario_login]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario'] = ['id' => $usuario['id'], 'nome' => $usuario['nome'], 'is_admin' => (bool)$usuario['is_admin']];
            header('Location: index.php');
            exit;
        } else {
            header('Location: login.php?erro=Usuário ou senha inválidos.');
            exit;
        }
    }
} elseif (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
    // Lógica de logout
    unset($_SESSION['usuario']);
    session_destroy();
    header('Location: index.php');
    exit;
}
?>