<?php
include __DIR__ . '/../php/conexao.php';

$prato_id = $_POST['prato_id'] ?? null;
$categoria = $_POST['categoria'] ?? null;
$ingredientes = $_POST['ingrediente_id'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];

if (!$prato_id || !$categoria || count($ingredientes) !== count($quantidades)) {
    die("Dados inválidos.");
}

// Apagar registros antigos
if ($categoria === 'Lanche/Sanduíche') {
    $mysqli->query("DELETE FROM lanches_personalizados WHERE prato_id = $prato_id");
} else {
    $mysqli->query("DELETE FROM ingredientes_prato WHERE prato_id = $prato_id");
}

// Inserir atualizados
for ($i = 0; $i < count($ingredientes); $i++) {
    $id_ingrediente = intval($ingredientes[$i]);
    $qtd = floatval($quantidades[$i]);

    if ($categoria === 'Lanche/Sanduíche') {
        $sql = "INSERT INTO lanches_personalizados (prato_id, ingrediente_id, quantidade_por_unidade)
                VALUES ($prato_id, $id_ingrediente, $qtd)";
    } else {
        $sql = "INSERT INTO ingredientes_prato (prato_id, ingrediente_id, quantidade_por_panela)
                VALUES ($prato_id, $id_ingrediente, $qtd)";
    }

    $mysqli->query($sql);
}

echo "Ingredientes atualizados com sucesso. <a href='javascript:history.back()'>Voltar</a>";
?>
<script>
    // Adiciona um evento de clique ao botão "Salvar Alterações"
    document.querySelector('button[type="submit"]').addEventListener('click', function() {
        // Exibe uma mensagem de confirmação
        if (!confirm("Você tem certeza que deseja salvar as alterações?")) {
            event.preventDefault(); // Cancela o envio do formulário
        }
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Adiciona um novo ingrediente
        $('#adicionar-ingrediente').click(function() {
            $('#ingredientes-lista').append(`
                <div class="linha-ingrediente">
                    <select name="ingrediente_id[]">
                        <?php foreach ($ingredientes as $ing): ?>
                            <option value="<?= $ing['id'] ?>"><?= $ing['nome_produto'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="quantidade[]" step="0.01" required>
                    <span><?= $categoria === 'Lanche/Sanduíche' ? 'por unidade' : 'por panela' ?></span>
                </div>
            `);
        });
    }); 
</script>
<style>
    .linha-ingrediente {
        margin-bottom: 10px;
    }
    #adicionar-ingrediente {
        margin-top: 10px;
        padding: 5px 10px;
        background-color: #007BFF;
        color: white;
        border: none;
        cursor: pointer;
    }
    #adicionar-ingrediente:hover {
        background-color: #0056b3;
    }
</style>
<button id="adicionar-ingrediente">Adicionar Ingrediente</button>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Adiciona um novo ingrediente
        $('#adicionar-ingrediente').click(function() {
            $('#ingredientes-lista').append(`
                <div class="linha-ingrediente">
                    <select name="ingrediente_id[]">
                        <?php foreach ($ingredientes as $ing): ?>
                            <option value="<?= $ing['id'] ?>"><?= $ing['nome_produto'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="quantidade[]" step="0.01" required>
                    <span><?= $categoria === 'Lanche/Sanduíche' ? 'por unidade' : 'por panela' ?></span>
                </div>
            `);
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<script>
    $(document).ready(function() {
        // Adiciona um novo ingrediente
        $('#adicionar-ingrediente').click(function() {
            $('#ingredientes-lista').append(`
                <div class="linha-ingrediente">
                    <select name="ingrediente_id[]">
                        <?php foreach ($ingredientes as $ing): ?>
                            <option value="<?= $ing['id'] ?>"><?= $ing['nome_produto'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="quantidade[]" step="0.01" required>
                    <span><?= $categoria === 'Lanche/Sanduíche' ? 'por unidade' : 'por panela' ?></span>
                </div>
            `);
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
