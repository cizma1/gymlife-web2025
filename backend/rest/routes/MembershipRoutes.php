<?php 

Flight::set('membershipService', new MembershipService());

/**
 * @OA\Get(
 *     path="/memberships",
 *     tags={"Memberships"},
 *     summary="Get all memberships",
 *     @OA\Response(
 *         response=200,
 *         description="List of all memberships",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Membership"))
 *     )
 * )
 */

Flight::route('GET /memberships', function() {
    $memberships = Flight::get('membershipService')->getAll();
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/user/{user_id}",
 *     tags={"Memberships"},
 *     summary="Get memberships by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of memberships for the user",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Membership"))
 *     )
 * )
 */

Flight::route('GET /memberships/user/@user_id', function($user_id) {
    $memberships = Flight::get('membershipService')->getByUserId($user_id);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/type/{type}",
 *     tags={"Memberships"},
 *     summary="Get memberships by type",
 *     @OA\Parameter(
 *         name="type",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string", example="Standard")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of memberships with given type",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Membership"))
 *     )
 * )
 */

Flight::route('GET /memberships/type/@type', function($type) {
    $data = Flight::get('membership_service')->getByMembershipType($type);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/status/{status}",
 *     tags={"Memberships"},
 *     summary="Get memberships by status",
 *     @OA\Parameter(
 *         name="status",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="string", example="Active")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of memberships with given status",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Membership"))
 *     )
 * )
 */

Flight::route('GET /memberships/status/@status', function($status) {
    $data = Flight::get('membership_service')->getByStatus($status);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/price/{price}",
 *     tags={"Memberships"},
 *     summary="Get memberships by price",
 *     @OA\Parameter(
 *         name="price",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="number", format="float", example=29.99)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of memberships with given price",
 *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Membership"))
 *     )
 * )
 */

Flight::route('GET /memberships/price/@price', function($price) {
    $data = Flight::get('membership_service')->getByPrice($price);
    Flight::json($data);
});

?>