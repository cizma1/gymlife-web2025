<?php
require_once __DIR__ . '/../services/UserService.php';

Flight::set('user_service', new UserService());

/**
 * @OA\Post(
 *     path="/users",
 *     tags={"User"},
 *     summary="Create a new user",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "name", "password"},  ; ← adjust required fields
 *             @OA\Property(property="email", type="string", format="email"),
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="password", type="string", format="password")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="User successfully created"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="User with this email already exists or invalid input"
 *     )
 * )
 */

Flight::route('GET /users', function() {
    $data = Flight::request()->data->getData();
    try {
        $user = Flight::get('user_service')->createUser($data);
        Flight::json($user, 200);
    } catch (Exception $e) {
        Flight::json(['error' => $e->getMessage()], 400);
    }
});

/**
 * @OA\Get(
 *     path="/users/email/{email}",
 *     tags={"User"},
 *     summary="Get user by email",
 *     @OA\Parameter(
 *         name="email",
 *         in="path",
 *         required=true,
 *         description="Email of the user",
 *         @OA\Schema(type="string", format="email")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="User found"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="User not found"
 *     )
 * )
 */

Flight::route('GET /users/email/@email', function($email) {
    $user = Flight::get('user_service')->getByEmail($email);
    if ($user) {
        Flight::json($user);
    } else {
        Flight::json(['error' => 'User not found'], 404);
    }
});
?>