<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sesi kunjungan per meja (tanpa login pelanggan)
        Schema::create('table_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();          // token random, disimpan di cookie
            $table->string('customer_name')->nullable();
            $table->integer('pax')->default(1);             // jumlah tamu
            $table->timestamp('opened_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        // Voucher / promo
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['percent', 'fixed'])->default('percent');
            $table->unsignedInteger('value');              // persen atau rupiah
            $table->unsignedInteger('max_discount')->nullable(); // cap rupiah untuk tipe persen
            $table->unsignedInteger('min_order')->default(0);
            $table->integer('usage_limit')->nullable();    // null = unlimited
            $table->integer('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        // Order (satu session bisa punya banyak order — boleh tambah pesanan)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('table_session_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('table_id')->constrained();
            $table->string('order_number')->unique();       // "ORD-20240115-001"
            $table->enum('status', [
                'pending',      // baru masuk, belum bayar
                'paid',         // sudah bayar, masuk antrian dapur
                'processing',   // dapur sedang buat
                'ready',        // siap diantar
                'delivered',    // sudah diantar ke meja
                'cancelled',
            ])->default('pending');
            $table->enum('kitchen_status', [
                'queued', 'processing', 'done'
            ])->default('queued');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('tax')->default(0);    // PPN jika ada
            $table->unsignedInteger('total');
            $table->foreignId('voucher_id')->nullable()->constrained('vouchers');
            $table->text('notes')->nullable();
            $table->integer('queue_number')->nullable();   // nomor antrian dapur
            $table->timestamps();
        });

        // Item dalam order
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->constrained();
            $table->string('item_name');                   // snapshot nama saat order
            $table->unsignedInteger('unit_price');         // snapshot harga saat order
            $table->integer('qty');
            $table->unsignedInteger('subtotal');
            $table->json('customization')->nullable();
            // contoh: {"Ukuran":"Large","Es":"Normal","Catatan":"Gula sedikit"}
            $table->enum('status', ['pending','processing','done'])->default('pending');
            $table->timestamps();
        });

        // Pembayaran
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('method')->nullable();          // 'qris','gopay','ovo','transfer','cash'
            $table->string('gateway')->default('midtrans'); // 'midtrans','xendit','cash'
            $table->string('gateway_order_id')->nullable()->unique(); // ID dari Midtrans
            $table->string('gateway_transaction_id')->nullable();
            $table->string('snap_token')->nullable();      // Midtrans Snap token
            $table->string('payment_url')->nullable();     // redirect URL
            $table->unsignedInteger('amount');
            $table->enum('status', ['pending','paid','failed','expired','refunded'])
                  ->default('pending');
            $table->json('gateway_response')->nullable();  // raw response untuk debugging
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('table_sessions');
    }
};
