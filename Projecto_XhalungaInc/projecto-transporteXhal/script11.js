document.querySelectorAll('.btn-restrito').forEach(button => {
    button.addEventListener('click', function () {
        alert('Você precisa estar cadastrado para acessar essa funcionalidade.');
        window.location.href = 'register.php';
    });
});

