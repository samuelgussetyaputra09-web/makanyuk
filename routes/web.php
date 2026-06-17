<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Order;

Route::get('/', function () {
    return view('home');
});

// ======================
// DASHBOARD USER
// ======================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ======================
// MENU USER
// ======================
Route::get('/menu', function () {

    $products = Product::all();

    return view('menu', compact('products'));

})->middleware('auth')->name('menu');


// ======================
// BUAT PESANAN
// ======================
Route::post('/order/{id}', function ($id) {

    $product = Product::findOrFail($id);

    Order::create([
        'user_id'       => auth()->id(),
        'tanggal_order' => now(),
        'total_harga'   => $product->harga,
        'status'        => 'pending',
    ]);

    return redirect('/my-orders');

})->middleware('auth');


// ======================
// RIWAYAT PESANAN USER
// ======================
Route::get('/my-orders', function () {

    $orders = Order::where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('my-orders', compact('orders'));

})->middleware('auth')->name('my-orders');


// ======================
// PROFILE USER
// ======================
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';