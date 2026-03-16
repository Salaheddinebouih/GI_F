<?php

use App\Http\Controllers\Api\V1\ArticleController as V1ArticleController;
use App\Http\Controllers\Api\V1\ContactController as V1ContactController;
use App\Http\Controllers\Api\V1\MenuController as V1MenuController;
use App\Http\Controllers\Api\V1\PageController as V1PageController;
use App\Http\Controllers\Api\V1\ProjectController as V1ProjectController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\DebugController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ces routes sont chargées par le RouteServiceProvider et sont assignées
| au groupe middleware "api". Profitez-en pour construire votre API !
|
*/

Route::prefix('v1')->group(function () {
	Route::get('/menu', [V1MenuController::class, 'index']);
	Route::get('/pages/{slug}', [V1PageController::class, 'show']);
	Route::get('/projects/{slug}', [V1ProjectController::class, 'show']);
	Route::get('/articles/{slug}', [V1ArticleController::class, 'show']);
	Route::post('/contact', [V1ContactController::class, 'store']);
});


// Routes pour récupérer toutes les pages
Route::get('/pages', [PageController::class, 'index']);

// Routes pour récupérer une page par catégorie
Route::get('/pages/category/{category}', [PageController::class, 'getByCategory']);

// Routes spécifiques pour chaque page
Route::get('/pages/header-hero', [PageController::class, 'getHeaderHero']);
Route::get('/pages/home', [PageController::class, 'getHome']);
Route::get('/pages/about', [PageController::class, 'getAbout']);
Route::get('/pages/solutions', [PageController::class, 'getSolutions']);
Route::get('/pages/projects', [PageController::class, 'getProjects']);
Route::get('/pages/news', [PageController::class, 'getNews']);
Route::get('/pages/contact', [PageController::class, 'getContact']);
Route::get('/pages/footer', [PageController::class, 'getFooter']);

// Route pour récupérer les pages personnalisées
Route::get('/pages/custom', [PageController::class, 'getCustomPages']);

// Route pour récupérer une page complète avec header et footer
Route::get('/pages/full', [PageController::class, 'getFullPage']);

// DEBUG: Query count profiling
Route::get('/debug/home-query-count', [DebugController::class, 'homeQueryCount']);
Route::get('/debug/home-raw', [DebugController::class, 'homeRaw']);
Route::get('/debug/healthcheck', [DebugController::class, 'healthcheck']);
