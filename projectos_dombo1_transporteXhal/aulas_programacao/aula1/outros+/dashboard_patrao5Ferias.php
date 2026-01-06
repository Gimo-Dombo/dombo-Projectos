<?php
session_start();
/* if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    header('Location: acesso_negado.php');
    exit;
}   */

$titulo = "Configurações de Férias";
include 'php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = $mysqli->real_escape_string(trim($_POST['descricao']));
    $dias_max = (int) $_POST['dias_max'];
    $intervalo_descanso = $_POST['intervalo_descanso'];
    $intervalo_almoco = $_POST['intervalo_almoco'];
    $intervalo_jantar = $_POST['intervalo_jantar'];
    $entrada_sabado = $_POST['entrada_sabado'];
    $saida_sabado = $_POST['saida_sabado'];
    $entrada_domingo = $_POST['entrada_domingo'];
    $saida_domingo = $_POST['saida_domingo'];

    $res = $mysqli->query("SELECT id FROM config_ferias LIMIT 1");

    if ($res->num_rows > 0) {
        $mysqli->query("UPDATE config_ferias SET 
            descricao = '$descricao',
            dias_max = $dias_max,
            intervalo_descanso = '$intervalo_descanso',
            intervalo_almoco = '$intervalo_almoco',
            intervalo_jantar = '$intervalo_jantar',
            entrada_sabado = '$entrada_sabado',
            saida_sabado = '$saida_sabado',
            entrada_domingo = '$entrada_domingo',
            saida_domingo = '$saida_domingo'
        ");
    } else {
        $mysqli->query("INSERT INTO config_ferias (
            descricao, dias_max, intervalo_descanso, intervalo_almoco,
            intervalo_jantar, entrada_sabado, saida_sabado,
            entrada_domingo, saida_domingo
        ) VALUES (
            '$descricao', $dias_max, '$intervalo_descanso', '$intervalo_almoco',
            '$intervalo_jantar', '$entrada_sabado', '$saida_sabado',
            '$entrada_domingo', '$saida_domingo'
        )");
    }

    header("Location: dashboard_patrao5Ferias.php");
    exit;
}

$res = $mysqli->query("SELECT * FROM config_ferias LIMIT 1");
$config = $res->num_rows > 0 ? $res->fetch_assoc() : [
    'descricao' => '', 'dias_max' => 30,
    'intervalo_descanso' => '00:00', 'intervalo_almoco' => '00:00',
    'intervalo_jantar' => '00:00', 'entrada_sabado' => '00:00',
    'saida_sabado' => '00:00', 'entrada_domingo' => '00:00',
    'saida_domingo' => '00:00'
];

$mysqli->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title><?= $titulo ?></title>
  <link rel="stylesheet" href="estiloFerias.css">
  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f2f2;
        padding: 30px;
    }
    .container {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        max-width: 800px;
        margin: auto;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h1 {
        color: #333;
        text-align: center;
    }
    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }
    textarea, input[type="number"], input[type="time"] {
        width: 100%;
        padding: 8px;
        margin-top: 4px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    fieldset {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 10px;
        margin-top: 20px;
    }
    legend {
        font-weight: bold;
    }
    button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        margin-top: 20px;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
  </style>
</head>
<body>
<div class="container">
  <h1><?= $titulo ?></h1>
  <form method="POST">
    <label for="descricao">Descrição da Política de Férias:</label>
    <textarea name="descricao" id="descricao" required><?= htmlspecialchars($config['descricao']) ?></textarea>

    <label for="dias_max">Dias Máximos:</label>
    <input type="number" name="dias_max" id="dias_max" value="<?= $config['dias_max'] ?>" required>

    <label>Intervalo de Descanso:</label>
    <input type="time" name="intervalo_descanso" value="<?= $config['intervalo_descanso'] ?>">

    <label>Intervalo de Almoço:</label>
    <input type="time" name="intervalo_almoco" value="<?= $config['intervalo_almoco'] ?>">

    <label>Intervalo de Jantar:</label>
    <input type="time" name="intervalo_jantar" value="<?= $config['intervalo_jantar'] ?>">

    <fieldset>
      <legend>Horário Sábado</legend>
      <label>Entrada: <input type="time" name="entrada_sabado" value="<?= $config['entrada_sabado'] ?>"></label>
      <label>Saída:   <input type="time" name="saida_sabado"   value="<?= $config['saida_sabado'] ?>"></label>
    </fieldset>

    <fieldset>
      <legend>Horário Domingo</legend>
      <label>Entrada: <input type="time" name="entrada_domingo" value="<?= $config['entrada_domingo'] ?>"></label>
      <label>Saída:   <input type="time" name="saida_domingo"   value="<?= $config['saida_domingo'] ?>"></label>
    </fieldset>

    <button type="submit">Salvar Configurações</button>
  </form>
</div>
</body>
</html>
