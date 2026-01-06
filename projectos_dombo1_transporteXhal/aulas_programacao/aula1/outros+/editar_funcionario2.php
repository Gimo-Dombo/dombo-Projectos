<?php
include 'php/conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $cargo = $_POST['cargo'] ?? '';

    if ($id) {
        $sql = "UPDATE usuarios SET nome='$nome', email='$email', celular='$telefone', cargo='$cargo' WHERE id='$id'";
        if (mysqli_query($mysqli, $sql)) {
            echo "Funcionário atualizado!";
        } else {
            echo "Erro ao atualizar funcionário: " . mysqli_error($mysqli);
        }
    } else {
        echo "ID do funcionário não fornecido.";
    }
} else {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = intval($_GET['id']);
        $sql = "SELECT * FROM usuarios WHERE id='$id'";
        $resultado = mysqli_query($mysqli, $sql);
        $dados = mysqli_fetch_assoc($resultado);

        if ($dados) {
?>
            <h2>Editar Funcionário</h2>
            <form method="POST" action="editar_funcionario.php">
                <input type="hidden" name="id" value="<?= $dados['id'] ?>">

                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" value="<?= $dados['nome'] ?>" required><br><br>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?= $dados['email'] ?>" required><br><br>

                <label for="telefone">Telefone:</label>
                <input type="text" name="telefone" id="telefone" value="<?= $dados['celular'] ?>" required><br><br>

                <label for="cargo">Cargo:</label>
                <input type="text" name="cargo" id="cargo" value="<?= $dados['cargo'] ?>" required><br><br>

                <input type="submit" value="Salvar alterações">
            </form>
<?php
        } else {
            echo "Funcionário não encontrado.";
        }
    } else {
        echo "ID inválido ou não fornecido.";
    }
}
?>
