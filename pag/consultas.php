<?php
require __DIR__ . '/./../config/db.php';

// ── Definición de vistas ────────────────────────────────────────────
$vistas = [
    'vw_videojuegos_en_stock' => [
        'label'   => 'Videojuegos en Stock',
        'icon'    => 'bi-check2-circle',
        'color'   => 'neon',
        'desc'    => 'Títulos disponibles para venta o alquiler',
        'cols'    => ['Título', 'Género', 'Plataforma', 'Precio Venta', 'Precio Alquiler'],
        'keys'    => ['titulo', 'genero', 'plataforma', 'precio_venta', 'precio_alquiler'],
        'format'  => ['', '', '', 'money', 'money'],
    ],
    'vw_videojuegos_mas_vendidos' => [
        'label'   => 'Más Vendidos',
        'icon'    => 'bi-trophy',
        'color'   => 'gold',
        'desc'    => 'Top 10 títulos con más compras registradas',
        'cols'    => ['Título', 'Plataforma', 'Total Vendido'],
        'keys'    => ['titulo', 'plataforma', 'total_vendido'],
        'format'  => ['', '', 'number'],
    ],
    'vw_top_alquilados' => [
        'label'   => 'Top Alquilados',
        'icon'    => 'bi-arrow-repeat',
        'color'   => 'accent',
        'desc'    => 'Videojuegos ordenados por número de alquileres',
        'cols'    => ['Título', 'Total Alquileres'],
        'keys'    => ['titulo', 'total_alquileres'],
        'format'  => ['', 'number'],
    ],
    'vw_alquileres_activos' => [
        'label'   => 'Alquileres Activos',
        'icon'    => 'bi-calendar-check',
        'color'   => 'neon',
        'desc'    => 'Alquileres en curso a fecha de hoy',
        'cols'    => ['Usuario', 'Título', 'Fecha Inicio', 'Fecha Fin'],
        'keys'    => ['nombre', 'titulo', 'fecha_inicio', 'fecha_fin'],
        'format'  => ['', '', 'date', 'date'],
    ],
    'vw_historial_compras' => [
        'label'   => 'Historial de Compras',
        'icon'    => 'bi-bag-check',
        'color'   => 'accent',
        'desc'    => 'Todas las compras realizadas por usuarios',
        'cols'    => ['ID Usuario', 'Nombre', 'Apellido', 'Título', 'Fecha Compra'],
        'keys'    => ['id_usuario', 'nombre', 'apellido', 'titulo', 'fecha_compra'],
        'format'  => ['', '', '', '', 'date'],
    ],
    'vw_ingresos_ventas' => [
        'label'   => 'Ingresos por Ventas',
        'icon'    => 'bi-graph-up-arrow',
        'color'   => 'gold',
        'desc'    => 'Ingresos totales agrupados por título',
        'cols'    => ['Título', 'Total Ventas', 'Ingresos Totales'],
        'keys'    => ['titulo', 'total_ventas', 'ingresos_totales'],
        'format'  => ['', 'number', 'money'],
    ],
    'vw_dinero_pagado_usuarios' => [
        'label'   => 'Gasto por Usuario',
        'icon'    => 'bi-wallet2',
        'color'   => 'gold',
        'desc'    => 'Dinero total pagado por cada usuario',
        'cols'    => ['ID', 'Nombre', 'Apellido', 'Total Pagado'],
        'keys'    => ['id_usuario', 'nombre', 'apellido', 'total_pagado'],
        'format'  => ['', '', '', 'money'],
    ],
    'vw_juegos_por_categoria' => [
        'label'   => 'Juegos por Categoría',
        'icon'    => 'bi-pie-chart',
        'color'   => 'accent',
        'desc'    => 'Número de títulos agrupados por género',
        'cols'    => ['Género', 'Total Juegos'],
        'keys'    => ['genero', 'total_juegos'],
        'format'  => ['', 'number'],
    ],
    'vw_usuarios_info' => [
        'label'   => 'Info de Usuarios',
        'icon'    => 'bi-person-lines-fill',
        'color'   => 'neon',
        'desc'    => 'Datos de contacto de todos los usuarios',
        'cols'    => ['ID', 'Nombre', 'Apellido', 'Email', 'Teléfono'],
        'keys'    => ['id_usuario', 'nombre', 'apellido', 'email', 'telefono'],
        'format'  => ['', '', '', 'email', ''],
    ],
    'vw_usuarios_inactivos' => [
        'label'   => 'Usuarios Inactivos',
        'icon'    => 'bi-person-slash',
        'color'   => 'danger',
        'desc'    => 'Usuarios sin ninguna actividad registrada',
        'cols'    => ['ID', 'Nombre', 'Apellido', 'Email'],
        'keys'    => ['id_usuario', 'nombre', 'apellido', 'email'],
        'format'  => ['', '', '', 'email'],
    ],
];

