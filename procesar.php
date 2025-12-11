<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger datos
    $nombre  = $_POST['nombre'] ?? '';
    $email   = $_POST['email'] ?? '';
    $asunto  = $_POST['asunto'] ?? '';
    $mensaje = $_POST['mensaje'] ?? '';

    function limpiar($txt){
        return htmlspecialchars(trim($txt), ENT_QUOTES, 'UTF-8');
    }

    $nombre  = limpiar($nombre);
    $email   = limpiar($email);
    $asunto  = limpiar($asunto);
    $mensaje = limpiar($mensaje);

    echo "<h2>Mensaje recibido</h2>";
    echo "<p><strong>Nombre:</strong> $nombre</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Asunto:</strong> $asunto</p>";
    echo "<p><strong>Mensaje:</strong><br>" . nl2br($mensaje) . "</p>";

    echo '<br><a href="index.html">Volver</a>';

} else {
    header('Location: index.html');
    exit;
}
