<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('sku')->unique();
            $table->string('barcode')->nullable()->unique();
            $table->string('name');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->json('specifications')->nullable();
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('selling_price', 12, 2)->default(0);
            $table->decimal('wholesale_price', 12, 2)->nullable();
            $table->decimal('promo_price', 12, 2)->nullable();
            $table->timestamp('promo_start_date')->nullable();
            $table->timestamp('promo_end_date')->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('reserved_stock')->default(0);
            $table->integer('min_stock_threshold')->default(5);
            $table->integer('max_stock_threshold')->default(50);
            $table->string('unit')->default('pièce');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_new')->default(true);
            $table->boolean('is_on_sale')->default(false);
            $table->decimal('sale_discount_percentage', 5, 2)->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('sales_count')->default(0);
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->integer('warranty_months')->default(12);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['sku', 'barcode']);
            $table->index('brand');
            $table->index('is_featured');
            $table->index('is_active');
            $table->fullText(['name', 'short_description', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
