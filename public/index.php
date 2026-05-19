<?php
// ============================================================
// public/index.php  –  Front Controller
// ============================================================
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

// Bootstrap
require_once ROOT_PATH . '/config/env.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/app/core/Auth.php';
require_once ROOT_PATH . '/app/core/CSRF.php';
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/core/Model.php';
require_once ROOT_PATH . '/app/core/Router.php';

// Servicios
require_once ROOT_PATH . '/app/services/RouteOptimizer.php';

// Modelos
require_once ROOT_PATH . '/app/models/Usuario.php';
require_once ROOT_PATH . '/app/models/Cliente.php';
require_once ROOT_PATH . '/app/models/Obra.php';
require_once ROOT_PATH . '/app/models/Vehiculo.php';
require_once ROOT_PATH . '/app/models/Solicitud.php';
require_once ROOT_PATH . '/app/models/Programacion.php';
require_once ROOT_PATH . '/app/models/UnidadOperativa.php';

// Controladores
require_once ROOT_PATH . '/app/controllers/AuthController.php';
require_once ROOT_PATH . '/app/controllers/ClientePortalController.php';
require_once ROOT_PATH . '/app/controllers/LogisticaController.php';
require_once ROOT_PATH . '/app/controllers/AdminController.php';
require_once ROOT_PATH . '/app/controllers/ProfileController.php';
require_once ROOT_PATH . '/app/controllers/PublicRequestController.php';

// Iniciar sesión
Auth::startSession();

// Enrutar
$router = new Router();
$router->dispatch();
