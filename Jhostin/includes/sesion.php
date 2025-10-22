<?php
session_start();

function verificarSesion() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit();
    }
}

function cerrarSesion() {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
