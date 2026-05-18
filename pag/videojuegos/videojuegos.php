<?php
require '../../config/db.php';

$videojuegos = $pdo->query("
    SELECT id_videojuego, titulo, genero, plataforma, precio_venta, precio_alquiler, stock
    FROM videojuegos
    ORDER BY titulo
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videojuegos · GameVault</title>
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
            <a href="nuevoVideojuego.php" class="btn btn-neon">
                <i class="bi bi-plus-circle me-1"></i>Añadir Videojuego
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-joystick"></i></div>
            <div>
                <h1 class="page-title">Videojuegos</h1>
                <p class="page-subtitle"><?= count($videojuegos) ?> videojuego<?= count($videojuegos) !== 1 ? 's' : '' ?> registrado<?= count($videojuegos) !== 1 ? 's' : '' ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">

    <div class="card-dark">
        <table id="tablaVideojuegos" class="table table-dark-custom" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Género</th>
                    <th>Plataforma</th>
                    <th>Precio Venta</th>
                    <th>Precio Alquiler</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($videojuegos as $v): ?>
                <tr>
                    <td class="text-muted"><?= $v['id_videojuego'] ?></td>
                    <td><span class="game-title"><?= htmlspecialchars($v['titulo']) ?></span></td>
                    <td><span class="genre-badge"><?= htmlspecialchars($v['genero']) ?></span></td>
                    <td><span class="platform-badge"><?= htmlspecialchars($v['plataforma']) ?></span></td>
                    <td><span class="price-tag"><?= number_format($v['precio_venta'], 2) ?> €</span></td>
                    <td><span class="price-tag rent"><?= number_format($v['precio_alquiler'], 2) ?> €</span></td>
                    <td class="text-center">
                        <?php if ($v['stock']): ?>
                            <span class="stock-badge in"><i class="bi bi-check-circle-fill me-1"></i>Disponible</span>
                        <?php else: ?>
                            <span class="stock-badge out"><i class="bi bi-x-circle-fill me-1"></i>Sin stock</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="editarVideojuego.php?id=<?= $v['id_videojuego'] ?>" class="btn btn-edit-sm">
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
    $('#tablaVideojuegos').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        },
        pageLength: 10,
        order: [[1, 'asc']]
    });

    <?php if (isset($_GET['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Videojuego añadido!',
        text: 'El videojuego se ha registrado correctamente.',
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
        text: 'Los datos del videojuego se han actualizado.',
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
        text: 'El videojuego ha sido eliminado.',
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
