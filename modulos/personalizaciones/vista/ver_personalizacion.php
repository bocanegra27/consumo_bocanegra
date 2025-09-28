<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Personalización</title>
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
            <div class="card-header bg-white"><h1 class="h3 mb-0">Detalles de Personalización</h1></div>
            <div class="card-body">
                <?php if (isset($personalizacion) && $personalizacion): ?>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>ID:</strong> <?php echo htmlspecialchars($personalizacion['id']); ?></p>
                            <p><strong>Fecha:</strong> <?php echo htmlspecialchars($personalizacion['fecha']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Cliente:</strong> <?php echo htmlspecialchars($personalizacion['usuarioNombre']); ?></p>
                        </div>
                    </div>

                    <h5 class="mt-4">Opciones Seleccionadas</h5>
                    <?php if (isset($personalizacion['detalles']) && !empty($personalizacion['detalles'])): ?>
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Opción</th>
                                    <th>Valor Seleccionado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($personalizacion['detalles'] as $detalle): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($detalle['opcionNombre']); ?></td>
                                        <td><?php echo htmlspecialchars($detalle['valNombre']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted">No hay detalles de personalización para mostrar.</p>
                    <?php endif; ?>

                    <a href="index.php?module=personalizaciones&action=list" class="btn btn-secondary mt-3">Volver a la lista</a>
                <?php else: ?>
                    <div class="alert alert-danger" role="alert"><?php echo $error_message ?? "No se pudo cargar la información de la personalización."; ?></div>
                    <a href="index.php?module=personalizaciones&action=list" class="btn btn-primary">Volver a la lista</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>