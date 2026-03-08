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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};
