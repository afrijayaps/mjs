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
        Schema::create('contract_cost_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnDelete();
            $table->enum('side_type', ['inti', 'plasma']);
            $table->decimal('harga_doc_per_ekor', 14, 4);
            $table->decimal('harga_pakan_starter_per_kg', 14, 4);
            $table->decimal('harga_pakan_finisher_per_kg', 14, 4);
            $table->decimal('fcr_estimasi', 10, 4);
            $table->decimal('ovk_per_kg', 14, 4)->default(0);
            $table->decimal('operasional_per_kg', 14, 4)->default(0);
            $table->decimal('faktor_doc_per_kg', 10, 4)->default(0.9);
            $table->decimal('rata_rata_harga_pakan', 14, 4)->default(0);
            $table->decimal('hpp', 14, 4)->default(0);
            $table->decimal('doc_per_kg', 14, 4)->default(0);
            $table->decimal('bep_dasar_per_kg', 14, 4)->default(0);
            $table->decimal('bep_total_per_kg', 14, 4)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['contract_id', 'side_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_cost_parameters');
    }
};
