<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bs-primary: #009688; }
        body { background-color: #f8f9fa; }
        .navbar { background-color: var(--bs-primary); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php?module=dashboard&action=show">Mi Aplicación</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php?module=usuarios&action=list">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=pedidos&action=list">Pedidos</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=personalizaciones&action=list">Personalizaciones</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=contactos&action=list">Contacto</a></li>
            </ul>
            <ul class="navbar-nav ms-auto"><li class="nav-item"><a class="btn btn-outline-light" href="index.php?module=seguridad&action=logout">Cerrar Sesión</a></li></ul>
        </div>
    </div>
</nav>
    <main class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h1 class="h3 mb-0">Gestión de Pedidos</h1></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Código</th>
                                <th>Fecha de Creación</th>
                                <th>Comentarios</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($pedidos) && !empty($pedidos)): foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($pedido['ped_id']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['pedCodigo']); ?></td>
                                    <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($pedido['pedFechaCreacion']))); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['pedComentarios'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="index.php?module=pedidos&action=showDetails&id=<?php echo htmlspecialchars($pedido['ped_id']); ?>" class="btn btn-info btn-sm">Ver Detalles</a>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="5" class="text-center">No hay pedidos para mostrar.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>