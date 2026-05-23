<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('set null');
            $table->string('order_number')->unique()->after('user_id');
            $table->decimal('total_amount', 12, 2)->after('order_number');
            $table->enum('status', ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending')->after('total_amount');
            $table->string('payment_method')->nullable()->after('status');
            $table->text('delivery_address')->after('payment_method');
            $table->string('phone')->after('delivery_address');
            $table->text('comment')->nullable()->after('phone');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'order_number', 'total_amount', 'status', 'payment_method', 'delivery_address', 'phone', 'comment']);
        });
    }
};