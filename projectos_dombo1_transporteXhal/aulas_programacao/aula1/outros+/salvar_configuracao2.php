<?php
include 'php/conexao.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $secao = $_POST['secao'];
    unset($_POST['secao']);

    foreach ($_POST as $chave => $valor) {
        $secao = mysqli_real_escape_string($mysqli, $secao);
        $chave = mysqli_real_escape_string($mysqli, $chave);
        $valor = mysqli_real_escape_string($mysqli, $valor);

        // Verifica se já existe
        $check = mysqli_query($mysqli, "SELECT * FROM configuracoes WHERE secao='$secao' AND chave='$chave'");
        if (mysqli_num_rows($check) > 0) {
            // Atualiza
            $sql = "UPDATE configuracoes_patrao SET valor='$valor' WHERE secao='$secao' AND chave='$chave'";
        } else {
            // Insere
            $sql = "INSERT INTO configuracoes_patrao (secao, chave, valor) VALUES ('$secao', '$chave', '$valor')";
        }
        mysqli_query($mysqli, $sql);
    }

    echo "OK";
} else {
    echo "Método inválido";
}
?>
