<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $myTokens = $user->tokens()
            ->with(['chain', 'activePool'])
            ->latest()
            ->get();

        $myContributions = $user->contributions()
            ->with(['launchPool.token.chain'])
            ->latest()
            ->get();

        $stats = [
            'created_tokens' => $myTokens->count(),
            'live_or_presale' => $myTokens->whereIn('status', ['live', 'presale'])->count(),
            'total_market_cap' => (float) $myTokens->sum('market_cap_usd'),
            'total_contributions' => $myContributions->count(),
            'total_holders' => (int) $myTokens->sum('holders_count'),
        ];

        return Inertia::render('Dashboard/Index', [
            'myTokens' => $myTokens,
            'myContributions' => $myContributions,
            'stats' => $stats,
        ]);
    }
}