// ── Definición de procedimientos ────────────────────────────────────
$procedimientos = [
    'sp_buscar_videojuego' => [
        'label'  => 'Buscar Videojuego',
        'icon'   => 'bi-search',
        'desc'   => 'Busca títulos por nombre (búsqueda parcial)',
        'params' => [
            ['name' => 'p_busqueda', 'label' => 'Término de búsqueda', 'type' => 'text', 'placeholder' => 'Ej: Mario, FIFA...'],
        ],
        'cols'   => ['ID', 'Título', 'Género', 'Plataforma', 'Precio Venta', 'Precio Alquiler', 'Stock'],
        'keys'   => ['id_videojuego', 'titulo', 'genero', 'plataforma', 'precio_venta', 'precio_alquiler', 'stock'],
        'format' => ['', '', '', '', 'money', 'money', 'stock'],
    ],
    'sp_historial_usuario' => [
        'label'  => 'Historial de Usuario',
        'icon'   => 'bi-clock-history',
        'desc'   => 'Muestra compras, ventas y alquileres de un usuario',
        'params' => [
            ['name' => 'p_id_usuario', 'label' => 'ID de Usuario', 'type' => 'number', 'placeholder' => 'Ej: 1'],
        ],
        'cols'   => ['Tipo', 'Título', 'Fecha'],
        'keys'   => ['tipo', 'titulo', 'fecha'],
        'format' => ['tipo', '', 'date'],
    ],
    'sp_actualizar_precio_videojuego' => [
        'label'  => 'Actualizar Precio',
        'icon'   => 'bi-tag',
        'desc'   => 'Modifica el precio de venta de un videojuego',
        'params' => [
            ['name' => 'p_id_videojuego', 'label' => 'ID Videojuego', 'type' => 'number', 'placeholder' => 'Ej: 3'],
            ['name' => 'p_nuevo_precio',  'label' => 'Nuevo Precio (€)', 'type' => 'number', 'placeholder' => 'Ej: 49.99', 'step' => '0.01'],
        ],
        'action' => true,
        'cols'   => [],
        'keys'   => [],
    ],
    'sp_marcar_sin_stock' => [
        'label'  => 'Marcar Sin Stock',
        'icon'   => 'bi-x-circle',
        'desc'   => 'Marca un videojuego como no disponible',
        'params' => [
            ['name' => 'p_id_videojuego', 'label' => 'ID Videojuego', 'type' => 'number', 'placeholder' => 'Ej: 3'],
        ],
        'action' => true,
        'cols'   => [],
        'keys'   => [],
    ],
    'sp_actualizar_usuario' => [
        'label'  => 'Actualizar Usuario',
        'icon'   => 'bi-person-gear',
        'desc'   => 'Actualiza dirección y teléfono de un usuario',
        'params' => [
            ['name' => 'p_id_usuario', 'label' => 'ID Usuario',  'type' => 'number', 'placeholder' => 'Ej: 1'],
            ['name' => 'p_direccion',  'label' => 'Nueva Dirección', 'type' => 'text', 'placeholder' => 'Calle, número...'],
            ['name' => 'p_telefono',   'label' => 'Nuevo Teléfono',  'type' => 'text', 'placeholder' => '+34 600 000 000'],
        ],
        'action' => true,
        'cols'   => [],
        'keys'   => [],
    ],
];

