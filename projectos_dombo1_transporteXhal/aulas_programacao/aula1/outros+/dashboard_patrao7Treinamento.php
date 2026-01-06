<?php
include 'acesso.php';
//verificarAcesso(['patrao']);
include 'php/conexao.php';

$titulo = "Gestão de Treinamentos";
$mensagem = '';
$erro = '';
$modo_edicao = false;
$id_edicao = 0;

// INSERIR ou ATUALIZAR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipo'])) {
    $tipo = $mysqli->real_escape_string(trim($_POST['tipo']));
    $frequencia = $mysqli->real_escape_string(trim($_POST['frequencia']));
    $id_edicao = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($tipo === '') {
        $erro = "O campo 'tipo' é obrigatório.";
    } else {
        if ($id_edicao > 0) {
            // Atualizar
            $sql = "UPDATE config_treinamento SET tipo='$tipo', frequencia='$frequencia' WHERE id=$id_edicao";
            $mysqli->query($sql);
            $mensagem = "Treinamento atualizado com sucesso!";
        } else {
            // Inserir novo
            $sql = "INSERT INTO config_treinamento (tipo, frequencia) VALUES ('$tipo', '$frequencia')";
            $mysqli->query($sql);
            $mensagem = "Treinamento cadastrado com sucesso!";
        }
    }
}

// EXCLUIR
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $mysqli->query("DELETE FROM config_treinamento WHERE id = $id");
    $mensagem = "Treinamento excluído com sucesso!";
}

// EDITAR
$config_editar = ['tipo' => '', 'frequencia' => ''];
if (isset($_GET['editar'])) {
    $id_edicao = (int)$_GET['editar'];
    $res = $mysqli->query("SELECT * FROM config_treinamento WHERE id = $id_edicao");
    if ($res && $res->num_rows > 0) {
        $config_editar = $res->fetch_assoc();
        $modo_edicao = true;
    }
}

// BUSCAR TODOS
$resultados = $mysqli->query("SELECT * FROM config_treinamento ORDER BY criado_em DESC");

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 40px;
        }
        .container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            font-size: 22px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            margin-top: 15px;
            display: block;
            font-weight: bold;
        }
        button {
            margin-top: 20px;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            background: #28a745;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .mensagem {
            color: green;
        }
        .erro {
            color: red;
        }
        table {
            margin-top: 30px;
            width: 100%;
            border-collapse: collapse;
            background: #fafafa;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <?php if ($mensagem): ?>
        <p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>
    <?php if ($erro): ?>
        <p class="erro"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= $modo_edicao ? $id_edicao : 0 ?>">
        <label for="tipo">Tipo de Treinamento:</label>
        <input type="text" id="tipo" name="tipo" value="<?= htmlspecialchars($config_editar['tipo']) ?>" required>

        <label for="frequencia">Frequência:</label>
        <input type="text" id="frequencia" name="frequencia" value="<?= htmlspecialchars($config_editar['frequencia']) ?>">

        <button type="submit"><?= $modo_edicao ? 'Atualizar' : 'Salvar' ?></button>
    </form>

    <h2 style="margin-top: 40px;">Treinamentos Cadastrados</h2>
    <?php if ($resultados->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Frequência</th>
                    <th>Data</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultados->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['tipo']) ?></td>
                        <td><?= htmlspecialchars($row['frequencia']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['criado_em'])) ?></td>
                        <td>
                            <a href="?editar=<?= $row['id'] ?>">Editar</a> |
                            <a href="?excluir=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum treinamento configurado ainda.</p>
    <?php endif; ?>
</div>
</body>
</html>
