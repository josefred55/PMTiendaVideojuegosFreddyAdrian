<?php
require '../../config/db.php';

$errores = [];

// Cargar usuarios y videojuegos para los selects
$usuarios    = $pdo->query("SELECT id_usuario, nombre, apellido FROM usuarios ORDER BY apellido, nombre")->fetchAll();
$videojuegos = $pdo->query("SELECT id_videojuego, titulo, precio_venta FROM videojuegos ORDER BY titulo")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario    = trim($_POST['id_usuario']    ?? '');
    $id_videojuego = trim($_POST['id_videojuego'] ?? '');
    $fecha_compra  = trim($_POST['fecha_compra']  ?? '');

    if (!$id_usuario)    $errores[] = 'Debes seleccionar un usuario.';
    if (!$id_videojuego) $errores[] = 'Debes seleccionar un videojuego.';
    if (!$fecha_compra)  $errores[] = 'La fecha de compra es obligatoria.';

    if (empty($errores)) {
        $stmt = $pdo->prepare("INSERT INTO compras (id_usuario, id_videojuego, fecha_compra) VALUES (?, ?, ?)");
        $stmt->execute([$id_usuario, $id_videojuego, $fecha_compra]);
        header('Location: compras.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Compra · GameVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/styles.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-custom">
    <div class="container-fluid px-4">
        <a class="navbar-brand brand-logo" href="../../index.php">
            <i class="bi bi-controller me-2"></i>GameVault
        </a>
        <div class="d-flex gap-2 ms-auto">
            <a href="../../index.php" class="btn btn-nav-outline">
                <i class="bi bi-house me-1"></i>Inicio
            </a>
            <a href="compras.php" class="btn btn-nav-outline">
                <i class="bi bi-bag-check me-1"></i>Compras
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-cart-plus-fill"></i></div>
            <div>
                <h1 class="page-title">Nueva Compra</h1>
                <p class="page-subtitle">Registra una nueva compra en el sistema</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">
    <div class="form-card-dark">

        <?php if (!empty($errores)): ?>
        <div class="alert-dark-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php foreach ($errores as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="nuevoCompra.php">

            <div class="row g-4">

                <!-- Usuario -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="id_usuario">
                        Usuario <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person input-icon"></i>
                        <select id="id_usuario" name="id_usuario" class="form-control-dark form-select with-icon" required>
                            <option value="">— Selecciona un usuario —</option>
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"
                                <?= (isset($_POST['id_usuario']) && $_POST['id_usuario'] == $u['id_usuario']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['apellido'] . ', ' . $u['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Videojuego -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="id_videojuego">
                        Videojuego <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-joystick input-icon"></i>
                        <select id="id_videojuego" name="id_videojuego" class="form-control-dark form-select with-icon" required>
                            <option value="">— Selecciona un videojuego —</option>
                            <?php foreach ($videojuegos as $vj): ?>
                            <option value="<?= $vj['id_videojuego'] ?>"
                                <?= (isset($_POST['id_videojuego']) && $_POST['id_videojuego'] == $vj['id_videojuego']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($vj['titulo']) ?> — <?= number_format($vj['precio_venta'], 2) ?> €
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Fecha de compra -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="fecha_compra">
                        Fecha de Compra <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-calendar-event input-icon"></i>
                        <input
                            type="date"
                            id="fecha_compra"
                            name="fecha_compra"
                            class="form-control-dark with-icon"
                            value="<?= htmlspecialchars($_POST['fecha_compra'] ?? date('Y-m-d')) ?>"
                            required
                        >
                    </div>
                </div>

            </div>

            <div class="form-actions-dark">
                <a href="compras.php" class="btn btn-nav-outline">
                    <i class="bi bi-arrow-left me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-neon">
                    <i class="bi bi-cart-check me-1"></i>Añadir Compra
                </button>
            </div>

        </form>
    </div>
</div>

<footer class="footer-custom">
    <div class="container-fluid px-4 text-center">
        <i class="bi bi-controller me-1"></i>GameVault · Sistema de Gestión
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
