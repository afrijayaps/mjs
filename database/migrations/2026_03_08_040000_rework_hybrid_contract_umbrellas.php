<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contract_umbrellas', function (Blueprint $table) {
            $table->id();
            $table->string('umbrella_number')->unique();
            $table->string('title');
            $table->date('contract_date');
            $table->enum('status', ['draft', 'active', 'closed', 'canceled'])->default('draft')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contract_umbrella_cost_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_umbrella_id')
                ->constrained('contract_umbrellas')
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

            $table->unique(['contract_umbrella_id', 'side_type'], 'umbrella_cost_unique');
        });

        if (! Schema::hasColumn('contracts', 'contract_umbrella_id')) {
            Schema::table('contracts', function (Blueprint $table): void {
                $table->unsignedBigInteger('contract_umbrella_id')
                    ->nullable()
                    ->after('id')
                    ->index('contracts_contract_umbrella_id_index');
            });
        }

        $this->backfillContractUmbrellaData();

        Schema::table('contracts', function (Blueprint $table): void {
            $table->index(
                ['contract_umbrella_id', 'plasma_id', 'farm_id', 'cage_id', 'status'],
                'contracts_umbrella_combo_status_index'
            );
        });

        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            Schema::table('contracts', function (Blueprint $table): void {
                $table->foreign('contract_umbrella_id', 'contracts_contract_umbrella_id_foreign')
                    ->references('id')
                    ->on('contract_umbrellas')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('contracts', 'contract_umbrella_id')) {
            if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                try {
                    Schema::table('contracts', function (Blueprint $table): void {
                        $table->dropForeign('contracts_contract_umbrella_id_foreign');
                    });
                } catch (\Throwable) {
                    // Ignore when key is already missing.
                }
            }

            try {
                Schema::table('contracts', function (Blueprint $table): void {
                    $table->dropIndex('contracts_umbrella_combo_status_index');
                });
            } catch (\Throwable) {
                // Ignore when index is already missing.
            }

            try {
                Schema::table('contracts', function (Blueprint $table): void {
                    $table->dropIndex('contracts_contract_umbrella_id_index');
                });
            } catch (\Throwable) {
                // Ignore when index is already missing.
            }

            Schema::table('contracts', function (Blueprint $table): void {
                $table->dropColumn('contract_umbrella_id');
            });
        }

        Schema::dropIfExists('contract_umbrella_cost_parameters');
        Schema::dropIfExists('contract_umbrellas');
    }

    private function backfillContractUmbrellaData(): void
    {
        $contracts = DB::table('contracts')
            ->select(['id', 'contract_number', 'contract_date', 'status', 'notes', 'created_at', 'updated_at', 'deleted_at', 'contract_umbrella_id'])
            ->orderBy('id')
            ->get();

        foreach ($contracts as $contract) {
            if ($contract->contract_umbrella_id !== null) {
                continue;
            }

            $status = in_array($contract->status, ['draft', 'active', 'closed', 'canceled'], true)
                ? $contract->status
                : 'draft';

            $umbrellaNumber = sprintf('UMB-BF-%06d', (int) $contract->id);

            while (DB::table('contract_umbrellas')->where('umbrella_number', $umbrellaNumber)->exists()) {
                $umbrellaNumber .= '-X';
            }

            $umbrellaId = DB::table('contract_umbrellas')->insertGetId([
                'umbrella_number' => $umbrellaNumber,
                'title' => 'Backfill '.$contract->contract_number,
                'contract_date' => $contract->contract_date,
                'status' => $status,
                'notes' => $contract->notes,
                'created_at' => $contract->created_at,
                'updated_at' => $contract->updated_at,
                'deleted_at' => $contract->deleted_at,
            ]);

            DB::table('contracts')
                ->where('id', $contract->id)
                ->update([
                    'contract_umbrella_id' => $umbrellaId,
                ]);

            $costParameters = DB::table('contract_cost_parameters')
                ->where('contract_id', $contract->id)
                ->whereNull('deleted_at')
                ->get();

            foreach ($costParameters as $parameter) {
                DB::table('contract_umbrella_cost_parameters')->insert([
                    'contract_umbrella_id' => $umbrellaId,
                    'side_type' => $parameter->side_type,
                    'harga_doc_per_ekor' => $parameter->harga_doc_per_ekor,
                    'harga_pakan_starter_per_kg' => $parameter->harga_pakan_starter_per_kg,
                    'harga_pakan_finisher_per_kg' => $parameter->harga_pakan_finisher_per_kg,
                    'fcr_estimasi' => $parameter->fcr_estimasi,
                    'ovk_per_kg' => $parameter->ovk_per_kg,
                    'operasional_per_kg' => $parameter->operasional_per_kg,
                    'faktor_doc_per_kg' => $parameter->faktor_doc_per_kg,
                    'rata_rata_harga_pakan' => $parameter->rata_rata_harga_pakan,
                    'hpp' => $parameter->hpp,
                    'doc_per_kg' => $parameter->doc_per_kg,
                    'bep_dasar_per_kg' => $parameter->bep_dasar_per_kg,
                    'bep_total_per_kg' => $parameter->bep_total_per_kg,
                    'created_at' => $parameter->created_at,
                    'updated_at' => $parameter->updated_at,
                    'deleted_at' => $parameter->deleted_at,
                ]);
            }
        }
    }
};
