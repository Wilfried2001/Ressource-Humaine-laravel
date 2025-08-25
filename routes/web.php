<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\configController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\PaymentController;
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

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/', [AuthController::class, 'handleLogin'])->name('handleLogin');
Route::get('/validate-account/{email}', [AdminController::class, 'defineAccess']);
Route::post('/validate-account/{email}', [AdminController::class, 'submitDefineAccess'])->name('submitDefineAccess');


//Route Securise
Route::middleware('auth')->group(function () {
  Route::get('/dashboard', [AppController::class, 'dashboard'])->name('dashboard');

  Route::prefix('employers')->group(function () {
    Route::get('/', [EmployerController::class, 'index'])->name('employer.index');
    Route::get('/create', [EmployerController::class, 'create'])->name('employer.create');

    //Route d'actions
    Route::post('/store', [EmployerController::class, 'store'])->name('employer.store');
    Route::get('/edit/{employer}', [EmployerController::class, 'edit'])->name('employer.edit');
    // Route::get('/edit/{id}', [EmployerController::class, 'edit'])->name('employer.edit');

    Route::put('/update/{id}', [EmployerController::class, 'update'])->name('employer.update');
    Route::get('/delete/{id}', [EmployerController::class, 'delete'])->name('employer.delete');
  });
  Route::prefix('departements')->group(function () {
    Route::get('/', [DepartementController::class, 'index'])->name('departement.index');
    Route::get('/create', [DepartementController::class, 'create'])->name('departement.create');

    //Routes d'actions
    Route::post('/store', [DepartementController::class, 'store'])->name('departement.store');
    Route::get('/edit/{departement}', [DepartementController::class, 'edit'])->name('departement.edit');
    Route::put('/update/{departement}', [DepartementController::class, 'update'])->name('departement.update');
    Route::get('/delete/{departement}', [DepartementController::class, 'delete'])->name('departement.delete');
  });
  Route::prefix('configurations')->group(function () {
    Route::get('/', [configController::class, 'index'])->name('configurations');
    Route::get('/create', [configController::class, 'create'])->name('configurations.create');

    //Routes d'actions
    Route::post('/store', [configController::class, 'store'])->name('configurations.store');
    Route::get('/edit/{id}', [configController::class, 'edit'])->name('configurations.edit');
    Route::put('/update/{id}', [configController::class, 'update'])->name('configurations.update');
    Route::get('/delete/{id}', [configController::class, 'delete'])->name('configurations.delete');
  });
  Route::prefix('administrateurs')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('administrateur.index');
    Route::get('/create', [AdminController::class, 'create'])->name('administrateur.create');

    //Routes d'actions
    Route::post('/store', [AdminController::class, 'store'])->name('administrateur.store');
    Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('administrateur.edit');
    Route::put('/update{id}', [AdminController::class, 'update'])->name('administrateur.update');
    Route::get('/delete/{user}', [AdminController::class, 'delete'])->name('administrateur.delete');
  });
  Route::prefix('payment')->group(function (){
    Route::get('/', [PaymentController::class,'index'])->name('payments');
    Route::get('/make', [PaymentController::class,'initPayment'])->name('payment.init');
    Route::get('/download-invoice/{payment}', [PaymentController::class, 'genererFacture'])->name('payment.download');
  });
});
//  Route::get('dashboard', [AppController::class, 'dashboard'])->middleware('auth')->name('dashboard');
