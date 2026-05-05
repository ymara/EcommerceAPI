<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
public function up(): void
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->string('stripe_payment_intent_id')->nullable();
        $table->enum('status', ['pending', 'succeeded', 'failed'])->default('pending');
        $table->decimal('amount', 10, 2);
        $table->string('currency')->default('eur');
        $table->timestamps();
    });
}



    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};