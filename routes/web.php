<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\BusController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;

// Route sementara migrasi & seeder (hapus lagi setelah selesai)
Route::get('/run-migrate-27trans-Rahasia123', function () {
    Artisan::call('migrate', ['--seed' => true, '--force' => true]);
    return '<pre>' . Artisan::output() . '</pre>';
});

// Halaman Publik
Route::get('/', function () {
    $companyProfile = null;
    if (class_exists(CompanyProfile::class) && Schema::hasTable('company_profiles')) {
        $companyProfile = CompanyProfile::first();
    }

    $services = collect();
    if (class_exists(Service::class) && Schema::hasTable('services')) {
        $services = Service::where('status', 'Aktif')->latest()->take(6)->get();
    }

    $articles = collect();
    if (class_exists(Article::class) && Schema::hasTable('articles')) {
        $articles = Article::where('status', 'Published')->latest()->take(6)->get();
    }

    $galleries = collect();
    if (class_exists(Gallery::class) && Schema::hasTable('galleries')) {
        $galleries = Gallery::where('status', 'Tampil')->latest()->take(8)->get();
    }

    return view('pages.home', compact(
        'companyProfile',
        'services',
        'articles',
        'galleries'
    ));
})->name('home');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

// Route Daftar Semua Bus & Detail Bus
Route::get('/buses', [BusController::class, 'index'])->name('buses.index');
Route::get('/buses/{id}', [BusController::class, 'show'])->name('buses.show');

// Route Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup Route Admin (Wajib Login)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalUsers = User::count();
        $adminCount = 0;

        try {
            if (Schema::hasColumn('users', 'role')) {
                $adminCount = User::where('role', 'admin')->count();
            }
        } catch (\Throwable $e) {
            $adminCount = 0;
        }

        $memberCount = max($totalUsers - $adminCount, 0);

        $totalBuses = null;
        if (class_exists(\App\Models\Bus::class)) {
            try {
                $totalBuses = \App\Models\Bus::count();
            } catch (\Throwable $e) {
                $totalBuses = null;
            }
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'adminCount',
            'memberCount',
            'totalBuses'
        ));
    })->name('admin.dashboard');

    // Route Data Project / Konten Admin
    Route::get('/projects/export-pdf', [ProjectController::class, 'exportPdf'])->name('admin.projects.export.pdf');
    Route::resource('projects', ProjectController::class)->names('admin.projects');

    // Route CRUD Artikel, Layanan, Galeri & Profil Perusahaan
    Route::resource('articles', ArticleController::class)->except(['show'])->names('admin.articles');
    Route::resource('services', ServiceController::class)->except(['show'])->names('admin.services');
    Route::resource('galleries', GalleryController::class)->except(['show'])->names('admin.galleries');

    Route::get('company-profile', [CompanyProfileController::class, 'index'])->name('admin.company-profile.index');
    Route::put('company-profile', [CompanyProfileController::class, 'update'])->name('admin.company-profile.update');
});
