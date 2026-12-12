<?php

use App\Http\Controllers\Admin\LoginAdminController;
use App\Http\Controllers\Admin\LogoutAdminController;
use App\Http\Controllers\Admin\UpdateAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Public.HomePage');
})->name('Public.HomePage');

// Route::get('/admin', function () {
//     return view('Admin.HomeAdmin');
// });

Route::get('/admin/login', function () {
    if (auth()->user()?->is_admin) {
        return redirect()->route('Admin.PainelAdmPainel');
    }

    return view('Admin.Login.LoginAdmin');
})->name('Admin.LoginLoginAdmin');

Route::post('/admin/login', LoginAdminController::class)
    ->middleware('throttle:admin-login')
    ->name('Admin.LoginAttempt');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/painel', function () {
        $content = require resource_path('views/Admin/Login/Content.blade.php');

        return view('Admin.PainelAdm.Painel', [
            'sections' => $content['sections'],
        ]);
    })->name('Admin.PainelAdmPainel');

    Route::put('/update', UpdateAdminController::class)->name('Admin.UpdateUpdateAdmin');
    Route::post('/logout', LogoutAdminController::class)->name('Admin.LogoutLogoutAdmin');
});
