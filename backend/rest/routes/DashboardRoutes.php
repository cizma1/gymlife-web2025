<?php
Flight::register('dashboardService', 'DashboardService');

/**
 * @OA\Get(
 *     path="/dashboard/stats",
 *     tags={"dashboard"},
 *     security={{"ApiKey": {}}},
 *     summary="Get dashboard statistics",
 *     @OA\Response(
 *         response=200,
 *         description="Returns dashboard statistics based on user role"
 *     )
 * )
 */
Flight::route('GET /dashboard/stats', function() {
    Flight::auth_middleware()->authorizeRole([Roles::ADMIN]);
    $user = Flight::auth_middleware()->getUser();
    Flight::json(Flight::dashboardService()->getStats($user));
});

/**
 * @OA\Get(
 *     path="/dashboard/members",
 *     tags={"dashboard"},
 *     security={{"ApiKey": {}}},
 *     summary="Get all members (admin/trainer only)",
 *     @OA\Response(
 *         response=200,
 *         description="Returns list of members"
 *     )
 * )
 */
Flight::route('GET /dashboard/members', function() {
    Flight::auth_middleware()->authorizeRole([Roles::ADMIN]);
    Flight::json(Flight::dashboardService()->getMembers());
});

/**
 * @OA\Get(
 *     path="/dashboard/trainers",
 *     tags={"dashboard"},
 *     security={{"ApiKey": {}}},
 *     summary="Get all trainers (admin only)",
 *     @OA\Response(
 *         response=200,
 *         description="Returns list of trainers"
 *     )
 * )
 */
Flight::route('GET /dashboard/trainers', function() {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::dashboardService()->getTrainers());
});

/**
 * @OA\Get(
 *     path="/dashboard/profile",
 *     tags={"dashboard"},
 *     security={{"ApiKey": {}}},
 *     summary="Get user profile",
 *     @OA\Response(
 *         response=200,
 *         description="Returns user profile data"
 *     )
 * )
 */
Flight::route('GET /dashboard/profile', function() {
    Flight::auth_middleware()->authorizeRole([Roles::ADMIN]);
    $user = Flight::auth_middleware()->getUser();
    Flight::json(Flight::dashboardService()->getProfile($user->id));
});

/**
 * @OA\Put(
 *     path="/dashboard/profile",
 *     tags={"dashboard"},
 *     security={{"ApiKey": {}}},
 *     summary="Update user profile",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="email", type="string"),
 *             @OA\Property(property="phone", type="string")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Profile updated successfully"
 *     )
 * )
 */
Flight::route('PUT /dashboard/profile', function() {
    Flight::auth_middleware()->authorizeRole([Roles::ADMIN]);
    $user = Flight::auth_middleware()->getUser();
    $data = Flight::request()->data->getData();
    Flight::json(Flight::dashboardService()->updateProfile($user->id, $data));
});
?> 