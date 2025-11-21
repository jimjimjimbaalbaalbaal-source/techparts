<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; 

// 1. Home Page Route 
// Changed from redirect to 'index' so the Home Page loads correctly.
// Named 'product.view' because your home.blade.php search form uses this name.
Route::get('/', [ProductController::class, 'index'])->name('product.view');

// 2. Admin Product List
Route::get('/products', [ProductController::class, 'manage_product'])->name('product.list');

// 3. Add Product Routes
Route::get('/products/add', [ProductController::class, 'product_create'])->name('product.create');
Route::post('/products/add', [ProductController::class, 'product_save'])->name('product.save');

// 4. Edit Product Route (GET) - To show the form
Route::get('/product/{product_id}/edit', [ProductController::class, 'product_edit'])->name('product.edit');

// 5. Update Product Route (PUT) - MISSING IN YOUR CODE
// This is required for the "Update Product" button to work (Item 12).
Route::put('/product/update/{product_id}', [ProductController::class, 'product_update'])->name('product.update');

// 6. Delete Product Route (DELETE)
Route::delete('/product/{product_id}/delete', [ProductController::class, 'product_delete'])->name('product.delete');

// 7. PDF Download Route - MISSING IN YOUR CODE
// You will need this for the next steps (Item 25).
Route::get('/products/pdf', [ProductController::class, 'downloadPDF'])->name('products.pdf');