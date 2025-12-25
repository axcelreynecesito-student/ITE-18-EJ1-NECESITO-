<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // payment_id

            // payments link to invoices (primary link)
            // nullable for safety in case legacy rows exist; change later if desired
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete()->cascadeOnUpdate();

            // (OPTIONAL) keep tenant_id_legacy for historical lookup; not used by app logic
            // If you are starting fresh you can omit tenant_id_legacy; if migrating, see helper below.
            if (! Schema::hasColumn('payments','tenant_id_legacy')) {
                // not creating tenant_id_legacy by default — use helper migration if you need to preserve tenant_id
            }

            $table->decimal('amount', 10, 2)->default(0.00);
            $table->dateTime('payment_date')->useCurrent();
            $table->unsignedTinyInteger('period_month'); // 1..12 (compat)
            $table->string('method', 50)->nullable();
            $table->string('receipt_no', 100)->nullable();
            $table->string('note', 255)->nullable();

            $table->enum('status', ['pending','completed','failed','refunded'])->default('completed');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();

            // indexes
            $table->index('invoice_id', 'idx_payment_invoice');
            $table->index('payment_date', 'idx_payment_date');
            $table->index(['invoice_id','period_month'], 'idx_invoice_period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
