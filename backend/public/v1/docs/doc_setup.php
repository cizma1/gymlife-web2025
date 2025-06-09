<?php

/**
 * @OA\Info(
 *     title="GymLife",
 *     description="API documentation for the GymLife application",
 *     version="1.0.0",
 *     @OA\Contact(
 *         email="web2001programming@gmail.com",
 *         name="Web Programming"
 *     )
 * )
 */

/**
 * @OA\Server(
 *      url="http://localhost/AdiCizmic/gymlife-web2025/backend",
 *      description="API server"
 * )
*/

/** 
 * @OA\Server(
 *     url="https://monkfish-app-lrctj.ondigitalocean.app/index.php",
 *     description="Production API server"
 * )
 */



/**
 * @OA\SecurityScheme(
 *     securityScheme="ApiKey",
 *     type="apiKey",
 *     in="header",
 *     name="Authentication"
 * )
 */