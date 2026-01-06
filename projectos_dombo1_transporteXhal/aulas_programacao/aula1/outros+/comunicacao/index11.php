<?php
session_start();
include __DIR__ . '/../php/conexao.php';
// include 'php/acesso.php'; // Se desejar usar o controle de acesso por função
// verificar_acesso(['funcionario', 'gerente', 'administrador']); 

// Garante que a sessão foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Função de verificação de acesso
if (!function_exists('verificar_acesso')) {
    function verificar_acesso($cargosPermitidos = []) {
        if (!isset($_SESSION['cargo']) || !in_array($_SESSION['cargo'], $cargosPermitidos)) {
            die("Acesso negado.");
        }
    }
}

// Se desejar ativar a verificação de autenticação
// if (!isset($_SESSION['usuario_id'])) {
//     header("Location: login.html");
//     exit();
// }

include 'header.php';
?>

<div class="row">
    <div class="col-md-3">
        <!-- Funcionários Online -->
        <div class="card">
            <div class="card-header"><h5>Funcionários Online</h5></div>
            <div class="card-body" id="online-users">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lives Ativas -->
        <div class="card mt-3">
            <div class="card-header"><h5>Lives Ativas</h5></div>
            <div class="card-body" id="active-lives">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Área Principal -->
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h5>Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome'] ?? 'Usuário'); ?></h5>
            </div>
            <div class="card-body">
                <p>Selecione uma conversa ou inicie uma live para começar a comunicação.</p>
                <div class="d-grid gap-2">
                    <a href="conversas.php" class="btn btn-primary">Ver Conversas</a>
                    <a href="live.php" class="btn btn-success">Iniciar Live</a>
                </div>
            </div>
        </div>

        <!-- Formulário de Busca -->
        <div class="card mt-4">
            <div class="card-header"><h5>Buscar Usuários</h5></div>
            <div class="card-body">
                <form id="searchForm">
                    <div class="input-group mb-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="Digite um nome">
                        <button type="submit" class="btn btn-primary">Buscar</button>
                    </div>
                </form>
                <div id="resultContainer"></div>
            </div>
        </div>
    </div>
</div>

<script>
// AJAX para carregar usuários online e lives
$(document).ready(function () {
    function loadOnlineUsers() {
        $.get('api/usuarios.php?action=online', function (data) {
            $('#online-users').html(data);
        });
    }

    function loadActiveLives() {
        $.get('api/lives.php?action=active', function (data) {
            $('#active-lives').html(data);
        });
    }

    loadOnlineUsers();
    loadActiveLives();
    setInterval(loadOnlineUsers, 30000);
    setInterval(loadActiveLives, 30000);

    // Busca de usuários
    $("#searchForm").on("submit", function (event) {
        event.preventDefault();
        const nome = $("#searchInput").val().trim();
        if (!nome) return alert("Digite um nome.");

        fetch(`buscar_api.php?valor=${encodeURIComponent(nome)}`)
            .then(res => res.json())
            .then(data => {
                let html = "";
                if (data.success) {
                    html += '<ul class="list-group">';
                    data.data.forEach(user => {
                        html += `<li class="list-group-item"><strong>${user.nome}</strong> (${user.email})</li>`;
                    });
                    html += '</ul>';
                } else {
                    html = `<p class="text-muted">${data.error}</p>`;
                }
                $("#resultContainer").html(html);
            })
            .catch(error => {
                console.error("Erro:", error);
                $("#resultContainer").html('<p class="text-danger">Erro ao buscar.</p>');
            });
    });
});
</script>

<?php include 'footer.php'; ?>
