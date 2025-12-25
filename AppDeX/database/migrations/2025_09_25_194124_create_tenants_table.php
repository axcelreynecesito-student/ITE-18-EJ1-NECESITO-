<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id(); // tenant_id
            $table->string('full_name', 200);
            $table->string('phone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete()->cascadeOnUpdate();

            // REPLACED: move_in / move_out -> STATUS
            $table->enum('status', ['active','vacant','reserved','checked_out'])
                  ->default('vacant')
                  ->comment('occupancy status: active = occupying');

            // keep an active flag if you still want a quick on/off for tenant record
            $table->boolean('active')->default(true);

            // timestamps: created_at (use current), updated_at nullable
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
