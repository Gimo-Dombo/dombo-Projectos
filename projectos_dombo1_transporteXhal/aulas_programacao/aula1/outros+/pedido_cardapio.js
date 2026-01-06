$(document).ready(function () {
    $.getJSON("carregar_opcoes.php", function (data) {
      data.pratos.forEach(function (item) {
        $("#selectUpdateCardapio").append(`<option value="${item.nome}" data-preco="${item.preco}">${item.nome} - ${item.preco} MZN</option>`);
      });
      data.bebidas.forEach(function (item) {
        $("#selectUpdateBar").append(`<option value="${item.nome}" data-preco="${item.preco}">${item.nome} - ${item.preco} MZN</option>`);
      });
    });
  
    let pedidosPorMesa = {};
  
    function atualizarTabelaPedidos() {
      let tbody = "";
      let totalGeral = 0;
      let totalItens = 0;
  
      for (let mesa in pedidosPorMesa) {
        let pedidos = pedidosPorMesa[mesa];
        let totalMesa = 0;
  
        pedidos.forEach((p, i) => {
          tbody += `
            <tr data-mesa="${mesa}" data-index="${i}">
              <td>${p.nome_mesa}</td>
              <td>${p.numero_mesa}</td>
              <td>${p.prato || '-'}</td>
              <td>${p.bebida || '-'}</td>
              <td>${p.preco.toFixed(2)} MZN</td>
              <td><button type="button" class="remover">Remover</button></td>
            </tr>
          `;
          totalMesa += p.preco;
          totalItens++;
        });
  
        tbody += `
          <tr class="resumo-mesa" style="background:#eee">
            <td colspan="4"><strong>Total da Mesa ${mesa}</strong></td>
            <td colspan="2"><strong>${totalMesa.toFixed(2)} MZN</strong></td>
          </tr>
        `;
  
        totalGeral += totalMesa;
      }
  
      $("#tabelaPedidos tbody").html(tbody);
      $("#totalItens").text(totalItens);
      $("#precoTotal").text(totalGeral.toFixed(2) + " MZN");
    }
  
    $("#adicionarPedido").click(function () {
      const nomeMesa = $("#mesa_nome").val().trim();
      const numeroMesa = $("#mesa_numero").val().trim();
      const mesaKey = `${nomeMesa}_${numeroMesa}`;
      const prato = $("#selectUpdateCardapio").val();
      const bebida = $("#selectUpdateBar").val();
      const precoPrato = parseFloat($("#selectUpdateCardapio option:selected").data("preco") || 0);
      const precoBebida = parseFloat($("#selectUpdateBar option:selected").data("preco") || 0);
      const preco = precoPrato + precoBebida;
  
      if (!nomeMesa || !numeroMesa || (!prato && !bebida)) {
        alert("Preencha todos os campos necessários.");
        return;
      }
  
      if (!pedidosPorMesa[mesaKey]) pedidosPorMesa[mesaKey] = [];
  
      pedidosPorMesa[mesaKey].push({
        nome_mesa: nomeMesa,
        numero_mesa: numeroMesa,
        prato: prato,
        bebida: bebida,
        preco: preco
      });
  
      atualizarTabelaPedidos();
    });
  
    $(document).on("click", ".remover", function () {
      const row = $(this).closest("tr");
      const mesa = row.data("mesa");
      const index = row.data("index");
  
      if (pedidosPorMesa[mesa]) {
        pedidosPorMesa[mesa].splice(index, 1);
        if (pedidosPorMesa[mesa].length === 0) delete pedidosPorMesa[mesa];
        atualizarTabelaPedidos();
      }
    });
  
    $("#formEnviarPedido").submit(function (e) {
      e.preventDefault();
      $("#dados_pedido").val(JSON.stringify(pedidosPorMesa));
  
      $.post("salvar_pedido.php", { dados_pedido: JSON.stringify(pedidosPorMesa) }, function (resposta) {
        $("#mensagem_pedido").text(resposta).css("color", "green");
        pedidosPorMesa = {};
        atualizarTabelaPedidos();
      });
    });
  });
  