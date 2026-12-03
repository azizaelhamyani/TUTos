<?php
declare(strict_types=1);

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Service/CoursService.php';

function sendJsonResponse(int $statusCode, array $response): never
{
    http_response_code($statusCode);
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $service = new CoursService();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = $_GET['action'] ?? '';

    if ($method === 'GET' && $action === 'list') {
        sendJsonResponse(200, [
            'success' => true,
            'message' => 'Cours récupérés avec succès',
            'data' => $service->getAllCours(),
        ]);
    }

    if ($method === 'POST' && $action === 'create') {
        $payload = json_decode(file_get_contents('php://input'), true);

        if (
            !is_array($payload)
            || !isset($payload['titre'], $payload['description'])
            || !is_string($payload['titre'])
            || !is_string($payload['description'])
        ) {
            sendJsonResponse(400, [
                'success' => false,
                'message' => 'Veuillez fournir un titre et une description valides.',
            ]);
        }

        $cours = $service->addCours($payload['titre'], $payload['description']);
        sendJsonResponse(201, [
            'success' => true,
            'message' => 'Cours ajouté avec succès',
            'data' => $cours,
        ]);
    }

    if (!in_array($method, ['GET', 'POST'], true)) {
        header('Allow: GET, POST');
        sendJsonResponse(405, [
            'success' => false,
            'message' => 'Méthode HTTP non autorisée.',
        ]);
    }

    sendJsonResponse(400, [
        'success' => false,
        'message' => 'Action invalide.',
    ]);
} catch (InvalidArgumentException $exception) {
    sendJsonResponse(400, [
        'success' => false,
        'message' => $exception->getMessage(),
    ]);
} catch (Throwable $exception) {
    error_log((string) $exception);
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.',
    ]);
}