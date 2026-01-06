<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Restaurante</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      fetch("obter_estatisticas.php")
        .then(res => res.json())
        .then(data => {
          document.getElementById("pedidos").innerText = data.pedidos;
          document.getElementById("receita").innerText = data.receita + " MZN";
          document.getElementById("clientes").innerText = data.clientes;
        });

      fetch("obter_pedidos.php")
        .then(res => res.json())
        .then(data => {
          const tbody = document.getElementById("tabela-pedidos");
          data.forEach(pedido => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
              <td class="py-2">${pedido.nome_cliente}</td>
              <td>${pedido.item}</td>
              <td><span class="font-semibold text-green-600">${pedido.estado}</span></td>
              <td>${pedido.data_pedido}</td>
            `;
            tbody.appendChild(tr);
          });
        });
    });
  </script>
</head>
<body class="bg-gray-100 flex h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md px-6 py-4 flex flex-col">
    <h2 class="text-2xl font-bold text-green-600 mb-6">Restaurante</h2>
    <nav class="flex flex-col gap-4 text-gray-700">
      <a href="#" class="hover:text-green-600">🏠 Dashboard</a>
      <a href="#" class="hover:text-green-600">🍽️ Cardápio</a>
      <a href="#" class="hover:text-green-600">🧾 Pedidos</a>
      <a href="#" class="hover:text-green-600">📦 Estoque</a>
      <a href="#" class="hover:text-green-600">👥 Funcionários</a>
    </nav>
  </aside>

  <!-- Conteúdo -->
  <main class="flex-1 p-8 overflow-auto">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Painel de Controle</h1>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white rounded-xl p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-600">Pedidos do Dia</h2>
        <p class="text-3xl font-bold text-green-600 mt-2" id="pedidos">...</p>
      </div>
      <div class="bg-white rounded-xl p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-600">Receita (MZN)</h2>
        <p class="text-3xl font-bold text-green-600 mt-2" id="receita">...</p>
      </div>
      <div class="bg-white rounded-xl p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-600">Clientes Atendidos</h2>
        <p class="text-3xl font-bold text-green-600 mt-2" id="clientes">...</p>
      </div>
    </div>

    <!-- Pedidos Recentes -->
    <section class="bg-white rounded-xl p-6 shadow">
      <h2 class="text-xl font-bold mb-4">Pedidos Recentes</h2>
      <table class="w-full text-left">
        <thead>
          <tr class="text-gray-500 border-b">
            <th class="py-2">Cliente</th>
            <th>Pedido</th>
            <th>Status</th>
            <th>Hora</th>
          </tr>
        </thead>
        <tbody id="tabela-pedidos"></tbody>
      </table>
    </section>
  </main>
</body>
</html>
