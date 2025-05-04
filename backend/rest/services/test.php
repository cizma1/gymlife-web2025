<?php
require_once 'UserService.php';


$user_s = new UserService();


print_r($user_s->getByEmail("john@example.com"));