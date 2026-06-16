<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyGraphQLService
{
    protected string $endpoint;
    protected string $token;

    public function __construct()
    {
        $this->endpoint = config('services.shopify.domain') . '/admin/api/2024-01/graphql.json';
        $this->token = config('services.shopify.token');
    }

    public function graphql(string $query, array $variables = [])
    {
        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $this->token,
            'Content-Type' => 'application/json',
        ])->post($this->endpoint, [
            'query' => $query,
            'variables' => $variables,
        ]);

        return $response->json();
    }
}