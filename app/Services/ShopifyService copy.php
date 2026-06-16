<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    public function createProduct($product)
    {
        $query = <<<GRAPHQL

mutation productCreate(
\$input: ProductInput!
)
{
productCreate(
input:\$input
)
{
product{
id
title
}
userErrors{
field
message
}
}
}

GRAPHQL;

        $variables = [

            "input" => [

                "title" => $product->title,

                "descriptionHtml" =>
                    $product->description
            ]
        ];

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => env('SHOPIFY_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post(
            env('SHOPIFY_URL'),
            [
                'query' => $query,
                'variables' => $variables,
            ]
        );

        return $response->json();
    }

    public function getCollection()
    {
        $query = <<<GRAPHQL
        {
        collection(id: "gid://shopify/Collection/464337174767") {
            id
            title
        }
        }
        GRAPHQL;

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => env('SHOPIFY_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post(
            env('SHOPIFY_URL'),
            [
                'query' => $query
            ]
        );

        return $response->json();
    }

    public function addProductToCollection(
        $productId
    )
    {
        $query = <<<'GRAPHQL'
    mutation collectionAddProducts(
    $id: ID!,
    $productIds: [ID!]!
    ) {
    collectionAddProducts(
        id: $id,
        productIds: $productIds
    ) {
        collection {
        id
        title
        }
        userErrors {
        field
        message
        }
    }
    }
    GRAPHQL;

        $variables = [

            'id' =>
            'gid://shopify/Collection/464337174767',

            'productIds' => [
                $productId
            ]
        ];

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' =>
            env('SHOPIFY_TOKEN'),

            'Content-Type' =>
            'application/json'
        ])->post(
            env('SHOPIFY_URL'),
            [
                'query' => $query,
                'variables' => $variables
            ]
        );

        return $response->json();
    }

    public function getProducts()
    {
        $query = <<<GRAPHQL
        {
        products(first:20){
            edges{
            node{
                id
                title
            }
            }
        }
        }
        GRAPHQL;

        return Http::withHeaders([
            'X-Shopify-Access-Token' => env('SHOPIFY_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post(
            env('SHOPIFY_URL'),
            ['query' => $query]
        )->json();
    }
}