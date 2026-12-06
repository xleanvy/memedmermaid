<?php

namespace App;

class NewsApi
{
    private string $apiKey;
    private string $baseUrl = 'https://newsapi.org/v2/top-headlines';

    public function __construct()
    {
        $apiKey = getenv('OPEN_API_KEY');

        if ($apiKey === false || trim($apiKey) === '') {
            throw new \RuntimeException('OPEN_API_KEY belum diatur.');
        }

        $this->apiKey = $apiKey;
    }

    public function fetchNews(string $country = 'us', int $pageSize = 10): array
    {
        $params = http_build_query([
            'country' => $country,
            'pageSize' => $pageSize,
        ]);

        $url = $this->baseUrl . '?' . $params;

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
             'X-Api-Key: ' . $this->apiKey,
             'Accept: application/json',
             'User-Agent: memedmermaid/1.0',
            ],
            CURLOPT_TIMEOUT => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('Koneksi API gagal: ' . $curlError);
        }

            if ($httpCode !== 200) {
                $errorData = json_decode($response, true);

                $errorMessage = $errorData['message'] ?? 'Tidak ada detail error';
                $errorCode = $errorData['code'] ?? 'unknown';

                throw new \RuntimeException(
            "HTTP Error: $httpCode | Code: $errorCode | Message: $errorMessage"
            );
         }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            throw new \RuntimeException('Respons API bukan JSON yang valid.');
        }

        if (($data['status'] ?? '') !== 'ok') {
            throw new \RuntimeException(
                $data['message'] ?? 'Gagal mengambil berita.'
            );
        }

        return $data['articles'] ?? [];
    }
}