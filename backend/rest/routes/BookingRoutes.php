<?php
Flight::register('bookingService', 'BookingService');

/**
 * @OA\Get(
 *      path="/bookings",
 *      tags={"bookings"},
 *      security={{"ApiKey": {}}},
 *      summary="Get all bookings",
 *      @OA\Response(
 *           response=200,
 *           description="Array of all bookings"
 *      )
 * )
 */

Flight::route('GET /bookings', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::bookingService()->getAll());
});

/**
 * @OA\Get(
 *     path="/bookings/{id}",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Get booking by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Booking ID",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Booking details"
 *     )
 * )
 */

Flight::route('GET /bookings/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::bookingService()->getById($id));
});

/**
 * @OA\Get(
 *     path="/bookings/bookings/class/{class_id}",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Get bookings by class ID",
 *     @OA\Parameter(
 *         name="class_id",
 *         in="path",
 *         required=true,
 *         description="Class ID",
 *         @OA\Schema(type="integer", example=2)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of bookings for the specified class"
 *     )
 * )
 */

Flight::route('GET /bookings/bookings/class/@class_id', function($class_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $bookings = Flight::bookingService()->getByClassId($class_id);
    Flight::json($bookings);
});

/**
 * @OA\Get(
 *     path="/bookings/bookings/user/{user_id}",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Get bookings by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=3)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of bookings made by the user"
 *     )
 * )
 */

Flight::route('GET /bookings/bookings/user/@user_id', function($user_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::bookingService()->getByUserId($user_id);
    Flight::json($data);
});

/**
 * @OA\Post(
 *     path="/bookings",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Create a new booking",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"user_id", "class_id", "date"},
 *             @OA\Property(property="user_id", type="integer", example=1),
 *             @OA\Property(property="class_id", type="integer", example=2),
 *             @OA\Property(property="date", type="string", format="date", example="2025-06-15")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Booking successfully created"
 *     )
 * )
 */

Flight::route('POST /bookings', function(){
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::bookingService()->create($data));
});

/**
 * @OA\Put(
 *     path="/bookings/{id}",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Update a booking by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Booking ID",
 *         @OA\Schema(type="integer", example=4)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="user_id", type="integer", example=1),
 *             @OA\Property(property="class_id", type="integer", example=2),
 *             @OA\Property(property="date", type="string", format="date", example="2025-06-20")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Booking successfully updated"
 *     )
 * )
 */

Flight::route('PUT /bookings/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::bookingService()->update($id,$data));
});

/**
 * @OA\Delete(
 *     path="/bookings/{id}",
 *     tags={"bookings"},
 *     security={{"ApiKey": {}}},
 *     summary="Delete a booking by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Booking ID",
 *         @OA\Schema(type="integer", example=4)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Booking successfully deleted"
 *     )
 * )
 */

Flight::route('DELETE /bookings/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::bookingService()->delete($id));
});
?>