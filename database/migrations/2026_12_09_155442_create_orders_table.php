
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_number')->unique();

            // Data pelanggan dan produk
            $table->json('customer')->nullable();
            $table->json('items')->nullable();

            // Informasi pengiriman
            $table->string('shipping_method')->nullable();
            $table->decimal('shipping_cost', 12, 2)->default(0);

            // Informasi pembayaran
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending');

            // Total pesanan
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);

            // Midtrans
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('snap_token')->nullable();
            $table->text('snap_redirect_url')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
