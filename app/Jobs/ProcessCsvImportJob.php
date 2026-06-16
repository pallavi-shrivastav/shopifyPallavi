<?php

namespace App\Jobs;

use App\Models\Upload;
use App\Models\Product;
use App\Services\ShopifyService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ErrorLog;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class ProcessCsvImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public $uploadId
    ) {}

    public function handle(ShopifyService $shopify): void
    {
        $upload = Upload::find($this->uploadId);

        if (!$upload) {
            Log::error("Upload not found", ['upload_id' => $this->uploadId]);
            return;
        }

        $upload->update(['status' => 'processing']);

        Log::info('Upload Processing Started', [
            'upload_id' => $upload->id
        ]);

        $products = Product::where('upload_id', $upload->id)
            ->whereIn('status', ['pending', 'failed'])
            ->get();
        foreach ($products as $product) {

            try {

                            Log::info('Shopify Product ID BEFORE SYNC', [
    'shopify_product_id' => $product->shopify_product_id
]);

                //  Call Shopify API
                $response = $shopify->syncProduct($product);

                Log::info('Shopify Raw Response', [
                    'product_id' => $product->id,
                    'response' => $response
                ]);

                //  Guard: invalid response
                if (!$response || !is_array($response)) {
                    throw new \Exception("Invalid Shopify response");
                }



                //  Extract user errors (create/update safe)
                $userErrors =
                    data_get($response, 'data.productCreate.userErrors')
                    ?? data_get($response, 'data.productUpdate.userErrors')
                    ?? [];

                if (!empty($userErrors)) {

                    $product->update([
                        'status' => 'failed',
                        'error_message' => collect($userErrors)
                            ->pluck('message')
                            ->implode(', ')
                    ]);

                    continue;
                }

                // 👉 Extract Shopify Product ID (IMPORTANT FIX)
                $shopifyProductId =
                    data_get($response, 'data.productCreate.product.id')
                    ?? data_get($response, 'data.productUpdate.product.id');

                if (!$shopifyProductId) {
                    throw new \Exception("Shopify product ID not returned");
                }

                // 👉 Update product
                $product->update([
                    'status' => 'success',
                    'shopify_product_id' => $shopifyProductId,
                    'error_message' => null
                ]);

                // 👉 Notification
                Notification::create([
                    'type' => 'success',
                    'title' => 'Product Imported',
                    'message' => "SKU: {$product->sku} imported successfully",
                    'product_id' => $product->id,
                    'upload_id' => $upload->id
                ]);

                Log::info('Product Imported Successfully', [
                    'product_id' => $product->id,
                    'shopify_product_id' => $shopifyProductId,
                    'sku' => $product->sku
                ]);

            } catch (\Exception $e) {

                $product->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage()
                ]);

                ErrorLog::create([
                    'product_id' => $product->id,
                    'message' => $e->getMessage()
                ]);

                Log::error('Product Import Failed', [
                    'product_id' => $product->id,
                    'sku' => $product->sku,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $upload->update([
            'status' => 'completed'
        ]);

        Log::info('Upload Processing Completed', [
            'upload_id' => $upload->id
        ]);
    }
}