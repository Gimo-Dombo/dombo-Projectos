<?php
session_start();
if (!isset($_SESSION['cargo']) || $_SESSION['cargo'] !== 'patrao') {
    header('Location: acesso.php');
    exit;
}

$titulo = "Configurações de Férias";
include 'php/conexao.php';

// Processar submissão do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = $mysqli->real_escape_string(trim($_POST['descricao']));
    $dias_max = (int) $_POST['dias_max'];

    // Campos de horário
    $intervalo_descanso = $_POST['intervalo_descanso'] ?? null;
    $intervalo_almoco = $_POST['intervalo_almoco'] ?? null;
    $intervalo_jantar = $_POST['intervalo_jantar'] ?? null;
    $entrada_sabado = $_POST['entrada_sabado'] ?? null;
    $saida_sabado = $_POST['saida_sabado'] ?? null;
    $entrada_domingo = $_POST['entrada_domingo'] ?? null;
    $saida_domingo = $_POST['saida_domingo'] ?? null;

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
            saia_domingo = '$saida_domingo'
        ");
    } else {
        $mysqli->query("INSERT INTO config_ferias 
            (descricao, dias_max, intervalo_descanso, intervalo_almoco, intervalo_jantar, entrada_sabado, saida_sabado, entrada_domingo, saida_domingo)
            VALUES ('$descricao', $dias_max, '$intervalo_descanso', '$intervalo_almoco', '$intervalo_jantar', '$entrada_sabado', '$saida_sabado', '$entrada_domingo', '$saida_domingo')
        ");
    }

    header("Location: dashboard_patrao.php");
    exit;
}

// Carregar dados existentes
$res = $mysqli->query("SELECT * FROM config_ferias LIMIT 1");
$config = $res->num_rows > 0 ? $res->fetch_assoc() : [
    'descricao' => '',
    'dias_max' => 30,
    'intervalo_descanso' => '',
    'intervalo_almoco' => '',
    'intervalo_jantar' => '',
    'entrada_sabado' => '',
    'saida_sabado' => '',
    'entrada_domingo' => '',
    'saida_domingo' => ''
];

$mysqli->close();
?>


<div class="container">
    <h1><?= $titulo ?></h1>
    <form method="POST">
        <label for="descricao">Descrição da Política de Férias:</label>
        <textarea name="descricao" required><?= htmlspecialchars($config['descricao']) ?></textarea>

        <label for="dias_max">Dias Máximos:</label>
        <input type="number" name="dias_max" value="<?= $config['dias_max'] ?>" required>

        <h3>Intervalos</h3>
        <label>Intervalo de Descanso:
            <input type="time" name="intervalo_descanso" value="<?= $config['intervalo_descanso'] ?>">
        </label>
        <label>Intervalo de Almoço:
            <input type="time" name="intervalo_almoco" value="<?= $config['intervalo_almoco'] ?>">
        </label>
        <label>Intervalo de Jantar:
            <input type="time" name="intervalo_jantar" value="<?= $config['intervalo_jantar'] ?>">
        </label>

        <fieldset>
            <legend>Horário Sábado</legend>
            <label>Entrada: <input type="time" name="entrada_sabado" value="<?= $config['entrada_sabado'] ?>"></label>
            <label>Saída: <input type="time" name="saida_sabado" value="<?= $config['saida_sabado'] ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Horário Domingo</legend>
            <label>Entrada: <input type="time" name="entrada_domingo" value="<?= $config['entrada_domingo'] ?>"></label>
            <label>Saída: <input type="time" name="saida_domingo" value="<?= $config['saida_domingo'] ?>"></label>
        </fieldset>

        <button type="submit">Salvar Configurações</button>
    </form>
</div>
<?php include 'php/rodape.php'; ?>
//                 <td><?= htmlspecialchars($linha['tipo']) ?></td>
//                 <td> <?= $linha['data'] ?></td>
//                 <td><?= $linha['hora'] ?></td>           
//         <td><?= $u['status'] === 'presenca' ? 'Presença' : 'Falta' ?></td>
//         <td>
//             <form method="POST" action="php/marcar_presenca.php"><       
/   /form>
//                 <input type="hidden" name="usuario_id" value="<?= $u['id'] ?>">  
//                 <button type="submit" name="acao" value="presenca">Presença</button>
//                 <button type="submit" name="acao" value="falta">Falta</button>           
//             </form>
//         </td>    
//       </tr>

</body> 
</html>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }   
        h1 {
            color: #333;
            text-align: center;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"],

        input[type="number"],   
        input[type="time"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }   
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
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
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #e9ecef;
            border-radius: 4px;
        }
    </style>
</head> 
<body>
<div class="container">
        
    <h1><?= htmlspecialchars($titulo) ?></h1>
    <form method="POST">
        <label for="descricao">Descrição da Política de Férias:</label>
        <textarea name="descricao" required><?= htmlspecialchars($config['descricao']) ?></textarea>

        <label for="dias_max">Dias Máximos:</label>
        <input type="number" name="dias_max" value="<?= $config['dias_max'] ?>" required>

        <h3>Intervalos</h3>
        <label>Intervalo de Descanso:
            <input type="time" name="intervalo_descanso" value="<?= $config['intervalo_descanso'] ?>">
        </label>
        <label>Intervalo de Almoço:
            <input type="time" name="intervalo_almoco" value="<?= $config['intervalo_almoco'] ?>">
        </label>
        <label>Intervalo de Jantar:
            <input type="time" name="intervalo_jantar" value="<?= $config['intervalo_jantar'] ?>">
        </label>

        <fieldset>
            <legend>Horário Sábado</legend>
            <label>Entrada: <input type="time" name="entrada_sabado" value="<?= $config['entrada_sabado'] ?>"></label>
            <label>Saída: <input type="time" name="saida_sabado" value="<?= $config['saida_sabado'] ?>"></label>
        </fieldset>

        <fieldset>
            <legend>Horário Domingo</legend>
            <label>Entrada: <input type="time" name="entrada_domingo" value="<?= $config['entrada_domingo'] ?>"></label>
            <label>Saída: <input type="time" name="saida_domingo" value="<?= $config['saida_domingo'] ?>"></label>
        </fieldset>

        <button type="submit">Salvar Configurações</button>
    </form> 
</div>

</body>
</html>
<?php
//     <td><?= htmlspecialchars($linha['entrada']) ?></td>