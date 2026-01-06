// script.js
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const registerLink = document.querySelector('a.links');

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        // Lógica de autenticação (validação do usuário)
        console.log('Autenticando usuário...');
    });

    registerForm.addEventListener('submit', function (e) {
        e.preventDefault();
        // Lógica de cadastro (validação dos campos de cadastro)
        console.log('Cadastrando usuário...');
    });

    registerLink.addEventListener('click', function () {
        // Exibe o formulário de cadastro ao clicar no link
    }
        
        
        
        // Função para redirecionar à página de cadastro
function redirectToRegisterPage() {
    window.location.href = 'register.html'; // Substitua pelo nome correto da página de cadastro
}

