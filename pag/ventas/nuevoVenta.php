<?php
require '../../config/db.php';

$errors = [];

// Cargar usuarios y videojuegos para los selects
$usuarios    = $pdo->query("SELECT id_usuario, nombre, apellido FROM usuarios ORDER BY apellido, nombre")->fetchAll();
$videojuegos = $pdo->query("SELECT id_videojuego, titulo, precio_venta FROM videojuegos ORDER BY titulo")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario    = trim($_POST['id_usuario']    ?? '');
    $id_videojuego = trim($_POST['id_videojuego'] ?? '');
    $precio_compra = trim($_POST['precio_compra'] ?? '');
    $fecha         = trim($_POST['fecha']         ?? '');

    if (!$id_usuario)                          $errors[] = 'Debes seleccionar un usuario.';
    if (!$id_videojuego)                       $errors[] = 'Debes seleccionar un videojuego.';
    if ($precio_compra === '' || !is_numeric($precio_compra) || $precio_compra < 0)
                                               $errors[] = 'El precio debe ser un número válido mayor o igual a 0.';
    if (!$fecha)                               $errors[] = 'La fecha es obligatoria.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO ventas (id_usuario, id_videojuego, precio_compra, fecha)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$id_usuario, $id_videojuego, $precio_compra, $fecha]);
        header('Location: ventas.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Venta · GameVault</title>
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
            <a href="ventas.php" class="btn btn-nav-outline">
                <i class="bi bi-receipt me-1"></i>Ventas
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-cart-plus-fill"></i></div>
            <div>
                <h1 class="page-title">Nueva Venta</h1>
                <p class="page-subtitle">Registrar una nueva transacción de venta</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">
    <div class="form-card-dark">

        <?php if (!empty($errors)): ?>
        <div class="alert-dark-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="row g-3">

                <!-- Usuario -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="id_usuario">
                        Usuario <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person-fill input-icon"></i>
                        <select id="id_usuario" name="id_usuario"
                                class="form-control-dark form-select with-icon <?= !empty($errors) && !($_POST['id_usuario'] ?? '') ? 'is-invalid-dark' : '' ?>">
                            <option value="">— Selecciona un usuario —</option>
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"
                                <?= (($_POST['id_usuario'] ?? '') == $u['id_usuario']) ? 'selected' : '' ?>>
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
                        <select id="id_videojuego" name="id_videojuego"
                                class="form-control-dark form-select with-icon"
                                onchange="autoFillPrice(this)">
                            <option value="">— Selecciona un videojuego —</option>
                            <?php foreach ($videojuegos as $vj): ?>
                            <option value="<?= $vj['id_videojuego'] ?>"
                                    data-price="<?= $vj['precio_venta'] ?>"
                                <?= (($_POST['id_videojuego'] ?? '') == $vj['id_videojuego']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($vj['titulo']) ?> — <?= number_format($vj['precio_venta'], 2) ?> €
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Precio -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="precio_compra">
                        Precio de Venta (€) <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-currency-euro input-icon"></i>
                        <input type="number" id="precio_compra" name="precio_compra"
                               class="form-control-dark with-icon"
                               step="0.01" min="0" placeholder="0.00"
                               value="<?= htmlspecialchars($_POST['precio_compra'] ?? '') ?>">
                    </div>
                </div>

                <!-- Fecha -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="fecha">
                        Fecha de Venta <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-calendar-event input-icon"></i>
                        <input type="date" id="fecha" name="fecha"
                               class="form-control-dark with-icon"
                               value="<?= htmlspecialchars($_POST['fecha'] ?? date('Y-m-d')) ?>">
                    </div>
                </div>

            </div><!-- /.row -->

            <div class="form-actions-dark">
                <a href="ventas.php" class="btn btn-nav-outline">
                    <i class="bi bi-arrow-left me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-neon">
                    <i class="bi bi-check-lg me-1"></i>Añadir Venta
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
<script>
function autoFillPrice(select) {
    const opt = select.options[select.selectedIndex];
    const price = opt.getAttribute('data-price');
    if (price) {
        document.getElementById('precio_compra').value = parseFloat(price).toFixed(2);
    }
}
</script>
</body>
</html>
