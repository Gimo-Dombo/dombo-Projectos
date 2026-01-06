<?php
include 'acesso.php';
include 'php/conexao.php';
include 'dashboard_patrao_funcao.php';

header('Content-Type: text/html; charset=utf-8');
$titulo = "Resumo Geral das Configurações do Patrão";

// Simulação de dados (normalmente vêm do banco)
$configuracoes = [
    'Horário de Trabalho' => [
        'entrada' => '08:00',
        'saida' => '17:00',
        'intervalo_descanso' => '01:00',
        'intervalo_almoco' => '01:00',
        'intervalo_jantar' => '01:00'
    ],
    'Horas Extras' => [
        'valor_hora_extra' => 50,
        'descricao' => 'Valor pago por hora extra trabalhada.'
    ],
    'Meio Período' => [
        'manha_inicio' => '08:00',
        'manha_fim' => '12:00',
        'tarde_inicio' => '13:00',
        'tarde_fim' => '17:00'
    ],
    'Escala de Trabalho' => [
        'dias_trabalho' => 6,
        'descricao' => 'Trabalho de segunda a sábado, com folga aos domingos.'
    ],
    'Férias' => [
        'dias_max' => 30,
        'entrada_sabado' => '08:00',
        'saida_sabado' => '12:00',
        'entrada_domingo' => '08:00',
        'saida_domingo' => '12:00',
        'intervalo_almoco' => '01:00',
        'intervalo_jantar' => '01:00'
    ],
    'Banco de Horas' => [
        'saldo_inicial' => 0,
        'descricao' => 'Horas acumuladas para compensação futura.'
    ],
    'Escala de Folgas' => [
        'dias_folga' => 4,
        'descricao' => 'Folgas rotativas conforme escala mensal.'
    ],
    'Treinamento' => [
        'tipo' => 'Atendimento ao Cliente',
        'frequencia' => 'Mensal'
    ],
    'Avaliação' => [
        'criterios' => 'Pontualidade, Desempenho, Comportamento',
        'periodicidade' => 'Trimestral'
    ],
    'Promoção' => [
        'condicoes' => 'Cumprimento de metas por 6 meses consecutivos.'
    ],
    'Demissão' => [
        'motivos' => 'Faltas graves, Desrespeito às normas internas.'
    ],
    'Recrutamento' => [
        'metodo' => 'Processo seletivo com entrevista',
        'canal' => 'Facebook, WhatsApp, Site Oficial'
    ],
    'Contratação' => [
        'documentos' => 'BI, NUIT, Atestado Médico, Curriculum Vitae'
    ],
    'Desligamento' => [
        'motivos' => 'Faltas graves, Desrespeito às normas internas.'
    ],
    'Reintegração' => [
        'condicoes' => 'Cumprimento de requisitos legais e contratuais.'
    ],
    'Avaliação de Desempenho' => [
        'criterios' => 'Pontualidade, Desempenho, Comportamento',
        'periodicidade' => 'Semestral'
    ],
    'Feedback' => [
        'metodo' => 'Reuniões mensais com feedback construtivo.'
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        h2 { color: #333; }
        fieldset {
            border: 1px solid #ccc; padding: 10px; margin-bottom: 25px; background-color: #fff;
        }
        legend { font-weight: bold; font-size: 1.1em; }
        form { margin-top: 10px; }
        input, select {
            width: 100%; padding: 6px; margin-bottom: 10px; box-sizing: border-box;
        }
        button {
            padding: 8px 16px; background-color: #28a745; border: none;
            color: white; font-weight: bold; cursor: pointer; border-radius: 4px;
        }
        .mensagem { color: green; font-weight: bold; margin-top: 15px; }
        label { font-weight: bold; display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h2><?= htmlspecialchars($titulo) ?></h2>

<?php foreach ($configuracoes as $secao => $dados): ?>
    <fieldset>
        <legend><?= htmlspecialchars($secao) ?></legend>
        <form method="post" action="salvar_configuracao2.php">
            <input type="hidden" name="secao" value="<?= htmlspecialchars($secao) ?>">
            
            <?php foreach ($dados as $chave => $valor): ?>
                <label for="<?= $secao . '_' . $chave ?>">
                    <?= ucfirst(str_replace('_', ' ', $chave)) ?>:
                </label>
                <?php
                    $tipoInput = 'text';
                    if (preg_match('/^\d{2}:\d{2}$/', $valor)) {
                        $tipoInput = 'time';
                    } elseif (is_numeric($valor)) {
                        $tipoInput = 'number';
                    }
                ?>
                <input type="<?= $tipoInput ?>"
                       name="<?= $chave ?>"
                       id="<?= $secao . '_' . $chave ?>"
                       value="<?= htmlspecialchars($valor) ?>"
                       <?= $tipoInput === 'number' ? 'step="0.01"' : '' ?> required>
            <?php endforeach; ?>

            <button type="submit">Salvar <?= htmlspecialchars($secao) ?></button>
        </form>
    </fieldset>
<?php endforeach; ?>

<script>
document.querySelectorAll("form").forEach(form => {
    form.addEventListener("submit", function(e) {
        e.preventDefault(); // impede o reload

        const formData = new FormData(form);
        const secao = formData.get("secao");
        const url = "salvar_configuracao.php";

        fetch(url, {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            const msg = document.createElement("div");
            msg.className = "mensagem";
            msg.innerHTML = `✅ Configuração da seção <strong>${secao}</strong> salva com sucesso!`;
            form.appendChild(msg);

            setTimeout(() => msg.remove(), 4000); // remove após 4s
        })
        .catch(error => {
            console.error("Erro ao salvar:", error);
            alert("Erro ao salvar. Verifique a conexão.");
        });
    });
});
</script>


</body>
</html>
