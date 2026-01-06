<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="style12.css"> <!-- Arquivo de estilo CSS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Font Awesome -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>
<body>
    <!-- Barra Lateral -->
<div id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <h2>Admin</h2>
    </div>
    <ul>
        <li><a href="#usuarios"><i class="fas fa-users"></i> Gestão de Usuários</a></li>
        <li><a href="#veiculos"><i class="fas fa-car"></i> Gestão de Veículos</a></li>
        <li><a href="#viagens"><i class="fas fa-route"></i> Relatório de Viagens</a></li>
        <li><a href="#reclamacoes"><i class="fas fa-comments"></i> Gestão de Reclamações</a></li>
        <li><a href="#estatisticas"><i class="fas fa-chart-line"></i> Estatísticas</a></li>
        <li><a href="#exportacao"><i class="fas fa-file-export"></i> Exportação de Dados</a></li>
    </ul>
</div>

<!-- Barra Superior -->
<header id="header" class="header">
    <div class="header-content">
        <h1>Dashboard do Administrador</h1>
        <nav>
            <ul>
                <li><a href="#"><i class="fas fa-user"></i> Perfil</a></li>
                <li><a href="#"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </nav>
    </div>
</header>

    

    <!-- Conteúdo Principal -->
    <main id="content" class="content">
        <section id="usuarios">
            <h2>Gestão de Usuários</h2>
            <p>Detalhes dos usuários...</p>
            <p> <a href="manage_users.php"></a></p>
        </section>

        <section id="veiculos">
            <h2>Gestão de Veículos</h2>
            <p>Detalhes dos veículos...</p>
            <p> <a href="gerenciar_viaturas.html"> Gestão de Veículos </a></p>
           
        </section>

        <section id="viagens">
            <h2>Relatório de Viagens</h2>
            <p>Detalhes das viagens...</p>
        </section>

        <section id="reclamacoes">
            <h2>Gestão de Reclamações</h2>
            <p>Detalhes das reclamações...</p>
        </section>

        <section id="estatisticas">
            <h2>Estatísticas</h2>
            <p>Gráficos de desempenho...</p>
            <p> <a href="carregar_estatistica.html"></a></p>
        </section>

        <section id="exportacao">
            <h2>Exportação de Dados</h2>
            <p>Relatórios exportáveis...</p>
        </section>
        
<div id="notifications" class="notifications">
    <div class="notification">
        <i class="fas fa-exclamation-circle"></i> Nova reclamação registrada.
    </div>
    <div class="notification">
        <i class="fas fa-car-crash"></i> Veículo precisa de manutenção.
    </div>
</div>
     
<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Buscar usuário ou veículo..." onkeyup="filterData()">
</div>

<!-- Lista de veículos ou usuários -->
<ul id="dataList">
    <li>João - Veículo: ABC-1234</li>
    <li>Maria - Veículo: XYZ-5678</li>
    <li>Pedro - Veículo: GHI-9101</li>
    <!-- Outros itens -->
</ul>
        
<canvas id="graficoEstatisticas" width="400" height="200"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        
<!-- Carro em Movimento -->
<div id="carro" class="carro">
    <img src="xhalunga.png" alt="Carro em Movimento" />
    
<button id="acelerar">Acelerar</button>
<button id="desacelerar">Desacelerar</button>
</div>
        
    </main>
    
<button id="toggle-sidebar" onclick="toggleSidebar()">☰</button>

<script>
    function toggleSidebar() {
        $('#sidebar').toggleClass('show');
    }
</script>

<button id="toggle-sidebar" onclick="toggleSidebar()">☰</button>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

    <script src="script.js"></script> <!-- Arquivo de script JS -->
</body>
</html>