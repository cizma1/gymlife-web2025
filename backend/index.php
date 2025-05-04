<?php
require 'vendor/autoload.php'; //run autoloader

require_once __DIR__ . "/rest/services/UserService.php";
require_once __DIR__ . "/rest/routes/UserRoutes.php";

Flight::register("user_service", "UserService");
Flight::route('/', function(){  //define route and define function to handle request
   echo 'Hello world!';
});

Flight::start();  //start FlightPHP
?>
