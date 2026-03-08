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
        Schema::create('saprona_distributions', function (Blueprint $table) {
            $table->id();
            $table->date('distribution_date')->index();
            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('saprona_id')
                ->constrained('sapronas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->decimal('quantity', 14, 4);
            $table->string('unit', 50);
            $table->decimal('unit_price', 14, 4)->default(0);
            $table->decimal('total_price', 14, 4)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['contract_id', 'distribution_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saprona_distributions');
    }
};
