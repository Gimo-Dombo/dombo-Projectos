<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaturas e Viagens</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <header>
        <h1>Viaturas e Viagens</h1>
        <nav>
            <a href="index.php">Home</a> |
            <a href="mapa.php">Mapa</a> |
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <label for="filtro">Filtrar por estado:</label>
        <select id="filtro">
            <option value="todos">Todos</option>
            <option value="disponivel">Disponível</option>
            <option value="em_circulacao">Em Circulação</option>
            <option value="voltando">Voltando</option>
        </select>
        <div id="viaturas"></div>
    </main>

    <script>
        $(document).ready(function() {
            function carregarViaturas(estado) {
                $.ajax({
                    url: 'viaturas.php',
                    method: 'GET',
                    data: { estado: estado },
                    dataType: 'json',
                    success: function(data) {
                        let html = '';
                        data.forEach(viatura => {
                            html += `<div class="viatura">
                                <h2>Viatura: ${viatura.matricula} (${viatura.modelo})</h2>
                                <p>Estado: ${viatura.estado}</p>
                                <h3>Viagens:</h3>
                                <ul>`;
                            viatura.viagens.forEach(viagem => {
                                html += `<li>
                                    Partida: ${viagem.partida} | Chegada: ${viagem.chegada || 'Em andamento'}<br>
                                    Tempo de Viagem: ${viagem.tempo_viagem}
                                </li>`;
                            });
                            html += `</ul></div>`;
                        });
                        $('#viaturas').html(html);
                    },
                    error: function(xhr, status, error) {
                        console.error("Erro: " + error);
                    }
                });
            }

            $('#filtro').change(function() {
                carregarViaturas($(this).val());
            });

            carregarViaturas('todos');
        });
    </script>
</body>
</html>
