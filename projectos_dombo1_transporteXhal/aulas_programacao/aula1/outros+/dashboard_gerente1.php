<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Definir Promoção</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="estilo7b.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!--
    <style>
         h2 {
      text-align: center;
      color: #ffd700;
      margin-bottom: 30px;
    }

    form {
      background: rgba(255, 255, 255, 0.1);
      padding: 30px;
      border-radius: 15px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    select, input, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: none;
      margin-top: 5px;
      font-size: 15px;
    }

    select[multiple] {
      height: 120px;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      font-size: 16px;
      background-color: #ffd700;
      color: #000;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #ffcc00;
    </style> -->
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <span class="icon">🍽️</span>
        <span class="title">Restaurante & Bar</span>
    </div>
    <nav>
        <a href="#"><i class="lucide lucide-home"></i> Dashboard</a>
        <a href="#"><i class="lucide lucide-users"></i> Funcionários</a>
        <a href="#"><i class="lucide lucide-box"></i> Produtos</a>
        <a href="#"><i class="lucide lucide-file-bar-chart"></i> Relatórios</a>
        <a href="logout.php"><i class="lucide lucide-log-out"></i> Sair</a>
    </nav>
    <div class="theme-toggle">
        <label class="switch">
            <input type="checkbox" id="themeToggle">
            <span class="slider"></span>
        </label>
        <span>Tema Escuro</span>
    </div>
</div>


  <h2>Definir Promoção</h2>

  <form id="formPromocao" enctype="multipart/form-data">
    <label>Prato principal:</label>
    <select name="prato_id" required id="pratoPrincipal"></select>

    <label>Categoria:</label>
    <input type="text" name="categoria" required>

    <label>Descrição:</label>
    <textarea name="descricao" required></textarea>

    <label>Preço Original:</label>
    <input type="number" name="preco_original" step="0.01" required>

    <label>Preço Promocional:</label>
    <input type="number" name="preco_promocional" step="0.01" required>

    <label>Dias da Semana (opcional):</label>
    <select name="dias[]" multiple>
      <option value="Segunda">Segunda</option>
      <option value="Terça">Terça</option>
      <option value="Quarta">Quarta</option>
      <option value="Quinta">Quinta</option>
      <option value="Sexta">Sexta</option>
      <option value="Sábado">Sábado</option>
      <option value="Domingo">Domingo</option>
    </select>

    <label>Outros pratos acompanhantes (opcional):</label>
    <textarea name="acompanhantes"></textarea>

    <label>Imagem da promoção:</label>
<input type="file" name="imagem" id="imagem" accept="image/*" >

    <button type="submit">Salvar Promoção</button>
  </form>

  <div class="promo-lista">
    <h3>Promoções Existentes</h3>
    <div id="promocoesContainer"></div>
  </div>

  <script>
    $(document).ready(function () {
      // Carrega pratos no select
      function carregarPratos() {
        $.get('obter_pratos.php', function (dados) {
          $('#pratoPrincipal').html(dados);
        });
      }

      // Carrega promoções
      function carregarPromocoes() {
        $.get('listar_promocoes.php', function (html) {
          $('#promocoesContainer').html(html);
        });
      }

      // Ao enviar o formulário
      $('#formPromocao').on('submit', function (e) {
        e.preventDefault();
        $.post('salvar_promocao.php', $(this).serialize(), function (resposta) {
          alert(resposta);
          $('#formPromocao')[0].reset();
          carregarPromocoes();
        });
      });

      carregarPratos();
      carregarPromocoes();
    });

    $('#formPromocao').on('submit', function (e) {
  e.preventDefault();
  var formData = new FormData(this);

  $.ajax({
    url: 'salvar_promocao.php',
    type: 'POST',
    data: formData,
    contentType: false,
    processData: false,
    success: function (resposta) {
      alert(resposta);
      $('#formPromocao')[0].reset();
      carregarPromocoes();
    }
  });
});

    
  </script>

</body>
</html>
