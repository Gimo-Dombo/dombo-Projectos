/* function carregarPedidos() {
    $.ajax({
      url: "listar1_pedidos.php",
      method: "GET",
      dataType: "json",
      success: function(pedidos) {
        let html = "";
        pedidos.forEach(p => {
          html += `
            <tr>
              <td>${p.pedido_id}</td>
              <td>${p.data_hora}</td>
              <td>${p.funcionario}</td>
              <td>${p.mesa_nome} (${p.mesa_numero})</td>
              <td>${p.prato_id || "-"}</td>
              <td>${p.bebida_id || "-"}</td>
              <td>${parseFloat(p.preco).toFixed(2)} MZN</td>
            </tr>`;
        });
        $("#tabelaRelatorio tbody").html(html);
      }
    });
  }
  
  // Atualiza a cada 10 segundos
  setInterval(carregarPedidos, 10000);
  carregarPedidos();

$(document).ready(function() {
    // Carregar pedidos ao abrir a página
    carregarPedidos();
  
    // Atualizar pedidos a cada 10 segundos
    setInterval(carregarPedidos, 10000);
  
    // Filtrar pedidos ao clicar no botão de filtro
    $("#filtrarPedidos").click(function() {
      carregarPedidos();
    });
  });
*/
  
  function carregarPedidos() {
    const funcionario = $("#filtroFuncionario").val();
    const data = $("#filtroData").val();
  
    $.ajax({
      url: "listar1_pedidos.php",
      method: "GET",
      data: { funcionario, data },
      dataType: "json",
      success: function(pedidos) {
        let html = "";
        pedidos.forEach(p => {
          html += `
            <tr>
              <td>${p.pedido_id}</td>
              <td>${p.data_hora}</td>
              <td>${p.funcionario}</td>
              <td>${p.mesa_nome} (${p.mesa_numero})</td>
              <td>${p.nome_prato || "-"}</td>
              <td>${p.nome_bebida || "-"}</td>
              <td>${parseFloat(p.preco).toFixed(2)} MZN</td>
            </tr>`;
        });
        $("#tabelaRelatorio tbody").html(html);
      }
    });
  }
  
    // Atualiza a cada 10 segundos
    setInterval(carregarPedidos, 10000);
    carregarPedidos();