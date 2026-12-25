<?php

namespace App\Http\Controllers;

use App\Models\CommunityPost;
use App\Models\LaunchPool;
use App\Models\Token;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $featuredTokens = Token::with(['chain', 'activePool'])
            ->where('is_featured', true)
            ->orderByDesc('launch_score')
            ->take(3)
            ->get();

        $trendingTokens = Token::with(['chain', 'activePool'])
            ->whereIn('status', ['live', 'presale', 'deployed'])
            ->orderByDesc('volume_24h_usd')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        $activePools = LaunchPool::with(['token.chain'])
            ->whereIn('status', ['active', 'upcoming'])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('raised_amount')
            ->take(4)
            ->get();

        $latestPosts = CommunityPost::with([
            'user:id,name,role',
            'token:id,name,symbol,slug,logo_gradient,logo_url',
        ])
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'tokens_launched' => Token::where('status', '!=', 'draft')->count(),
            'total_market_cap' => (float) Token::sum('market_cap_usd'),
            'total_liquidity' => (float) Token::sum('liquidity_usd'),
            'total_holders' => (int) Token::sum('holders_count'),
            'active_pools' => LaunchPool::where('status', 'active')->count(),
            'total_participants' => (int) LaunchPool::sum('participants_count'),
            'community_posts' => CommunityPost::count(),
        ];

        return Inertia::render('Home', [
            'featuredTokens' => $featuredTokens,
            'trendingTokens' => $trendingTokens,
            'activePools' => $activePools,
            'latestPosts' => $latestPosts,
            'stats' => $stats,
        ]);
    }
}
