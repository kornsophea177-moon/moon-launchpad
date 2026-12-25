<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('chain_id')->constrained()->restrictOnDelete();

            $table->string('name', 80);
            $table->string('symbol', 20);
            $table->string('slug', 110)->unique();
            $table->text('description')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('logo_gradient', 120)->default('from-violet-600 via-indigo-600 to-cyan-500');

            // Supply & contract specs
            $table->string('total_supply', 40);
            $table->unsignedTinyInteger('decimals')->default(18);
            $table->string('token_type', 24)->default('standard'); // standard, mintable, burnable, taxable

            // Smart contract feature flags
            $table->boolean('is_mintable')->default(false);
            $table->boolean('is_burnable')->default(false);
            $table->boolean('is_pausable')->default(false);
            $table->boolean('has_max_tx')->default(false);
            $table->boolean('has_max_wallet')->default(false);
            $table->unsignedSmallInteger('max_tx_bps')->default(200); // 2.00%
            $table->unsignedSmallInteger('max_wallet_bps')->default(300); // 3.00%

            // Tax settings (basis points: 100 bps = 1%)
            $table->unsignedSmallInteger('buy_tax_bps')->default(0);
            $table->unsignedSmallInteger('sell_tax_bps')->default(0);
            $table->string('marketing_wallet', 42)->nullable();

            // Social links
            $table->string('website')->nullable();
            $table->string('twitter')->nullable();
            $table->string('telegram')->nullable();
            $table->string('discord')->nullable();

            // Deployment & launch metadata
            $table->string('status', 24)->default('draft')->index(); // draft, deployed, presale, live, ended
            $table->string('deployment_mode', 20)->default('simulated'); // simulated, onchain
            $table->string('contract_address', 42)->nullable()->index();
            $table->string('tx_hash', 66)->nullable();
            $table->string('deployer_wallet', 42)->nullable();
            $table->longText('solidity_source')->nullable();
            $table->timestamp('deployed_at')->nullable();
            $table->timestamp('launched_at')->nullable();

            // Market & analytics metrics
            $table->decimal('initial_price_usd', 20, 10)->default(0);
            $table->decimal('current_price_usd', 20, 10)->default(0);
            $table->decimal('price_change_24h', 10, 2)->default(0);
            $table->decimal('market_cap_usd', 20, 2)->default(0);
            $table->decimal('liquidity_usd', 20, 2)->default(0);
            $table->decimal('volume_24h_usd', 20, 2)->default(0);
            $table->unsignedInteger('holders_count')->default(0);
            $table->unsignedTinyInteger('launch_score')->default(75);
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_verified')->default(false);

            $table->timestamps();

            $table->index(['chain_id', 'status']);
            $table->index(['token_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tokens');
    }
};
