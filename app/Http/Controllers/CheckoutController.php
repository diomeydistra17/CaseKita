<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    /**
     * Konfigurasi Midtrans Sandbox.
     */
    private function configureMidtrans(): void
    {
        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            throw new \RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        if (config('services.midtrans.is_production', false)) {
            throw new \RuntimeException(
                'Konfigurasi harus menggunakan Midtrans Sandbox.'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Halaman checkout.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return (int) ($item['price'] ?? 0)
                * max(1, (int) ($item['quantity'] ?? 1));
        });

        return view('shop.checkout', compact('cart', 'subtotal'));
    }

    /**
     * Memproses pesanan.
     */
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'shipping_method' => [
                'required',
                'in:regular,express,pickup',
            ],
            'payment_method' => [
                'required',
                'in:qris,bank_transfer,cod',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $subtotal = (int) collect($cart)->sum(function ($item) {
            return (int) ($item['price'] ?? 0)
                * max(1, (int) ($item['quantity'] ?? 1));
        });

        $shippingCosts = [
            'regular' => 15000,
            'express' => 25000,
            'pickup' => 0,
        ];

        $shippingLabels = [
            'regular' => 'Reguler',
            'express' => 'Express',
            'pickup' => 'Ambil Sendiri',
        ];

        $shippingCost = $shippingCosts[$validated['shipping_method']];
        $total = $subtotal + $shippingCost;

        $orderNumber = 'CK-' . now()->format('ymd') . '-'
            . strtoupper(bin2hex(random_bytes(3)));

        $customer = [
            'name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'notes' => $validated['notes'] ?? null,
        ];

        $items = [];

        foreach ($cart as $item) {
            $items[] = [
                'name' => $item['name'] ?? 'Produk CaseKita+',
                'price' => (int) ($item['price'] ?? 0),
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
                'image' => $item['image'] ?? null,
                'brand' => $item['brand'] ?? null,
                'model' => $item['model'] ?? null,
                'material' => $item['material'] ?? null,
                'custom_text' => $item['custom_text'] ?? null,
                'custom_text_color' => $item['custom_text_color'] ?? null,
                'design' => $item['design'] ?? null,
                'design_name' => $item['design_name'] ?? null,
            ];
        }

        $paymentLabels = [
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'cod' => 'COD',
        ];

        $paymentMethod = $validated['payment_method'];

        // Simpan pesanan ke database.
        $orderId = DB::table('orders')->insertGetId([
            'order_number' => $orderNumber,
            'customer' => json_encode($customer),
            'items' => json_encode($items),
            'shipping_method' => $shippingLabels[$validated['shipping_method']],
            'shipping_cost' => $shippingCost,
            'payment_method' => $paymentLabels[$paymentMethod],
            'payment_status' => 'pending',
            'subtotal' => $subtotal,
            'total' => $total,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | QRIS - MIDTRANS SANDBOX
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'qris') {
            try {
                $this->configureMidtrans();

                $transaction = [
                    'transaction_details' => [
                        'order_id' => $orderNumber,
                        'gross_amount' => $total,
                    ],

                    'customer_details' => [
                        'first_name' => $customer['name'],
                        'email' => $customer['email'],
                        'phone' => $customer['phone'],

                        'shipping_address' => [
                            'first_name' => $customer['name'],
                            'phone' => $customer['phone'],
                            'address' => $customer['address'],
                            'country_code' => 'IDN',
                        ],
                    ],

                    'enabled_payments' => ['other_qris'],
                    'item_details' => [],
                ];

                foreach ($items as $index => $item) {
                    $transaction['item_details'][] = [
                        'id' => 'ITEM-' . ($index + 1),
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'name' => substr($item['name'], 0, 50),
                    ];
                }

                if ($shippingCost > 0) {
                    $transaction['item_details'][] = [
                        'id' => 'SHIPPING',
                        'price' => $shippingCost,
                        'quantity' => 1,
                        'name' => 'Ongkos Kirim',
                    ];
                }

                $snap = Snap::createTransaction($transaction);

                if (empty($snap->token) || empty($snap->redirect_url)) {
                    throw new \RuntimeException(
                        'Midtrans tidak mengembalikan token atau URL pembayaran.'
                    );
                }

                DB::table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'snap_token' => $snap->token,
                        'snap_redirect_url' => $snap->redirect_url,
                        'updated_at' => now(),
                    ]);

                session()->forget('cart');

                return redirect()->route(
                    'checkout.payment',
                    $orderNumber
                );

            } catch (\Throwable $e) {
                Log::error('Midtrans QRIS checkout error', [
                    'order_number' => $orderNumber,
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);

                DB::table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'payment_status' => 'failed',
                        'updated_at' => now(),
                    ]);

                return redirect()->route('checkout')
                    ->withInput()
                    ->with(
                        'error',
                        'Pembayaran QRIS belum dapat diproses. Silakan coba kembali.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSFER BANK
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'bank_transfer') {
            session()->forget('cart');

            return redirect()->route(
                'checkout.payment',
                $orderNumber
            );
        }

        /*
        |--------------------------------------------------------------------------
        | COD
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'cod') {
            session()->forget('cart');

            return redirect()->route('home')
                ->with(
                    'success',
                    'Pesanan berhasil dibuat. Terima kasih sudah berbelanja di CaseKita+.'
                );
        }

        return redirect()->route('checkout')
            ->with('error', 'Metode pembayaran tidak tersedia.');
    }

    /**
     * Halaman pembayaran berdasarkan metode.
     */
    public function payment(string $orderNumber)
    {
        $order = DB::table('orders')
            ->where('order_number', $orderNumber)
            ->first();

        abort_if(!$order, 404);

        // Jika pembayaran sudah berhasil, arahkan ke beranda.
        if ($order->payment_status === 'paid') {
            return redirect()->route('home')
                ->with(
                    'success',
                    'Pembayaran berhasil! Terima kasih sudah berbelanja di CaseKita+.'
                );
        }

        // Jika pembayaran gagal, arahkan kembali ke checkout.
        if ($order->payment_status === 'failed') {
            return redirect()->route('checkout')
                ->with(
                    'error',
                    'Pembayaran gagal atau kedaluwarsa. Silakan lakukan pemesanan kembali.'
                );
        }

        $order->customer = json_decode($order->customer, true) ?? [];
        $order->items = json_decode($order->items, true) ?? [];

        if ($order->payment_method === 'QRIS') {
            return view('shop.checkout-payment', compact('order'));
        }

        if ($order->payment_method === 'Transfer Bank') {
            return view('shop.checkout-bank-transfer', compact('order'));
        }

        abort(404);
    }

    /**
     * Mengecek status pembayaran.
     * Digunakan oleh halaman pembayaran untuk mengecek status secara berkala.
     */
    public function status(string $orderNumber)
    {
        $order = DB::table('orders')
            ->where('order_number', $orderNumber)
            ->first();

        abort_if(!$order, 404);

        return response()->json([
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status,
            'is_paid' => $order->payment_status === 'paid',
            'redirect_url' => $order->payment_status === 'paid'
                ? route('home')
                : null,
        ]);
    }

    /**
     * Halaman sukses pesanan.
     */
    public function success(string $orderNumber)
    {
        $order = DB::table('orders')
            ->where('order_number', $orderNumber)
            ->first();

        abort_if(!$order, 404);

        if ($order->payment_status === 'paid') {
            return redirect()->route('home')
                ->with(
                    'success',
                    'Pembayaran berhasil! Terima kasih sudah berbelanja di CaseKita+.'
                );
        }

        return redirect()->route('checkout.payment', $orderNumber)
            ->with('info', 'Pembayaran masih menunggu konfirmasi.');
    }

    /**
     * Notifikasi pembayaran dari Midtrans.
     */
    public function notification(Request $request)
    {
        $payload = $request->all();

        $orderNumber = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signature = $payload['signature_key'] ?? '';

        $secret = config('services.midtrans.signature_secret_key');

        if (
            !$secret ||
            !$orderNumber ||
            !$statusCode ||
            !$grossAmount ||
            !$signature
        ) {
            return response()->json([
                'message' => 'Invalid notification',
            ], 400);
        }

        // Verifikasi signature Midtrans.
        $expectedSignature = hash(
            'sha512',
            $orderNumber . $statusCode . $grossAmount . $secret
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'message' => 'Invalid signature',
            ], 403);
        }

        // Cari pesanan.
        $order = DB::table('orders')
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }

        // Hanya QRIS yang diproses melalui Midtrans.
        if ($order->payment_method !== 'QRIS') {
            return response()->json([
                'message' => 'Payment method does not use Midtrans',
            ], 400);
        }

        // Pastikan nominal transaksi sesuai.
        if (
            round((float) $grossAmount, 2) !==
            round((float) $order->total, 2)
        ) {
            return response()->json([
                'message' => 'Invalid transaction amount',
            ], 400);
        }

        // Pesanan yang sudah lunas tidak boleh diturunkan statusnya.
        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'Already paid',
            ]);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? '';

        if (
            $transactionStatus === 'settlement' ||
            (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            )
        ) {
            $paymentStatus = 'paid';

        } elseif (
            in_array($transactionStatus, ['pending', 'authorize'], true)
        ) {
            $paymentStatus = 'pending';

        } elseif (
            in_array(
                $transactionStatus,
                ['deny', 'cancel', 'expire', 'failure'],
                true
            )
        ) {
            $paymentStatus = 'failed';

        } else {
            $paymentStatus = 'pending';
        }

        // Perbarui status pembayaran.
        DB::table('orders')
            ->where('order_number', $orderNumber)
            ->update([
                'payment_status' => $paymentStatus,
                'midtrans_transaction_id' =>
                    $payload['transaction_id'] ?? null,
                'paid_at' => $paymentStatus === 'paid'
                    ? ($order->paid_at ?? now())
                    : null,
                'updated_at' => now(),
            ]);

        return response()->json([
            'message' => 'Notification processed',
        ]);
    }
}