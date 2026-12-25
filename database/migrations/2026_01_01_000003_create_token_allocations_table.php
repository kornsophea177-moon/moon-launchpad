<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('token_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('token_id')->constrained()->cascadeOnDelete();
            $table->string('label', 60);
            $table->decimal('percentage', 5, 2);
            $table->unsignedSmallInteger('vesting_months')->default(0);
            $table->string('color', 20)->default('#7C3AED');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_allocations');
    }
};
