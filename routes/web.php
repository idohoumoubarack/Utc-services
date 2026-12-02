<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\RealisationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AcademyController;
use App\Http\Controllers\Academy\CatalogController;
use App\Http\Controllers\Academy\RegistrationController;
use App\Http\Controllers\Academy\GalaController;
use App\Http\Controllers\ShineController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\ShineApplicationController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Ici sont enregistrées les routes "web" pour votre application.
| Ces routes sont chargées par le RouteServiceProvider et passent par
| le middleware "web".
*/



// Route de la page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');
// ... autres routes
Route::get('/prestations', [PrestationController::class, 'index'])->name('prestations');
Route::get('/equipe', [TeamController::class, 'index'])->name('equipe');

Route::get('/prestations/{slug}', [PrestationController::class, 'show'])->name('services.show');

Route::get('/realisations', [RealisationController::class, 'index'])->name('realisations');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/confidentialite', [PageController::class, 'privacy'])->name('confidentialite');
Route::get('/conditions', [PageController::class, 'terms'])->name('conditions');
Route::get('/academy', [AcademyController::class, 'index'])->name('academy');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
// Optionnel : Route pour un article individuel
// Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::prefix('academy')->name('academy.')->group(function () {
    Route::get('/', [AcademyController::class, 'index'])->name('index');
    Route::get('/formations', [CatalogController::class, 'index'])->name('catalog');
    Route::get('/formations/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::get('/methode', [AcademyController::class, 'method'])->name('method');
    Route::get('/mentors', [AcademyController::class, 'mentors'])->name('mentors');
    Route::get('/reussites', [AcademyController::class, 'success'])->name('success');
    Route::get('/galerie', [AcademyController::class, 'gallery'])->name('gallery');
Route::get('/galerie/{albumSlug}', [AcademyController::class, 'album'])->name('gallery.album');
    Route::get('/passerelle', [AcademyController::class, 'passerelle'])->name('passerelle');
      Route::get('/passerelle/inscription', [RegistrationController::class, 'create'])->name('passerelle.register');
    Route::post('/passerelle/inscription', [RegistrationController::class, 'store'])->name('passerelle.store');
    Route::get('/academy/confirmation', [AcademyController::class, 'confirmation'])->name('confirmation');
    Route::get('/academy/faq', [AcademyController::class, 'faq'])->name('faq');

    // Gala « La Nuit d'Or » — 19 décembre 2026
    Route::get('/gala', [GalaController::class, 'index'])->name('gala');
    Route::post('/gala/reservation', [GalaController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('gala.store');
    Route::get('/gala/confirmation/{ref}', [GalaController::class, 'confirmation'])->name('gala.confirmation');
});



Route::get('/shine', [ShineController::class, 'index'])->name('shine');
Route::get('/shine/programmes', [ShineController::class, 'programs'])->name('shine.programs');
Route::get('/shine/programmes', [ShineController::class, 'programs'])->name('shine.programs');
Route::get('/shine/startups', [ShineController::class, 'startups'])->name('shine.startups');
Route::get('/shine/mentors', [ShineController::class, 'mentors'])->name('shine.mentors');
Route::get('/shine/evenements', [ShineController::class, 'events'])->name('shine.events');
Route::get('/shine/ressources', [ShineController::class, 'resources'])->name('shine.resources');





    Route::get('/apply', [ShineApplicationController::class, 'create'])->name('shine.apply');
    Route::post('/apply', [ShineApplicationController::class, 'store'])->name('shine.apply.store');
    Route::get('/apply/confirmation', [ShineApplicationController::class, 'confirmation'])->name('shine.apply.confirmation');
    Route::get('/resources/{slug}', [ShineController::class, 'articleShow'])
    ->name('shine.article.show');

Route::get('/entreprises', [BusinessController::class, 'index'])->name('business');
Route::post('/entreprises/audit', [BusinessController::class, 'requestAudit'])->name('business.audit');
Route::post('/business/audit', [BusinessController::class, 'storeAudit'])->name('business.audit.store');
// Autres routes à ajouter plus tard
