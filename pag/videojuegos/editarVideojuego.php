<?php
require '../../config/db.php';

// ── Obtener ID ─────────────────────────────────────
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: videojuegos.php');
    exit;
}

// ── Eliminar ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_delete'])) {
    // Comprobar si tiene registros relacionados
    $checks = [
        'alquileres' => "SELECT COUNT(*) FROM alquileres WHERE id_videojuego = ?",
        'compras'    => "SELECT COUNT(*) FROM compras    WHERE id_videojuego = ?",
        'ventas'     => "SELECT COUNT(*) FROM ventas     WHERE id_videojuego = ?",
    ];

    $bloqueado = [];
    foreach ($checks as $tabla => $sql) {
        $s = $pdo->prepare($sql);
        $s->execute([$id]);
        $count = (int) $s->fetchColumn();
        if ($count > 0) {
            $bloqueado[] = "$tabla ($count registro" . ($count > 1 ? 's' : '') . ")";
        }
    }

    if (!empty($bloqueado)) {
        header('Location: editarVideojuego.php?id=' . $id . '&nodelete=' . urlencode(implode(', ', $bloqueado)));
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM videojuegos WHERE id_videojuego = ?");
    $stmt->execute([$id]);
    header('Location: videojuegos.php?deleted=1');
    exit;
}

