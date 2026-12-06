
<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/header.php';
?>

<h2>Registro de personaje</h2>

<?php if (isset($_GET['error'])): ?>
    <div class="card" style="border-left-color: #e74c3c;">
        <strong>Error: </strong> <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<form action="procesar.php" method="POST">
    <label for="nombre">Nombre del jugador: </label>
    <input type="text" id="nombre" name="nombre" placeholder="Ej: Dámaso" required>

    <label for="raza">Raza del jugador: </label>
    <select id="raza" name="raza" required>
        <option value="">-- Selecciona --</option>
        <?php foreach ($razas as $r): ?>
            <option value="<?php echo $r; ?>"><?php echo $r; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="dificultad">Dificultad de la misión: </label>
    <select id="dificultad" name="dificultad" required>
        <option value="">-- Selecciona --</option>
        <?php foreach ($dificultades as $d): ?>
            <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
        <?php endforeach; ?>
    </select>

    <label for="protagonista">Personaje: </label>
    <select id="protagonista" name="protagonista" required>
        <option value="">-- Selecciona --</option>
        <?php foreach ($personajes as $clave => $personaje): ?>
            <option value="<?php echo $clave; ?>">
                <?php echo $personaje['nombre']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="comentario">Comentario:</label>
    <textarea name="comentario" id="comentario" rows="4" placeholder="Escribe un comentario..."></textarea>

    <button type="submit">Registrar personaje</button>
</form>

<?php include 'includes/footer.php'; ?>
