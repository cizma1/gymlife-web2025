<?php

require_once __DIR__ . '/../services/ClassService.php';

Flight::set('classService', new ClassService());

/**
 * @OA\Get(
 *     path="/classes",
 *     tags={"Classes"},
 *     summary="Get all gym classes",
 *     @OA\Response(
 *         response=200,
 *         description="List of all classes",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/GymClass"))
 *     )
 * )
 */


Flight::route('GET /classes', function() {
    $data = Flight::get('class_service')->get_all();
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/classes/trainer/{trainer_id}",
 *     tags={"Classes"},
 *     summary="Get classes by trainer ID",
 *     @OA\Parameter(
 *         name="trainer_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of classes taught by trainer",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/GymClass"))
 *     )
 * )
 */

Flight::route('GET /classes/trainer/@trainer_id', function($trainer_id) {
    $data = Flight::get('class_service')->getByTrainerId($trainer_id);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/classes/name/{class_name}",
 *     tags={"Classes"},
 *     summary="Get classes by class name",
 *     @OA\Parameter(
 *         name="class_name",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string", example="Yoga")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of classes with given name",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/GymClass"))
 *     )
 * )
 */

Flight::route('GET /classes/name/@class_name', function($class_name) {
    $data = Flight::get('class_service')->getByClassName($class_name);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/classes/schedule/{schedule}",
 *     tags={"Classes"},
 *     summary="Get classes by schedule",
 *     @OA\Parameter(
 *         name="schedule",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string", example="Monday 10:00")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of classes with given schedule",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/GymClass"))
 *     )
 * )
 */

Flight::route('GET /classes/schedule/@schedule', function($schedule) {
    $data = Flight::get('class_service')->getBySchedule($schedule);
    Flight::json($data);
});

?>