<?php
require_once 'UserDao.php';

$userDao = new UserDao();

$userDao->insert([
    'first_name' => 'John',
    'last_name' => 'Doe',
    'email' => 'john2@example.com',
    'password' => password_hash('password123', PASSWORD_DEFAULT),
    'phone_number' => '1234567890',
    'role' => 'member', 
    'join_date' => date('Y-m-d H:i:s') 
]);

$users = $userDao->getAll();
print_r($users);

?>