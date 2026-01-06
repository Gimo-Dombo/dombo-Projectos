$(document).ready(function () {
    function calcularTotais() {
      let totalItens = 0;
      let precoTotal = 0;
  
      $("#tabelaPedidos tbody tr").each(function () {
        totalItens++;
        let preco = parseFloat($(this).find(".td-preco").text().replace(" MZN", "")) || 0;
        precoTotal += preco;
      });
  
      $("#totalItens").text(totalItens);
      $("#precoTotal").text(precoTotal.toFixed(2) + " MZN");
    }
  
    $("#adicionarPedido").click(function () {
      let mesaNome = $("#mesa_nome").val();
      let mesaNumero = $("#mesa_numero").val();
      let prato = $("#selectUpdateCardapio option:selected").text();
      let bebida = $("#selectUpdateBar option:selected").text();
  
      if (!mesaNome || !mesaNumero || !prato || !bebida) {
        alert("Preencha todos os campos e selecione um prato e uma bebida.");
        return;
      }
  
      let preco = 0;
      // Aqui você pode usar um mapa de preços ou extrair do option (se contiver data-preco)
      if (prato.includes("Frango")) preco += 350;
      if (bebida.includes("Coca")) preco += 150;
  
      let novaLinha = `
        <tr>
          <td class="td-mesa-nome">${mesaNome}</td>
          <td class="td-mesa-numero">${mesaNumero}</td>
          <td class="td-prato">${prato}</td>
          <td class="td-bebida">${bebida}</td>
          <td class="td-preco">${preco.toFixed(2)} MZN</td>
          <td><button type="button" class="btn-remover">Remover</button></td>
        </tr>
      `;
      $("#tabelaPedidos tbody").append(novaLinha);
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
  
    // Preencher nome e número da mesa ao selecionar
    window.preencherCampos = function () {
      let mesaSelecionada = $("#mesa option:selected");
      $("#mesa_nome").val(mesaSelecionada.data("nome") || "");
      $("#mesa_numero").val(mesaSelecionada.data("numero") || "");
    };
  });
  