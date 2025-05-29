<?php 

Flight::register('membershipService', 'MembershipService');

/**
 * @OA\Get(
 *      path="/memberships",
 *      tags={"memberships"},
 *      security={{"ApiKey": {}}},
 *      summary="Get all memberships",
 *      @OA\Response(
 *           response=200,
 *           description="Array of all memberships in the database"
 *      )
 * )
 */

Flight::route('GET /memberships', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    Flight::json(Flight::membershipService()->getAll());
});

/**
 * @OA\Get(
 *     path="/memberships/user/{user_id}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Get membership by user ID",
 *     @OA\Parameter(
 *         name="user_id",
 *         in="path",
 *         required=true,
 *         description="User ID",
 *         @OA\Schema(type="integer", example=12)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Membership details for given user"
 *     )
 * )
 */

Flight::route('GET /memberships/user/@user_id', function($user_id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $membership = Flight::membershipService()->getByUserId($user_id);
    Flight::json($membership);
});

/**
 * @OA\Get(
 *     path="/memberships/type/{type}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Get memberships by type",
 *     @OA\Parameter(
 *         name="type",
 *         in="path",
 *         required=true,
 *         description="Membership type",
 *         @OA\Schema(type="string", example="Gold")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Memberships with specified type"
 *     )
 * )
 */

Flight::route('GET /memberships/type/@type', function($type) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::membershipService()->getByMembershipType($type);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/status/{status}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Get memberships by status",
 *     @OA\Parameter(
 *         name="status",
 *         in="path",
 *         required=true,
 *         description="Membership status (e.g., active, inactive)",
 *         @OA\Schema(type="string", example="active")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Memberships with given status"
 *     )
 * )
 */

Flight::route('GET /memberships/status/@status', function($status) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::membershipService()->getByStatus($status);
    Flight::json($data);
});

/**
 * @OA\Get(
 *     path="/memberships/price/{price}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Get memberships by price",
 *     @OA\Parameter(
 *         name="price",
 *         in="path",
 *         required=true,
 *         description="Membership price",
 *         @OA\Schema(type="number", format="float", example=49.99)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Memberships with given price"
 *     )
 * )
 */

Flight::route('GET /memberships/price/@price', function($price) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::membershipService()->getByPrice($price);
    Flight::json($data);
});

/**
 * @OA\Post(
 *     path="/memberships",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Create a new membership",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"user_id", "type", "status", "price"},
 *             @OA\Property(property="user_id", type="integer", example=12),
 *             @OA\Property(property="type", type="string", example="Silver"),
 *             @OA\Property(property="status", type="string", example="active"),
 *             @OA\Property(property="price", type="number", format="float", example=39.99)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Membership created successfully"
 *     )
 * )
 */

Flight::route('POST /memberships', function() {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::membershipService()->create($data));
});

/**
 * @OA\Put(
 *     path="/memberships/{id}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Update a membership by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Membership ID",
 *         @OA\Schema(type="integer", example=4)
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="type", type="string", example="Platinum"),
 *             @OA\Property(property="status", type="string", example="inactive"),
 *             @OA\Property(property="price", type="number", format="float", example=59.99)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Membership updated successfully"
 *     )
 * )
 */

Flight::route('PUT /memberships/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::USER);
    $data = Flight::request()->data->getData();
    Flight::json(Flight::membershipService()->update($id, $data));
});

/**
 * @OA\Delete(
 *     path="/memberships/{id}",
 *     tags={"memberships"},
 *     security={{"ApiKey": {}}},
 *     summary="Delete a membership by ID",
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Membership ID",
 *         @OA\Schema(type="integer", example=7)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Membership deleted successfully"
 *     )
 * )
 */

Flight::route('DELETE /memberships/@id', function($id) {
    Flight::auth_middleware()->authorizeRole(Roles::ADMIN);
    Flight::json(Flight::membershipService()->delete($id));
});

?>