// ── Ejecutar vista seleccionada ─────────────────────────────────────
$vistaActiva = $_GET['vista'] ?? null;
$filas = [];
$vistaInfo = null;
if ($vistaActiva && isset($vistas[$vistaActiva])) {
    $vistaInfo = $vistas[$vistaActiva];
    try {
        $filas = $pdo->query("SELECT * FROM `$vistaActiva`")->fetchAll();
    } catch (PDOException $e) {
        $errorVista = $e->getMessage();
    }
}

// ── Ejecutar procedimiento ──────────────────────────────────────────
$spActivo   = $_POST['sp'] ?? ($_GET['sp'] ?? null);
$spResultado = [];
$spInfo      = null;
$spMsg       = null;
$spMsgType   = null;

if ($spActivo && isset($procedimientos[$spActivo]) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $spInfo = $procedimientos[$spActivo];
    $params = [];
    foreach ($spInfo['params'] as $p) {
        $params[] = $_POST[$p['name']] ?? '';
    }
    try {
        $placeholders = implode(', ', array_fill(0, count($params), '?'));
        $stmt = $pdo->prepare("CALL $spActivo($placeholders)");
        $stmt->execute($params);
        if (!($spInfo['action'] ?? false)) {
            $spResultado = $stmt->fetchAll();
        }
        if ($spInfo['action'] ?? false) {
            $spMsg     = 'Operación ejecutada correctamente.';
            $spMsgType = 'success';
        }
    } catch (PDOException $e) {
        $spMsg     = 'Error: ' . $e->getMessage();
        $spMsgType = 'error';
    }
}
if ($spActivo && isset($procedimientos[$spActivo]) && $_SERVER['REQUEST_METHOD'] === 'GET' && !$vistaActiva) {
    $spInfo = $procedimientos[$spActivo];
}

