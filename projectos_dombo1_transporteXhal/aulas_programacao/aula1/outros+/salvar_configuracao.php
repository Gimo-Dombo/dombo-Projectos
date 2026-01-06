<?php
include 'php/conexao.php';

$metodo = $_POST['metodo'] ?? '';
$outros = $_POST['outros'] ?? '';
$data_criacao = date('Y-m-d H:i:s');

$tipo_recomendacao = $_POST['tipo_recomendacao'] ?? null;
$qualidade_funcionario = $_POST['qualidade_funcionario'] ?? null;
$formacao = $_POST['formacao'] ?? null;

// Tratamento de datas: se vazio, insere NULL (sem aspas)
$data_concurso_rep = !empty($_POST['data_concurso_rep']) ? "'".$_POST['data_concurso_rep']."'" : "NULL";
$data_concurso_supl = !empty($_POST['data_concurso_supl']) ? "'".$_POST['data_concurso_supl']."'" : "NULL";

$ano_concurso_rep = $_POST['ano_concurso_rep'] ?? null;
$tipo_concurso_rep = $_POST['tipo_concurso_rep'] ?? null;

$ano_concurso_supl = $_POST['ano_concurso_supl'] ?? null;
$tipo_concurso_supl = $_POST['tipo_concurso_supl'] ?? null;

$nome_usuario = $_POST['nome_usuario'] ?? '';
$data_inicio_probatorio = $_POST['data_inicio_probatorio'] ?? null;
$data_fim_probatorio = $_POST['data_fim_probatorio'] ?? null;

// Data de criação está garantida como string formatada corretamente
$data_criacao = "'$data_criacao'";

$sql = "INSERT INTO configuracoes_recrutamento (
    metodo, tipo_recomendacao, qualidade_funcionario, formacao,
    data_concurso_rep, ano_concurso_rep, tipo_concurso_rep,
    data_concurso_supl, ano_concurso_supl, tipo_concurso_supl,
    outros, data_criacao
) VALUES (
    '$metodo', '$tipo_recomendacao', '$qualidade_funcionario', '$formacao',
    $data_concurso_rep, '$ano_concurso_rep', '$tipo_concurso_rep',
    $data_concurso_supl, '$ano_concurso_supl', '$tipo_concurso_supl',
    '$outros', $data_criacao
)";

if ($mysqli->query($sql)) {
    echo "<script>alert('Configuração salva com sucesso!'); location.href='dashboard_patrao11Recrutamento.php';</script>";
} else {
    echo "Erro ao salvar: " . $mysqli->error;
}
?>
