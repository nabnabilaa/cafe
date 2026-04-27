<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('price');              // dalam rupiah, tanpa desimal
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false); // tampil di "Populer"
            $table->integer('stock')->nullable();           // null = unlimited
            $table->integer('prep_time')->default(10);     // estimasi menit
            $table->integer('calories')->nullable();
            $table->json('variants')->nullable();
            // contoh variants: [{"name":"Ukuran","options":["Regular","Large"]},
            //                    {"name":"Es","options":["Tanpa Es","Normal","Extra"]}]
            $table->json('tags')->nullable();              // ["pedas","best-seller","vegetarian"]
            $table->float('rating_avg')->default(0);
            $table->integer('rating_count')->default(0);
            $table->integer('order_count')->default(0);   // untuk sorting "Terlaris"
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
