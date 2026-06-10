<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ToolController;

use App\Http\Controllers\Tools\LinkShortenerController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',       fn() => view('home'))->name('home');
Route::get('/tools',  fn() => view('tools'))->name('tools');
// No model needed for basic client-side invoice
Route::get('/tools/invoice-generator', [InvoiceController::class, 'index'])
    ->name('tools.invoice');

    Route::get('/tools/qr-generator', fn() => view('tools.qr-generator'))->name('tools.qr');
    Route::get('/tools/whatsapp-link-generator', [ToolController::class, 'whatsapp'])->name('tools.whatsapp');

// ═══════════════════════════════════════════════════════════════
// LINK SHORTENER ROUTES - HARDENED
// ═══════════════════════════════════════════════════════════════
// Tool page - normal traffic
Route::get('/tools/link-shortener', [LinkShortenerController::class, 'index'])
    ->name('tools.link-shortener');

// AJAX API endpoints - SEPARATE RATE LIMITS
Route::middleware(['throttle:shortener'])->group(function () {
    // 5 creates per minute per IP
    Route::post('/api/shorten', [LinkShortenerController::class, 'shorten'])
        ->name('api.shorten');
});

// Slug check gets its own higher limit
Route::get('/api/check-slug', [LinkShortenerController::class, 'checkSlug'])
    ->name('api.check-slug')
    ->middleware('throttle:30,1'); // 30 per minute

// Redirect routes
Route::get('/s/{slug}', [LinkShortenerController::class, 'redirect'])
    ->name('short.redirect')
    ->where('slug', '[a-zA-Z0-9\-_]{2,50}');

Route::post('/s/{slug}', [LinkShortenerController::class, 'redirectWithPassword'])
    ->name('short.redirect.password')
    ->where('slug', '[a-zA-Z0-9\-_]{2,50}')
    ->middleware('throttle:5,5');