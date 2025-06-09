<?php
require_once __DIR__ . '/../utils/Roles.php';
Flight::register('userService', 'UserService');

/**
 * @OA\Get(
 *      path="/users",
 *      tags={"users"},
 *      security={{"ApiKey": {}}},
 *      summary="Get all users",
 *      @OA\Response(
 *           response=200,
 *           description="Array of all users in the database"
 *      )
 * )
 */

Flight::route('GET /users', function() {
    try {
        Flight::auth_middleware()->authorizeRole([Roles::ADMIN, Roles::USER]);
        $users = Flight::userService()->getAll();
        Flight::json(['data' => $users]);
    } catch (Exception $e) {
        Flight::json(['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()], 500);
    }
});

/**
 * @OA\Get(
 *     path="/users/email/{email}",
 *     tags={"users"},
 *     security={{"ApiKey": {}}},
 *     summary="Get user by email",
 *     @OA\Parameter(
 *         name="email",
 *         in="path",
 *         required=true,
 *         description="User's email address",
 *         @OA\Schema(type="string", example="test@example.com")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Returns the user with the given email"
 *     )
 * )
 */

Flight::route('GET /users/email/@email', function($email) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::userService()->getByEmail($email));
});

/**
 * @OA\Get(
 *     path="/users/id/{id}",
 *     tags={"users"},
 *     security={{"ApiKey": {}}},
 *     summary="Get user by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Returns the user with the given ID"
 *     )
 * )
 */

Flight::route('GET /users/id/@id', function($id) {
    Flight::auth_middleware()->authorizeRole([Roles::ADMIN, Roles::USER]);
    Flight::json(Flight::userService()->getById($id));
});

/**
 * @OA\Post(
 *     path="/users/register",
 *     tags={"users"},
 *     security={{"ApiKey": {}}},
 *     summary="Register a new user",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "password", "name"},
 *             @OA\Property(property="email", type="string", example="newuser@example.com"),
 *             @OA\Property(property="password", type="string", example="password123"),
 *             @OA\Property(property="name", type="string", example="John Doe")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="New user created"
 *     )
 * )
 */

Flight::route('POST /users/register', function(){
    $data = Flight::request()->data->getData();
    Flight::json(Flight::userService()->createUser($data));
});

/**
 * @OA\Put(
 *     path="/users/{id}",
 *     tags={"users"},
 *     security={{"ApiKey": {}}},
 *     summary="Update a user by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="email", type="string", example="updated@example.com"),
 *             @OA\Property(property="name", type="string", example="Updated Name"),
 *             @OA\Property(property="password", type="string", example="newpassword123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="User updated"
 *     )
 * )
 */

Flight::route('PUT /users/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::userService()->update($id,$data));
});

/**
 * @OA\Delete(
 *     path="/users/{id}",
 *     tags={"users"},
 *     security={{"ApiKey": {}}},
 *     summary="Delete a user by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="User deleted"
 *     )
 * )
 */

Flight::route('DELETE /users/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::userService()->delete($id));
});

?>