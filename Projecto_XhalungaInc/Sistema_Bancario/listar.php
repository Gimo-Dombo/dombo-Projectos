<?php
$query = "SELECT c.Nome, c.Tipo, f.Tipo_Servico, f.Data_Entrada 
          FROM Clientes c
          INNER JOIN Filas_de_Espera f ON c.ID = f.Cliente_ID
          ORDER BY c.Tipo";
$resultado = $mysqli->query($query);

?>