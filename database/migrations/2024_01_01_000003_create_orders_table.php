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
            $table->string('code')->unique();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('table_number');
            $table->string('status')->default('new');
            $table->string('payment_method')->default('QRIS');
            $table->boolean('is_paid')->default(false);
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('service_fee')->default(2000);
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
