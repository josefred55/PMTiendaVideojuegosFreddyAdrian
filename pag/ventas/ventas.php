<?php
require '../../config/db.php';

$ventas = $pdo->query("
    SELECT v.id_venta,
           CONCAT(u.nombre, ' ', u.apellido) AS nombre_completo,
           vj.titulo,
           v.fecha,
           v.precio_compra
    FROM ventas v
    JOIN usuarios u  ON v.id_usuario    = u.id_usuario
    JOIN videojuegos vj ON v.id_videojuego = vj.id_videojuego
    ORDER BY v.fecha DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas · GameVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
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
            <a href="nuevoVenta.php" class="btn btn-neon">
                <i class="bi bi-cart-plus me-1"></i>Añadir Venta
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <h1 class="page-title">Ventas</h1>
                <p class="page-subtitle"><?= count($ventas) ?> venta<?= count($ventas) !== 1 ? 's' : '' ?> registrada<?= count($ventas) !== 1 ? 's' : '' ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">
    <div class="card-dark">
        <table id="tablaVentas" class="table table-dark-custom" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Videojuego</th>
                    <th>Fecha</th>
                    <th class="text-end">Precio</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $v): ?>
                <tr>
                    <td class="text-muted"><?= $v['id_venta'] ?></td>
                    <td><?= htmlspecialchars($v['nombre_completo']) ?></td>
                    <td><?= htmlspecialchars($v['titulo']) ?></td>
                    <td><?= htmlspecialchars($v['fecha']) ?></td>
                    <td class="text-end">
                        <span class="price-badge"><?= number_format($v['precio_compra'], 2) ?> €</span>
                    </td>
                    <td class="text-center">
                        <a href="editarVenta.php?id=<?= $v['id_venta'] ?>" class="btn btn-edit-sm">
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
    $('#tablaVentas').DataTable({
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' },
        pageLength: 10,
        order: [[3, 'desc']]
    });

    <?php if (isset($_GET['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Venta añadida!',
        text: 'La venta se ha registrado correctamente.',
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
        text: 'La venta se ha actualizado correctamente.',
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
        title: '¡Eliminada!',
        text: 'La venta ha sido eliminada correctamente.',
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
