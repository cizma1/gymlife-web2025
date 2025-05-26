<?php
require 'vendor/autoload.php'; //run autoloader


use Firebase\JWT\JWT;
use Firebase\JWT\Key;

//Include service
require_once __DIR__ . "/rest/services/UserService.php";
require_once __DIR__ . "/rest/services/TrainerService.php";
require_once __DIR__ . "/rest/services/MembershipService.php";
require_once __DIR__ . "/rest/services/ClassService.php";
require_once __DIR__ . "/rest/services/BookingService.php";
require_once __DIR__ . "/rest/services/AuthService.php";
require_once __DIR__ . "/middleware/AuthMiddleware.php";
require_once __DIR__ . '/data/roles.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

Flight::route('/*', function() {
   if(
       strpos(Flight::request()->url, '/auth/login') === 0 ||
       strpos(Flight::request()->url, '/auth/register') === 0 ||
       strpos(Flight::request()->url, '/public/v1/docs') === 0 
   ) {
       return TRUE;
   } else {
       try {
           $token = Flight::request()->getHeader("Authentication");
           if(!$token)
               Flight::halt(401, "Missing authentication header");


           $decoded_token = JWT::decode($token, new Key(Config::JWT_SECRET(), 'HS256'));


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

Flight::register("userService", "UserService");
Flight::register("trainerService", "TrainerService");
Flight::register("membershipService", "MembershipService");
Flight::register("classService", "ClassService");
Flight::register("bookingService", "BookingService");
Flight::register("auth_service", "AuthService"); //register auth service
Flight::register("auth_middleware", "AuthMiddleware"); //register auth middleware
Flight::register("auth_dao", "AuthDao"); // register auth_dao for use in AuthRoutes


Flight::route('/', function(){  //define route and define function to handle request
   echo 'Hello world!';
});

Flight::start();  //start FlightPHP
?>
