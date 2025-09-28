<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --bs-primary: #009688; }
        body { background-color: #f8f9fa; }
        .navbar { background-color: var(--bs-primary); }
        .card-title-icon { font-size: 1.5rem; margin-right: 0.5rem; vertical-align: middle; }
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

        <?php if (isset($pedido) && $pedido): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Detalles del Pedido: <strong><?php echo htmlspecialchars($pedido['pedCodigo']); ?></strong></h1>
                <a href="index.php?module=pedidos&action=list" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver a la lista</a>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-4"><i class="bi bi-file-earmark-text card-title-icon"></i>Información General</h5>
                            <dl class="row">
                                <dt class="col-sm-4">Fecha de Creación</dt>
                                <dd class="col-sm-8"><?php echo htmlspecialchars(date('d/m/Y h:i A', strtotime($pedido['pedFechaCreacion']))); ?></dd>
                                <dt class="col-sm-4">Estado Actual</dt>
                                <dd class="col-sm-8"><span class="badge bg-primary fs-6"><?php echo htmlspecialchars($pedido['estadoNombre']); ?></span></dd>
                            </dl>
                            <hr>
                            <h6><i class="bi bi-chat-left-text"></i> Comentarios</h6>
                            <p class="text-muted fst-italic"><?php echo !empty($pedido['pedComentarios']) ? nl2br(htmlspecialchars($pedido['pedComentarios'])) : 'No hay comentarios para este pedido.'; ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-4"><i class="bi bi-people card-title-icon"></i>Personas Involucradas</h5>
                            <p><strong>Cliente:</strong><br><?php echo htmlspecialchars($pedido['clienteNombre'] ?? 'N/A'); ?></p>
                            <p class="mb-0"><strong>Empleado Asignado:</strong><br><?php echo htmlspecialchars($pedido['empleadoNombre'] ?? 'N/A'); ?></p>
                        </div>
                    </div>

                    <?php 
                    $estadoActual = strtolower($pedido['estadoNombre'] ?? '');
                    if ($estadoActual !== 'completado' && $estadoActual !== 'cancelado'): 
                    ?>
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4"><i class="bi bi-pencil-square card-title-icon"></i>Gestionar Pedido</h5>
                                <form action="index.php?module=pedidos&action=handleUpdateStatus" method="POST">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($pedido['ped_id']); ?>">
                                    <div class="mb-3">
                                        <label for="estId" class="form-label">Cambiar Estado</label>
                                        <select class="form-select" name="estId" id="estId">
                                            <?php if (isset($estados)): foreach ($estados as $estado): ?>
                                                <option value="<?php echo htmlspecialchars($estado['est_id']); ?>" <?php echo ($estado['est_id'] == $pedido['estId']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($estado['estNombre']); ?>
                                                </option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="usuIdEmpleado" class="form-label">Asignar Empleado</label>
                                        <select class="form-select" name="usuIdEmpleado" id="usuIdEmpleado">
                                            <option value="">-- No Asignar --</option>
                                            <?php if (isset($empleados)): foreach ($empleados as $empleado): ?>
                                                <option value="<?php echo htmlspecialchars($empleado['id']); ?>" <?php echo ($empleado['id'] == ($pedido['usuIdEmpleado'] ?? null)) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($empleado['nombre']); ?>
                                                </option>
                                            <?php endforeach; endif; ?>
                                        </select>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar Cambios</button>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal"><i class="bi bi-x-circle"></i> Cancelar Pedido</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert"><?php echo $error_message ?? "No se pudo cargar la información del pedido."; ?></div>
            <a href="index.php?module=pedidos&action=list" class="btn btn-primary">Volver a la lista</a>
        <?php endif; ?>
    </main>

    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Confirmar Cancelación</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><p>¿Estás seguro de que deseas cancelar este pedido? Esta acción no se puede deshacer.</p></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <form action="index.php?module=pedidos&action=handleUpdateStatus" method="POST">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($pedido['ped_id']); ?>">
                        <input type="hidden" name="estId" value="4"> 
                        <button type="submit" class="btn btn-danger">Sí, Cancelar Pedido</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>