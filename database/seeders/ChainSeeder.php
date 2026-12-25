<?php

namespace Database\Seeders;

use App\Models\Chain;
use Illuminate\Database\Seeder;

class ChainSeeder extends Seeder
{
    public function run(): void
    {
        $chains = [
            [
                'name' => 'Ethereum',
                'slug' => 'ethereum',
                'chain_id' => 1,
                'symbol' => 'ETH',
                'explorer_url' => 'https://etherscan.io',
                'rpc_url' => 'https://eth.llamarpc.com',
                'is_testnet' => false,
                'launch_fee' => 0.05,
                'badge_color' => '#627EEA',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'BNB Smart Chain',
                'slug' => 'bsc',
                'chain_id' => 56,
                'symbol' => 'BNB',
                'explorer_url' => 'https://bscscan.com',
                'rpc_url' => 'https://bsc-dataseed.binance.org',
                'is_testnet' => false,
                'launch_fee' => 0.25,
                'badge_color' => '#F3BA2F',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Base',
                'slug' => 'base',
                'chain_id' => 8453,
                'symbol' => 'ETH',
                'explorer_url' => 'https://basescan.org',
                'rpc_url' => 'https://mainnet.base.org',
                'is_testnet' => false,
                'launch_fee' => 0.02,
                'badge_color' => '#0052FF',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Arbitrum One',
                'slug' => 'arbitrum',
                'chain_id' => 42161,
                'symbol' => 'ETH',
                'explorer_url' => 'https://arbiscan.io',
                'rpc_url' => 'https://arb1.arbitrum.io/rpc',
                'is_testnet' => false,
                'launch_fee' => 0.02,
                'badge_color' => '#28A0F0',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Polygon',
                'slug' => 'polygon',
                'chain_id' => 137,
                'symbol' => 'POL',
                'explorer_url' => 'https://polygonscan.com',
                'rpc_url' => 'https://polygon-rpc.com',
                'is_testnet' => false,
                'launch_fee' => 85.0,
                'badge_color' => '#8247E5',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Sepolia Testnet',
                'slug' => 'sepolia',
                'chain_id' => 11155111,
                'symbol' => 'ETH',
                'explorer_url' => 'https://sepolia.etherscan.io',
                'rpc_url' => 'https://rpc.sepolia.org',
                'is_testnet' => true,
                'launch_fee' => 0.0,
                'badge_color' => '#94A3B8',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'BSC Testnet',
                'slug' => 'bsc-testnet',
                'chain_id' => 97,
                'symbol' => 'tBNB',
                'explorer_url' => 'https://testnet.bscscan.com',
                'rpc_url' => 'https://data-seed-prebsc-1-s1.binance.org:8545',
                'is_testnet' => true,
                'launch_fee' => 0.0,
                'badge_color' => '#EAB308',
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($chains as $chain) {
            Chain::updateOrCreate(['slug' => $chain['slug']], $chain);
        }
    }
}
