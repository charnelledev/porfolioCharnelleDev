<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TestimonialController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');


Route::get('/toggle-dark', function () {
    // Basculer la valeur de la session
    session(['dark' => !session('dark', false)]);
    return response()->noContent(); // pas de contenu retourné
});
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Groupe admin
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function() {
    Route::resource('projects', ProjectController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('contacts', ContactController::class);
});

});
// Dashboard
// Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
//     Route::get('/', function() { return view('admin.dashboard'); })->name('dashboard');

//     // CRUD projets
//     Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);

//     // CRUD services
//     Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);

//     // CRUD témoignages
//     Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);

//     // CRUD contacts
//     Route::get('contacts', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');

//     // Logout
//     Route::post('logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');
// });


require __DIR__.'/auth.php';
