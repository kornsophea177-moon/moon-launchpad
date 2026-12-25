<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContributePoolRequest;
use App\Models\ActivityLog;
use App\Models\Contribution;
use App\Models\LaunchPool;
use App\Services\TokenLaunchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LaunchPoolController extends Controller
{
    public function __construct(
        protected TokenLaunchService $launchService
    ) {}

    public function index(Request $request): Response
    {
        $query = LaunchPool::with(['token.chain'])
            ->orderByRaw("CASE status WHEN 'active' THEN 0 WHEN 'upcoming' THEN 1 WHEN 'filled' THEN 2 WHEN 'finalized' THEN 3 ELSE 4 END")
            ->latest();

        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'upcoming', 'filled', 'finalized'], true)) {
                $query->where('status', $status);
            }
        }

        if ($type = $request->input('pool_type')) {
            if (in_array($type, ['presale', 'fair_launch', 'bonding_curve'], true)) {
                $query->where('pool_type', $type);
            }
        }

        $pools = $query->paginate(9)->withQueryString();

        $summary = [
            'active_count' => LaunchPool::where('status', 'active')->count(),
            'upcoming_count' => LaunchPool::where('status', 'upcoming')->count(),
            'finalized_count' => LaunchPool::whereIn('status', ['filled', 'finalized'])->count(),
            'total_participants' => (int) LaunchPool::sum('participants_count'),
        ];

        return Inertia::render('Launches/Index', [
            'pools' => $pools,
            'summary' => $summary,
            'filters' => [
                'status' => $request->input('status', ''),
                'pool_type' => $request->input('pool_type', ''),
            ],
        ]);
    }

    public function contribute(ContributePoolRequest $request, LaunchPool $pool): RedirectResponse
    {
        $pool->load('token.chain');

        if ($pool->status !== 'active') {
            return back()->with('error', 'This launch pool is not currently accepting contributions.');
        }

        $validated = $request->validated();
        $amount = (float) $validated['amount_native'];

        if ($amount < $pool->min_contribution || $amount > $pool->max_contribution) {
            return back()->with(
                'error',
                "Contribution must be between {$pool->min_contribution} and {$pool->max_contribution} {$pool->token->chain->symbol}."
            );
        }

        $remaining = max(0, $pool->hard_cap - $pool->raised_amount);
        if ($remaining <= 0) {
            return back()->with('error', 'This pool has already reached its hard cap.');
        }

        if ($amount > $remaining) {
            return back()->with('error', "Only {$remaining} {$pool->token->chain->symbol} remains before hard cap.");
        }

        DB::transaction(function () use ($request, $pool, $validated, $amount) {
            $txHash = $validated['tx_hash'] ?? $this->launchService->generateFakeTxHash();
            $tokensAllocated = round($amount * $pool->presale_rate, 4);

            $isNewWallet = ! Contribution::where('launch_pool_id', $pool->id)
                ->where('wallet_address', strtolower($validated['wallet_address']))
                ->exists();

            Contribution::create([
                'launch_pool_id' => $pool->id,
                'user_id' => $request->user()?->id,
                'wallet_address' => $validated['wallet_address'],
                'amount_native' => $amount,
                'tokens_allocated' => $tokensAllocated,
                'tx_hash' => $txHash,
                'mode' => $validated['mode'],
            ]);

            $newRaised = $pool->raised_amount + $amount;
            $pool->update([
                'raised_amount' => $newRaised,
                'participants_count' => $pool->participants_count + ($isNewWallet ? 1 : 0),
                'status' => $newRaised >= $pool->hard_cap ? 'filled' : 'active',
            ]);

            if ($isNewWallet) {
                $pool->token->increment('holders_count');
            }

            ActivityLog::create([
                'token_id' => $pool->token_id,
                'user_id' => $request->user()?->id,
                'event_type' => 'contribution',
                'title' => "Contribution of {$amount} {$pool->token->chain->symbol}",
                'description' => number_format($tokensAllocated)." {$pool->token->symbol} allocated ({$validated['mode']}).",
                'tx_hash' => $txHash,
            ]);
        });

        return back()->with(
            'success',
            "Successfully contributed {$amount} {$pool->token->chain->symbol} to {$pool->token->symbol}!"
        );
    }

    public function finalize(Request $request, LaunchPool $pool): RedirectResponse
    {
        $pool->load('token');

        if ($pool->token->user_id !== $request->user()?->id && $request->user()?->role !== 'admin') {
            abort(403);
        }

        $pool->update(['status' => 'finalized']);
        $pool->token->update([
            'status' => 'live',
            'launched_at' => now(),
        ]);

        ActivityLog::create([
            'token_id' => $pool->token_id,
            'user_id' => $request->user()->id,
            'event_type' => 'pool_finalized',
            'title' => "{$pool->token->symbol} pool finalized & live",
            'description' => 'Liquidity allocation unlocked for DEX trading simulation.',
        ]);

        return back()->with('success', "{$pool->token->symbol} is now LIVE!");
    }
}
