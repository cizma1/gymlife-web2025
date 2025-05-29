<?php
Flight::register('class_service', 'ClassService');

/**
 * @OA\Get(
 *      path="/classes",
 *      tags={"classes"},
 *      security={{"ApiKey": {}}},
 *      summary="Get all classes",
 *      @OA\Response(
 *           response=200,
 *           description="Array of all classes in the database"
 *      )
 * )
 */

Flight::route('GET /classes', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::classService()->getAll());
});

/**
 * @OA\Get(
 *     path="/classes/trainer/{trainer_id}",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Get classes by trainer ID",
 *     @OA\Parameter(
 *         name="trainer_id",
 *         in="path",
 *         required=true,
 *         description="Trainer ID",
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Classes for the specified trainer"
 *     )
 * )
 */

Flight::route('GET /classes/trainer/@trainer_id', function($trainer_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::classService()->getByTrainerId($trainer_id);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/classes/name/{class_name}",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Get classes by name",
 *     @OA\Parameter(
 *         name="class_name",
 *         in="path",
 *         required=true,
 *         description="Name of the class",
 *         @OA\Schema(type="string", example="Yoga")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Classes matching the name"
 *     )
 * )
 */

Flight::route('GET /classes/name/@class_name', function($class_name) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::classService()->getByClassName($class_name);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/classes/schedule/{schedule}",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Get classes by schedule",
 *     @OA\Parameter(
 *         name="schedule",
 *         in="path",
 *         required=true,
 *         description="Class schedule time or date",
 *         @OA\Schema(type="string", example="Monday 10:00")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Classes matching the schedule"
 *     )
 * )
 */

Flight::route('GET /classes/schedule/@schedule', function($schedule) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::classService()->getBySchedule($schedule);
    Flight::json($data);
});

/**
 * @OA\Post(
 *     path="/classes",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Create a new class",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "schedule", "trainer_id"},
 *             @OA\Property(property="name", type="string", example="Pilates"),
 *             @OA\Property(property="schedule", type="string", example="Tuesday 18:00"),
 *             @OA\Property(property="trainer_id", type="integer", example=3)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Class created successfully"
 *     )
 * )
 */

Flight::route('POST /classes', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::get('class_service')->create($data));
});

/**
 * @OA\Put(
 *     path="/classes/{id}",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Update a class by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Class ID",
 *         @OA\Schema(type="integer", example=7)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="name", type="string", example="Advanced Pilates"),
 *             @OA\Property(property="schedule", type="string", example="Wednesday 19:00"),
 *             @OA\Property(property="trainer_id", type="integer", example=3)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Class updated successfully"
 *     )
 * )
 */

Flight::route('PUT /classes/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::get('class_service')->update($id, $data));
});

/**
 * @OA\Delete(
 *     path="/classes/{id}",
 *     tags={"classes"},
 *     security={{"ApiKey": {}}},
 *     summary="Delete a class by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Class ID",
 *         @OA\Schema(type="integer", example=7)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Class deleted successfully"
 *     )
 * )
 */

Flight::route('DELETE /classes/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::get('class_service')->delete($id));
});

?>