<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Pedidos por Mesa</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { font-family: Arial; padding: 20px; }
    .mesa { border: 2px solid #ccc; padding: 10px; margin-bottom: 20px; border-radius: 8px; }
    .mesa h3 { margin-top: 0; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
  </style>
</head>
<body>
  <h2>Pedidos Atuais por Mesa</h2>
  <div id="listaMesas"></div>

  <script>
    function carregarPedidos() {
      $.get("carregar_pedidos.php", function(data) {
        $("#listaMesas").html(data);
      });
    }

    carregarPedidos();
    setInterval(carregarPedidos, 5000); // Atualiza a cada 5 segundos
  </script>
</body>
</html>
