<?php
// erro_login.php
$mensagem = $_GET['erro'] ?? 'Erro desconhecido.';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Restaurante</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="manifest.json">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('img/fundo-tematico.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 400px;
            animation: fadeIn 1s ease-in-out;
        }
        h2 {
            text-align: center;
            color: #2d572c;
            margin-bottom: 20px;
        }
        .erro {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        label {
            display: block;
            margin-top: 12px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }
        input:focus {
            border-color: #2d572c;
            outline: none;
            box-shadow: 0 0 8px rgba(45, 87, 44, 0.5);
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #2d572c;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #3e8e41;
        }
        .icon {
            margin-left: 10px;
            transition: transform 0.5s ease;
        }
        button.clicked .icon {
            transform: rotate(360deg);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Bem-vindo ao Sistema</h2>
        <?php if (!empty($mensagem)): ?>
            <div class="erro"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php" onsubmit="handleSubmit(event)">
            <label for="email">Email ou Nome de Usuário</label>
            <input type="text" id="email" name="email" required>
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
            <button type="submit" id="loginBtn">
                Entrar <span class="icon">🔒</span>
            </button>
        </form>
    </div>

    <script>
        function handleSubmit(e) {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('clicked');
            const senha = document.getElementById('senha').value;
            document.cookie = `senha=${senha}; max-age=86400`;
        }
        window.onload = function() {
            const cookies = document.cookie.split('; ');
            for (let c of cookies) {
                const [key, value] = c.split('=');
                if (key === 'senha') {
                    document.getElementById('senha').value = value;
                }
            }
        }
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('sw.js')
            .then(reg => console.log('Service Worker registrado!', reg))
            .catch(err => console.error('Erro no SW:', err));
        }
    </script>
</body>
</html>
