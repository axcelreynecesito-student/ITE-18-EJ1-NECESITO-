<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id(); // invoice_id
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedTinyInteger('period_month'); // 1..12
            $table->unsignedSmallInteger('period_year');
            $table->decimal('total_amount', 12, 2)->default(0.00); // sum of items (computed/stored)
            $table->decimal('total_amount_payable', 12, 2)->default(0.00); // final payable after adjustments/credits
            $table->enum('status', ['unpaid','partial','paid','overdue','cancelled'])->default('unpaid');
            $table->date('due_date')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            // prevent duplicate invoices for same tenant & period
            $table->unique(['tenant_id','period_month','period_year'], 'ux_tenant_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
