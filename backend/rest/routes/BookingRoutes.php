<?php
require_once __DIR__ . '/../services/BookingService.php';

Flight::set('class_service', new ClassService());

/**
 * @OA\Get(
 *     path="/bookings",
 *     tags={"Bookings"},
 *     summary="Get all bookings",
 *     @OA\Response(
 *         response=200,
 *         description="List of all bookings",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Booking"))
 *     )
 * )
 */

Flight::route('GET /classes', function() {
    $data = Flight::get('class_service')->get_all();
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/bookings/user/{user_id}",
 *     tags={"Bookings"},
 *     summary="Get bookings by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=7)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of bookings for the user",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Booking"))
 *     )
 * )
 */

Flight::route('GET /classes/trainer/@trainer_id', function($trainer_id) {
    $data = Flight::get('class_service')->getByTrainerId($trainer_id);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/bookings/class/{class_id}",
 *     tags={"Bookings"},
 *     summary="Get bookings by class ID",
 *     @OA\Parameter(
 *         name="class_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer", example=3)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of bookings for the class",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Booking"))
 *     )
 * )
 */

Flight::route('GET /classes/name/@class_name', function($class_name) {
    $data = Flight::get('class_service')->getByClassName($class_name);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/bookings/date/{date}",
 *     tags={"Bookings"},
 *     summary="Get bookings by date",
 *     @OA\Parameter(
 *         name="date",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string", format="date", example="2025-05-04")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of bookings on given date",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Booking"))
 *     )
 * )
 */

Flight::route('GET /classes/schedule/@schedule', function($schedule) {
    $data = Flight::get('class_service')->getBySchedule($schedule);
    Flight::json($data);
});

?>