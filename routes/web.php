
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\PengajuanSuratController as UserPengajuanSuratController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PengajuanSuratController as AdminPengajuanSuratController;
use App\Http\Controllers\Admin\VillageProfileController;

/*
|--------------------------------------------------------------------------
| Halaman utama
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Pengalihan login untuk dua role final
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'user') {
        return redirect()->route('home');
    }

    abort(403, 'Role akun tidak diizinkan mengakses sistem.');
})->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| User / Warga
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'role:user',
    'profile.completed'
])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get(
            '/pengajuan-surat/{jenisSurat}',
            [UserPengajuanSuratController::class, 'create']
        )->name('pengajuan.create');

        Route::post(
            '/pengajuan-surat/{jenisSurat}',
            [UserPengajuanSuratController::class, 'store']
        )->name('pengajuan.store');

        Route::get(
            '/pengajuan-saya/{pengajuanSurat}',
            [UserPengajuanSuratController::class, 'show']
        )->name('pengajuan.show');
    });

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'role:admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');

        // Manajemen User

        Route::resource(
            'user',
            AdminUserController::class
        )->except(['show']);

        // Pengajuan Surat

        Route::get(
            '/pengajuan-surat',
            [AdminPengajuanSuratController::class, 'index']
        )->name('pengajuan.index');

        Route::get(
            '/pengajuan-surat/status/{status}',
            [AdminPengajuanSuratController::class, 'byStatus']
        )->name('pengajuan.status.filter');

        Route::get(
            '/pengajuan-surat/{pengajuanSurat}/preview',
            [AdminPengajuanSuratController::class, 'preview']
        )->name('pengajuan.preview');

        Route::get(
            '/pengajuan-surat/{pengajuanSurat}/download',
            [AdminPengajuanSuratController::class, 'download']
        )->name('pengajuan.download');

        Route::get(
            '/pengajuan-surat/{pengajuanSurat}',
            [AdminPengajuanSuratController::class, 'show']
        )->name('pengajuan.show');

        Route::put(
            '/pengajuan-surat/{pengajuanSurat}/status',
            [AdminPengajuanSuratController::class, 'updateStatus']
        )->name('pengajuan.status');

        Route::put(
            '/pengajuan-surat/{pengajuanSurat}/detail',
            [AdminPengajuanSuratController::class, 'updateDetail']
        )->name('pengajuan.detail.update');

        // Profil Desa

        Route::get(
            '/pengaturan-desa',
            [VillageProfileController::class, 'edit']
        )->name('village-profile.edit');

        Route::put(
            '/pengaturan-desa',
            [VillageProfileController::class, 'update']
        )->name('village-profile.update');
    });

/*
|--------------------------------------------------------------------------
| Profil akun
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
