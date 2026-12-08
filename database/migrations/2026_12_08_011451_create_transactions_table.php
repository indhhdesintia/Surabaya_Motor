<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')
                ->constrained('branches')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('invoice_number', 40)->unique();
            $table->enum('transaction_type', ['sale', 'service', 'sale_service'])->default('sale_service');
            $table->enum('service_status', ['none', 'waiting', 'in_progress', 'done', 'picked_up'])->default('none');
            $table->string('customer_name', 120);
            $table->string('customer_phone', 25)->nullable();
            $table->string('vehicle_model', 100)->nullable();
            $table->string('plate_number', 20)->nullable();
            $table->string('mechanic_name', 100)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('subtotal_items', 12, 2)->default(0);
            $table->decimal('subtotal_service', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('change_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};