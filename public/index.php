<?php
// public/index.php -- front controller: every page request enters here (Day 8)
require __DIR__ . '/../app/bootstrap.php';

$route  = $_GET['route'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];

// route name => [HTTP method => [controller, action]]
$routes = [
    'home'      => ['GET'  => ['HomeController', 'index']],
    'register'  => ['GET'  => ['AuthController', 'showRegister'],
                    'POST' => ['AuthController', 'register']],
    'login'     => ['GET'  => ['AuthController', 'showLogin'],
                    'POST' => ['AuthController', 'login']],
    'logout'    => ['POST' => ['AuthController', 'logout']],
    'dashboard' => ['GET'  => ['DashboardController', 'index']],

    // Public price list and JSON API (read-only GET requests)
    'price-list'       => ['GET' => ['PriceListController', 'index']],
    'api-services'     => ['GET' => ['ApiController', 'services']],
    'api-availability' => ['GET' => ['ApiController', 'availability']],

    // Appointments (clients: own only; admin: all)
    'appointments'        => ['GET'  => ['AppointmentController', 'index']],
    'appointment-form'    => ['GET'  => ['AppointmentController', 'form']],
    'appointment-view'    => ['GET'  => ['AppointmentController', 'show']],
    'appointment-store'   => ['POST' => ['AppointmentController', 'store']],
    'appointment-update'  => ['POST' => ['AppointmentController', 'update']],
    'appointment-status'  => ['POST' => ['AppointmentController', 'status']],
    'appointment-cancel'  => ['POST' => ['AppointmentController', 'cancel']],
    'appointment-delete'  => ['POST' => ['AppointmentController', 'delete']],

    // Users (admin only)
    'users'       => ['GET'  => ['UserController', 'index']],
    'user-view'   => ['GET'  => ['UserController', 'show']],
    'user-form'   => ['GET'  => ['UserController', 'form']],
    'user-store'  => ['POST' => ['UserController', 'store']],
    'user-update' => ['POST' => ['UserController', 'update']],
    'user-delete' => ['POST' => ['UserController', 'delete']],

    // Technicians (admin only)
    'technicians'       => ['GET'  => ['TechnicianController', 'index']],
    'technician-form'   => ['GET'  => ['TechnicianController', 'form']],
    'technician-store'  => ['POST' => ['TechnicianController', 'store']],
    'technician-update' => ['POST' => ['TechnicianController', 'update']],
    'technician-delete' => ['POST' => ['TechnicianController', 'delete']],

    // Services (admin only)
    'services'        => ['GET'  => ['ServiceController', 'index']],
    'service-form'    => ['GET'  => ['ServiceController', 'form']],
    'service-store'   => ['POST' => ['ServiceController', 'store']],
    'service-update'  => ['POST' => ['ServiceController', 'update']],
    'service-delete'  => ['POST' => ['ServiceController', 'delete']],
];

if (!isset($routes[$route])) {
    http_response_code(404);
    render('errors/error', ['code' => 404, 'message' => 'Page not found.'], 'Not found');
    exit;
}

if (!isset($routes[$route][$method])) {
    http_response_code(405);
    header('Allow: ' . implode(', ', array_keys($routes[$route])));
    render('errors/error', ['code' => 405, 'message' => 'This action is not allowed.'], 'Not allowed');
    exit;
}

// Every state-changing request must carry a valid CSRF token
if ($method === 'POST') {
    csrf_verify();
}

[$class, $action] = $routes[$route][$method];
(new $class())->$action();