// Helper para formatear celdas
function formatCell(string $format, $value): string {
    return match($format) {
        'money'  => '<span class="precio-cell">' . number_format((float)$value, 2, ',', '.') . ' €</span>',
        'number' => '<span class="numero-cell">' . $value . '</span>',
        'date'   => '<span class="date-cell">' . (is_string($value) ? htmlspecialchars($value) : '') . '</span>',
        'email'  => '<span class="email-badge">' . htmlspecialchars($value) . '</span>',
        'stock'  => $value ? '<span class="stock-on"><i class="bi bi-check-circle-fill me-1"></i>Sí</span>'
                           : '<span class="stock-off"><i class="bi bi-x-circle-fill me-1"></i>No</span>',
        'tipo'   => match(strtoupper($value)) {
                        'COMPRA'   => '<span class="tipo-compra">COMPRA</span>',
                        'VENTA'    => '<span class="tipo-venta">VENTA</span>',
                        'ALQUILER' => '<span class="tipo-alquiler">ALQUILER</span>',
                        default    => htmlspecialchars($value),
                    },
        default  => htmlspecialchars((string)$value),
    };
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas · GameVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="./../css/styles.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark navbar-custom">
    <div class="container-fluid px-4">
        <a class="navbar-brand brand-logo" href="../../index.php">
            <i class="bi bi-controller me-2"></i>GameVault
        </a>
        <div class="d-flex gap-2 ms-auto">
            <a href="./../index.php" class="btn btn-nav-outline">
                <i class="bi bi-house me-1"></i>Inicio
            </a>
        </div>
    </div>
</nav>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="page-icon" style="background:rgba(124,92,252,.15);border-color:rgba(124,92,252,.35);color:#b39dff;">
                <i class="bi bi-terminal"></i>
            </div>
            <div>
                <h1 class="page-title">Consultas & Procedimientos</h1>
                <p class="page-subtitle">Ejecuta vistas y procedimientos almacenados de la base de datos</p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid px-4 main-content">
    <div class="row g-4">

        <!-- ── COLUMNA IZQUIERDA: panel de selección ── -->
        <div class="col-xl-3 col-lg-4">

            <!-- VISTAS -->
            <div class="panel-section">
                <div class="panel-section-header">
                    <i class="bi bi-table me-2"></i>Vistas
                    <span class="panel-count"><?= count($vistas) ?></span>
                </div>
                <div class="panel-list">
                    <?php foreach ($vistas as $key => $v): ?>
                    <a href="?vista=<?= $key ?>"
                       class="panel-item <?= $vistaActiva === $key ? 'active color-' . $v['color'] : '' ?>">
                        <span class="panel-item-icon color-<?= $v['color'] ?>">
                            <i class="bi <?= $v['icon'] ?>"></i>
                        </span>
                        <span class="panel-item-text">
                            <span class="panel-item-label"><?= $v['label'] ?></span>
                            <span class="panel-item-desc"><?= $v['desc'] ?></span>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- PROCEDIMIENTOS -->
            <div class="panel-section mt-3">
                <div class="panel-section-header">
                    <i class="bi bi-gear-wide-connected me-2"></i>Procedimientos
                    <span class="panel-count"><?= count($procedimientos) ?></span>
                </div>
                <div class="panel-list">
                    <?php foreach ($procedimientos as $key => $sp): ?>
                    <a href="?sp=<?= $key ?>"
                       class="panel-item <?= $spActivo === $key ? 'active color-accent' : '' ?>">
                        <span class="panel-item-icon color-accent">
                            <i class="bi <?= $sp['icon'] ?>"></i>
                        </span>
                        <span class="panel-item-text">
                            <span class="panel-item-label"><?= $sp['label'] ?></span>
                            <span class="panel-item-desc"><?= $sp['desc'] ?></span>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- ── COLUMNA DERECHA: resultados ── -->
        <div class="col-xl-9 col-lg-8">

            <!-- Estado inicial: nada seleccionado -->
            <?php if (!$vistaActiva && !$spActivo): ?>
            <div class="empty-console">
                <i class="bi bi-terminal-fill"></i>
                <h4>Selecciona una vista o procedimiento</h4>
                <p>Elige una opción del panel izquierdo para ejecutarla y ver los resultados aquí.</p>
            </div>

            <!-- RESULTADO DE VISTA -->
            <?php elseif ($vistaActiva && $vistaInfo): ?>
            <div class="result-card">
                <div class="result-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="result-icon color-<?= $vistaInfo['color'] ?>">
                            <i class="bi <?= $vistaInfo['icon'] ?>"></i>
                        </div>
                        <div>
                            <h2 class="result-title"><?= $vistaInfo['label'] ?></h2>
                            <p class="result-subtitle"><?= $vistaInfo['desc'] ?></p>
                        </div>
                    </div>
                    <span class="result-badge"><?= count($filas) ?> registro<?= count($filas) !== 1 ? 's' : '' ?></span>
                </div>

                <?php if (isset($errorVista)): ?>
                <div class="alert-dark-danger mt-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($errorVista) ?>
                </div>
                <?php elseif (empty($filas)): ?>
                <div class="empty-result">
                    <i class="bi bi-inbox"></i>
                    <p>Esta vista no devuelve resultados actualmente.</p>
                </div>
                <?php else: ?>
                <div class="table-responsive mt-3">
                    <table id="tablaResultados" class="table table-dark-custom" style="width:100%">
                        <thead>
                            <tr>
                                <?php foreach ($vistaInfo['cols'] as $col): ?>
                                <th><?= $col ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filas as $fila): ?>
                            <tr>
                                <?php foreach ($vistaInfo['keys'] as $i => $key): ?>
                                <td><?= formatCell($vistaInfo['format'][$i], $fila[$key] ?? '') ?></td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

            <!-- PROCEDIMIENTO -->
            <?php elseif ($spActivo && $spInfo): ?>
            <div class="result-card">
                <div class="result-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="result-icon color-accent">
                            <i class="bi <?= $spInfo['icon'] ?>"></i>
                        </div>
                        <div>
                            <h2 class="result-title"><?= $spInfo['label'] ?></h2>
                            <p class="result-subtitle"><?= $spInfo['desc'] ?></p>
                        </div>
                    </div>
                    <span class="sp-badge"><i class="bi bi-gear me-1"></i>Procedimiento</span>
                </div>

                <!-- Formulario de parámetros -->
                <form method="POST" class="sp-form" id="spForm">
                    <input type="hidden" name="sp" value="<?= $spActivo ?>">
                    <div class="row g-3 mt-1">
                        <?php foreach ($spInfo['params'] as $p): ?>
                        <div class="col-md-6">
                            <label class="form-label-dark"><?= $p['label'] ?></label>
                            <input
                                type="<?= $p['type'] ?>"
                                name="<?= $p['name'] ?>"
                                class="form-control form-control-dark"
                                placeholder="<?= $p['placeholder'] ?>"
                                <?= isset($p['step']) ? 'step="' . $p['step'] . '"' : '' ?>
                                value="<?= htmlspecialchars($_POST[$p['name']] ?? '') ?>"
                                required>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-neon" id="btnEjecutar">
                            <i class="bi bi-play-fill me-1"></i>Ejecutar
                        </button>
                    </div>
                </form>

                <!-- Resultado del procedimiento -->
                <?php if ($spMsg): ?>
                    <?php if ($spMsgType === 'success' && !($spInfo['action'] ?? false)): ?>
                        <!-- los resultados se muestran abajo -->
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (!empty($spResultado)): ?>
                <div class="table-responsive mt-4">
                    <div class="result-count-bar">
                        <i class="bi bi-table me-2"></i><?= count($spResultado) ?> resultado<?= count($spResultado) !== 1 ? 's' : '' ?>
                    </div>
                    <table id="tablaResultados" class="table table-dark-custom" style="width:100%">
                        <thead>
                            <tr>
                                <?php foreach ($spInfo['cols'] as $col): ?>
                                <th><?= $col ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($spResultado as $fila): ?>
                            <tr>
                                <?php foreach ($spInfo['keys'] as $i => $key): ?>
                                <td><?= formatCell($spInfo['format'][$i], $fila[$key] ?? '') ?></td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php elseif ($spMsg && count($spInfo['cols']) === 0 && $spMsgType === 'success'): ?>
                <div class="empty-result success-result mt-4">
                    <i class="bi bi-check-circle-fill"></i>
                    <p>Operación completada sin errores.</p>
                </div>
                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($spResultado) && !$spMsg): ?>
                <div class="empty-result mt-4">
                    <i class="bi bi-inbox"></i>
                    <p>El procedimiento no devolvió resultados.</p>
                </div>
                <?php endif; ?>

            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<footer class="footer-custom">
    <div class="container-fluid px-4 text-center">
        <i class="bi bi-controller me-1"></i>GameVault · Sistema de Gestión
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    // Inicializar DataTable si existe la tabla
    if ($('#tablaResultados').length) {
        $('#tablaResultados').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' },
            pageLength: 10,
            order: []
        });
    }

    // SweetAlert para procedimientos de acción (sin resultados)
    <?php if ($spMsg && ($spInfo['action'] ?? false)): ?>
    Swal.fire({
        icon: '<?= $spMsgType ?>',
        title: <?= $spMsgType === 'success' ? "'¡Listo!'" : "'Error'" ?>,
        text: '<?= addslashes($spMsg) ?>',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: <?= $spMsgType === 'success' ? "'#00f5a0'" : "'#ff4757'" ?>,
        iconColor: <?= $spMsgType === 'success' ? "'#00f5a0'" : "'#ff4757'" ?>,
        <?php if ($spMsgType === 'success'): ?>
        timer: 3000, timerProgressBar: true, showConfirmButton: false
        <?php endif; ?>
    });
    <?php endif; ?>

    // SweetAlert para errores de procedimientos con resultados
    <?php if ($spMsg && !($spInfo['action'] ?? false) && $spMsgType === 'error'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error al ejecutar',
        text: '<?= addslashes($spMsg) ?>',
        background: '#1a1a2e',
        color: '#e0e0e0',
        confirmButtonColor: '#ff4757',
        iconColor: '#ff4757'
    });
    <?php endif; ?>

    // Confirmación para procedimientos destructivos
    <?php if ($spActivo === 'sp_marcar_sin_stock'): ?>
    $('#spForm').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: '¿Confirmar operación?',
            text: 'Se marcará el videojuego como sin stock.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, ejecutar',
            cancelButtonText: 'Cancelar',
            background: '#1a1a2e',
            color: '#e0e0e0',
            confirmButtonColor: '#ff4757',
            cancelButtonColor: '#2d2d44',
            iconColor: '#ff4757',
            reverseButtons: true
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
    <?php endif; ?>

});
</script>
</body>
</html>
