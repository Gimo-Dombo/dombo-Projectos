<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro de Usuários</title>
<link rel="stylesheet" href="estilo126.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
/* Estilo geral */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f4f9;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    padding: 20px;
}

.container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 600px;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
    font-size: 28px;
}

label {
    font-weight: 600;
    margin-top: 15px;
    display: block;
    color: #555;
}

input, select {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: all 0.3s ease;
}

input:hover, select:hover {
    border-color: #007bff;
    transform: scale(1.02);
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
}

input:focus, select:focus {
    border-color: #007bff;
    outline: none;
    transform: scale(1.02);
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    border: none;
    background-color: #007bff;
    color: white;
    font-size: 18px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

button:hover {
    background-color: #0056b3;
    transform: scale(1.02);
}

.text-center {
    text-align: center;
    margin-top: 15px;
}

.text-center a {
    text-decoration: none;
    color: #007bff;
    font-weight: 500;
    transition: color 0.3s ease;
}

.text-center a:hover {
    color: #0056b3;
    text-decoration: underline;
}

#idade {
    font-weight: bold;
    color: #007bff;
}

.form-group {
    margin-bottom: 20px;
    transition: transform 0.3s ease;
}

.form-group:hover {
    transform: translateY(-5px);
}

@media (max-width: 768px) {
    .container {
        padding: 20px;
        max-width: 90%;
    }

    h1 {
        font-size: 24px;
    }

    input, select {
        font-size: 14px;
    }

    button {
        font-size: 16px;
        padding: 12px;
    }
}
</style>
</head>
<body>
    <main class="container">
        <section>
            <h1>Cadastro de Usuários</h1>
            <form id="form-cadastro-usuario" method="POST" action="cadastro_utilizadores.php">
                <!-- Campos existentes omitidos para brevidade -->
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

                <!-- Campos existentes omitidos para brevidade -->

                <button type="submit">Cadastrar</button>
            </form>
        </section>

        <section class="text-center">
            <p>Já tem uma conta? <a href="login22.php">Faça login</a></p>
        </section>
    </main>

    <script>
    $(document).ready(function() {
    const localizacao = {
        "Mocambique": {
            "Maputo Cidade": {
                "Cidade de Maputo": {
                    "Distrito Municipal KaMpfumu": ["Alto Maé A", "Alto Maé B", "Central A", "Central B", "Central C", "Coop", "Malhangalene A", "Malhangalene B", "Polana-Cimento A", "Polana-Cimento B", "Sommerschield"],
                    "Distrito Municipal Nlhamankulu": ["Aeroporto A", "Aeroporto B", "Chamanculo A", "Chamanculo B", "Chamanculo C", "Chamanculo D", "Malanga", "Minkadjuine", "Munhuana", "Unidade 7", "Xipamanine"],
                    "Distrito Municipal KaMaxakeni": ["Bairro E", "Bairro F"],
                    "Distrito Municipal 3": ["Mafalala", "Maxaquene A", "Maxaquene B", "Maxaquene C", "Maxaquene D", "Polana Caniço A", "Polana Caniço B", "Urbanização"],
                    "Distrito Municipal KaMavota": ["3 de Fevereiro", "Albazine", "Costa do Sol", "F.P.L.M.", "Ferroviário", "Hulene A", "Hulene B", "Laulane", "Mahotas", "Mavalane A", "Mavalane B"]
                },
                "Maputo Cidade adiante": {
                    "Distrito Municipal KaTembe": ["Inguide", "Incassane", "Guachene", "Chali", "Chamissava"],
                    "Distrito Municipal KaNyaka": ["Ribzwene", "Inguane", "Nhanquene"]
                }
            },
            "Maputo Provincia": {
                "Posto Administrativo Boane": {
                    "Distrito de Boane": ["Vila de Boane", "Eduardo Mondlane", "Gueguegue"],
                    "Distrito Magude": ["Bairro G", "Bairro H"],
                    "Distrito Manhiça": ["Bairro G", "Bairro H"],
                    "Distrito Marracuene": ["Bairro G", "Bairro H"],
                    "Distrito Matola": ["Bairro G", "Bairro H"],
                    "Distrito Matutuíne": ["Bairro G", "Bairro H"],
                    "Distrito Moamba": ["Bairro G", "Bairro H"],
                    "Distrito Namaacha": ["Bairro G", "Bairro H"]

                   

                },
                "Posto Administrativo de Matola-Rio": {
                    "Matola-Rio Sede": ["Bairro G", "Bairro H"]


                },
                
            
                " Distrito de Marracuene": {
                    " Posto Administrativo de Machubo": ["Macandza", "Thaula"],
                    " Posto Administrativo de Marracuene": ["Vila de Marracuene", "Marracuene", "Michafutene", "Nhomgonhama"]


                },
            },
            "Gaza": {
                "Xai-xai": {
                    "Distrito Municipal 5": ["Bairro I", "Bairro J"]
                }
            }
        },
        "Africa do Sul": {
            "Gauteng": {
                "Joanesburg": {
                    "Distrito Municipal 6": ["Bairro K", "Bairro L"]
                }
            },
            "Pretoria": {
                "Pretoria City": {
                    "Distrito Municipal 7": ["Bairro M", "Bairro N"]
                }
            }
        }
    };

    // Atualizar províncias com base no país selecionado
    $("#pais").on("change", function() {
        const paisSelecionado = $(this).val();
        const provincias = localizacao[paisSelecionado] || {};

        $("#provincia").empty().append('<option value="">Selecione uma província</option>');
        $("#cidade").empty().append('<option value="">Selecione uma cidade</option>');
        $("#distrito_municipal").empty().append('<option value="">Selecione um distrito municipal</option>');
        $("#bairro").empty().append('<option value="">Selecione um bairro</option>');

        $.each(provincias, function(provincia, cidades) {
            $("#provincia").append(new Option(provincia, provincia));
        });
    });

    // Atualizar cidades ou postos administrativos com base na província selecionada
    $("#provincia").on("change", function() {
        const paisSelecionado = $("#pais").val();
        const provinciaSelecionada = $(this).val();
        const cidades = localizacao[paisSelecionado][provinciaSelecionada] || {};

        $("#cidade").empty().append('<option value="">Selecione uma cidade</option>');
        $("#distrito_municipal").empty().append('<option value="">Selecione um distrito municipal</option>');
        $("#bairro").empty().append('<option value="">Selecione um bairro</option>');

        if (provinciaSelecionada === "Maputo Provincia") {
            // Se for Maputo Província, carregar postos administrativos
            $.each(cidades, function(posto, distritos) {
                $("#cidade").append(new Option(posto, posto));
            });
        } else {
            // Para outras províncias, carregar cidades diretamente
            $.each(cidades, function(cidade, distritos) {
                $("#cidade").append(new Option(cidade, cidade));
            });
        }
    });

    // Atualizar distritos municipais com base na cidade ou posto administrativo selecionado
    $("#cidade").on("change", function() {
        const paisSelecionado = $("#pais").val();
        const provinciaSelecionada = $("#provincia").val();
        const cidadeSelecionada = $(this).val();
        const distritos = localizacao[paisSelecionado][provinciaSelecionada][cidadeSelecionada] || {};

        $("#distrito_municipal").empty().append('<option value="">Selecione um distrito municipal</option>');
        $("#bairro").empty().append('<option value="">Selecione um bairro</option>');

        $.each(distritos, function(distrito, bairros) {
            $("#distrito_municipal").append(new Option(distrito, distrito));
        });
    });

    // Atualizar bairros com base no distrito municipal selecionado
    $("#distrito_municipal").on("change", function() {
        const paisSelecionado = $("#pais").val();
        const provinciaSelecionada = $("#provincia").val();
        const cidadeSelecionada = $("#cidade").val();
        const distritoSelecionado = $(this).val();
        const bairros = localizacao[paisSelecionado][provinciaSelecionada][cidadeSelecionada][distritoSelecionado] || [];

        $("#bairro").empty().append('<option value="">Selecione um bairro</option>');
        $.each(bairros, function(index, bairro) {
            $("#bairro").append(new Option(bairro, bairro));
        });
    });

    
    // Exibir o campo de "Tipo de Carta" para motoristas
    $("#tipo_usuario").on("change", function() {
        const tipo = $(this).val();
        if (tipo === "motorista") {
            $("#tipo_carta_container").show();
        } else {
            $("#tipo_carta_container").hide();
        }
    });

    // Calcular idade com base na data de nascimento
    $("#data_nascimento").on("change", function() {
        const dataNascimento = new Date($(this).val());
        const hoje = new Date();
        const idade = hoje.getFullYear() - dataNascimento.getFullYear();
        const mes = hoje.getMonth() - dataNascimento.getMonth();
        if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
            idade--;
        }
        $("#idade").text(idade);
    });

    // Validação de senha
    $("#form-cadastro-usuario").on("submit", function(event) {
        const senha = $("#senha").val();
        const confirmarSenha = $("#confirmar_senha").val();

        if (senha !== confirmarSenha) {
            alert("As senhas não coincidem.");
            event.preventDefault();
        }
    });
});
    </script>
</body>
</html>