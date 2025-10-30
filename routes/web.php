<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WilayaCommuneController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AdminController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LanguageController;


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



Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('home_page');
});
 
   
// home_page

// Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/users/index', [AdminController::class, 'index'])->name('admin.users.index'); // Nom de la route





Route::get('/user/courses', function () {
    return redirect()->route('home')->with('message', 'هذه الصفحة غير متوفرة.');
})->name('user.courses');


Route::get('/user/profile', function () {
    return redirect()->route('home')->with('message', 'هذه الصفحة غير متوفرة.');
})->name('user.profile');



Route::get('/settings', function () {
    return redirect()->route('home')->with('message', 'هذه الصفحة غير متوفرة.');
})->name('settings');



Route::get('/commune/{wilayaId}', [WilayaCommuneController::class, 'getcommune']);



Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
});




Route::get('/dashboard', function () {
    $subscriptions = \App\Models\Subscription::all();
    return view('dashboard', compact('subscriptions'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//  le role dadmin 
Route::group(['middleware' => ['role:admin']], function () {
    Route::get('/dashboard_admin', function () {
        return view('dashboard_admin');
    });
});

Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions');
  Route::get('/subscribe/{id}', [SubscriptionController::class, 'subscribe'])->name('subscribe');

Route::post('/upload_reciept', [SubscriptionController::class, 'upload'])->name('upload.receipt');
Route::post('/admin/receipt/approve/{id}', [AdminController::class, 'approveReceipt'])->name('admin.receipt.approve');
Route::post('/admin/receipt/reject/{id}', [AdminController::class, 'rejectReceipt'])->name('admin.receipt.reject');
Route::post('/admin/receipt/pending/{id}', [AdminController::class, 'pendingReceipt'])->name('admin.receipt.pending');



Route::get('lang/{locale}', [LanguageController::class, 'switchLanguage'])->name('switchLang');
