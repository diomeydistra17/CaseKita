
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('shop.home');
})->name('home');


/*
|--------------------------------------------------------------------------
| GALERI
|--------------------------------------------------------------------------
*/

Route::get('/galeri', function () {
    return view('shop.gallery');
})->name('gallery');


/*
|--------------------------------------------------------------------------
| STUDIO CUSTOM
|--------------------------------------------------------------------------
*/

Route::get('/studio/{design?}', function ($design = null) {
    return view('shop.studio', ['design' => $design]);
})->name('studio');


/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

Route::get('/produk', function () {
    $products = \App\Models\Product::latest()->get();

    return view('shop.products', compact('products'));
})->name('products');


/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/keranjang/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');


/*
|--------------------------------------------------------------------------
| TAMBAH PRODUK CUSTOM DARI STUDIO
|--------------------------------------------------------------------------
*/

Route::post('/keranjang/tambah-custom', function (Request $request) {

    $data = $request->validate([
        'phone_brand' => ['required', 'string', 'max:50'],
        'phone_model' => ['required', 'string', 'max:100'],
        'material' => [
            'required',
            'in:Hardcase Premium,Softcase Anti-Crack,Glasscase Luxury'
        ],
        'design' => ['nullable', 'string', 'max:100'],
        'design_name' => ['nullable', 'string', 'max:100'],
        'image' => ['nullable', 'string', 'max:1000'],
        'custom_text' => ['nullable', 'string', 'max:25'],
        'custom_text_color' => [
            'nullable',
            'regex:/^#[0-9A-Fa-f]{6}$/'
        ],
    ]);

    $prices = [
        'Hardcase Premium' => 85000,
        'Softcase Anti-Crack' => 65000,
        'Glasscase Luxury' => 110000,
    ];

    $cart = session()->get('cart', []);

    $cartId = 'custom_' . uniqid();

    $cart[$cartId] = [
        'name' => 'Custom Case - ' . $data['material'],
        'price' => $prices[$data['material']],
        'quantity' => 1,
        'image' => $data['image'] ?? null,
        'brand' => $data['phone_brand'],
        'model' => $data['phone_model'],
        'material' => $data['material'],
        'design' => $data['design'] ?? '',
        'design_name' => $data['design_name'] ?? 'Desain Custom',
        'custom_text' => $data['custom_text'] ?? '',
        'custom_text_color' => $data['custom_text_color'] ?? '#172334',
    ];

    session()->put('cart', $cart);

    return redirect()
        ->route('cart.index')
        ->with('success', 'Produk custom berhasil ditambahkan ke keranjang.');

})->name('cart.add.custom');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'process'])
    ->name('checkout.process');

/*
|--------------------------------------------------------------------------
| PEMBAYARAN
|--------------------------------------------------------------------------
*/

Route::get('/checkout/payment/{orderNumber}', [
    CheckoutController::class,
    'payment'
])->name('checkout.payment');

/*
|--------------------------------------------------------------------------
| CHECKOUT BERHASIL
|--------------------------------------------------------------------------
*/

Route::get('/checkout/success/{orderNumber}', [
    CheckoutController::class,
    'success'
])->name('checkout.success');

/*
|--------------------------------------------------------------------------
| NOTIFIKASI MIDTRANS
|--------------------------------------------------------------------------
*/

Route::post('/midtrans/notification', [
    CheckoutController::class,
    'notification'
])->name('midtrans.notification');