<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reference')->unique(); // local transaction reference
            $table->string('gateway_transaction_id')->nullable(); // fake provider id
            $table->string('currency', 8)->default('USD');
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending','paid','failed','cancelled'])->default('pending');
            $table->json('meta')->nullable(); // store gateway response or extra data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
