<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Viagens</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Sistema de Rastreamento de Viagens</h1>
    
    <!-- Formulário para registrar viagem -->
    <form id="form-registro-viagem">
        <label for="viatura">Viatura</label>
        <select id="viatura" name="viatura_id"></select>

        <label for="motorista">Motorista</label>
        <select id="motorista" name="motorista_id"></select>

        <label for="cobrador">Cobrador</label>
        <select id="cobrador" name="cobrador_id"></select>

        <label for="horario_partida">Horário de Partida</label>
        <input type="datetime-local" id="horario_partida" name="horario_partida">

        <label for="horario_chegada">Horário de Chegada</label>
        <input type="datetime-local" id="horario_chegada" name="horario_chegada">

        <label for="tempo_viagem">Tempo de Viagem</label>
        <input type="time" id="tempo_viagem" name="tempo_viagem">

        <button type="submit">Registrar Viagem</button>
    </form>

    <!-- Mapa de localização -->
    <div id="map" style="height: 500px; width: 100%;"></div>

    <!-- Tabela de Viagens Registradas -->
    <h2>Viagens Registradas</h2>
    <table id="tabela-viagens">
        <thead>
            <tr>
                <th>ID</th>
                <th>Viatura</th>
                <th>Motorista</th>
                <th>Cobrador</th>
                <th>Partida</th>
                <th>Chegada</th>
                <th>Tempo</th>
            </tr>
        </thead>
        <tbody>
            <!-- Conteúdo da tabela será preenchido via JavaScript -->
        </tbody>
    </table>

    <script src="scripts.js"></script> <!-- Arquivo JS com funcionalidades -->
</body>
</html>
