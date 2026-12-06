
<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/funciones.php';
include 'includes/header.php';

// Recoger datos de la URL
$nombre = $_GET['nombre'] ?? 'Jugador anónimo';
$raza = $_GET['raza'] ?? '';
$dificultad = $_GET['dificultad'] ?? 'Fácil';
$protagonista = $_GET['protagonista'] ?? '';
$comentario = $_GET['comentario'] ?? '';

// Comprobar longitud del comentario
if (strlen($comentario) > 500) {
    $comentario = '';
}

// Obtener datos del personaje
$personaje = $personajes[$protagonista] ?? null;

// Filtrar misiones por dificultad
$misionesFiltradas = filtrarPorDificultad($misiones, $dificultad);

// Ordenar de mayor a menor recompensa
usort($misionesFiltradas, function($a, $b) {
    return $b['recompensa'] <=> $a['recompensa'];
});

// Calcular recompensa total
$totalRecompensa = calcularRecompensaTotal($misionesFiltradas);

// Obtener misión con mayor recompensa
$misionMasCara = obtenerMisionMasCara($misionesFiltradas);
?>

<h2>📋 Resultados de la aventura</h2>

<p><?php echo saludarPersonaje($nombre); ?></p>
<p><strong>Raza seleccionada:</strong> <?php echo htmlspecialchars($raza); ?></p>
<p><strong>Dificultad seleccionada:</strong> <?php echo htmlspecialchars($dificultad); ?></p>

<?php if ($personaje !== null): ?>
    <p><strong>Personaje:</strong> <?php echo htmlspecialchars($personaje['nombre']); ?></p>
    <p><strong>Clase:</strong> <?php echo htmlspecialchars($personaje['clase']); ?></p>
<?php endif; ?>

<p><strong>Comentario:</strong>
    <?php echo htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8'); ?>
</p>

<hr>

<h3>🎯 Misiones disponibles (<?php echo count($misionesFiltradas); ?>)</h3>

<?php if (count($misionesFiltradas) > 0): ?>
    <?php foreach ($misionesFiltradas as $mision): ?>
        <div class="card">
            <h4><?php echo htmlspecialchars($mision['nombre']); ?></h4>
            <p><?php echo htmlspecialchars($mision['descripcion']); ?></p>
            <p>
                <span class="badge"><?php echo htmlspecialchars($mision['dificultad']); ?></span>
                <strong>Dificultad:</strong> <?php echo generarEstrellas($mision['dificultad']); ?>
            </p>
            <p>
                <strong>Clase:</strong> <?php echo htmlspecialchars($mision['clase']); ?>
            </p>
            <p>
                <strong>Recompensa:</strong>
                <?php echo MONEDA . ' ' . number_format($mision['recompensa'], 0, ',', '.'); ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>No hay misiones disponibles con esa dificultad. ¡Prueba con otra!</p>
    </div>
<?php endif; ?>

<hr>

<h3>💰 Resumen de recompensas</h3>

<div class="card">
    <p><strong>Recompensa total:</strong>
        <?php echo MONEDA . ' ' . number_format($totalRecompensa, 0, ',', '.'); ?>
    </p>

    <p><strong>Número de misiones:</strong>
        <?php echo count($misionesFiltradas); ?>
    </p>

    <?php if ($misionMasCara !== null): ?>
        <hr>
        <h4>🏆 Misión con mayor recompensa</h4>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($misionMasCara['nombre']); ?></p>
        <p><strong>Recompensa:</strong>
            <?php echo MONEDA . ' ' . number_format($misionMasCara['recompensa'], 0, ',', '.'); ?>
        </p>
    <?php endif; ?>
</div>

<p><a href="index.php">← Volver a registrar otro personaje</a></p>

<?php include 'includes/footer.php'; ?>
