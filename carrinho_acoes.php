<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_produto'])) {
    $id_produto = (int)$_POST['id_produto'];
    $acao = $_POST['acao'] ?? '';

    switch ($acao) {
        case 'adicionar':
            if (isset($_SESSION['carrinho'][$id_produto])) {
                $_SESSION['carrinho'][$id_produto]['quantidade']++;
            } else {
                $_SESSION['carrinho'][$id_produto] = ['quantidade' => 1];
            }
            header('Location: index.php');
            exit;
        case 'aumentar':
            $_SESSION['carrinho'][$id_produto]['quantidade']++;
            break;
        case 'diminuir':
            $_SESSION['carrinho'][$id_produto]['quantidade']--;
            if ($_SESSION['carrinho'][$id_produto]['quantidade'] <= 0) {
                unset($_SESSION['carrinho'][$id_produto]);
            }
            break;
        case 'remover':
            unset($_SESSION['carrinho'][$id_produto]);
            break;
    }
}
header('Location: carrinho.php');
exit;
?>
