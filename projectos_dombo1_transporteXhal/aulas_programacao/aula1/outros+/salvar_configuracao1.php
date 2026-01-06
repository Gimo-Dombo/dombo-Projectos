<?php
include 'php/conexao.php';

// Função para sanitizar valores
function sanitize($mysqli, $value) {
    return $mysqli->real_escape_string(trim($value));
}

// Captura e sanitiza valores do formulário
$metodo = $_POST['metodo'] ?? '';
$outros = sanitize($mysqli, $_POST['outros'] ?? '');
$nome_usuario = sanitize($mysqli, $_POST['nome_usuario'] ?? '');
$cargo = sanitize($mysqli, $_POST['cargo'] ?? '');
$lotacao = sanitize($mysqli, $_POST['lotacao'] ?? '');

// Função para formatar datas ou definir NULL
function format_date_or_null($value) {
    return (!empty($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) ? "'$value'" : "NULL";
}

$data_inicio_probatorio = format_date_or_null($_POST['data_inicio_probatorio'] ?? null);
$data_concurso_rep = format_date_or_null($_POST['data_concurso_rep'] ?? null);
$data_concurso_supl = format_date_or_null($_POST['data_concurso_supl'] ?? null);

$ano_concurso_rep = isset($_POST['ano_concurso_rep']) && is_numeric($_POST['ano_concurso_rep']) ? (int) $_POST['ano_concurso_rep'] : "NULL";
$tipo_concurso_rep = sanitize($mysqli, $_POST['tipo_concurso_rep'] ?? '');

$ano_concurso_supl = isset($_POST['ano_concurso_supl']) && is_numeric($_POST['ano_concurso_supl']) ? (int) $_POST['ano_concurso_supl'] : "NULL";
$tipo_concurso_supl = sanitize($mysqli, $_POST['tipo_concurso_supl'] ?? '');

$tipo_recomendacao = sanitize($mysqli, $_POST['tipo_recomendacao'] ?? '');
$qualidade_funcionario = sanitize($mysqli, $_POST['qualidade_funcionario'] ?? '');
$formacao = sanitize($mysqli, $_POST['formacao'] ?? '');

$data_criacao = date('Y-m-d H:i:s');

// Validação por tipo de recrutamento
$validacao_falhou = false;
switch ($metodo) {
    case 'Recomendacao':
        if (!$tipo_recomendacao || !$qualidade_funcionario || !$formacao) {
            $validacao_falhou = "Preencha todos os campos obrigatórios para Recomendação.";
        }
        break;
    case 'Repescado':
        if ($data_concurso_rep == "NULL" || $ano_concurso_rep == "NULL" || !$tipo_concurso_rep) {
            $validacao_falhou = "Preencha todos os campos obrigatórios para Repescado.";
        }
        break;
    case 'Suplente':
        if ($data_concurso_supl == "NULL" || $ano_concurso_supl == "NULL" || !$tipo_concurso_supl) {
            $validacao_falhou = "Preencha todos os campos obrigatórios para Suplente.";
        }
        break;
}

if ($validacao_falhou) {
    echo "<script>alert('$validacao_falhou'); history.back();</script>";
    exit;
}

// Calcula fim do período probatório
$data_fim_probatorio = "NULL";
if ($data_inicio_probatorio !== "NULL") {
    $inicio = new DateTime(str_replace("'", "", $data_inicio_probatorio));
    $inicio->modify('+3 months');
    $data_fim_probatorio = "'".$inicio->format('Y-m-d')."'";
}

// Inserção no banco de dados
$sql = "INSERT INTO configuracoes_recrutamento (
    metodo, tipo_recomendacao, nome_usuario, cargo, lotacao,
    qualidade_funcionario, formacao,
    data_concurso_rep, ano_concurso_rep, tipo_concurso_rep,
    data_concurso_supl, ano_concurso_supl, tipo_concurso_supl,
    data_inicio_probatorio, data_fim_probatorio,
    outros, data_criacao
) VALUES (
    '$metodo', '$tipo_recomendacao', '$nome_usuario', '$cargo', '$lotacao',
    '$qualidade_funcionario', '$formacao',
    $data_concurso_rep, $ano_concurso_rep, '$tipo_concurso_rep',
    $data_concurso_supl, $ano_concurso_supl, '$tipo_concurso_supl',
    $data_inicio_probatorio, $data_fim_probatorio,
    '$outros', '$data_criacao'
)";

if ($mysqli->query($sql)) {
    $descricao_log = "Configuração de recrutamento salva para $nome_usuario via método: $metodo";
    $log_sql = "INSERT INTO log_recrutamento (usuario, data_hora, descricao) VALUES ('$nome_usuario', '$data_criacao', '$descricao_log')";
    $mysqli->query($log_sql);

    echo "<script>alert('Configuração salva com sucesso!'); location.href='dashboard_patrao11Recrutamento.php';</script>";
} else {
    echo "<script>alert('Erro ao salvar: " . $mysqli->error . "'); history.back();</script>";
}

$mysqli->close();
?>