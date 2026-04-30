<?php

declare(strict_types=1);

function sendCurlRequest(string $method, string $url, ?array $payload = null): array
{
    $ch = curl_init();

    $headers = [
        'Accept: application/json',
    ];

    if ($payload !== null) {
        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($jsonPayload === false) {
            return [
                'status' => 500,
                'data' => ['error' => 'No s\'ha pogut convertir el payload a JSON.'],
            ];
        }

        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
    }

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 15,
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);

        return [
            'status' => 500,
            'data' => ['error' => 'Error de cURL: ' . $error],
        ];
    }

    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = json_decode($response, true);

    return [
        'status' => $statusCode,
        'data' => $decoded ?? $response,
    ];
}