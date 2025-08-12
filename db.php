<?php
// =================================================================
// ARQUIVO: db.php
// DESCRIÇÃO: Conecta-se ao banco de dados MySQL.
// =================================================================

// --- Configurações do seu banco de dados local ---
$host = '127.0.0.1';       // ou 'localhost'
$db_name = 'cardapio_db';  // O nome do banco de dados que você criou
$username = 'root';        // Utilizador padrão do XAMPP/WAMP
$password = '';            // Palavra-passe padrão do XAMPP/WAMP é vazia

try {
    // Conecta ao servidor MySQL usando PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Em caso de erro na conexão, exibe uma mensagem amigável e termina o script.
    die("Erro na conexão com o banco de dados. Verifique as configurações no ficheiro db.php. Detalhes: " . $e->getMessage());
}

// Inicia a sessão para o carrinho e login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inicializa o carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
?>