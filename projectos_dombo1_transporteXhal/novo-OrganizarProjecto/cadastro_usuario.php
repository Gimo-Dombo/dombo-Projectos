<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="estilo002.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="cadastro_usuario3.js"></script>
</head>
<body>
    <main class="container">
        <section>
            <h1>Cadastro de Usuários</h1>
            <form id="form-cadastro-usuario" method="POST" action="cadastro_utilizadores.php">
                <!-- Campos do formulário -->
                <div class="form-group">
                    <label for="tipo_usuario">Tipo de Usuário:</label>
                    <select id="tipo_usuario" name="tipo_usuario" required>
                        <option value="passageiro">Passageiro</option>
                        <option value="proprietario">Proprietário</option>
                        <option value="motorista">Motorista</option>
                        <option value="cobrador">Cobrador</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <!-- Outros campos do formulário -->

                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="form-group">
                    <label for="nome_utilizador">Nome de Usuário:</label>
                    <input type="text" id="nome_utilizador" name="nome_utilizador" placeholder="Ex.: joao123" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="data_nascimento">Data de Nascimento:</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" required>
                    <p>Idade: <span id="idade">0</span> anos</p>
                </div>

                <div class="form-group">
                    <label for="genero">Gênero:</label>
                    <select id="genero" name="genero" required>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Outros">Outros</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pais">País:</label>
                    <select id="pais" name="pais" required>
                        <option value="">Selecione um país</option>
                        <option value="Mocambique">Moçambique</option>
                        <option value="Africa do Sul">África do Sul</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="provincia">Província:</label>
                    <select id="provincia" name="provincia" required>
                        <option value="">Selecione uma província</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cidade">Cidade:</label>
                    <select id="cidade" name="cidade" required>
                        <option value="">Selecione uma cidade</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="posto_administrativo">Posto Administrativo:</label>
                    <select id="posto_administrativo" name="posto_administrativo">
                        <option value="">Selecione um posto administrativo</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="distrito_municipal">Distrito Municipal:</label>
                    <select id="distrito_municipal" name="distrito_municipal" required>
                        <option value="">Selecione um distrito municipal</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bairro">Bairro:</label>
                    <select id="bairro" name="bairro" required>
                        <option value="">Selecione um bairro</option>
                    </select>
                </div>

                <div id="tipo_carta_container" style="display: none;">
                    <label for="tipo_carta">Tipo de Carta:</label>
                    <select id="tipo_carta" name="tipo_carta">
                        <option value="">Selecione o tipo de carta</option>
                        <option value="Profissional">Profissional</option>
                        <option value="Publico">Público</option>
                        <option value="Ligeiro-Pesado">Ligeiro-Pesado</option>
                        <option value="Ligeiro">Ligeiro</option>
                        <option value="Cargas-Perigosas">Cargas Perigosas</option>
                    </select>
                </div>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>

                <label for="confirmar_senha">Confirmar Senha:</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" required>

                <button type="submit">Cadastrar</button>
            </form>
        </section>
    </main>
</body>
</html>