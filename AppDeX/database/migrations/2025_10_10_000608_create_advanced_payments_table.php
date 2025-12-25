<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advanced_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->dateTime('payment_date')->useCurrent();
            $table->string('method', 50)->nullable();
            $table->string('receipt_no', 100)->nullable();
            $table->string('note', 255)->nullable();
            $table->enum('status', ['pending','completed','refunded'])->default('completed');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            $table->index('tenant_id', 'idx_advp_tenant');
            $table->index('payment_date', 'idx_advp_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advanced_payments');
    }
};
