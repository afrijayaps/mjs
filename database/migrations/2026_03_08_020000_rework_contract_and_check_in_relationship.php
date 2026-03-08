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
        // Assumption: no important transaction data yet, so we rebuild to final structure.
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contract_cost_parameters');
        Schema::dropIfExists('check_ins');
        Schema::dropIfExists('contracts');
        Schema::enableForeignKeyConstraints();

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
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

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('check_in_date')->index();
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
            $table->unsignedInteger('initial_population');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['contract_id', 'check_in_date']);
        });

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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('contract_cost_parameters');
        Schema::dropIfExists('check_ins');
        Schema::dropIfExists('contracts');
        Schema::enableForeignKeyConstraints();

        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->date('check_in_date')->index();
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
            $table->unsignedInteger('initial_population');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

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
};
