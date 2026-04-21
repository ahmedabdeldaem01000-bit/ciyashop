<?php
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\API\RatingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
 use App\Http\Controllers\CategoriesControlle;
use App\Http\Controllers\categoriesController;
use App\Http\Controllers\ColorsControlle;
use App\Http\Controllers\LoginAdminControlle;
use App\Http\Controllers\SizesControlle;
use App\Http\Controllers\TagsControlle;
use App\Http\Controllers\web\BrandWebController;
use App\Http\Controllers\web\CategoryWebController;
use App\Http\Controllers\web\ColorsWebController;
use App\Http\Controllers\web\ProductWebController;
use App\Http\Controllers\web\SizesWebController;
use App\Models\category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
 
 
use App\Http\Controllers\ProductController;
 
use App\Http\Controllers\RoleController;
use App\Http\Controllers\EmployeeController;
 
use App\Http\Controllers\UserController;

    Route::post('/login-dashboard', [LoginAdminControlle::class, 'login']);
// dashboard
Route::middleware(['auth:sanctum', 'role_id:4'])->group(function () {

    Route::apiResource('products', ProductController::class);
    Route::apiResource('colors', ColorsControlle::class);
    Route::apiResource('categories', CategoriesControlle::class);
    Route::apiResource('tags', TagsControlle::class);
    Route::apiResource('sizes', SizesControlle::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('brands', BrandController::class);
    Route::get('/products/{product}', [ProductController::class, 'show']);
Route::put('/products/{product}', [ProductController::class, 'update']);
 
});
Route::middleware(['auth:sanctum',"role_id:2"])->group(function () {
Route::get('/ratings', [RatingController::class, 'getRatings']);});
Route::post('/checkout', [CheckoutController::class, 'store']);

Route::get('/products/{id}/ratings', [RatingController::class, 'index']);
// Route::get('/product/{id}', [ProductWebController::class, 'show']);
    Route::apiResource('products-web', ProductWebController::class);
    Route::get('/ratings', [ProductWebController::class, 'getRatings']);

    Route::apiResource('sizes-web', SizesWebController::class);
    Route::apiResource('colors-web', ColorsWebController::class);
    Route::apiResource('category-web', CategoryWebController::class);
 Route::get('/price-range', [ProductWebController::class, 'priceRange']);
 Route::get('/indexWeb', [ProductWebController::class, 'indexWeb']);
 Route::get('/brands-web', [BrandWebController::class, 'index']);


 
 

 

 
 

// user 
Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);

 



 