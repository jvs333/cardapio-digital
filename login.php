<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GourmetGo</title>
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
            <!-- Formulário de Login -->
            <div id="login-form-container">
                <h2 class="text-4xl text-center mb-6">Login</h2>
                <?php if(isset($_GET['erro'])): ?><p class="text-red-500 text-center mb-4"><?= htmlspecialchars($_GET['erro']) ?></p><?php endif; ?>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="acao" value="login">
                    <div class="mb-4">
                        <label for="login-usuario" class="block text-gray-700 mb-1">Usuário ou Email</label>
                        <input type="text" id="login-usuario" name="usuario" required class="w-full p-3 border rounded-lg">
                    </div>
                    <div class="mb-6">
                        <label for="login-senha" class="block text-gray-700 mb-1">Senha</label>
                        <input type="password" id="login-senha" name="senha" required class="w-full p-3 border rounded-lg">
                    </div>
                    <button type="submit" class="bg-[var(--secondary)] text-white w-full py-3 rounded-lg font-bold">Entrar</button>
                    <p class="text-center text-sm mt-4">Não tem conta? <a href="#" id="show-register-link" class="text-[var(--primary)] hover:underline">Cadastre-se</a></p>
                </form>
            </div>
            <!-- Formulário de Cadastro -->
            <div id="register-form-container" class="hidden">
                <h2 class="text-4xl text-center mb-6">Cadastro</h2>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="acao" value="cadastrar">
                    <div class="mb-4">
                        <label for="register-name" class="block text-gray-700 mb-1">Nome</label>
                        <input type="text" id="register-name" name="nome" required class="w-full p-3 border rounded-lg">
                    </div>
                    <div class="mb-4">
                        <label for="register-email" class="block text-gray-700 mb-1">Email</label>
                        <input type="email" id="register-email" name="email" required class="w-full p-3 border rounded-lg">
                    </div>
                    <div class="mb-6">
                        <label for="register-pass" class="block text-gray-700 mb-1">Senha</label>
                        <input type="password" id="register-pass" name="senha" required class="w-full p-3 border rounded-lg">
                    </div>
                    <button type="submit" class="bg-[var(--secondary)] text-white w-full py-3 rounded-lg font-bold">Criar Conta</button>
                    <p class="text-center text-sm mt-4">Já tem conta? <a href="#" id="show-login-link" class="text-[var(--primary)] hover:underline">Faça Login</a></p>
                </form>
            </div>
        </div>
    </main>
    <script>
        // JavaScript mínimo para alternar os formulários
        const loginContainer = document.getElementById('login-form-container');
        const registerContainer = document.getElementById('register-form-container');
        document.getElementById('show-register-link').addEventListener('click', (e) => {
            e.preventDefault();
            loginContainer.classList.add('hidden');
            registerContainer.classList.remove('hidden');
        });
        document.getElementById('show-login-link').addEventListener('click', (e) => {
            e.preventDefault();
            loginContainer.classList.remove('hidden');
            registerContainer.classList.add('hidden');
        });
    </script>
</body>
</html>
