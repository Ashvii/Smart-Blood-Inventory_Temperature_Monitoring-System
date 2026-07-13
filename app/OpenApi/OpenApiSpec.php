<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Smart Blood Inventory & Temperature Monitoring API',
    description: 'Backend API for blood bag inventory, refrigerator monitoring, analytics, and critical alerts. Authenticate with Sanctum Bearer tokens.'
)]
#[OA\Server(url: '/api', description: 'API Base Path')]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token',
    description: 'Use `Authorization: Bearer {token}` from login response.'
)]
#[OA\Tag(name: 'Auth', description: 'Authentication & device tokens')]
#[OA\Tag(name: 'Blood Banks', description: 'Blood bank management')]
#[OA\Tag(name: 'Refrigerators', description: 'Refrigerator management')]
#[OA\Tag(name: 'Blood Bags', description: 'Blood bag inventory CRUD')]
#[OA\Tag(name: 'Temperature', description: 'Temperature log ingest')]
#[OA\Tag(name: 'Analytics', description: 'Risk and expiry analytics')]
#[OA\Tag(name: 'Dashboard', description: 'Dashboard aggregates')]
#[OA\Tag(name: 'Alerts', description: 'Alert history and resolution')]
class OpenApiSpec
{
    #[OA\Post(
        path: '/auth/login',
        summary: 'Login',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'admin@bloodbank.test'),
                    new OA\Property(property: 'password', type: 'string', example: 'password'),
                    new OA\Property(property: 'device_name', type: 'string', example: 'postman'),
                    new OA\Property(property: 'two_factor_code', type: 'string', example: 'ABCDEF'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login successful — returns token + user'),
            new OA\Response(response: 422, description: 'Invalid credentials or 2FA required'),
            new OA\Response(response: 429, description: 'Too many login attempts'),
        ]
    )]
    public function login(): void {}

    #[OA\Post(path: '/auth/logout', summary: 'Logout current token', security: [['sanctum' => []]], tags: ['Auth'], responses: [new OA\Response(response: 200, description: 'Logged out')])]
    public function logout(): void {}

    #[OA\Get(path: '/auth/me', summary: 'Current user', security: [['sanctum' => []]], tags: ['Auth'], responses: [new OA\Response(response: 200, description: 'User profile')])]
    public function me(): void {}

    #[OA\Get(path: '/auth/tokens', summary: 'List device tokens', security: [['sanctum' => []]], tags: ['Auth'], responses: [new OA\Response(response: 200, description: 'Token list')])]
    public function tokens(): void {}

    #[OA\Delete(path: '/auth/tokens/{tokenId}', summary: 'Revoke device token', security: [['sanctum' => []]], tags: ['Auth'], parameters: [new OA\Parameter(name: 'tokenId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], responses: [new OA\Response(response: 200, description: 'Token revoked')])]
    public function revokeToken(): void {}

    #[OA\Post(path: '/auth/2fa/enable', summary: 'Start TOTP setup (returns secret + QR)', security: [['sanctum' => []]], tags: ['Auth'], responses: [new OA\Response(response: 200, description: 'Secret and otpauth URI returned')])]
    public function enable2fa(): void {}

    #[OA\Post(
        path: '/auth/2fa/confirm',
        summary: 'Confirm TOTP with authenticator code and enable 2FA',
        security: [['sanctum' => []]],
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code'],
                properties: [new OA\Property(property: 'code', type: 'string', example: '123456')]
            )
        ),
        responses: [new OA\Response(response: 200, description: '2FA enabled')]
    )]
    public function confirm2fa(): void {}

    #[OA\Get(path: '/dashboard', summary: 'Dashboard analytics', security: [['sanctum' => []]], tags: ['Dashboard'], responses: [new OA\Response(response: 200, description: 'Dashboard payload')])]
    public function dashboard(): void {}

    #[OA\Get(path: '/dashboard/live', summary: 'Live dashboard snapshot (polling)', security: [['sanctum' => []]], tags: ['Dashboard'], responses: [new OA\Response(response: 200, description: 'Live snapshot with revision, temps, alerts')])]
    public function dashboardLive(): void {}

    #[OA\Get(path: '/blood-bags', summary: 'List blood bags', security: [['sanctum' => []]], tags: ['Blood Bags'], responses: [new OA\Response(response: 200, description: 'Paginated blood bags')])]
    public function bloodBags(): void {}

    #[OA\Post(
        path: '/blood-bags',
        summary: 'Create blood bag',
        security: [['sanctum' => []]],
        tags: ['Blood Bags'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['refrigerator_id', 'bag_number', 'blood_group', 'donor_name', 'collection_date', 'expiry_date', 'quantity_ml'],
                properties: [
                    new OA\Property(property: 'refrigerator_id', type: 'integer', example: 1),
                    new OA\Property(property: 'bag_number', type: 'string', example: 'BAG-9999'),
                    new OA\Property(property: 'blood_group', type: 'string', example: 'O+'),
                    new OA\Property(property: 'donor_name', type: 'string', example: 'Donor Name'),
                    new OA\Property(property: 'collection_date', type: 'string', format: 'date', example: '2026-07-01'),
                    new OA\Property(property: 'expiry_date', type: 'string', format: 'date', example: '2026-08-01'),
                    new OA\Property(property: 'quantity_ml', type: 'integer', example: 450),
                    new OA\Property(property: 'status', type: 'string', example: 'available'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function storeBloodBag(): void {}

    #[OA\Post(
        path: '/refrigerators/{id}/temperature-logs',
        summary: 'Ingest temperature reading',
        security: [['sanctum' => []]],
        tags: ['Temperature'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['temperature'],
                properties: [
                    new OA\Property(property: 'temperature', type: 'number', example: 4.5),
                    new OA\Property(property: 'recorded_at', type: 'string', format: 'date-time'),
                ]
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Temperature logged')]
    )]
    public function storeTemp(): void {}

    #[OA\Get(path: '/refrigerators/{id}/risk-analysis', summary: 'Temperature risk analysis', security: [['sanctum' => []]], tags: ['Analytics'], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')), new OA\Parameter(name: 'date', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date'))], responses: [new OA\Response(response: 200, description: 'Risk metrics')])]
    public function risk(): void {}

    #[OA\Get(path: '/analytics/expiry/within-24h', summary: 'Bags expiring within 24h', security: [['sanctum' => []]], tags: ['Analytics'], responses: [new OA\Response(response: 200, description: 'Near-expiry bags')])]
    public function expiring(): void {}

    #[OA\Get(path: '/analytics/expiry/expired', summary: 'Expired inventory', security: [['sanctum' => []]], tags: ['Analytics'], responses: [new OA\Response(response: 200, description: 'Expired bags')])]
    public function expired(): void {}

    #[OA\Get(path: '/analytics/expiry/near-risk', summary: 'Near-risk percentage', security: [['sanctum' => []]], tags: ['Analytics'], responses: [new OA\Response(response: 200, description: 'Near-risk stats')])]
    public function nearRisk(): void {}

    #[OA\Get(path: '/alerts', summary: 'Alert history', security: [['sanctum' => []]], tags: ['Alerts'], responses: [new OA\Response(response: 200, description: 'Alerts')])]
    public function alerts(): void {}

    #[OA\Get(path: '/blood-banks', summary: 'List blood banks', security: [['sanctum' => []]], tags: ['Blood Banks'], responses: [new OA\Response(response: 200, description: 'Blood banks')])]
    public function bloodBanks(): void {}

    #[OA\Get(path: '/refrigerators', summary: 'List refrigerators', security: [['sanctum' => []]], tags: ['Refrigerators'], responses: [new OA\Response(response: 200, description: 'Refrigerators')])]
    public function refrigerators(): void {}
}
