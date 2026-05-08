<?php
session_start();

// 1. Solo eliminamos la variable del usuario logueado
if (isset($_SESSION['usuario'])) {
    unset($_SESSION['usuario']);
    unset($_SESSION['id_usuario']); // Si usas el ID para el ticket, también quítalo
}

// 2. Mensaje opcional o lógica de éxito
// Redirigimos al index o al login
header("Location: index.php"); 
exit();
?>