// ── Cargar datos actuales ──────────────────────────
$stmt = $pdo->prepare("SELECT * FROM videojuegos WHERE id_videojuego = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();

if (!$v) {
    header('Location: videojuegos.php');
    exit;
}

$errores = [];

// ── Actualizar ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['_delete'])) {
    $titulo          = trim($_POST['titulo'] ?? '');
    $genero          = trim($_POST['genero'] ?? '');
    $plataforma      = trim($_POST['plataforma'] ?? '');
    $precio_venta    = trim($_POST['precio_venta'] ?? '');
    $precio_alquiler = trim($_POST['precio_alquiler'] ?? '');
    $stock           = isset($_POST['stock']) ? 1 : 0;

    if ($titulo === '')          $errores[] = 'El título es obligatorio.';
    if ($genero === '')          $errores[] = 'El género es obligatorio.';
    if ($plataforma === '')      $errores[] = 'La plataforma es obligatoria.';
    if (!is_numeric($precio_venta) || $precio_venta < 0)
                                 $errores[] = 'El precio de venta debe ser un número válido.';
    if (!is_numeric($precio_alquiler) || $precio_alquiler < 0)
                                 $errores[] = 'El precio de alquiler debe ser un número válido.';

    if (empty($errores)) {
        $stmt = $pdo->prepare("
            UPDATE videojuegos
            SET titulo = ?, genero = ?, plataforma = ?,
                precio_venta = ?, precio_alquiler = ?, stock = ?
            WHERE id_videojuego = ?
        ");
        $stmt->execute([$titulo, $genero, $plataforma, $precio_venta, $precio_alquiler, $stock, $id]);
        header('Location: videojuegos.php?updated=1');
        exit;
    }

    // Re-populate $v with submitted values on error
    $v = array_merge($v, [
        'titulo'          => $titulo,
        'genero'          => $genero,
        'plataforma'      => $plataforma,
        'precio_venta'    => $precio_venta,
        'precio_alquiler' => $precio_alquiler,
        'stock'           => $stock,
    ]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Videojuego · GameVault</title>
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
            <a href="videojuegos.php" class="btn btn-nav-outline">
                <i class="bi bi-joystick me-1"></i>Videojuegos
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon edit-icon"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h1 class="page-title">Editar Videojuego</h1>
                <p class="page-subtitle"><?= htmlspecialchars($v['titulo']) ?> · ID #<?= $id ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">
    <div class="form-card-dark">

        <?php if (!empty($errores)): ?>
        <div class="alert-dark-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Corrige los siguientes errores:</strong>
            <ul class="mb-0 mt-1 ps-3">
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['nodelete'])): ?>
        <div class="alert-dark-danger">
            <i class="bi bi-slash-circle-fill me-2"></i>
            <strong>No se puede eliminar este videojuego.</strong>
            Tiene registros asociados en: <strong><?= htmlspecialchars($_GET['nodelete']) ?></strong>.
            Elimina primero esos registros antes de continuar.
        </div>
        <?php endif; ?>

        <form method="POST" action="editarVideojuego.php?id=<?= $id ?>" novalidate>

            <div class="row g-3">

                <!-- Título -->
                <div class="col-12">
                    <label class="form-label-dark" for="titulo">Título <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-joystick input-icon"></i>
                        <input type="text" id="titulo" name="titulo"
                               class="form-control form-control-dark with-icon"
                               placeholder="Nombre del videojuego"
                               value="<?= htmlspecialchars($v['titulo']) ?>"
                               required>
                    </div>
                </div>

                <!-- Género -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="genero">Género <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-tag input-icon"></i>
                        <input type="text" id="genero" name="genero"
                               class="form-control form-control-dark with-icon"
                               placeholder="Ej: Acción, RPG, Deportes…"
                               value="<?= htmlspecialchars($v['genero']) ?>"
                               required>
                    </div>
                </div>

                <!-- Plataforma -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="plataforma">Plataforma <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-display input-icon"></i>
                        <input type="text" id="plataforma" name="plataforma"
                               class="form-control form-control-dark with-icon"
                               placeholder="Ej: PS5, Xbox Series X, PC…"
                               value="<?= htmlspecialchars($v['plataforma']) ?>"
                               required>
                    </div>
                </div>

                <!-- Precio venta -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="precio_venta">Precio de Venta (€) <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-currency-euro input-icon"></i>
                        <input type="number" id="precio_venta" name="precio_venta"
                               class="form-control form-control-dark with-icon"
                               placeholder="0.00" step="0.01" min="0"
                               value="<?= htmlspecialchars($v['precio_venta']) ?>"
                               required>
                    </div>
                </div>

                <!-- Precio alquiler -->
                <div class="col-md-6">
                    <label class="form-label-dark" for="precio_alquiler">Precio de Alquiler (€) <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-clock input-icon"></i>
                        <input type="number" id="precio_alquiler" name="precio_alquiler"
                               class="form-control form-control-dark with-icon"
                               placeholder="0.00" step="0.01" min="0"
                               value="<?= htmlspecialchars($v['precio_alquiler']) ?>"
                               required>
                    </div>
                </div>

                <!-- Stock -->
                <div class="col-12">
                    <label class="form-label-dark d-block mb-2">Disponibilidad</label>
                    <div class="stock-toggle-wrap">
                        <div class="form-check form-switch stock-switch">
                            <input class="form-check-input stock-check" type="checkbox"
                                   id="stock" name="stock" value="1"
                                   <?= $v['stock'] ? 'checked' : '' ?>>
                            <label class="form-check-label stock-label" for="stock">
                                En stock / Disponible
                            </label>
                        </div>
                    </div>
                </div>

            </div><!-- /row -->

            <div class="form-actions-dark">
                <!-- Eliminar -->
                <button type="button" class="btn btn-danger-neon" id="btnEliminar">
                    <i class="bi bi-trash3 me-1"></i>Eliminar Videojuego
                </button>
                <!-- Guardar -->
                <div class="d-flex gap-2">
                    <a href="videojuegos.php" class="btn btn-nav-outline">
                        <i class="bi bi-arrow-left me-1"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-neon">
                        <i class="bi bi-floppy me-1"></i>Guardar Cambios
                    </button>
                </div>
            </div>

        </form>

        <!-- Formulario oculto para eliminar -->
        <form id="formEliminar" method="POST" action="editarVideojuego.php?id=<?= $id ?>">
            <input type="hidden" name="_delete" value="1">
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
        title: '¿Eliminar videojuego?',
        html: 'Esta acción eliminará <strong><?= addslashes(htmlspecialchars($v['titulo'])) ?></strong> de forma permanente.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-trash3 me-1"></i>Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#ff4757',
        cancelButtonColor: '#333355',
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
