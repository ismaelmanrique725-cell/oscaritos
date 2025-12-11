<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido");
}

$nombre  = strip_tags($_POST['nombre'] ?? '');
$email   = strip_tags($_POST['email'] ?? '');
$asunto  = strip_tags($_POST['asunto'] ?? '');
$mensaje = strip_tags($_POST['mensaje'] ?? '');

$texto  = "-----------------------------------\n";
$texto .= "Nombre: $nombre\n";
$texto .= "Correo: $email\n";
$texto .= "Asunto: $asunto\n";
$texto .= "Mensaje:\n$mensaje\n";
$texto .= "Fecha: " . date("d/m/Y H:i:s") . "\n";
$texto .= "-----------------------------------\n\n";

file_put_contents("contactos.txt", $texto, FILE_APPEND);

echo "<h2>¡Mensaje enviado con éxito!</h2>";
echo "<p>Gracias por contactarnos, <b>$nombre</b>.</p>";
?>
