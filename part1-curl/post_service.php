<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/curl_client.php';

function listPosts(): array
{
    $result = sendCurlRequest('GET', JSONPLACEHOLDER_POSTS_URL);

    if ($result['status'] === 200 && is_array($result['data'])) {
        $result['data'] = array_slice($result['data'], 0, 5);
    }

    return $result;
}

function getPostById(int $id): array
{
    return sendCurlRequest('GET', JSONPLACEHOLDER_POSTS_URL . '/' . $id);
}

function createPost(array $payload): array
{
    return sendCurlRequest('POST', JSONPLACEHOLDER_POSTS_URL, $payload);
}

function updatePost(int $id, array $payload): array
{
    return sendCurlRequest('PUT', JSONPLACEHOLDER_POSTS_URL . '/' . $id, $payload);
}

function deletePost(int $id): array
{
    return sendCurlRequest('DELETE', JSONPLACEHOLDER_POSTS_URL . '/' . $id);
}