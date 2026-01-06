$(document).ready(function () {
    $("#cadastroForm").submit(function (e) {
        e.preventDefault();

        const formData = $(this).serialize();

        $.ajax({
            url: "processar_cadastro01.php",
            method: "POST",
            data: formData,
            success: function (response) {
                const res = JSON.parse(response);
                $("#response").text(res.message);
                if (res.redirect) {
                    setTimeout(() => {
                        window.location.href = res.redirect;
                    }, 2000);
                }
            },
            error: function () {
                $("#response").text("Ocorreu um erro. Tente novamente.");
            }
        });
    });
});

$(document).ready(function () {
    // Exemplo de script para alterar conteúdo dependendo do tipo de usuário
    const userType = "motorista"; // Obter isso da sessão ou da variável PHP

    if (userType === "motorista") {
        $(".content").append("<p>Você é um motorista! Gerencie suas viaturas e motoristas associados.</p>");
    } else if (userType === "proprietario") {
        $(".content").append("<p>Você é um proprietário! Gerencie seus motoristas e viaturas.</p>");
    } else if (userType === "passageiro") {
        $(".content").append("<p>Você é um passageiro! Escolha suas rotas e viaturas disponíveis.</p>");
    } else {
        $(".content").append("<p>Você tem permissões de administrador.</p>");
    }
});

// Abrir e fechar a sidebar em telas pequenas
document.addEventListener("DOMContentLoaded", function() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });
});