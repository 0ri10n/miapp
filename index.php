<?php

$conn = new mysqli("lab-db.cbf8hilv23zl.us-east-1.rds.amazonaws.com", "admin", "Admin1234", "transporte_lab");

$sql = "SELECT 
    e.id_envio,
    c.nombre AS cliente,
    v.tipo AS vehiculo,
    r.origen,
    r.destino,
    e.estado
FROM envios e
JOIN clientes c ON e.id_cliente = c.id_cliente
JOIN vehiculos v ON e.id_vehiculo = v.id_vehiculo
JOIN rutas r ON e.id_ruta = r.id_ruta
WHERE e.estado = 'ENTREGADO';";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row["cliente"] . " - " . $row["estado"] . "<br>";
}

?>
