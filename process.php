<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

function limpiar($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$nombre  = limpiar($_POST['nombre'] ?? '');
$correo  = limpiar($_POST['correo'] ?? '');
$celular = limpiar($_POST['celular'] ?? '');
$mensaje = limpiar($_POST['mensaje'] ?? '');

if (!$nombre || !$correo || !$celular || !$mensaje) {
    die("Error: Datos inválidos.");
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "contacto_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error conexión: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO mensajes (nombre, correo, celular, mensaje) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $correo, $celular, $mensaje);
$stmt->execute();
$stmt->close();
$conn->close();

echo "<h2>Gracias por tu mensaje, $nombre.</h2>";
echo "<p>Tu información ha sido guardada correctamente.</p>";
?>
