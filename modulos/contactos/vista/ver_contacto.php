<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Mensaje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php?module=usuarios&action=list">Usuarios</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=pedidos&action=list">Pedidos</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?module=personalizaciones&action=list">Personalizaciones</a></li>
                <li class="nav-item"><a class="nav-link active" href="index.php?module=contactos&action=list">Contacto</a></li>
            </ul>
            <ul class="navbar-nav ms-auto"><li class="nav-item"><a class="btn btn-outline-light" href="index.php?module=seguridad&action=logout">Cerrar Sesión</a></li></ul>
        </div>
    </nav>

    <main class="container mt-5">
        <?php
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        if (isset($_SESSION['flash_message'])):
        ?>
            <div class="alert alert-<?php echo $_SESSION['flash_message']['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['flash_message']['text']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
            unset($_SESSION['flash_message']);
        endif;
        ?>

        <?php if (isset($contacto) && $contacto): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Mensaje de: <strong><?php echo htmlspecialchars($contacto['nombre']); ?></strong></h1>
                <a href="index.php?module=contactos&action=list" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver a la lista</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between">
                            <span><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($contacto['correo']); ?></span>
                            <span><i class="bi bi-calendar-event"></i> <?php echo htmlspecialchars(date('d/m/Y h:i A', strtotime($contacto['fechaEnvio']))); ?></span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Mensaje:</h5>
                            <p class="card-text bg-light p-3 rounded border">
                                <?php echo nl2br(htmlspecialchars($contacto['mensaje'])); ?>
                            </p>
                            <hr>
                            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($contacto['telefono'] ?? 'No proporcionado'); ?></p>
                            <p><strong>Estado Actual:</strong> <span class="badge bg-info text-dark"><?php echo htmlspecialchars($contacto['estado']); ?></span></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3"><i class="bi bi-pencil-square"></i> Gestionar Mensaje</h5>
                            <form action="index.php?module=contactos&action=handleUpdate" method="POST">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($contacto['id']); ?>">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Cambiar Estado</label>
                                    <select name="estado" id="estado" class="form-select">
                                        <option value="pendiente" <?php echo ($contacto['estado'] == 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                                        <option value="atendido" <?php echo ($contacto['estado'] == 'atendido') ? 'selected' : ''; ?>>Atendido</option>
                                        <option value="archivado" <?php echo ($contacto['estado'] == 'archivado') ? 'selected' : ''; ?>>Archivado</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="notas" class="form-label">Notas Internas</label>
                                    <textarea name="notas" id="notas" rows="4" class="form-control"><?php echo htmlspecialchars($contacto['notas'] ?? ''); ?></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert"><?php echo $error_message ?? "No se pudo cargar la información del mensaje."; ?></div>
            <a href="index.php?module=contactos&action=list" class="btn btn-primary">Volver a la lista</a>
        <?php endif; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>