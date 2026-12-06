<?php
require_once 'includes/config.php';
include 'includes/datos.php';

// Recoger datos del formulario
$nombre = $_POST['nombre'] ?? '';
$raza = $_POST['raza'] ?? '';
$dificultad = $_POST['dificultad'] ?? '';
$personaje = $_POST['protagonista'] ?? '';
$comentario = $_POST['comentario'] ?? '';

// Validación básica
if (empty($nombre) || empty($raza) || empty($dificultad) || empty($personaje)) {
    header('Location: index.php?error=Todos los campos son obligatorios');
    exit;
}

// Validar que la raza exista
if (!in_array($raza, $razas)) {
    header('Location: index.php?error=La raza seleccionada no es válida');
    exit;
}

// Validar que la dificultad exista
if (!in_array($dificultad, $dificultades)) {
    header('Location: index.php?error=La dificultad seleccionada no es válida');
    exit;
}

// Validar que el personaje exista
if (!isset($personajes[$personaje])) {
    header('Location: index.php?error=El personaje seleccionado no es válido');
    exit;
}

// Validar longitud del comentario
if (strlen($comentario) > 500) {
    header('Location: index.php?error=El comentario no puede superar los 500 caracteres');
    exit;
}

// Redirigir a resultados con los parámetros por GET
$parametros = http_build_query([
    'nombre' => $nombre,
    'raza' => $raza,
    'dificultad' => $dificultad,
    'protagonista' => $personaje,
    'comentario' => $comentario
]);

header('Location: resultados.php?' . $parametros);
exit;
?>