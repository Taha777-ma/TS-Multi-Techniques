<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Public as Pub;
use Illuminate\Support\Facades\Route;

// ─── Site public ─────────────────────────────────────────
Route::get('/', [Pub\HomeController::class, 'index'])->name('home');
Route::get('/services', [Pub\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [Pub\ServiceController::class, 'show'])->name('services.show');
Route::get('/projets', [Pub\ProjectController::class, 'index'])->name('projects.index');
Route::get('/projets/{slug}', [Pub\ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [Pub\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [Pub\BlogController::class, 'show'])->name('blog.show');
Route::get('/a-propos', [Pub\PageController::class, 'about'])->name('about');
Route::get('/contact', [Pub\PageController::class, 'contact'])->name('contact');
Route::post('/contact', [Pub\PageController::class, 'sendContact'])->name('contact.send');
Route::post('/temoignages', [Pub\TestimonialController::class, 'store'])->name('testimonials.store');
Route::get('/sitemap.xml', [Pub\SitemapController::class, 'index'])->name('sitemap');

// ─── Dashboard Breeze (utilisateur normal) ────────────────
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Auth (Breeze) ─────────────────────────────────────────
require __DIR__.'/auth.php';

// ─── Panel Admin ─────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('services', Admin\ServiceController::class);
        Route::resource('projects', Admin\ProjectController::class);
        Route::delete('projects/{project}/images/{image}', [Admin\ProjectController::class, 'destroyImage'])->name('projects.images.destroy');
        Route::resource('posts', Admin\PostController::class);
        Route::resource('categories', Admin\CategoryController::class);
        Route::resource('testimonials', Admin\TestimonialController::class);
        Route::resource('team', Admin\TeamMemberController::class);
        Route::resource('contacts', Admin\ContactController::class)->only(['index', 'show', 'destroy']);
        Route::patch('contacts/{contact}/read', [Admin\ContactController::class, 'markAsRead'])->name('contacts.read');
        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::delete('services/{service}/image', [Admin\ServiceController::class, 'destroyImage'])->name('services.image.destroy');
    });
