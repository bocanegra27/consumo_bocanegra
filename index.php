<?php
$module = $_GET['module'] ?? 'seguridad';
$action = $_GET['action'] ?? 'showLogin';

$controllerName = '';
switch ($module) {
    case 'seguridad': $controllerName = 'Auth'; break;
    case 'usuarios': $controllerName = 'Usuario'; break;
    case 'pedidos': $controllerName = 'Pedido'; break;
    case 'personalizaciones': $controllerName = 'Personalizacion'; break;
    case 'contactos': $controllerName = 'Contacto'; break;
    case 'dashboard': $controllerName = 'Dashboard'; break;
}

if (empty($controllerName)) { die("Error 404: El módulo no es válido."); }

$controllerClass = $controllerName . 'Controller';
$controllerFile = __DIR__ . '/modulos/' . $module . '/controlador/' . $controllerClass . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerClass();
    $method = '';
    $routeKey = $module . '_' . $action;

    switch ($routeKey) {
        case 'seguridad_showLogin': $method = 'showLoginForm'; break;
        case 'seguridad_login':     $method = 'handleLogin'; break;
        case 'seguridad_logout':    $method = 'handleLogout'; break;
        case 'usuarios_showRegister':   $method = 'showRegistrationForm'; break;
        case 'usuarios_register':       $method = 'handleRegistration'; break;
        case 'usuarios_list':           $method = 'listUsers'; break;
        case 'usuarios_showEditForm':   $method = 'showEditForm'; break;
        case 'usuarios_handleUpdate':   $method = 'handleUpdate'; break;
        case 'usuarios_listInactive':   $method = 'listInactiveUsers'; break;
        case 'usuarios_handleChangeStatus': $method = 'handleChangeStatus'; break;
        case 'pedidos_list': $method = 'listPedidos'; break;
        case 'pedidos_showDetails': $method = 'showPedidoDetails'; break;
        case 'pedidos_handleUpdateStatus': $method = 'handleUpdateStatus'; break;
        case 'personalizaciones_list': $method = 'listPersonalizaciones'; break;
        case 'personalizaciones_showDetails': $method = 'showPersonalizacionDetails'; break;
        case 'contactos_list': $method = 'listContactos'; break;
        case 'contactos_showDetails': $method = 'showContactoDetails'; break;
        case 'contactos_handleUpdate': $method = 'handleUpdate'; break;
        case 'dashboard_show': $method = 'showDashboard'; break;
        default: $method = 'showLoginForm'; break;
    }

    if (method_exists($controller, $method)) {
        $controller->$method();
    } else {
        die("Error 404: La acción '$action' no existe en el módulo '$module'.");
    }
} else {
    die("Error 404: No se pudo encontrar el archivo del controlador: " . $controllerFile);
}