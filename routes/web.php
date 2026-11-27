
<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('products/api', [ProductController::class, 'api'])->name('products.api');

Route::resource('products', ProductController::class);

Route::get('/', function () {
    return view('products.index');
});
