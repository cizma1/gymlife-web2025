<?php
Flight::register('trainerService', 'TrainerService');

/**
 * @OA\Get(
 *      path="/trainers",
 *      tags={"trainers"},
 *      security={{"ApiKey": {}}},
 *      summary="Get all trainers",
 *      @OA\Response(
 *           response=200,
 *           description="Array of all trainers in the database"
 *      )
 * )
 */

Flight::route('GET /trainers', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::trainerService()->getAll());
});

/**
 * @OA\Get(
 *     path="/trainers/user/{user_id}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Get trainer by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trainer with matching user ID"
 *     )
 * )
 */

Flight::route('GET /trainers/user/@user_id', function($user_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $trainer = Flight::trainerService()->getByUserId($user_id);
    Flight::json($trainer);
});

/**
 * @OA\Get(
 *     path="/trainers/specialization/{specialization}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Get trainers by specialization",
 *     @OA\Parameter(
 *         name="specialization",
 *         in="path",
 *         required=true,
 *         description="Trainer specialization",
 *         @OA\Schema(type="string", example="Strength Training")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of trainers with given specialization"
 *     )
 * )
 */

Flight::route('GET /trainers/specialization/@specialization', function($specialization) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $trainers = Flight::trainerService()->getBySpecialization($specialization);
    Flight::json($trainers);
});

/**
 * @OA\Get(
 *     path="/trainers/experience/{years}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Get trainers by years of experience",
 *     @OA\Parameter(
 *         name="years",
 *         in="path",
 *         required=true,
 *         description="Minimum years of experience",
 *         @OA\Schema(type="integer", example=3)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of trainers with given or more experience"
 *     )
 * )
 */

Flight::route('GET /trainers/experience/@years', function($years) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::trainerService()->getByExperienceYears($years);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/trainers/availability/{availability}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Get trainers by availability",
 *     @OA\Parameter(
 *         name="availability",
 *         in="path",
 *         required=true,
 *         description="Trainer availability status",
 *         @OA\Schema(type="string", example="available")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of trainers with given availability"
 *     )
 * )
 */

Flight::route('GET /trainers/availability/@availability', function($availability) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::trainerService()->getByAvailability($availability);
    Flight::json($data);
});

/**
 * @OA\Post(
 *     path="/trainers",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Create a new trainer",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"user_id", "specialization", "experience_years", "availability"},
 *             @OA\Property(property="user_id", type="integer", example=10),
 *             @OA\Property(property="specialization", type="string", example="CrossFit"),
 *             @OA\Property(property="experience_years", type="integer", example=5),
 *             @OA\Property(property="availability", type="string", example="available")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trainer created"
 *     )
 * )
 */

Flight::route('POST /trainers', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::get('trainerService')->create($data));
});

/**
 * @OA\Put(
 *     path="/trainers/{user_id}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Update trainer by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=10)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="specialization", type="string", example="Yoga"),
 *             @OA\Property(property="experience_years", type="integer", example=7),
 *             @OA\Property(property="availability", type="string", example="not available")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trainer updated"
 *     )
 * )
 */

Flight::route('PUT /trainers/@user_id', function($user_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::get('trainerService')->update($user_id, $data));
});

/**
 * @OA\Delete(
 *     path="/trainers/{user_id}",
 *     tags={"trainers"},
 *     security={{"ApiKey": {}}},
 *     summary="Delete trainer by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=10)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trainer deleted"
 *     )
 * )
 */

Flight::route('DELETE /trainers/@user_id', function($user_id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::get('trainerService')->delete($user_id));
});

?>