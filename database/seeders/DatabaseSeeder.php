<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Chain;
use App\Models\Contribution;
use App\Models\LaunchPool;
use App\Models\Token;
use App\Models\TokenAllocation;
use App\Models\User;
use App\Services\SolidityGeneratorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ChainSeeder::class);

        $solidity = app(SolidityGeneratorService::class);

        $creator = User::firstOrCreate(
            ['email' => 'demo@moonlaunchpad.io'],
            [
                'name' => 'Luna Architect',
                'wallet_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
                'role' => 'admin',
                'bio' => 'Web3 builder & smart contract architect launching community-owned tokens on EVM networks.',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $investor = User::firstOrCreate(
            ['email' => 'alex@moonlaunchpad.io'],
            [
                'name' => 'Alex Rivera',
                'wallet_address' => '0x3fC91A3afd70395Cd496C647d5a6CC9D4B2b7FAD',
                'role' => 'user',
                'bio' => 'Early-stage DeFi contributor exploring fair launches and AI tokens.',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $chains = Chain::pluck('id', 'slug');

        $demoTokens = [
            [
                'name' => 'Lunar AI Protocol',
                'symbol' => 'LUNA',
                'slug' => 'lunar-ai-protocol',
                'chain_slug' => 'base',
                'description' => 'Decentralized autonomous AI agent network powering automated liquidity strategies, on-chain analytics, and cross-chain yield optimization for retail builders.',
                'logo_gradient' => 'from-violet-600 via-indigo-500 to-cyan-400',
                'total_supply' => '1000000000',
                'decimals' => 18,
                'token_type' => 'burnable',
                'is_mintable' => false,
                'is_burnable' => true,
                'is_pausable' => false,
                'has_max_tx' => true,
                'has_max_wallet' => true,
                'max_tx_bps' => 200,
                'max_wallet_bps' => 300,
                'buy_tax_bps' => 100,
                'sell_tax_bps' => 200,
                'marketing_wallet' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
                'website' => 'https://lunar-ai.example',
                'twitter' => 'https://x.com/lunarai_example',
                'telegram' => 'https://t.me/lunarai_example',
                'status' => 'presale',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x9A4b7E21c0D8fF10324B9cE65d3812A1b7E04C81',
                'tx_hash' => '0x8f2d4b9a1e3c76502849ab12cd34ef567890abcd1234ef567890abcd1234ef01',
                'initial_price_usd' => 0.0024,
                'current_price_usd' => 0.0041,
                'price_change_24h' => 42.8,
                'market_cap_usd' => 4100000,
                'liquidity_usd' => 680000,
                'volume_24h_usd' => 1245000,
                'holders_count' => 2840,
                'launch_score' => 94,
                'is_featured' => true,
                'is_verified' => true,
                'pool' => [
                    'pool_type' => 'presale',
                    'soft_cap' => 40,
                    'hard_cap' => 120,
                    'min_contribution' => 0.1,
                    'max_contribution' => 5.0,
                    'raised_amount' => 94.5,
                    'presale_rate' => 250000,
                    'listing_rate' => 200000,
                    'liquidity_percent' => 70,
                    'lock_days' => 365,
                    'starts_at' => now()->subDays(2),
                    'ends_at' => now()->addDays(5),
                    'status' => 'active',
                    'participants_count' => 186,
                ],
                'allocations' => [
                    ['label' => 'Public Presale', 'percentage' => 40, 'vesting_months' => 0, 'color' => '#7C3AED'],
                    ['label' => 'DEX Liquidity', 'percentage' => 25, 'vesting_months' => 12, 'color' => '#06B6D4'],
                    ['label' => 'Ecosystem & AI Rewards', 'percentage' => 18, 'vesting_months' => 24, 'color' => '#10B981'],
                    ['label' => 'Core Team', 'percentage' => 10, 'vesting_months' => 18, 'color' => '#F59E0B'],
                    ['label' => 'Marketing & Listings', 'percentage' => 7, 'vesting_months' => 6, 'color' => '#F43F5E'],
                ],
            ],
            [
                'name' => 'Orbit DEX',
                'symbol' => 'ORBT',
                'slug' => 'orbit-dex',
                'chain_slug' => 'ethereum',
                'description' => 'Next-generation concentrated liquidity exchange with MEV protection, zero-gas limit orders, and shared staking revenue distributed to token holders.',
                'logo_gradient' => 'from-blue-600 via-indigo-600 to-violet-500',
                'total_supply' => '500000000',
                'decimals' => 18,
                'token_type' => 'standard',
                'is_mintable' => false,
                'is_burnable' => false,
                'is_pausable' => false,
                'has_max_tx' => false,
                'has_max_wallet' => false,
                'buy_tax_bps' => 0,
                'sell_tax_bps' => 0,
                'website' => 'https://orbitdex.example',
                'twitter' => 'https://x.com/orbitdex_example',
                'status' => 'live',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x4E12C8bF923a500cE7d41908A2f9B3dE1150F2A9',
                'tx_hash' => '0x2a7c9e4f1b0d883214567890abcdef1234567890abcdef1234567890abcdef02',
                'initial_price_usd' => 0.018,
                'current_price_usd' => 0.052,
                'price_change_24h' => 18.4,
                'market_cap_usd' => 26000000,
                'liquidity_usd' => 3400000,
                'volume_24h_usd' => 5820000,
                'holders_count' => 8920,
                'launch_score' => 97,
                'is_featured' => true,
                'is_verified' => true,
                'pool' => [
                    'pool_type' => 'fair_launch',
                    'soft_cap' => 100,
                    'hard_cap' => 250,
                    'min_contribution' => 0.05,
                    'max_contribution' => 10.0,
                    'raised_amount' => 250,
                    'presale_rate' => 120000,
                    'listing_rate' => 100000,
                    'liquidity_percent' => 80,
                    'lock_days' => 730,
                    'starts_at' => now()->subDays(18),
                    'ends_at' => now()->subDays(11),
                    'status' => 'finalized',
                    'participants_count' => 642,
                ],
                'allocations' => [
                    ['label' => 'Fair Launch Pool', 'percentage' => 45, 'vesting_months' => 0, 'color' => '#3B82F6'],
                    ['label' => 'Liquidity Pool', 'percentage' => 30, 'vesting_months' => 24, 'color' => '#06B6D4'],
                    ['label' => 'DAO Treasury', 'percentage' => 15, 'vesting_months' => 18, 'color' => '#7C3AED'],
                    ['label' => 'Contributors', 'percentage' => 10, 'vesting_months' => 12, 'color' => '#10B981'],
                ],
            ],
            [
                'name' => 'Nova Cat',
                'symbol' => 'NCAT',
                'slug' => 'nova-cat',
                'chain_slug' => 'bsc',
                'description' => 'Community-driven meme ecosystem on BNB Smart Chain combining viral NFT collectibles, fair bonding-curve distribution, and automated liquidity burns.',
                'logo_gradient' => 'from-amber-500 via-orange-500 to-rose-500',
                'total_supply' => '100000000000',
                'decimals' => 18,
                'token_type' => 'taxable',
                'is_mintable' => false,
                'is_burnable' => true,
                'is_pausable' => false,
                'has_max_tx' => true,
                'has_max_wallet' => true,
                'max_tx_bps' => 150,
                'max_wallet_bps' => 250,
                'buy_tax_bps' => 200,
                'sell_tax_bps' => 300,
                'marketing_wallet' => '0x3fC91A3afd70395Cd496C647d5a6CC9D4B2b7FAD',
                'telegram' => 'https://t.me/novacat_example',
                'twitter' => 'https://x.com/novacat_example',
                'status' => 'presale',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x6B89D12cA0f4389E11c2dE7F8aB9031C5D22E7b4',
                'tx_hash' => '0x5c3e1a8b9d0f2233445566778899aabbccddeeff00112233445566778899aa03',
                'initial_price_usd' => 0.000012,
                'current_price_usd' => 0.000019,
                'price_change_24h' => 64.2,
                'market_cap_usd' => 1900000,
                'liquidity_usd' => 310000,
                'volume_24h_usd' => 890000,
                'holders_count' => 1945,
                'launch_score' => 86,
                'is_featured' => true,
                'is_verified' => false,
                'pool' => [
                    'pool_type' => 'bonding_curve',
                    'soft_cap' => 50,
                    'hard_cap' => 180,
                    'min_contribution' => 0.1,
                    'max_contribution' => 8.0,
                    'raised_amount' => 118.4,
                    'presale_rate' => 45000000,
                    'listing_rate' => 38000000,
                    'liquidity_percent' => 65,
                    'lock_days' => 180,
                    'starts_at' => now()->subDays(1),
                    'ends_at' => now()->addDays(9),
                    'status' => 'active',
                    'participants_count' => 312,
                ],
                'allocations' => [
                    ['label' => 'Bonding Curve Sale', 'percentage' => 55, 'vesting_months' => 0, 'color' => '#F59E0B'],
                    ['label' => 'Liquidity Pool', 'percentage' => 30, 'vesting_months' => 6, 'color' => '#F43F5E'],
                    ['label' => 'Community Airdrops', 'percentage' => 10, 'vesting_months' => 0, 'color' => '#10B981'],
                    ['label' => 'Burn Reserve', 'percentage' => 5, 'vesting_months' => 0, 'color' => '#7C3AED'],
                ],
            ],
            [
                'name' => 'Aether Compute',
                'symbol' => 'AETH',
                'slug' => 'aether-compute',
                'chain_slug' => 'arbitrum',
                'description' => 'Decentralized GPU marketplace settling inference and training jobs instantly on Arbitrum with transparent on-chain reputation and burn-to-use credits.',
                'logo_gradient' => 'from-cyan-500 via-sky-500 to-indigo-600',
                'total_supply' => '250000000',
                'decimals' => 18,
                'token_type' => 'mintable',
                'is_mintable' => true,
                'is_burnable' => true,
                'is_pausable' => true,
                'has_max_tx' => false,
                'has_max_wallet' => false,
                'buy_tax_bps' => 0,
                'sell_tax_bps' => 0,
                'website' => 'https://aethercompute.example',
                'discord' => 'https://discord.gg/aethercompute',
                'status' => 'presale',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x2D5F9a81B4c03E6d7F8A1C2b3D4e5F6a7B8c9D01',
                'tx_hash' => '0x7d1e4c9a2b3f556677889900aabbccddeeff11223344556677889900aabbcc04',
                'initial_price_usd' => 0.08,
                'current_price_usd' => 0.08,
                'price_change_24h' => 0.0,
                'market_cap_usd' => 20000000,
                'liquidity_usd' => 920000,
                'volume_24h_usd' => 0,
                'holders_count' => 74,
                'launch_score' => 91,
                'is_featured' => false,
                'is_verified' => true,
                'pool' => [
                    'pool_type' => 'presale',
                    'soft_cap' => 30,
                    'hard_cap' => 100,
                    'min_contribution' => 0.1,
                    'max_contribution' => 4.0,
                    'raised_amount' => 12.0,
                    'presale_rate' => 40000,
                    'listing_rate' => 32000,
                    'liquidity_percent' => 65,
                    'lock_days' => 365,
                    'starts_at' => now()->addDays(2),
                    'ends_at' => now()->addDays(12),
                    'status' => 'upcoming',
                    'participants_count' => 18,
                ],
                'allocations' => [
                    ['label' => 'Public Presale', 'percentage' => 35, 'vesting_months' => 0, 'color' => '#06B6D4'],
                    ['label' => 'GPU Provider Rewards', 'percentage' => 30, 'vesting_months' => 36, 'color' => '#10B981'],
                    ['label' => 'Liquidity & Listings', 'percentage' => 20, 'vesting_months' => 12, 'color' => '#6366F1'],
                    ['label' => 'Team & R&D', 'percentage' => 15, 'vesting_months' => 24, 'color' => '#F59E0B'],
                ],
            ],
            [
                'name' => 'Pulse Gaming',
                'symbol' => 'PLSE',
                'slug' => 'pulse-gaming',
                'chain_slug' => 'polygon',
                'description' => 'Low-fee gaming utility token connecting indie Web3 titles, instant item crafting, seasonal tournament prize pools, and creator royalties on Polygon.',
                'logo_gradient' => 'from-purple-600 via-fuchsia-500 to-pink-500',
                'total_supply' => '1000000000',
                'decimals' => 18,
                'token_type' => 'burnable',
                'is_mintable' => false,
                'is_burnable' => true,
                'is_pausable' => false,
                'has_max_tx' => false,
                'has_max_wallet' => false,
                'buy_tax_bps' => 0,
                'sell_tax_bps' => 0,
                'website' => 'https://pulsegaming.example',
                'twitter' => 'https://x.com/pulsegaming_example',
                'status' => 'live',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x8F3a1B2C3d4E5f6A7b8C9d0E1f2A3b4C5d6E7f89',
                'tx_hash' => '0x9e8d7c6b5a4f32109876543210fedcba9876543210fedcba9876543210fedc05',
                'initial_price_usd' => 0.005,
                'current_price_usd' => 0.0112,
                'price_change_24h' => 11.9,
                'market_cap_usd' => 11200000,
                'liquidity_usd' => 1450000,
                'volume_24h_usd' => 2310000,
                'holders_count' => 5410,
                'launch_score' => 89,
                'is_featured' => false,
                'is_verified' => true,
                'pool' => null,
                'allocations' => [
                    ['label' => 'Play-to-Earn Pool', 'percentage' => 40, 'vesting_months' => 24, 'color' => '#D946EF'],
                    ['label' => 'Public Liquidity', 'percentage' => 30, 'vesting_months' => 12, 'color' => '#7C3AED'],
                    ['label' => 'Studio Grants', 'percentage' => 20, 'vesting_months' => 18, 'color' => '#06B6D4'],
                    ['label' => 'Team', 'percentage' => 10, 'vesting_months' => 24, 'color' => '#F59E0B'],
                ],
            ],
            [
                'name' => 'Solstice Test Token',
                'symbol' => 'SLST',
                'slug' => 'solstice-test-token',
                'chain_slug' => 'sepolia',
                'description' => 'Sandbox ERC-20 deployment on Ethereum Sepolia Testnet for testing MetaMask signing, tax limits, and launchpad presale workflows with zero real gas risk.',
                'logo_gradient' => 'from-emerald-500 via-teal-500 to-cyan-500',
                'total_supply' => '10000000',
                'decimals' => 18,
                'token_type' => 'standard',
                'is_mintable' => true,
                'is_burnable' => true,
                'is_pausable' => false,
                'has_max_tx' => false,
                'has_max_wallet' => false,
                'buy_tax_bps' => 0,
                'sell_tax_bps' => 0,
                'status' => 'deployed',
                'deployment_mode' => 'simulated',
                'contract_address' => '0x1C2d3E4f5A6b7C8d9E0f1A2b3C4d5E6f7A8b9C0d',
                'tx_hash' => '0x11223344556677889900aabbccddeeff11223344556677889900aabbccddeeff',
                'initial_price_usd' => 0.001,
                'current_price_usd' => 0.001,
                'price_change_24h' => 0,
                'market_cap_usd' => 10000,
                'liquidity_usd' => 5000,
                'volume_24h_usd' => 0,
                'holders_count' => 12,
                'launch_score' => 82,
                'is_featured' => false,
                'is_verified' => false,
                'pool' => null,
                'allocations' => [
                    ['label' => 'Testing Faucet', 'percentage' => 50, 'vesting_months' => 0, 'color' => '#10B981'],
                    ['label' => 'Liquidity Sandbox', 'percentage' => 30, 'vesting_months' => 0, 'color' => '#06B6D4'],
                    ['label' => 'Reserve', 'percentage' => 20, 'vesting_months' => 0, 'color' => '#6366F1'],
                ],
            ],
        ];

        foreach ($demoTokens as $data) {
            $chainId = $chains[$data['chain_slug']] ?? Chain::first()->id;
            $poolData = $data['pool'];
            $allocations = $data['allocations'];

            $token = Token::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $creator->id,
                    'chain_id' => $chainId,
                    'name' => $data['name'],
                    'symbol' => $data['symbol'],
                    'description' => $data['description'],
                    'logo_gradient' => $data['logo_gradient'],
                    'total_supply' => $data['total_supply'],
                    'decimals' => $data['decimals'],
                    'token_type' => $data['token_type'],
                    'is_mintable' => $data['is_mintable'],
                    'is_burnable' => $data['is_burnable'],
                    'is_pausable' => $data['is_pausable'],
                    'has_max_tx' => $data['has_max_tx'],
                    'has_max_wallet' => $data['has_max_wallet'],
                    'max_tx_bps' => $data['max_tx_bps'] ?? 200,
                    'max_wallet_bps' => $data['max_wallet_bps'] ?? 300,
                    'buy_tax_bps' => $data['buy_tax_bps'],
                    'sell_tax_bps' => $data['sell_tax_bps'],
                    'marketing_wallet' => $data['marketing_wallet'] ?? null,
                    'website' => $data['website'] ?? null,
                    'twitter' => $data['twitter'] ?? null,
                    'telegram' => $data['telegram'] ?? null,
                    'discord' => $data['discord'] ?? null,
                    'status' => $data['status'],
                    'deployment_mode' => $data['deployment_mode'],
                    'contract_address' => $data['contract_address'],
                    'tx_hash' => $data['tx_hash'],
                    'deployer_wallet' => $creator->wallet_address,
                    'deployed_at' => now()->subDays(rand(1, 20)),
                    'launched_at' => in_array($data['status'], ['live', 'presale']) ? now()->subDays(rand(1, 15)) : null,
                    'initial_price_usd' => $data['initial_price_usd'],
                    'current_price_usd' => $data['current_price_usd'],
                    'price_change_24h' => $data['price_change_24h'],
                    'market_cap_usd' => $data['market_cap_usd'],
                    'liquidity_usd' => $data['liquidity_usd'],
                    'volume_24h_usd' => $data['volume_24h_usd'],
                    'holders_count' => $data['holders_count'],
                    'launch_score' => $data['launch_score'],
                    'is_featured' => $data['is_featured'],
                    'is_verified' => $data['is_verified'],
                ]
            );

            if (! $token->solidity_source) {
                $token->update([
                    'solidity_source' => $solidity->generate($token),
                ]);
            }

            if ($token->allocations()->count() === 0) {
                foreach ($allocations as $alloc) {
                    TokenAllocation::create(array_merge($alloc, ['token_id' => $token->id]));
                }
            }

            if ($poolData && $token->launchPools()->count() === 0) {
                $pool = LaunchPool::create(array_merge($poolData, ['token_id' => $token->id]));

                Contribution::create([
                    'launch_pool_id' => $pool->id,
                    'user_id' => $investor->id,
                    'wallet_address' => $investor->wallet_address,
                    'amount_native' => min(1.5, $pool->max_contribution),
                    'tokens_allocated' => min(1.5, $pool->max_contribution) * $pool->presale_rate,
                    'tx_hash' => '0x'.bin2hex(random_bytes(32)),
                    'mode' => 'simulated',
                ]);
            }

            if ($token->activityLogs()->count() === 0) {
                ActivityLog::create([
                    'token_id' => $token->id,
                    'user_id' => $creator->id,
                    'event_type' => 'token_deployed',
                    'title' => "{$token->symbol} smart contract deployed",
                    'description' => "ERC-20 contract generated and deployed in simulated mode.",
                    'tx_hash' => $token->tx_hash,
                ]);
            }
        }

        $this->call(CommunityPostSeeder::class);
    }
}
