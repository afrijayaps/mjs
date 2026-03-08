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
        Schema::create('harvests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('bakul_id')
                ->constrained('bakuls')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('harvest_date')->index();
            $table->foreignId('plasma_id')
                ->constrained('plasmas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('farm_id')
                ->constrained('farms')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('cage_id')
                ->constrained('cages')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedInteger('quantity_ekor');
            $table->decimal('total_weight_kg', 14, 4);
            $table->decimal('avg_weight_kg', 14, 4)->default(0);
            $table->decimal('price_per_kg', 14, 4);
            $table->decimal('gross_amount', 14, 4)->default(0);
            $table->decimal('deduction_amount', 14, 4)->default(0);
            $table->decimal('net_amount', 14, 4)->default(0);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid')->index();
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['contract_id', 'harvest_date']);
            $table->index(['bakul_id', 'harvest_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};
