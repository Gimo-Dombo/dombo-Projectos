// script.js
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('login-form');
    const contentDiv = document.getElementById('content');

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;

        // Simulação de autenticação (verifique usuário/senha no servidor)
        if (username === 'gestor' && password === 'senha123') {
            // Autenticação bem-sucedida
            contentDiv.style.display = 'block'; // Exibe o conteúdo após o login
        } else {
            alert('Usuário ou senha incorretos. Tente novamente.');
        }
    });

    // Funções para as opções após o login
    function exibirEstoque() {
        console.log('Visualizando estoque...');
    }

    function atualizarEstoque() {
        console.log('Atualizando estoque...');
    }

    function gerarRelatorio() {
        console.log('Gerando relatório...');
    }
});


