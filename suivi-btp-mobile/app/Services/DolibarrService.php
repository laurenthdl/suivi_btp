<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class DolibarrService
{
    protected $client;
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->apiUrl = rtrim(env('DOLIBARR_API_URL', 'http://dolibarr/api/index.php'), '/');
        $this->apiKey = env('DOLIBARR_API_KEY', '');

        $this->client = new Client([
            'base_uri' => $this->apiUrl,
            'timeout' => 30,
            'headers' => [
                'DOLAPIKEY' => $this->apiKey,
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function get($endpoint, $params = [])
    {
        try {
            $response = $this->client->get($endpoint, ['query' => $params]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Dolibarr API GET error: '.$e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    public function post($endpoint, $data = [])
    {
        try {
            $response = $this->client->post($endpoint, ['json' => $data]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Dolibarr API POST error: '.$e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
}
