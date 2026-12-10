<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductPublicationController;
use App\Http\Controllers\Admin\SiteBannerController;
use App\Http\Controllers\Admin\SiteCompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/tienda/{product}', [ShopController::class, 'show'])
    ->where('product', '[A-Za-z0-9\-]+')
    ->name('shop.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('/admin/productos', [ProductPublicationController::class, 'index'])
        ->name('admin.products.index');
    Route::get('/admin/productos/{apiProductId}/editar', [ProductPublicationController::class, 'edit'])
        ->name('admin.products.edit');
    Route::put('/admin/productos/{apiProductId}', [ProductPublicationController::class, 'updateDetails'])
        ->name('admin.products.update-details');
    Route::patch('/admin/productos/{apiProductId}', [ProductPublicationController::class, 'update'])
        ->name('admin.products.update');

    Route::get('/admin/banner', [SiteBannerController::class, 'edit'])
        ->name('admin.site.banner.edit');
    Route::post('/admin/banner', [SiteBannerController::class, 'update'])
        ->name('admin.site.banner.update');

    Route::get('/admin/empresa', [SiteCompanyController::class, 'edit'])
        ->name('admin.site.company.edit');
    Route::post('/admin/empresa', [SiteCompanyController::class, 'update'])
        ->name('admin.site.company.update');
});

require __DIR__.'/settings.php';
