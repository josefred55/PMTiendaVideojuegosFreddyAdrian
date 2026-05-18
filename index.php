<?php
require './config/db.php';

$usuarios = $pdo->query("
    SELECT id_usuario, nombre, apellido, email, telefono, dni
    FROM usuarios
    ORDER BY apellido, nombre
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios · GameVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-custom">
    <div class="container-fluid px-4">
        <a class="navbar-brand brand-logo" href="index.php">
            <i class="bi bi-controller me-2"></i>GameVault
        </a>
        <div class="d-flex gap-2 ms-auto">
            <a href="./pag/usuario/nuevoUsuario.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Añadir Usuario
            </a>
            <a href="./pag/videojuegos/videojuegos.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Ver Videojuegos
            </a>
            <a href="./pag/alquiler/alquileres.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Ver Alquileres
            </a>
            <a href="./pag/compras/compras.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Ver Compras
            </a>
            <a href="./pag/ventas/ventas.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Ver Ventas
            </a>
            <a href="./pag/consultas.php" class="btn btn-neon">
                <i class="bi bi-person-plus me-1"></i>Consultas Personalizadas
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-people-fill"></i></div>
            <div>
                <h1 class="page-title">Usuarios</h1>
                <p class="page-subtitle"><?= count($usuarios) ?> usuario<?= count($usuarios) !== 1 ? 's' : '' ?> registrado<?= count($usuarios) !== 1 ? 's' : '' ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">

    <?php if (isset($_GET['deleted'])): ?>
    <div id="flash-msg" class="flash-success">
        <i class="bi bi-check-circle-fill me-2"></i>Usuario eliminado correctamente
    </div>
    <?php endif; ?>

    <div class="card-dark">
        <table id="tablaUsuarios" class="table table-dark-custom" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>DNI</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td class="text-muted"><?= $u['id_usuario'] ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['apellido']) ?></td>
                    <td><span class="email-badge"><?= htmlspecialchars($u['email']) ?></span></td>
                    <td><?= htmlspecialchars($u['telefono']) ?></td>
                    <td><code class="dni-code"><?= htmlspecialchars($u['dni']) ?></code></td>
                    <td class="text-center">
                        <a href="./pag/usuario/editarUsuario.php?id=<?= $u['id_usuario'] ?>" class="btn btn-edit-sm">
                            <i class="bi bi-pencil-fill me-1"></i>Editar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<footer class="footer-custom">
    <div class="container-fluid px-4 text-center">
        <i class="bi bi-controller me-1"></i>GameVault · Sistema de Gestión
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    $('#tablaUsuarios').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        },
        pageLength: 10,
        order: [[2, 'asc']]
    });

    <?php if (isset($_GET['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Usuario añadido!',
        text: 'El usuario se ha registrado correctamente.',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#00f5a0',
        iconColor: '#00f5a0',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false
    });
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Actualizado!',
        text: 'Los datos del usuario se han actualizado.',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#00f5a0',
        iconColor: '#00f5a0',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false
    });
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Eliminado!',
        text: 'El usuario ha sido eliminado.',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#00f5a0',
        iconColor: '#00f5a0',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false
    });
    <?php endif; ?>
});
</script>
</body>
</html>