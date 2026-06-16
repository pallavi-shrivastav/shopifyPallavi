<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShopifyGraphQLController;


/*
|--------------------------------------------------------------------------
| Upload Page
|--------------------------------------------------------------------------
*/

Route::get('/', [ImportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Upload CSV
|--------------------------------------------------------------------------
*/

Route::post('/upload', [ImportController::class, 'upload']);

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::get('/collection-test', function () {

    $service = new \App\Services\ShopifyService();

    dd($service->getCollection());

});


Route::get('/shopify/graphql', [ShopifyGraphQLController::class, 'index'])
    ->name('shopify.graphql.page');

Route::post('/shopify/graphql/import', [ShopifyGraphQLController::class, 'import'])
    ->name('shopify.graphql.import');

    Route::get('/dashboard/shopify-products', [DashboardController::class, 'getShopifyProducts']);