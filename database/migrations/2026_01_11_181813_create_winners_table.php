<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('winners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')
                ->constrained('clients')
                ->cascadeOnDelete();
            $table->foreignId('spin_entry_id')
                ->constrained('spin_entries')
                ->restrictOnDelete();
            $table->timestamp('won_at');
            $table->timestamps();
            $table->unique('spin_entry_id', 'uq_winners_spin_entry_id');
            $table->index(['client_id', 'won_at'], 'idx_winners_client_won_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('winners');
    }
};
