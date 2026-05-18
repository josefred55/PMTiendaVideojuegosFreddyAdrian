<?php
require __DIR__ . '/../../config/db.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $stmt = $pdo->prepare("CALL sp_crear_usuario(?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $email, $direccion, $telefono, $dni]);
            header('Location: ../../index.php?success=1');
            exit;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'email ya está registrado') || str_contains($e->getMessage(), 'Duplicate')) {
                $errores[] = 'Ese email o DNI ya está registrado en el sistema.';
            } else {
                $errores[] = 'Error al guardar: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Usuario · GameVault</title>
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
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-person-plus-fill"></i></div>
            <div>
                <h1 class="page-title">Nuevo Usuario</h1>
                <p class="page-subtitle">Registra un nuevo usuario en la plataforma</p>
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

        <form method="POST" novalidate id="formNuevoUsuario">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label-dark" for="nombre">Nombre <span class="req-star">*</span></label>
                    <input type="text" id="nombre" name="nombre" class="form-control form-control-dark"
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                           placeholder="Nombre" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="apellido">Apellido <span class="req-star">*</span></label>
                    <input type="text" id="apellido" name="apellido" class="form-control form-control-dark"
                           value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>"
                           placeholder="Apellido" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="email">Email <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                               placeholder="usuario@email.com" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label-dark" for="telefono">Teléfono <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-telephone input-icon"></i>
                        <input type="text" id="telefono" name="telefono" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>"
                               placeholder="+34 600 000 000" required>
                    </div>
                </div>

                <div class="col-md-8">
                    <label class="form-label-dark" for="direccion">Dirección <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-geo-alt input-icon"></i>
                        <input type="text" id="direccion" name="direccion" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($_POST['direccion'] ?? '') ?>"
                               placeholder="Calle, número, ciudad..." required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label-dark" for="dni">DNI <span class="req-star">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-card-text input-icon"></i>
                        <input type="text" id="dni" name="dni" class="form-control form-control-dark with-icon"
                               value="<?= htmlspecialchars($_POST['dni'] ?? '') ?>"
                               placeholder="12345678A" required>
                    </div>
                </div>

            </div>

            <div class="form-actions-dark">
                <a href="../../index.php" class="btn btn-nav-outline">
                    <i class="bi bi-x-lg me-1"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-neon">
                    <i class="bi bi-person-check me-1"></i>Añadir Usuario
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
<?php if (!empty($errores)): ?>
Swal.fire({
    icon: 'error',
    title: 'Revisa el formulario',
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