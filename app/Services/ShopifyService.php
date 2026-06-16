<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class ShopifyService
{
    protected string $domain;
    protected string $token;
    protected string $endpoint;
    public function __construct()
{
    $this->domain = config('services.shopify.domain');
    $this->token = config('services.shopify.token');

    if (!$this->domain || !$this->token) {
        throw new \Exception("Shopify config missing");
    }

    $this->endpoint = "https://{$this->domain}/admin/api/2025-01/graphql.json";
}

    private function request($query, $variables = null)
    {
        $payload = [
            'query' => $query,
        ];

        // ONLY add variables if not empty array
        if (!empty($variables) && is_array($variables)) {
            $payload['variables'] = $variables;
        }

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $this->token,
            'Content-Type' => 'application/json',
        ])->post($this->endpoint, $payload);

        return $response->json();
    }

    public function createProduct($product)
    {
        $query = <<<GQL
mutation productCreate(\$input: ProductInput!) {
  productCreate(input: \$input) {
    product {
      id
      title
    }
    userErrors {
      field
      message
    }
  }
}
GQL;

        return $this->request($query, [
            "input" => [
                "title" => $product->title,
                "descriptionHtml" => $product->description ?? ''
            ]
        ]);
    }

    public function updateProduct($product)
    {
        $query = <<<GQL
mutation productUpdate(\$input: ProductInput!) {
  productUpdate(input: \$input) {
    product {
      id
      title
    }
    userErrors {
      field
      message
    }
  }
}
GQL;

        return $this->request($query, [
            "input" => [
                "id" => $product->shopify_product_id,
                "title" => $product->title,
                "descriptionHtml" => $product->description ?? ''
            ]
        ]);
    }

    public function syncProduct($product)
    {
        // 1. SEARCH BY SKU
        $existingId = $this->findProductBySku($product->sku);


        Log::info('SKU SEARCH', [
            'sku' => $product->sku,
            'existingId' => $existingId
        ]);

        // 2. IF EXISTS → UPDATE
        if (!empty($existingId)) {

            $product->update([
                'shopify_product_id' => $existingId
            ]);

            return $this->updateProduct($product);
        }

        // 3. ELSE → CREATE
        $response = $this->createProduct($product);

        $shopifyId = data_get($response, 'data.productCreate.product.id');

        if ($shopifyId) {
            $product->update([
                'shopify_product_id' => $shopifyId
            ]);
        }

        return $response;
    }
    
    public function findProductBySku($sku)
    {
        $query = <<<GQL
    {
    productVariants(first: 1, query: "sku:$sku") {
        edges {
        node {
            id
            sku
            product {
            id
            }
        }
        }
    }
    }
    GQL;

        $response = $this->request($query);
        dd($response);
        return data_get(
            $response,
            'data.productVariants.edges.0.node.product.id'
        );
    }

    public function findProductByTitle($title)
    {
        $query = <<<GQL
    {
    products(first: 5, query: "$title") {
        edges {
        node {
            id
            title
        }
        }
    }
    }
    GQL;

        $response = $this->request($query);

    }
}