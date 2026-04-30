<?php

declare(strict_types=1);

require_once __DIR__ . '/post_service.php';

header('Content-Type: application/json; charset=utf-8');

function respond(int $statusCode, array $body): void
{
    http_response_code($statusCode);
    echo json_encode($body, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getJsonBody(): array
{
    $rawBody = file_get_contents('php://input');

    if ($rawBody === false || trim($rawBody) === '') {
        return [];
    }

    $data = json_decode($rawBody, true);

    if (!is_array($data)) {
        respond(400, ['error' => 'El body ha de ser JSON vàlid.']);
    }

    return $data;
}

function getIdFromPath(string $path): ?int
{
    if (preg_match('#^/posts/(\d+)$#', $path, $matches)) {
        return (int) $matches[1];
    }

    return null;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($method === 'GET' && $path === '/posts') {
    $result = listPosts();

    respond($result['status'], [
        'method' => 'GET',
        'message' => 'Llistat de 5 posts',
        'data' => $result['data'],
    ]);
}

$id = getIdFromPath($path);

if ($method === 'GET' && $id !== null) {
    $result = getPostById($id);

    respond($result['status'], [
        'method' => 'GET',
        'message' => "Post amb ID {$id}",
        'data' => $result['data'],
    ]);
}

if ($method === 'POST' && $path === '/posts') {
    $body = getJsonBody();

    if (!isset($body['title'], $body['body'], $body['userId'])) {
        respond(422, ['error' => 'Has d\'enviar title, body i userId.']);
    }

    $result = createPost($body);

    respond($result['status'], [
        'method' => 'POST',
        'message' => 'Post creat',
        'data' => $result['data'],
    ]);
}

if ($method === 'PUT' && $id !== null) {
    $body = getJsonBody();

    if (!isset($body['title'], $body['body'], $body['userId'])) {
        respond(422, ['error' => 'Has d\'enviar title, body i userId.']);
    }

    $body['id'] = $id;

    $result = updatePost($id, $body);

    respond($result['status'], [
        'method' => 'PUT',
        'message' => "Post {$id} actualitzat",
        'data' => $result['data'],
    ]);
}

if ($method === 'DELETE' && $id !== null) {
    $result = deletePost($id);

    respond($result['status'], [
        'method' => 'DELETE',
        'message' => "Post {$id} eliminat",
        'data' => $result['data'],
    ]);
}

respond(404, [
    'error' => 'Ruta no trobada.',
    'routes' => [
        'GET /posts',
        'GET /posts/{id}',
        'POST /posts',
        'PUT /posts/{id}',
        'DELETE /posts/{id}',
    ],
]);