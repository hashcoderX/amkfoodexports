<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('frontend.index');
// });

Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('config:cache');
    return 'Done';
});

Route::get('/', [PageController::class, 'index']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/products', [PageController::class, 'products']);
Route::get('/contact', [PageController::class, 'contact']);


// admin login routs  
Route::get('/adminlogin', [HomeController::class, 'logadmin']);   
Route::get('/gocpenal', [HomeController::class, 'gocpenal']);   
Route::post('/adminlogin', [AdminController::class, 'adminlogin']);
Route::get('/reg_user', [AdminController::class, 'register_admin']);
Route::post('/userRegister', [AdminController::class, 'registerUser']);

// category     
Route::get('/category', [CategoryController::class, 'index']);
Route::post('/addcategory', [CategoryController::class, 'create']);
Route::get('/categoryList', [CategoryController::class, 'categoryList']);
Route::get('/category/update/{id}/{state}', [CategoryController::class, 'updateStage']);


Route::get('/dashbord', [HomeController::class, 'placeDashbord']);

// Product 
Route::get('/addnewproduct', [ProductsController::class, 'addproduct']);    
Route::post('/saveproduct', [ProductsController::class, 'create']);
Route::get('/product/{id}/{category}', [ProductsController::class, 'viewproductlist']);   

Route::get('/listproduct', [ProductsController::class, 'listproduct']);   

Route::get('/deleteProduct', [ProductsController::class, 'deleteproduct']);
