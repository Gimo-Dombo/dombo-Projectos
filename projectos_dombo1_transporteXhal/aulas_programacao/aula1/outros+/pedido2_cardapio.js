$(document).ready(function () {
  const precos = {
    pratos: { 'Frango': 350, 'Churrasco': 400 },
    bebidas: { 'Coca': 150, 'Sprite': 140 }
  };

  function calcularTotais() {
    let totalItens = 0, precoTotal = 0;

    $("#tabelaPedidos tbody tr").each(function () {
      totalItens++;
      let preco = parseFloat($(this).find(".td-preco").text().replace(" MZN", "")) || 0;
      precoTotal += preco;
    });

    $("#totalItens").text(totalItens);
    $("#precoTotal").text(precoTotal.toFixed(2) + " MZN");
  }

  $("#adicionarPedido").click(function () {
    const mesaNome = $("#mesa_nome").val().trim();
    const mesaNumero = $("#mesa_numero").val().trim();
    const prato = $("#selectUpdateCardapio option:selected").text();
    const bebida = $("#selectUpdateBar option:selected").text();

    if (!mesaNome || !mesaNumero || !prato || !bebida) {
      alert("Preencha todos os campos e selecione um prato e uma bebida.");
      return;
    }

    let preco = 0;
    for (let key in precos.pratos) if (prato.includes(key)) preco += precos.pratos[key];
    for (let key in precos.bebidas) if (bebida.includes(key)) preco += precos.bebidas[key];

    const linha = `
      <tr>
        <td class="td-mesa-nome">${mesaNome}</td>
        <td class="td-mesa-numero">${mesaNumero}</td>
        <td class="td-prato">${prato}</td>
        <td class="td-bebida">${bebida}</td>
        <td class="td-preco">${preco.toFixed(2)} MZN</td>
        <td><button type="button" class="btn-remover">Remover</button></td>
      </tr>
    `;
    $("#tabelaPedidos tbody").append(linha);
    calcularTotais();
  });

  $(document).on("click", ".btn-remover", function () {
    $(this).closest("tr").remove();
    calcularTotais();
  });

  $("#limparPedido").click(function () {
    $("#tabelaPedidos tbody").empty();
    calcularTotais();
  });

  // Preenche campos com dados da mesa selecionada
  window.preencherCampos = function () {
    const mesa = $("#mesa option:selected");
    $("#mesa_nome").val(mesa.data("nome") || "");
    $("#mesa_numero").val(mesa.data("numero") || "");
  };
});
// Função para preencher os campos de mesa ao selecionar uma opção
  window.preencherCampos = function () {
    const mesaSelecionada = $("#mesa option:selected");
    $("#mesa_nome").val(mesaSelecionada.data("nome") || "");
    $("#mesa_numero").val(mesaSelecionada.data("numero") || "");
  } ;
    // Preencher select de mesas
    $.ajax({
        url: "buscar_mesas.php",
        method: "GET",
        dataType: "json",
        success: function (dados) {
            let select = $("#mesa");
            select.empty().append('<option value="">Selecione uma mesa</option>');
            dados.forEach(function (mesa) {
            select.append(`<option value="${mesa.id}" data-nome="${mesa.nome}" data-numero="${mesa.numero}">${mesa.nome} - ${mesa.numero}</option>`);
            });
        },
        error: function () {
            alert("Erro ao carregar mesas.");
        }
        }); 
// Preencher select de pratos do cardápio
$.ajax({    
    url: "buscar_cardapio_dia.php",
    method: "GET",
    dataType: "json",
    success: function (dados) {
        let select = $("#selectUpdateCardapio");
        select.empty().append('<option value="">Selecione um prato</option>');
        dados.forEach(function (item) {
            select.append(`<option value="${item.id}">${item.nome}</option>`);
        });
    },
    error: function () {
        alert("Erro ao carregar pratos do cardápio.");
    }
}); 
// Preencher select de bebidas do bar
$.ajax({    
    url: "buscar_cardapio_bar.php",
    method: "GET",
    dataType: "json",
    success: function (dados) {
        let select = $("#selectUpdateBar");
        select.empty().append('<option value="">Selecione uma bebida</option>');
        dados.forEach(function (item) {
            select.append(`<option value="${item.id}">${item.nome}</option>`);
        });
    },
    error: function () {
        alert("Erro ao carregar bebidas do bar.");
    }
});     
// Função para carregar os itens do cardápio do bar
function carregarCardapioBar() {
    $.getJSON("buscar_cardapio_bar.php", function (dados) {
        $("#lista_bar").empty();
        $("#selectUpdateBar").empty().append('<option value="">Selecione uma bebida</option>');
    
        dados.forEach(item => {
        $("#lista_bar").append(`
            <div class="item-bar">
            <span>${item.nome} - ${item.preco} MZN</span>
            </div>
        `);
        $("#selectUpdateBar").append(`<option value="${item.id}">${item.nome}</option>`);
        });
    });
    }       
// Chamar a função para carregar os itens do bar ao carregar a página
$(document).ready(function() {
    carregarCardapioBar();
}); 
// Função para carregar os itens do cardápio do dia
function carregarCardapioDia() {    
    $.getJSON("buscar_cardapio_dia.php", function (dados) {
        $("#lista_cardapio").empty();
        $("#selectUpdateCardapio").empty().append('<option value="">Selecione um prato</option>');
    
        dados.forEach(item => {
        $("#lista_cardapio").append(`
            <div class="item-cardapio">
            <span>${item.nome} - ${item.preco} MZN</span>
            </div>
        `);
        $("#selectUpdateCardapio").append(`<option value="${item.id}">${item.nome}</option>`);
        });
    });
}
// Chamar a função para carregar os itens do cardápio ao carregar a página
$(document).ready(function() {
    carregarCardapioDia();
});