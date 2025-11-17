<?php

$conexion = new mysqli("localhost", "root", "", "cantina");

  $nombre = $_POST["nombre"];
  $telefono = $_POST["telefono"];
  $personas = $_POST["personas"];
  $fecha = $_POST["fecha"];
  $hora = $_POST["hora"];
  $mensaje = $_POST["mensaje"];

  $sql = "INSERT INTO reservas (nombre, telefono, personas, fecha, hora, mensaje)
  VALUES ('$nombre', '$telefono', '$personas', '$fecha', '$hora', '$mensaje')";

// OPCIONAL verifica si se conecta
if ($conexion->query($sql) === TRUE) {
    header("Location: confirmacion.html");
    exit();
} else {
    echo "Error al guardar la reserva.";
}

?>