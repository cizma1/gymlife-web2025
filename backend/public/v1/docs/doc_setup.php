<?php

/**
 * @OA\Info(
 *     title="API",
 *     version="1.0.0",
 *     description="Web programming API",
 *     @OA\Contact(
 *         email="web2001programming@gmail.com",
 *         name="Web Programming"
 *     )
 * )
 * @OA\Server(
 *     url=LOCALSERVER,
 *     description="Local API server"
 * )
 * @OA\Server(
 *     url=PRODSERVER,
 *     description="Production API server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="ApiKey",
 *     type="apiKey",
 *     in="header",
 *     name="Authentication"
 * )
 */
class SwaggerSetup {}
