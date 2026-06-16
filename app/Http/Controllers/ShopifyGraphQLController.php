<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ShopifyGraphQLService;
use App\Models\Product;
use App\Models\Notification;

class ShopifyGraphQLController extends Controller
{
    public function index()
    {
        return view('shopify-graphql');
    }

    public function import(Request $request, ShopifyGraphQLService $shopify)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $product = Product::findOrFail($request->product_id);

        $mutation = <<<GQL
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

        $response = $shopify->graphql($mutation, [
            'input' => [
                'title' => $product->title,
                'bodyHtml' => $product->description ?? '',
                'vendor' => 'Default Vendor',
                'productType' => 'General',
            ]
        ]);

        $errors = data_get($response, 'data.productCreate.userErrors', []);
        $shopifyProduct = data_get($response, 'data.productCreate.product');

        if (!empty($errors)) {

            $message = collect($errors)->pluck('message')->implode(', ');

            Notification::create([
                'type' => 'error',
                'title' => 'GraphQL Import Failed',
                'message' => $message,
                'product_id' => $product->id
            ]);

            return back()->with('error', $message);
        }

        $product->update([
            'status' => 'success',
            'shopify_product_id' => $shopifyProduct['id'] ?? null
        ]);

        Notification::create([
            'type' => 'success',
            'title' => 'GraphQL Import Success',
            'message' => 'Product imported successfully',
            'product_id' => $product->id
        ]);

        return back()->with('success', 'Product imported successfully');
    }
}