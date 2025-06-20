<?php
require 'vendor/autoload.php'; // run autoloader

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$allowedOrigins = [
    "https://gymlife-web-uoxgj.ondigitalocean.app",
    "http://127.0.0.1",
    "http://localhost"
];

// Handle CORS for preflight (OPTIONS) requests before Flight is started
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
        header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header("Access-Control-Allow-Credentials: true");
    }
    http_response_code(204); // No content for preflight
    exit();
}

// Allow CORS for actual requests
Flight::before('start', function () use ($allowedOrigins) {
    if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
        header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header("Access-Control-Allow-Credentials: true");
    }
});

// Include service files
require_once __DIR__ . "/rest/services/UserService.php";
require_once __DIR__ . "/rest/services/TrainerService.php";
require_once __DIR__ . "/rest/services/MembershipService.php";
require_once __DIR__ . "/rest/services/ClassService.php";
require_once __DIR__ . "/rest/services/BookingService.php";
require_once __DIR__ . "/rest/services/AuthService.php";
require_once __DIR__ . "/middleware/AuthMiddleware.php";
require_once __DIR__ . '/rest/utils/Roles.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

FLight::route('/', function(){
    Flight::json("benjo");
});

// Authentication middleware
Flight::route('/*', function () {
    if (
        strpos(Flight::request()->url, '/auth/login') === 0 ||
        strpos(Flight::request()->url, '/auth/register') === 0 ||
        strpos(Flight::request()->url, '/users/register') === 0 ||
        strpos(Flight::request()->url, '/public/v1/docs') === 0 ||
        strpos(Flight::request()->url, '/login') === 0
    ) {
        return true;
    } else {
        try {
            $token = Flight::request()->getHeader("Authorization");
            if ($token && strpos($token, 'Bearer ') === 0) {
                $token = substr($token, 7);
            }
            if (!$token) {
                $token = Flight::request()->getHeader("Authentication");
            }
            error_log('Token received: ' . $token); // Debug log

            if (!$token)
                Flight::halt(401, "Missing authentication header");

            try {
                $decoded_token = JWT::decode($token, new Key(Config::JWT_SECRET(), 'HS256'));
            } catch (Exception $e) {
                error_log('JWT decode error: ' . $e->getMessage());
                Flight::halt(401, $e->getMessage());
            }

            if (strpos(Flight::request()->url, '/admin/') === 0 && $decoded_token->user->role !== 'admin') {
                Flight::halt(403, "Access denied. Admin privileges required.");
            }

            Flight::set('user', $decoded_token->user);
            Flight::set('jwt_token', $token);
            return true;
        } catch (\Exception $e) {
            Flight::halt(401, $e->getMessage());
        }
    }
});

// Include route files
require_once __DIR__ . "/rest/routes/UserRoutes.php";
require_once __DIR__ . "/rest/routes/TrainerRoutes.php";
require_once __DIR__ . "/rest/routes/MembershipRoutes.php";
require_once __DIR__ . "/rest/routes/ClassRoutes.php";
require_once __DIR__ . "/rest/routes/BookingRoutes.php";
require_once __DIR__ . "/rest/routes/AuthRoutes.php";

// Register services
Flight::register("userService", "UserService");
Flight::register("trainerService", "TrainerService");
Flight::register("membershipService", "MembershipService");
Flight::register("classService", "ClassService");
Flight::register("bookingService", "BookingService");
Flight::register("auth_service", "AuthService");
Flight::register("auth_middleware", "AuthMiddleware");
Flight::register("auth_dao", "AuthDao");
Flight::register("adminService", "AdminService");

// Define a test route
Flight::route('/', function () {
    echo 'Hello world!';
});

// Start the FlightPHP app
Flight::start();

