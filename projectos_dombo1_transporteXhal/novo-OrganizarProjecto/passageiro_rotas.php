<?php
require 'database.php';

// Consulta para buscar todas as rotas e suas paragens
$sql = "SELECT r.nome_rota, r.ponto_partida, r.ponto_destino, r.descricao, p.nome_paragem, p.horario 
        FROM rota r
        LEFT JOIN paragem p ON r.id = p.rota_id
        ORDER BY r.nome_rota, p.horario";
$result = $conn->query($sql);

if (!$result) {
    die("Erro ao buscar dados: " . $conn->error);
}

$rotas = [];
while ($row = $result->fetch_assoc()) {
    $rotas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualização de Rotas - Passageiro</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .rota {
            margin-bottom: 20px;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
        }
        .paragem {
            margin-left: 20px;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>Rotas Disponíveis</h1>
    <?php if (count($rotas) > 0): ?>
        <?php
        $rota_atual = '';
        foreach ($rotas as $rota):
            if ($rota['nome_rota'] !== $rota_atual):
                $rota_atual = $rota['nome_rota'];
        ?>
                <div class="rota">
                  
                    <h5> <?= htmlspecialchars($rota['nome_rota'] ?? "") ?> - <?= htmlspecialchars($rota['ponto_partida'] ?? "") ?> -
                     <?= htmlspecialchars($rota['ponto_destino'] ?? "") ?> - <?= htmlspecialchars($rota['descricao'] ?? "") ?> </h5>
                   
        <?php endif; ?>
                    <div class="paragem">
                        <strong><?= htmlspecialchars($rota['nome_paragem'] ?? "") ?></strong> - 
                        <?= htmlspecialchars($rota['horario'] ?? "") ?>
                    </div>
        <?php endforeach; ?>
                </div>
    <?php else: ?>
        <p>Nenhuma rota cadastrada.</p>
    <?php endif; ?>
</body>
</html>