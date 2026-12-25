<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('launch_pools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('token_id')->constrained()->cascadeOnDelete();
            $table->string('pool_type', 24)->default('presale'); // presale, fair_launch, bonding_curve
            $table->decimal('soft_cap', 20, 6)->default(0);
            $table->decimal('hard_cap', 20, 6)->default(0);
            $table->decimal('min_contribution', 20, 6)->default(0.05);
            $table->decimal('max_contribution', 20, 6)->default(5.0);
            $table->decimal('raised_amount', 20, 6)->default(0);
            $table->decimal('presale_rate', 24, 4)->default(100000); // tokens per 1 native coin
            $table->decimal('listing_rate', 24, 4)->default(80000);
            $table->unsignedTinyInteger('liquidity_percent')->default(60);
            $table->unsignedSmallInteger('lock_days')->default(180);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->string('status', 24)->default('upcoming')->index(); // upcoming, active, filled, finalized, cancelled
            $table->unsignedInteger('participants_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('launch_pools');
    }
};
