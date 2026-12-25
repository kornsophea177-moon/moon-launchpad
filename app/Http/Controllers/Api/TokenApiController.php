<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chain;
use App\Models\CommunityPost;
use App\Models\LaunchPool;
use App\Models\Token;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TokenApiController extends Controller
{
    public function chains(): JsonResponse
    {
        return response()->json([
            'data' => Chain::active()->get(),
        ]);
    }

    public function tokens(Request $request): JsonResponse
    {
        $query = Token::with(['chain:id,name,slug,symbol,chain_id,badge_color', 'activePool']);

        if ($search = $request->query('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('symbol', 'like', "%{$search}%"));
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($chain = $request->query('chain')) {
            $query->whereHas('chain', fn ($q) => $q->where('slug', $chain));
        }

        return response()->json($query->orderByDesc('market_cap_usd')->paginate(20));
    }

    public function show(Token $token): JsonResponse
    {
        $token->load(['chain', 'allocations', 'activePool', 'user:id,name,wallet_address']);

        return response()->json(['data' => $token]);
    }

    public function solidity(Token $token): JsonResponse
    {
        return response()->json([
            'name' => $token->name,
            'symbol' => $token->symbol,
            'solidity' => $token->solidity_source,
        ]);
    }

    public function pools(): JsonResponse
    {
        return response()->json(
            LaunchPool::with(['token.chain'])->latest()->paginate(20)
        );
    }

    public function community(): JsonResponse
    {
        return response()->json(
            CommunityPost::with(['user:id,name,role', 'token:id,name,symbol,slug'])
                ->orderByDesc('is_pinned')
                ->latest()
                ->paginate(20)
        );
    }
}
