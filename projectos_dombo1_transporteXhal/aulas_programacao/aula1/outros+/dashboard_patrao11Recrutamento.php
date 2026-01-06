<?php
include 'php/conexao.php';
include 'acesso.php';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Configuração de Recrutamento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        select, input[type="text"], input[type="date"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .hidden {
            display: none;
        }
        button {
            margin-top: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }
        .required::after {
            content: '*';
            color: red;
        }
    </style>
    <script>
        function mostrarCampos() {
            const metodo = document.getElementById('metodo').value;
            document.getElementById('campos-recomendacao').style.display = metodo === 'Recomendacao' ? 'block' : 'none';
            document.getElementById('campos-repescado').style.display = metodo === 'Repescado' ? 'block' : 'none';
            document.getElementById('campos-suplente').style.display = metodo === 'Suplente' ? 'block' : 'none';
        }
    </script>
</head>
<body>
<div class="container">
    <h1>Configurar Método de Recrutamento</h1>
    <form action="salvar_configuracao1.php" method="post">
        <label class="required" for="nome_usuario">Nome do Usuário</label>
        <input type="text" name="nome_usuario" required placeholder="Digite o nome do candidato">

        <label class="required">Data de Início do Período Probatório:</label>
        <input type="date" id="data_inicio_probatorio" name="data_inicio_probatorio" required>

        <label>Data de Fim do Período Probatório:</label>
        <input type="date" id="data_fim_probatorio" name="data_fim_probatorio" readonly>

        <label class="required" for="cargo">Cargo</label>
        <input type="text" name="cargo" placeholder="Ex: Analista de Sistemas" required>

        <label class="required" for="lotacao">Lotação</label>
        <input type="text" name="lotacao" placeholder="Ex: Departamento de TI" required>

        <label class="required" for="metodo">Método de Recrutamento</label>
        <select name="metodo" id="metodo" onchange="mostrarCampos()" required>
            <option value="">-- Selecione --</option>
            <option value="Concurso Publico">Concurso Público</option>
            <option value="Concurso Interno">Concurso Interno</option>
            <option value="Recomendacao">Recomendação</option>
            <option value="Avaliacao Documental">Avaliação Documental</option>
            <option value="Entrevista">Entrevista</option>
            <option value="Repescado">Repescado</option>
            <option value="Suplente">Suplente</option>
        </select>

        <div id="campos-recomendacao" class="hidden">
            <label class="required" for="tipo_recomendacao">Tipo de Recomendação</label>
            <select name="tipo_recomendacao">
                <option value="">-- Selecione --</option>
                <option value="Empresa">Empresa</option>
                <option value="Singular">Singular</option>
            </select>

            <label class="required" for="qualidade_funcionario">Qualidade do Funcionário</label>
            <input type="text" name="qualidade_funcionario" placeholder="Ex: Dedicado, Responsável">

            <label class="required" for="formacao">Formação Acadêmica</label>
            <input type="text" name="formacao" placeholder="Ex: Licenciatura em TI">
        </div>

        <div id="campos-repescado" class="hidden">
            <label class="required" for="data_concurso_rep">Data do Concurso</label>
            <input type="date" name="data_concurso_rep">

            <label class="required" for="ano_concurso_rep">Ano do Concurso</label>
            <input type="text" name="ano_concurso_rep">

            <label class="required" for="tipo_concurso_rep">Tipo de Concurso</label>
            <select name="tipo_concurso_rep">
                <option value="">-- Selecione --</option>
                <option value="Publico">Público</option>
                <option value="Interno">Interno</option>
            </select>
        </div>

        <div id="campos-suplente" class="hidden">
            <label class="required" for="data_concurso_supl">Data do Concurso</label>
            <input type="date" name="data_concurso_supl">

            <label class="required" for="ano_concurso_supl">Ano do Concurso</label>
            <input type="text" name="ano_concurso_supl">

            <label class="required" for="tipo_concurso_supl">Tipo de Concurso</label>
            <select name="tipo_concurso_supl">
                <option value="">-- Selecione --</option>
                <option value="Publico">Público</option>
                <option value="Interno">Interno</option>
            </select>
        </div>

        <label for="outros">Observações</label>
        <textarea name="outros" rows="3" placeholder="Outras informações relevantes..."></textarea>

        <button type="submit">Salvar Configuração</button>
    </form>

    <p style="margin-top:20px;"><a href="listar_cadastroRerutamento.php">&larr; Ver Informações de Recrutamento</a></p>
</div>

<script>
document.getElementById('data_inicio_probatorio').addEventListener('change', function () {
    const dataInicio = new Date(this.value);
    if (!isNaN(dataInicio)) {
        const dataFim = new Date(dataInicio);
        dataFim.setMonth(dataFim.getMonth() + 3);

        const ano = dataFim.getFullYear();
        const mes = String(dataFim.getMonth() + 1).padStart(2, '0');
        const dia = String(dataFim.getDate()).padStart(2, '0');

        document.getElementById('data_fim_probatorio').value = `${ano}-${mes}-${dia}`;
    }
});
</script>

</body>
</html>
