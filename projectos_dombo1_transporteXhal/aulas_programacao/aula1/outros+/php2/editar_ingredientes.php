<?php
include __DIR__ . '/../php/conexao.php';

$prato_id = $_GET['prato_id'] ?? null;
$categoria = $_GET['categoria'] ?? null;

if (!$prato_id || !$categoria) {
    die("Prato ou categoria não informado.");
}

// Buscar nome do prato
$prato_sql = "SELECT nome FROM cardapio_dia WHERE id = $prato_id";
$prato_result = $mysqli->query($prato_sql);
$nome_prato = $prato_result->fetch_assoc()['nome'] ?? 'Prato Desconhecido';

// Buscar todos ingredientes do estoque
$ingredientes = [];
$res = $mysqli->query("SELECT id, nome_produto FROM estoque");
while ($row = $res->fetch_assoc()) {
    $ingredientes[] = $row;
}

// Buscar ingredientes já cadastrados
$ingredientes_prato = [];
if ($categoria === 'Lanche/Sanduíche') {
    $sql = "SELECT ingrediente_id, quantidade_por_unidade AS qtd FROM lanches_personalizados WHERE prato_id = $prato_id";
} else {
    $sql = "SELECT ingrediente_id, quantidade_por_panela AS qtd FROM ingredientes_prato WHERE prato_id = $prato_id";
}
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $ingredientes_prato[] = $row;
}
?>

<h2>Editar Ingredientes para o prato: <?= $nome_prato ?> (<?= $categoria ?>)</h2>

<form method="POST" action="salvar_edicao_ingredientes.php">
  <input type="hidden" name="prato_id" value="<?= $prato_id ?>">
  <input type="hidden" name="categoria" value="<?= $categoria ?>">

  <div id="ingredientes-lista">
    <?php foreach ($ingredientes_prato as $item): ?>
    <div class="linha-ingrediente">
      <select name="ingrediente_id[]">
        <?php foreach ($ingredientes as $ing): ?>
          <option value="<?= $ing['id'] ?>" <?= $ing['id'] == $item['ingrediente_id'] ? 'selected' : '' ?>>
            <?= $ing['nome_produto'] ?>
          </option>
        <?php endforeach; ?>
      </select>

      <input type="number" name="quantidade[]" value="<?= $item['qtd'] ?>" step="0.01" required>
      <span><?= $categoria === 'Lanche/Sanduíche' ? 'por unidade' : 'por panela' ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <button type="submit">Salvar Alterações</button>
</form>

<style>
.linha-ingrediente {
  margin-bottom: 10px;
}
</style>
