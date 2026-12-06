
<?php

// Calcular la recompensa total de las misiones
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;

    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }

    return $total;
}

// Filtrar misiones por dificultad
function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];

    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] === $dificultad) {
            $resultado[] = $mision;
        }
    }

    return $resultado;
}

// Saludar al jugador
function saludarPersonaje(string $nombre): string {
    return "Personaje <strong>" . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . "</strong>, bienvenido a " . JUEGO . ".";
}

// Generar estrellas según la dificultad
function generarEstrellas(string $dificultad): string {
    $estrellas = 1;

    if ($dificultad === 'Media') $estrellas = 2;
    if ($dificultad === 'Difícil') $estrellas = 3;
    if ($dificultad === 'Legendaria') $estrellas = 4;

    return str_repeat("⭐", $estrellas);
}

// Obtener la misión con mayor recompensa
function obtenerMisionMasCara(array $misiones): ?array {
    if (empty($misiones)) {
        return null;
    }

    $misionMasCara = $misiones[0];

    foreach ($misiones as $mision) {
        if ($mision['recompensa'] > $misionMasCara['recompensa']) {
            $misionMasCara = $mision;
        }
    }

    return $misionMasCara;
}

?>
