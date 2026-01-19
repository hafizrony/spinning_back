<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('client_username');
            $table->string('client_phone');
            $table->unsignedInteger('spin_limit_perday')->default(1);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(
                ['user_id', 'client_username', 'client_phone'],
                'uq_user_client_identity'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
