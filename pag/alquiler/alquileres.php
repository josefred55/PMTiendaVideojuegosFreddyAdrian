<?php
require '../../config/db.php';

$alquileres = $pdo->query("
    SELECT
        a.id_alquiler,
        CONCAT(u.nombre, ' ', u.apellido) AS nombre_completo,
        v.titulo,
        v.plataforma,
        a.fecha_inicio,
        a.fecha_fin,
        DATEDIFF(a.fecha_fin, CURDATE()) AS dias_restantes
    FROM alquileres a
    JOIN usuarios u ON a.id_usuario = u.id_usuario
    JOIN videojuegos v ON a.id_videojuego = v.id_videojuego
    ORDER BY a.fecha_fin ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alquileres · GameVault</title>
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
            <a href="nuevoAlquiler.php" class="btn btn-neon">
                <i class="bi bi-calendar-plus me-1"></i>Añadir Alquiler
            </a>
        </div>
    </div>
</nav>

<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon"><i class="bi bi-calendar-week-fill"></i></div>
            <div>
                <h1 class="page-title">Alquileres</h1>
                <p class="page-subtitle"><?= count($alquileres) ?> alquiler<?= count($alquileres) !== 1 ? 'es' : '' ?> registrado<?= count($alquileres) !== 1 ? 's' : '' ?></p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">

    <div class="card-dark">
        <table id="tablaAlquileres" class="table table-dark-custom" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Videojuego</th>
                    <th>Plataforma</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Días Restantes</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alquileres as $a): ?>
                <?php
                    $dias = (int)$a['dias_restantes'];
                    if ($dias < 0) {
                        $badge = 'badge-vencido';
                        $label = 'Vencido';
                    } elseif ($dias === 0) {
                        $badge = 'badge-hoy';
                        $label = 'Vence hoy';
                    } elseif ($dias <= 3) {
                        $badge = 'badge-proximo';
                        $label = $dias . ' día' . ($dias !== 1 ? 's' : '');
                    } else {
                        $badge = 'badge-ok';
                        $label = $dias . ' días';
                    }
                ?>
                <tr>
                    <td class="text-muted"><?= $a['id_alquiler'] ?></td>
                    <td><?= htmlspecialchars($a['nombre_completo']) ?></td>
                    <td><strong><?= htmlspecialchars($a['titulo']) ?></strong></td>
                    <td><span class="platform-badge"><?= htmlspecialchars($a['plataforma']) ?></span></td>
                    <td><?= htmlspecialchars($a['fecha_inicio']) ?></td>
                    <td><?= htmlspecialchars($a['fecha_fin']) ?></td>
                    <td><span class="dias-badge <?= $badge ?>"><?= $label ?></span></td>
                    <td class="text-center">
                        <a href="editarAlquiler.php?id=<?= $a['id_alquiler'] ?>" class="btn btn-edit-sm">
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
    $('#tablaAlquileres').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        },
        pageLength: 10,
        order: [[6, 'asc']]
    });

    <?php if (isset($_GET['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Alquiler añadido!',
        text: 'El alquiler se ha registrado correctamente.',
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
        text: 'El alquiler se ha actualizado correctamente.',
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
        text: 'El alquiler ha sido eliminado.',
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
