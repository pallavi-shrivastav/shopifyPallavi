<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

   private function request($query, $variables = [])
    {
        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $this->token,
            'Content-Type' => 'application/json',
        ])
        ->timeout(120)
        ->connectTimeout(30)
        ->retry(3, 200)
        ->post($this->endpoint, [
            'query' => $query,
            'variables' => $variables,
        ]);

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
        // 1. Find product in Shopify by SKU
        $existingId = $this->findProductBySku($product->sku);

        if ($existingId) {

            // store latest ID in DB
            $product->update([
                'shopify_product_id' => $existingId
            ]);

            return $this->updateProduct($product);
        }

        return $this->createProduct($product);
    }
    public function findProductBySku($sku)
    {
        $query = <<<GQL
    {
    productVariants(first: 1, query: "sku:$sku") {
        edges {
        node {
            id
            product {
            id
            }
        }
        }
    }
    }
    GQL;

        $response = $this->request($query);

        return data_get(
            $response,
            'data.productVariants.edges.0.node.product.id'
        );
    }
}