<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('order_number')->unique();
            $table->dateTime('ordering_date');
               $table->dateTime('delivery_date')->nullable(); 

            $table->enum('payment_status', [
                'pending',
                'paid_online',
                'cod',
                'installments',
                'failed',
            ])->default('pending');

            $table->string('image')->nullable();           // صورة (اختياري)
            $table->text('note')->nullable();              // ملاحظة
            $table->decimal('purchase_price', 10, 2)->nullable();      // سعر الشراء
            $table->decimal('sale_price',     10, 2)->nullable();    // سعر البيع
            $table->decimal('profit',         10, 2);      // الربح

            $table->string('city');                        // المدينة
            $table->string('customer_phone')->nullable();  // هاتف العميل (اختياري)

            $table->enum('status', [
                'pending',
                'in_transit',
                'delivered',
                'rejected',
                 'canceled', 
            ])->default('pending');                        // حالة الطلب

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
