$(document).ready(function () {
    // Função para carregar os itens do cardápio
    function carregarCardapio() {
      $.getJSON("/../obter_cardapio.php", function (dados) {
        $("#lista_cardapio").empty();
        $("#selectUpdateCardapio").empty().append('<option value="">Selecione um prato</option>');
  
        dados.forEach(item => {
          $("#lista_cardapio").append(`
            <div class="item-cardapio">
              <img src="data:image/jpeg;base64,${item.imagem}" alt="${item.nome}" />
              <h3>${item.nome}</h3>
              <p><strong>Categoria:</strong> ${item.categoria}</p>
              <p>${item.descricao}</p>
            </div>
          `);
  
          // Popular o select de atualização
          $("#selectUpdateCardapio").append(`<option value="${item.id}" data-nome="${item.nome}" data-descricao="${item.descricao}" data-categoria="${item.categoria}">${item.nome}</option>`);
        });
      });
    }
  
    // Carrega os dados ao iniciar
    carregarCardapio();
  
    // Enviar formulário de cardápio do dia
    $("#formCardapioDia").submit(function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      $.ajax({
        url: "/../inserir_cardapio.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          alert(res);
          $("#formCardapioDia")[0].reset();
          carregarCardapio();
        },
        error: function () {
          alert("Erro ao inserir o cardápio.");
        }
      });
    });
  
    // Enviar formulário de cardápio do bar
    $("#formCardapioBar").submit(function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      $.ajax({
        url: "/../inserir_bar.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          alert(res);
          $("#formCardapioBar")[0].reset();
          carregarCardapio();
        },
        error: function () {
          alert("Erro ao inserir no menu do bar.");
        }
      });
    });
  
    // Preencher campos ao selecionar prato no select
    $("#selectUpdateCardapio").change(function () {
      const option = $(this).find("option:selected");
      const id = option.val();
      const nome = option.data("nome");
      const descricao = option.data("descricao");
      const categoria = option.data("categoria");
  
      $("#update_id").val(id);
      $("#update_nome").val(nome);
      $("#update_descricao").val(descricao);
      $("#update_categoria").val(categoria);
    });
  
    // Atualizar prato do dia
    $("#formAtualizaCardapioDia").submit(function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      $.ajax({
        url: "/../atualizar_cardapio.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (res) {
          $("#updateMessage").html(res);
          carregarCardapio();
          $("#formAtualizaCardapioDia")[0].reset();
        },
        error: function () {
          $("#updateMessage").html("Erro ao atualizar o prato.");
        }
      });
    });

    // Preencher select de pratos do dia
  $.ajax({
    url: "/../buscar_cardapio_dia.php",
    method: "GET",
    dataType: "json",
    success: function (dados) {
      let select = $("#selectUpdateCardapio");
      select.empty().append('<option value="">Selecione um prato</option>');
      dados.forEach(function (item) {
        select.append(`<option value="${item.id}">${item.nome}</option>`);
      });
    }
  });

  // Preencher select do bar (caso queira implementar também)
  $.ajax({
    url: "/../buscar_cardapio_bar.php",
    method: "GET",
    dataType: "json",
    success: function (dados) {
      let select = $("#selectUpdateBar"); // Crie este select no HTML se necessário
      select.empty().append('<option value="">Selecione uma bebida</option>');
      dados.forEach(function (item) {
        select.append(`<option value="${item.id}">${item.nome}</option>`);
      });
    }
  });

   // Buscar itens do bar
  /* $.getJSON("buscar_cardapio_bar.php", function (dados) {
    let select = $("#selectUpdateBar");
    select.empty().append('<option value="">Selecione uma bebida</option>');
    dados.forEach(item => {
      select.append(`<option value="${item.id}">${item.nome}</option>`);
    });
  }); */

  // Função para carregar os itens do cardápio
  function carregarCardapioBar() {
    $.getJSON("/../buscar_cardapio_bar.php", function (dados) {
      $("#lista_bar").empty();
      $("#selectUpdateBar").empty().append('<option value="">Selecione uma bebida </option>');

      dados.forEach(item => {
        $("#lista_bar").append(`
          <div class="item-bar">
            <img src="data:image/jpeg;base64,${item.imagem}" alt="${item.nome}" />
            <h3>${item.nome}</h3>
            <p><strong>Categoria:</strong> ${item.categoria}</p>
            <p>${item.descricao}</p>
          </div>
        `);

        // Popular o select de atualização
        $("#selectUpdateBar").append(`<option value="${item.id}" data-nome="${item.nome}" data-descricao="${item.descricao}" data-categoria="${item.categoria}">${item.nome}</option>`);
      });
    });
  }
   // Carrega os dados ao iniciar
   carregarCardapioBar();

  // Ao selecionar item, buscar dados completos
  $('#selectUpdateBar').on('change', function () {
    const id = $(this).val();
    if (id) {
      $.getJSON("/../buscar_dados_bar.php", { id: id }, function (dados) {
        $('#categoria').val(dados.categoria);
        $('#nome').val(dados.nome);
        $('#descricao').val(dados.descricao);
      });
    }
  });

  // Enviar atualização
  $('#formAtualizarBar').on('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
      url: 'atualizar_bar.php',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (resposta) {
        $('#mensagem').html(resposta);
      }
    });
  });

  });
  