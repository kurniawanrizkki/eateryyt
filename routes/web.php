<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{MainController,TiketController, ProfilController, DonationController, AdminController};
use App\Http\Controllers\Auth\{AuthController};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::middleware(['RedirectAuth'])->group(function () {
    Route::get('/login', [AuthController::class, "showLoginForm"])->name('showLoginForm');
    Route::post('/login/post', [AuthController::class, "login"])->name('login');
    Route::get("/admin/login", [AuthController::class, "login_admin_view"])->name('login_admin_view');
    Route::post("/admin/login/post", [AuthController::class, "login_admin"])->name('login_admin');
});

Route::middleware(['Auth'])->group(function () {

Route::middleware(['DonaturMiddleware'])->group(function () {
    Route::get('/bagikan', [MainController::class, "bagikanIndex"])->name('bagikanIndex');
    Route::post('/donasi/post', [DonationController::class, "ajukanDonasi"])->name('ajukanDonasi');
    Route::get('/scanqr', [MainController::class, "scanqrIndex"])->name('scanqrIndex');
});

Route::get('/', [MainController::class, "dashboardIndex"])->name('dashboardIndex');
Route::get('/profil', [MainController::class, "profilIndex"])->name('profilIndex');
Route::post('/upload/ktp_ktm', [ProfilController::class, "upload_ktp"])->name('uploadKtpKtm');
Route::post('/upload/swafoto', [ProfilController::class, "upload_swafoto"])->name('uploadSwafoto');
Route::post('/upload/slipgaji', [ProfilController::class, "upload_bukti_gaji"])->name('uploadSlipGaji');
Route::post('/ukt/post', [ProfilController::class, "tambahkan_ukt"])->name('tambahkanUkt');
Route::post('/nim/post', [ProfilController::class, "tambahkan_nim"])->name('tambahkanNim');
Route::post('/verfikasi/ajuan/{id}', [AdminController::class, "verifikasi_ajuan"])->name('verifikasiAjuan');
Route::post('/distribusi_tiket/{id}', [AdminController::class, "distribusi_tiket"])->name('distribusiTiket');
Route::post('/tambah_lokasi/{id}', [AdminController::class, "tambah_lokasi"])->name('tambahLokasi');
Route::post('/claim_tiket/{donation_id}', [TiketController::class, "claim_tiket"])->name('claimTiket');
Route::post('/scan_qr', [TiketController::class, "scan_qr"])->name('scanQR');
Route::get("/logout", [AuthController::class, "logout"])->name("logout");
Route::put('/profil/update-email', [ProfilController::class, 'updateEmail'])->name('updateEmail');
Route::put('/profil/update-name', [ProfilController::class, 'updateName'])->name('updateName');
Route::put('/profil/update-phone', [ProfilController::class, 'updatePhone'])->name('updatePhone');


});
