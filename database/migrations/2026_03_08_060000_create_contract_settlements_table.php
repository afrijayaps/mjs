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
        Schema::create('contract_settlements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('contract_id')
                ->unique()
                ->constrained('contracts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('settlement_date')->index();
            $table->decimal('total_harvest_kg', 14, 4)->default(0);
            $table->decimal('total_net_revenue', 14, 4)->default(0);
            $table->decimal('bep_plasma_per_kg', 14, 4)->default(0);
            $table->decimal('estimated_cost_plasma', 14, 4)->default(0);
            $table->decimal('payable_to_plasma', 14, 4)->default(0);
            $table->decimal('plasma_debt_amount', 14, 4)->default(0);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid')->index();
            $table->decimal('paid_amount', 14, 4)->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_settlements');
    }
};
