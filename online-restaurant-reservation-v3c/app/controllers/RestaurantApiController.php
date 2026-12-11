<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/RestaurantModel.php';

/** Handles read-only JSON requests for restaurant search. */
final class RestaurantApiController
{
    public static function search(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            header('Allow: GET');
            self::respond(405, ['success' => false, 'message' => 'This endpoint accepts GET requests only.']);
        }

        $term = $_GET['q'] ?? '';
        $location = $_GET['location'] ?? '';
        if (!is_string($term) || !is_string($location)) {
            self::respond(400, ['success' => false, 'message' => 'Search parameters must be text.']);
        }

        $term = trim($term);
        $location = trim($location);
        if (strlen($term) > 100 || strlen($location) > 255) {
            self::respond(400, ['success' => false, 'message' => 'Search terms are too long.']);
        }

        try {
            $restaurants = (new RestaurantModel(getPDOConnection()))->search($term, $location);
            self::respond(200, ['success' => true, 'restaurants' => $restaurants]);
        } catch (Throwable $exception) {
            error_log('FoodReserve restaurant search API failed: ' . $exception->getMessage());
            self::respond(500, ['success' => false, 'message' => 'Restaurant search is temporarily unavailable.']);
        }
    }

    private static function respond(int $status, array $payload): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
}
