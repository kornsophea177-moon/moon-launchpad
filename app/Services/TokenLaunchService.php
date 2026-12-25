<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\LaunchPool;
use App\Models\Token;
use App\Models\TokenAllocation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TokenLaunchService
{
    public function __construct(
        protected SolidityGeneratorService $solidityGenerator
    ) {}

    public function createToken(User $user, array $data, ?string $logoPath = null): Token
    {
        return DB::transaction(function () use ($user, $data, $logoPath) {
            $baseSlug = Str::slug($data['name'].'-'.$data['symbol']);
            $slug = $baseSlug;
            $counter = 1;
            while (Token::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $deploymentMode = $data['deployment_mode'] ?? 'simulated';
            $launchImmediately = (bool) ($data['launch_now'] ?? true);
            $hasPool = (bool) ($data['enable_pool'] ?? false);

            $status = 'draft';
            $contractAddress = null;
            $txHash = null;
            $deployedAt = null;
            $launchedAt = null;

            if ($launchImmediately && $deploymentMode === 'simulated') {
                $contractAddress = $this->generateFakeAddress();
                $txHash = $this->generateFakeTxHash();
                $deployedAt = now();
                $status = $hasPool ? 'presale' : 'deployed';
                $launchedAt = $hasPool ? now() : null;
            } elseif (! empty($data['contract_address'])) {
                $contractAddress = $data['contract_address'];
                $txHash = $data['tx_hash'] ?? null;
                $deployedAt = now();
                $status = $hasPool ? 'presale' : 'deployed';
                $launchedAt = $hasPool ? now() : null;
            }

            $initialPrice = (float) ($data['initial_price_usd'] ?? 0.001);
            $supplyNum = (float) preg_replace('/[^0-9]/', '', (string) $data['total_supply']);
            $marketCap = $status !== 'draft' ? round($supplyNum * $initialPrice, 2) : 0;

            $launchScore = $this->calculateLaunchScore($data);

            $token = Token::create([
                'user_id' => $user->id,
                'chain_id' => $data['chain_id'],
                'name' => $data['name'],
                'symbol' => strtoupper($data['symbol']),
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'logo_url' => $logoPath,
                'logo_gradient' => $data['logo_gradient'] ?? 'from-violet-600 via-indigo-600 to-cyan-500',
                'total_supply' => preg_replace('/[^0-9]/', '', (string) $data['total_supply']),
                'decimals' => (int) ($data['decimals'] ?? 18),
                'token_type' => $data['token_type'] ?? 'standard',
                'is_mintable' => (bool) ($data['is_mintable'] ?? false),
                'is_burnable' => (bool) ($data['is_burnable'] ?? false),
                'is_pausable' => (bool) ($data['is_pausable'] ?? false),
                'has_max_tx' => (bool) ($data['has_max_tx'] ?? false),
                'has_max_wallet' => (bool) ($data['has_max_wallet'] ?? false),
                'max_tx_bps' => (int) ($data['max_tx_bps'] ?? 200),
                'max_wallet_bps' => (int) ($data['max_wallet_bps'] ?? 300),
                'buy_tax_bps' => (int) ($data['buy_tax_bps'] ?? 0),
                'sell_tax_bps' => (int) ($data['sell_tax_bps'] ?? 0),
                'marketing_wallet' => $data['marketing_wallet'] ?? $user->wallet_address,
                'website' => $data['website'] ?? null,
                'twitter' => $data['twitter'] ?? null,
                'telegram' => $data['telegram'] ?? null,
                'discord' => $data['discord'] ?? null,
                'status' => $status,
                'deployment_mode' => $deploymentMode,
                'contract_address' => $contractAddress,
                'tx_hash' => $txHash,
                'deployer_wallet' => $data['deployer_wallet'] ?? $user->wallet_address,
                'deployed_at' => $deployedAt,
                'launched_at' => $launchedAt,
                'initial_price_usd' => $initialPrice,
                'current_price_usd' => $initialPrice,
                'price_change_24h' => 0,
                'market_cap_usd' => $marketCap,
                'liquidity_usd' => $status === 'presale' ? round($marketCap * 0.15, 2) : 0,
                'volume_24h_usd' => 0,
                'holders_count' => $status !== 'draft' ? 1 : 0,
                'launch_score' => $launchScore,
            ]);

            $token->update([
                'solidity_source' => $this->solidityGenerator->generate($token),
            ]);

            if (! empty($data['allocations']) && is_array($data['allocations'])) {
                $palette = ['#7C3AED', '#06B6D4', '#10B981', '#F59E0B', '#F43F5E', '#6366F1'];
                foreach ($data['allocations'] as $idx => $alloc) {
                    TokenAllocation::create([
                        'token_id' => $token->id,
                        'label' => $alloc['label'],
                        'percentage' => (float) $alloc['percentage'],
                        'vesting_months' => (int) ($alloc['vesting_months'] ?? 0),
                        'color' => $alloc['color'] ?? $palette[$idx % count($palette)],
                    ]);
                }
            }

            if ($hasPool) {
                $startsAt = ! empty($data['starts_at']) ? $data['starts_at'] : now();
                $endsAt = ! empty($data['ends_at']) ? $data['ends_at'] : now()->addDays(7);

                LaunchPool::create([
                    'token_id' => $token->id,
                    'pool_type' => $data['pool_type'] ?? 'presale',
                    'soft_cap' => (float) ($data['soft_cap'] ?? 10),
                    'hard_cap' => (float) ($data['hard_cap'] ?? 50),
                    'min_contribution' => (float) ($data['min_contribution'] ?? 0.05),
                    'max_contribution' => (float) ($data['max_contribution'] ?? 5),
                    'raised_amount' => 0,
                    'presale_rate' => (float) ($data['presale_rate'] ?? 100000),
                    'listing_rate' => (float) ($data['listing_rate'] ?? 80000),
                    'liquidity_percent' => (int) ($data['liquidity_percent'] ?? 65),
                    'lock_days' => (int) ($data['lock_days'] ?? 180),
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'status' => now()->gte($startsAt) ? 'active' : 'upcoming',
                    'participants_count' => 0,
                ]);
            }

            ActivityLog::create([
                'token_id' => $token->id,
                'user_id' => $user->id,
                'event_type' => $status === 'draft' ? 'token_created' : 'token_deployed',
                'title' => $status === 'draft'
                    ? "{$token->symbol} token draft saved"
                    : "{$token->symbol} smart contract deployed ({$deploymentMode})",
                'description' => $status === 'draft'
                    ? 'ERC-20 contract code generated and ready for deployment.'
                    : "Contract deployed at {$contractAddress}.",
                'tx_hash' => $txHash,
            ]);

            return $token->fresh(['chain', 'allocations', 'activePool']);
        });
    }

    public function simulateDeploy(Token $token, User $user): Token
    {
        $address = $this->generateFakeAddress();
        $txHash = $this->generateFakeTxHash();

        $token->update([
            'status' => $token->activePool ? 'presale' : 'deployed',
            'deployment_mode' => 'simulated',
            'contract_address' => $address,
            'tx_hash' => $txHash,
            'deployer_wallet' => $user->wallet_address ?? $this->generateFakeAddress(),
            'deployed_at' => now(),
            'holders_count' => max(1, $token->holders_count),
        ]);

        ActivityLog::create([
            'token_id' => $token->id,
            'user_id' => $user->id,
            'event_type' => 'token_deployed',
            'title' => "{$token->symbol} simulated deployment complete",
            'description' => "Contract simulated at {$address}.",
            'tx_hash' => $txHash,
        ]);

        return $token->fresh();
    }

    public function generateFakeAddress(): string
    {
        return '0x'.bin2hex(random_bytes(20));
    }

    public function generateFakeTxHash(): string
    {
        return '0x'.bin2hex(random_bytes(32));
    }

    protected function calculateLaunchScore(array $data): int
    {
        $score = 62;
        if (! empty($data['description']) && strlen($data['description']) >= 40) {
            $score += 8;
        }
        if (! empty($data['website'])) {
            $score += 6;
        }
        if (! empty($data['twitter']) || ! empty($data['telegram'])) {
            $score += 6;
        }
        if (! empty($data['enable_pool']) && ($data['lock_days'] ?? 0) >= 180) {
            $score += 8;
        }
        if (($data['buy_tax_bps'] ?? 0) <= 300 && ($data['sell_tax_bps'] ?? 0) <= 300) {
            $score += 6;
        }
        if (empty($data['is_mintable'])) {
            $score += 4;
        }

        return min(99, $score);
    }
}
