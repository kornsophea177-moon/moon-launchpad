<?php

namespace App\Http\Controllers;

use App\Models\Chain;
use App\Models\Token;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExploreController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Token::with(['chain', 'activePool', 'user:id,name,wallet_address']);

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('symbol', 'like', "%{$search}%")
                    ->orWhere('contract_address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($chainSlug = $request->input('chain')) {
            $chain = Chain::where('slug', $chainSlug)->first();
            if ($chain) {
                $query->where('chain_id', $chain->id);
            }
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['draft', 'deployed', 'presale', 'live', 'ended'], true)) {
                $query->where('status', $status);
            }
        }

        if ($type = $request->input('type')) {
            if (in_array($type, ['standard', 'mintable', 'burnable', 'taxable'], true)) {
                $query->where('token_type', $type);
            }
        }

        $sort = $request->input('sort', 'market_cap');
        match ($sort) {
            'newest' => $query->latest(),
            'holders' => $query->orderByDesc('holders_count'),
            'volume' => $query->orderByDesc('volume_24h_usd'),
            'score' => $query->orderByDesc('launch_score'),
            default => $query->orderByDesc('market_cap_usd')->latest(),
        };

        $tokens = $query->paginate(12)->withQueryString();

        return Inertia::render('Explore/Index', [
            'tokens' => $tokens,
            'filters' => [
                'search' => $request->input('search', ''),
                'chain' => $request->input('chain', ''),
                'status' => $request->input('status', ''),
                'type' => $request->input('type', ''),
                'sort' => $sort,
            ],
        ]);
    }
}
