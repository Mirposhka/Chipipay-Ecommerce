<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderIdempotencyAndStatusHistories extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('orders', 'idempotency_key')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('idempotency_key', 100)->nullable()->unique()->after('payment_reference');
            });
        }

        if (!Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->string('from_status', 30)->nullable();
                $table->string('to_status', 30);
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->string('note', 255)->nullable();
                $table->timestamps();

                $table->index('order_id');
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
                $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('order_status_histories');

        if (Schema::hasColumn('orders', 'idempotency_key')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropUnique(['idempotency_key']);
                $table->dropColumn('idempotency_key');
            });
        }
    }
}
