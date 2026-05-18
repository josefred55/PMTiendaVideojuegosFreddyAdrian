<?php
require '../../config/db.php';

// Verificar que existe el id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: alquileres.php');
    exit;
}

// Cargar alquiler
$stmt = $pdo->prepare("SELECT * FROM alquileres WHERE id_alquiler = ?");
$stmt->execute([$id]);
$alquiler = $stmt->fetch();

if (!$alquiler) {
    header('Location: alquileres.php');
    exit;
}

// Cargar usuarios y videojuegos
$usuarios    = $pdo->query("SELECT id_usuario, nombre, apellido FROM usuarios ORDER BY apellido, nombre")->fetchAll();
$videojuegos = $pdo->query("SELECT id_videojuego, titulo, plataforma FROM videojuegos ORDER BY titulo")->fetchAll();

$errores = [];

// Eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    $del = $pdo->prepare("DELETE FROM alquileres WHERE id_alquiler = ?");
    $del->execute([$id]);
    header('Location: alquileres.php?deleted=1');
    exit;
}

// Actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['eliminar'])) {
    $id_usuario    = trim($_POST['id_usuario'] ?? '');
    $id_videojuego = trim($_POST['id_videojuego'] ?? '');
    $fecha_inicio  = trim($_POST['fecha_inicio'] ?? '');
    $fecha_fin     = trim($_POST['fecha_fin'] ?? '');

    if (!$id_usuario)    $errores[] = 'Debes seleccionar un usuario.';
    if (!$id_videojuego) $errores[] = 'Debes seleccionar un videojuego.';
    if (!$fecha_inicio)  $errores[] = 'La fecha de inicio es obligatoria.';
    if (!$fecha_fin)     $errores[] = 'La fecha de fin es obligatoria.';

    if (empty($errores) && $fecha_fin < $fecha_inicio) {
        $errores[] = 'La fecha de fin no puede ser anterior a la fecha de inicio.';
    }

    if (empty($errores)) {
        $upd = $pdo->prepare("UPDATE alquileres SET id_usuario=?, id_videojuego=?, fecha_inicio=?, fecha_fin=? WHERE id_alquiler=?");
        $upd->execute([$id_usuario, $id_videojuego, $fecha_inicio, $fecha_fin, $id]);
        header('Location: alquileres.php?updated=1');
        exit;
    }

    // Repopular con los datos enviados si hay errores
    $alquiler['id_usuario']    = $id_usuario;
    $alquiler['id_videojuego'] = $id_videojuego;
    $alquiler['fecha_inicio']  = $fecha_inicio;
    $alquiler['fecha_fin']     = $fecha_fin;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alquiler · GameVault</title>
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
            <a href="alquileres.php" class="btn btn-nav-outline">
                <i class="bi bi-calendar-week me-1"></i>Alquileres
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon edit-icon"><i class="bi bi-pencil-fill"></i></div>
            <div>
                <h1 class="page-title">Editar Alquiler</h1>
                <p class="page-subtitle">Alquiler #<?= $id ?></p>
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

        <form method="POST" action="editarAlquiler.php?id=<?= $id ?>" novalidate id="formEditar">

            <div class="row g-4">
                <!-- Usuario -->
                <div class="col-12">
                    <label class="form-label-dark" for="id_usuario">
                        Usuario <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person-fill input-icon"></i>
                        <select id="id_usuario" name="id_usuario" class="form-control-dark form-select with-icon" required>
                            <option value="">— Seleccionar usuario —</option>
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"
                                <?= $alquiler['id_usuario'] == $u['id_usuario'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['apellido'] . ', ' . $u['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Videojuego -->
                <div class="col-12">
                    <label class="form-label-dark" for="id_videojuego">
                        Videojuego <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-controller input-icon"></i>
                        <select id="id_videojuego" name="id_videojuego" class="form-control-dark form-select with-icon" required>
                            <option value="">— Seleccionar videojuego —</option>
                            <?php foreach ($videojuegos as $v): ?>
                            <option value="<?= $v['id_videojuego'] ?>"
                                <?= $alquiler['id_videojuego'] == $v['id_videojuego'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($v['titulo']) ?> (<?= htmlspecialchars($v['plataforma']) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Fechas -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="fecha_inicio">
                        Fecha de Inicio <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-calendar-event input-icon"></i>
                        <input
                            type="date"
                            id="fecha_inicio"
                            name="fecha_inicio"
                            class="form-control-dark with-icon"
                            value="<?= htmlspecialchars($alquiler['fecha_inicio']) ?>"
                            required
                        >
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="fecha_fin">
                        Fecha de Fin <span class="req-star">*</span>
                    </label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-calendar-check input-icon"></i>
                        <input
                            type="date"
                            id="fecha_fin"
                            name="fecha_fin"
                            class="form-control-dark with-icon"
                            value="<?= htmlspecialchars($alquiler['fecha_fin']) ?>"
                            required
                        >
                    </div>
                </div>
            </div>

            <div class="form-actions-dark">
                <!-- Botón eliminar (izquierda) -->
                <button type="button" class="btn btn-danger-neon" id="btnEliminar">
                    <i class="bi bi-trash-fill me-1"></i>Eliminar Alquiler
                </button>

                <div class="d-flex gap-2">
                    <a href="alquileres.php" class="btn btn-nav-outline">
                        <i class="bi bi-arrow-left me-1"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-neon">
                        <i class="bi bi-check-lg me-1"></i>Guardar Cambios
                    </button>
                </div>
            </div>

            <!-- Campo oculto para la acción eliminar -->
            <input type="hidden" name="eliminar" id="inputEliminar" value="" disabled>
        </form>

        <!-- Formulario separado para eliminar -->
        <form method="POST" action="editarAlquiler.php?id=<?= $id ?>" id="formEliminar" style="display:none;">
            <input type="hidden" name="eliminar" value="1">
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
<script>
document.getElementById('btnEliminar').addEventListener('click', function () {
    Swal.fire({
        title: '¿Eliminar alquiler?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i>Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ff4757',
        cancelButtonColor: '#444466',
        background: '#1a1a2e',
        color: '#e0e0e0',
        iconColor: '#ff4757',
        reverseButtons: true
    }).then(function (result) {
        if (result.isConfirmed) {
            document.getElementById('formEliminar').submit();
        }
    });
});
</script>
</body>
</html>
