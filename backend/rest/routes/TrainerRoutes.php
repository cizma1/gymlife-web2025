<?php
require_once __DIR__ . '/../services/TrainerService.php';

Flight::set('trainerService', new TrainerService());

/**
 * @OA\Tag(
 *     name="Trainers",
 *     description="Operations related to personal trainers"
 */

Flight::route('GET /trainers', function() {
    $trainers = Flight::get('trainerService')->getAll();
    Flight::json($trainers);
});

/**
 * @OA\Get(
 *     path="/trainers",
 *     tags={"Trainers"},
 *     summary="Get all trainers",
 *     @OA\Response(
 *         response=200,
 *         description="List of all trainers",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Trainer"))
 *     )
 * )
 */

Flight::route('GET /trainers/@user_id', function($user_id) {
    $trainer = Flight::get('trainerService')->getById($user_id);
    if ($trainer) {
        Flight::json($trainer);
    } else {
        Flight::json(['error' => 'Trainer not found'], 404);
    }
});

/**
 * @OA\Get(
 *     path="/trainers/{user_id}",
 *     tags={"Trainers"},
 *     summary="Get trainer by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Trainer found",
 *         @OA\JsonContent(ref="#/components/schemas/Trainer")
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Trainer not found"
 *     )
 * )
 */

Flight::route('GET /trainers/specialization/@specialization', function($specialization) {
    $data = Flight::get('trainer_service')->getBySpecialization($specialization);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/trainers/specialization/{specialization}",
 *     tags={"Trainers"},
 *     summary="Get trainers by specialization",
 *     @OA\Parameter(
 *         name="specialization",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of trainers with given specialization",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Trainer"))
 *     )
 * )
 */

Flight::route('GET /trainers/experience/@years', function($years) {
    $data = Flight::get('trainer_service')->getByExperienceYears($years);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/trainers/experience/{years}",
 *     tags={"Trainers"},
 *     summary="Get trainers by experience (in years)",
 *     @OA\Parameter(
 *         name="years",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of trainers with given years of experience",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Trainer"))
 *     )
 * )
 */

Flight::route('GET /trainers/availability/@availability', function($availability) {
    $data = Flight::get('trainer_service')->getByAvailability($availability);
    Flight::json($data);
});

?>