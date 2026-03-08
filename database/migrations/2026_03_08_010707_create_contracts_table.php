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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('check_in_id')
                ->unique()
                ->constrained('check_ins')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('contract_number')->unique();
            $table->date('contract_date');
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
            $table->string('plasma_name_snapshot');
            $table->string('farm_name_snapshot');
            $table->string('cage_name_snapshot');
            $table->enum('status', ['draft', 'active', 'closed', 'canceled'])->default('draft')->index();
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
        Schema::dropIfExists('contracts');
    }
};
