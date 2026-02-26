<?php

namespace App\Services;

use App\Services\DataForSeo\DataForSeoClient;
use Illuminate\Support\Facades\Cache;

class SerpService
{
    private DataForSeoClient $client;
    public function __construct(DataForSeoClient $client) {
        $this->client = $client;
    }

    public function search(array $data): array
    {
        $response = $this->client->post('/v3/serp/google/organic/live/regular', [
            [
                'keyword' => $data['keyword'],
                'location_name' => $data['location_name'],
                'language_name' => $data['language_name'],
                'target' => '*' . $data['site_name'] . "*",
                'find_targets_in' => ['organic'],
                'stop_crawl_on_match' => [
                    [
                        'match_value' => $data['site_name'],
                        'match_type' => 'domain'
                    ]
                ],
            ]
        ]);
        return ['message' => $response['tasks'][0]['status_message'], 'results' => $response['tasks'][0]['result']];
    }
}
