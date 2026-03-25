<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('heavy_orders', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Order number (editable)
            $table->string('order_number')->unique();

            // نوع الطلب
            $table->string('order_type');

            // الوزن والحجم nullable
            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('volume', 10, 2)->nullable();

            // نوع المنتج
            $table->string('product_type');

            // المدينة nullable
            $table->string('city')->nullable();

            // التواريخ
            $table->dateTime('ordering_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->dateTime('delivery_date')->nullable();

            // الدفع
            $table->enum('payment_status', [
                'pending',
                'paid_online',
                'cod',
                'installments',
                'failed',
            ])->default('pending');

            // حالة الطلب
            $table->enum('status', [
                'pending',
                'in_transit',
                'delivered',
                'rejected',
                'canceled',
            ])->default('pending');

            // القيم المالية
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->decimal('profit', 10, 2)->default(0);

            // صورة وملاحظة
            $table->string('image')->nullable();
            $table->text('note')->nullable();

            // رقم هاتف العميل
            $table->string('customer_phone')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('heavy_orders');
    }
};
