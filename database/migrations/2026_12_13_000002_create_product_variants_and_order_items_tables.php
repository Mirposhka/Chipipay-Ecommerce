<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductVariantsAndOrderItemsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_id');
                $table->string('sku', 64)->unique();
                $table->string('label', 80);
                $table->decimal('price_override', 10, 2)->nullable();
                $table->integer('stock')->default(0);
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->timestamps();

                $table->index('product_id');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            });
        }

        if (!Schema::hasColumn('carts', 'variant_id')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->unsignedBigInteger('variant_id')->nullable()->after('product_id');
                $table->index('variant_id');
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('product_id')->nullable();
                $table->unsignedBigInteger('variant_id')->nullable();
                $table->string('sku', 64)->nullable();
                $table->string('product_title', 200);
                $table->string('variant_label', 80)->nullable();
                $table->decimal('unit_price', 10, 2);
                $table->integer('quantity');
                $table->decimal('line_total', 10, 2);
                $table->timestamps();

                $table->index('order_id');
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
                $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
                $table->foreign('variant_id')->references('id')->on('product_variants')->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('order_items');

        if (Schema::hasColumn('carts', 'variant_id')) {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropIndex(['variant_id']);
                $table->dropColumn('variant_id');
            });
        }

        Schema::dropIfExists('product_variants');
    }
}
