<?php
require __DIR__ . '/../../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ../../index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();
if (!$usuario) { header('Location: ../../index.php'); exit; }

$errores = [];

// Eliminar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    try {
        $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?")->execute([$id]);
        header('Location: ../../index.php?deleted=1');
        exit;
    } catch (PDOException $e) {
        $errores[] = 'No se puede eliminar: el usuario tiene registros asociados (compras, ventas o alquileres).';
    }
}

// Actualizar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $nombre    = trim($_POST['nombre']    ?? '');
    $apellido  = trim($_POST['apellido']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono  = trim($_POST['telefono']  ?? '');
    $dni       = trim($_POST['dni']       ?? '');

    if ($nombre    === '') $errores[] = 'El nombre es obligatorio.';
    if ($apellido  === '') $errores[] = 'El apellido es obligatorio.';
    if ($email     === '') $errores[] = 'El email es obligatorio.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es válido.';
    if ($direccion === '') $errores[] = 'La dirección es obligatoria.';
    if ($telefono  === '') $errores[] = 'El teléfono es obligatorio.';
    if ($dni       === '') $errores[] = 'El DNI es obligatorio.';

    if (empty($errores)) {
        try {
            // Use stored procedure for direccion+telefono, then update the rest directly
            $pdo->prepare("CALL sp_actualizar_usuario(?, ?, ?)")->execute([$id, $direccion, $telefono]);
            $pdo->prepare("UPDATE usuarios SET nombre=?, apellido=?, email=?, dni=? WHERE id_usuario=?")
                ->execute([$nombre, $apellido, $email, $dni, $id]);
            header("Location: ../../index.php?updated=1");
            exit;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'Duplicate')) {
                $errores[] = 'Ese email o DNI ya está en uso por otro usuario.';
            } else {
                $errores[] = 'Error al actualizar: ' . $e->getMessage();
            }
        }
    }

    $usuario = array_merge($usuario, compact('nombre','apellido','email','direccion','telefono','dni'));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario · GameVault</title>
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
                <i class="bi bi-arrow-left me-1"></i>Volver a Usuarios
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="page-icon edit-icon"><i class="bi bi-person-gear"></i></div>
                <div>
                    <h1 class="page-title">Editar Usuario</h1>
                    <p class="page-subtitle"><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?></p>
                </div>
            </div>
            <!-- Delete button at top -->
            <button type="button" class="btn btn-danger-neon" id="btnEliminar">
                <i class="bi bi-person-x-fill me-1"></i>Eliminar Usuario
            </button>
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

        <!-- Hidden delete form -->
        <form method="POST" id="formDelete">
            <input type="hidden" name="action" value="delete">
        </form>

        <form method="POST" novalidate id="formEditar">
            <input type="hidden" name="action" value="update">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label-dark" for="nombre">Nombre <span class="req-star">*</span></label>
                    <input type="text" id="nombre" name="nombre" class="form-control form-control-dark"
                           value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="apellido">Apellido <span class="req-star">*</span></label>
                    <input type="text" id="apellido" name="apellido" class="form-control form-control-dark"
                           value="<?= htmlspecialchars($usuario['apellido']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="email">Email <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($usuario['email']) ?>" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="telefono">Teléfono <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="text" id="telefono" name="telefono" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($usuario['telefono']) ?>" required>
                    </div>
                </div>

                <div class="col-md-8">
                    <label class="form-label-dark" for="direccion">Dirección <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-geo-alt input-icon"></i>
                        <input type="text" id="direccion" name="direccion" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($usuario['direccion']) ?>" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label-dark" for="dni">DNI <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-card-text input-icon"></i>
                        <input type="text" id="dni" name="dni" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($usuario['dni']) ?>" required>
                    </div>
                </div>

            </div>

            <div class="form-actions-dark">
                <a href="../../index.php" class="btn btn-nav-outline">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-neon">
                    <i class="bi bi-floppy me-1"></i>Guardar Cambios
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
<script>
document.getElementById('btnEliminar').addEventListener('click', function () {
    Swal.fire({
        title: '¿Eliminar usuario?',
        html: 'Vas a eliminar a <strong><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido'], ENT_QUOTES) ?></strong>.<br>Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-trash3"></i> Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#ff4757',
        cancelButtonColor: '#2d2d44',
        iconColor: '#ff4757',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formDelete').submit();
        }
    });
});

<?php if (!empty($errores)): ?>
Swal.fire({
    icon: 'error',
    title: 'Error al guardar',
    html: '<?= implode('<br>', array_map(fn($e) => htmlspecialchars($e, ENT_QUOTES), $errores)) ?>',
    background: '#1a1a2e',
    color: '#e0e0e0',
    confirmButtonColor: '#ff4757',
    iconColor: '#ff4757'
});
<?php endif; ?>
</script>
</body>
</html>