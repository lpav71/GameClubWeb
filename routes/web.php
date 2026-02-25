<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Auth::routes();

Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:cache');

    return "Cache cleared successfully";
});
Route::get('test', [\App\Http\Controllers\TestController::class, 'index'])->name('testIndex');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('finduser', [App\Http\Controllers\UserController::class, 'UserFindShow'])->name('UserFindShow');
Route::get('game', [\App\Http\Controllers\GameController::class, 'index'])->name('game');
Route::get('finance', [\App\Http\Controllers\FinanceController::class, 'index'])->name('finance');
Route::get('booking', [\App\Http\Controllers\BookingController::class, 'index'])->name('booking');
Route::get('shop', [\App\Http\Controllers\ShopController::class, 'index'])->name('shop');
Route::get('map', [\App\Http\Controllers\MapController::class, 'index'])->name('map');
Route::get('promo', [\App\Http\Controllers\PromoController::class, 'index'])->name('promo');
Route::get('dashboard', [\App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');
Route::get('task', [\App\Http\Controllers\TaskController::class, 'index'])->name('task');
Route::get('userinfo', [\App\Http\Controllers\UserInfoController::class, 'index'])->name('userinfo');
Route::get('warehouse', [\App\Http\Controllers\WarehouseController::class, 'index'])->name('warehouse');
Route::get('tariffs', [\App\Http\Controllers\TariffsController::class, 'index'])->name('tariffs');
Route::get('pay_terminal', [\App\Http\Controllers\PayTermialController::class, 'index'])->name('pay_terminal');
Route::get('position', [\App\Http\Controllers\PositionController::class, 'index'])->name('position');
Route::get('licenses', [\App\Http\Controllers\LicensesController::class, 'index'])->name('licenses');
Route::get('design', [\App\Http\Controllers\DesignController::class, 'index'])->name('design');
Route::get('users-group', [\App\Http\Controllers\UserGroupController::class, 'index'])->name('users-group');
Route::get('history-deposits', [\App\Http\Controllers\HistoryDepositsController::class, 'index'])->name('historyDeposits');
Route::get('history-sales', [\App\Http\Controllers\HistorySalesController::class, 'index'])->name('history-sales');
Route::get('tariff_statistic', [\App\Http\Controllers\TariffStatisticController::class, 'index'])->name('tariff_statistic');
Route::get('registration', [\App\Http\Controllers\RegistrationController::class, 'registration'])->name('registration');
Route::get('sound', [\App\Http\Controllers\SoundController::class, 'index'])->name('sound');
Route::get('receipt', [\App\Http\Controllers\ReceiptController::class, 'index'])->name('receipt');
Route::get('version', [\App\Http\Controllers\VersionController::class, 'index'])->name('version');
Route::get('customer-purchases', [\App\Http\Controllers\CustomerPurchasesController::class, 'index'])->name('customerPurchases');
Route::get('return-info', [\App\Http\Controllers\ReturnInfoController::class, 'index'])->name('returnInfo');

