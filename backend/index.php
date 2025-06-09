<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type, Authentication');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'vendor/autoload.php'; //run autoloader


use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$allowedOrigins = [
    "https://gymlife-web-uoxgj.ondigitalocean.app",
    "http://127.0.0.1",
    "http://localhost"
];

Flight::before('start', function () use ($allowedOrigins) {
    if (isset($_SERVER['HTTP_ORIGIN']) && in_array($_SERVER['HTTP_ORIGIN'], $allowedOrigins)) {
        header("Access-Control-Allow-Origin: " . $_SERVER['HTTP_ORIGIN']);
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header("Access-Control-Allow-Credentials: true");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit();
    }
});

//Include service
require_once __DIR__ . "/rest/services/UserService.php";
require_once __DIR__ . "/rest/services/TrainerService.php";
require_once __DIR__ . "/rest/services/MembershipService.php";
require_once __DIR__ . "/rest/services/ClassService.php";
require_once __DIR__ . "/rest/services/BookingService.php";
require_once __DIR__ . "/rest/services/AuthService.php";
// require_once __DIR__ . "/rest/services/AdminService.php";
require_once __DIR__ . "/middleware/AuthMiddleware.php";
// require_once __DIR__ . '/data/roles.php';
require_once __DIR__ . '/rest/utils/Roles.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

Flight::route('/*', function() {
   if(
       strpos(Flight::request()->url, '/auth/login') === 0 ||
       strpos(Flight::request()->url, '/auth/register') === 0 ||
       strpos(Flight::request()->url, '/users/register') === 0 ||
       strpos(Flight::request()->url, '/public/v1/docs') === 0 
   ) {
       return TRUE;
   } else {
       try {
           // Accept Authorization: Bearer ... or Authentication header
           $token = Flight::request()->getHeader("Authorization");
           if ($token && strpos($token, 'Bearer ') === 0) {
               $token = substr($token, 7);
           }
           if (!$token) {
               $token = Flight::request()->getHeader("Authentication");
           }
           error_log('Token received: ' . $token); // Debug log
           if(!$token)
               Flight::halt(401, "Missing authentication header");

           try {
               $decoded_token = JWT::decode($token, new Key(Config::JWT_SECRET(), 'HS256'));
           } catch (Exception $e) {
               error_log('JWT decode error: ' . $e->getMessage()); // Debug log
               Flight::halt(401, $e->getMessage());
           }

           // Check if user is admin for admin routes
           if (strpos(Flight::request()->url, '/admin/') === 0 && $decoded_token->user->role !== 'admin') {
               Flight::halt(403, "Access denied. Admin privileges required.");
           }

           Flight::set('user', $decoded_token->user);
           Flight::set('jwt_token', $token);
           return TRUE;
       } catch (\Exception $e) {
           Flight::halt(401, $e->getMessage());
       }
   }
});


//Include routes
require_once __DIR__ . "/rest/routes/UserRoutes.php";
require_once __DIR__ . "/rest/routes/TrainerRoutes.php";
require_once __DIR__ . "/rest/routes/MembershipRoutes.php";
require_once __DIR__ . "/rest/routes/ClassRoutes.php";
require_once __DIR__ . "/rest/routes/BookingRoutes.php";
require_once __DIR__ . "/rest/routes/AuthRoutes.php";
// require_once __DIR__ . "/rest/routes/AdminRoutes.php";

Flight::register("userService", "UserService");
Flight::register("trainerService", "TrainerService");
Flight::register("membershipService", "MembershipService");
Flight::register("classService", "ClassService");
Flight::register("bookingService", "BookingService");
Flight::register("auth_service", "AuthService"); //register auth service
Flight::register("auth_middleware", "AuthMiddleware"); //register auth middleware
Flight::register("auth_dao", "AuthDao"); // register auth_dao for use in AuthRoutes
Flight::register("adminService", "AdminService");


Flight::route('/', function(){  //define route and define function to handle request
   echo 'Hello world!';
});

Flight::start();  //start FlightPHP
?>
