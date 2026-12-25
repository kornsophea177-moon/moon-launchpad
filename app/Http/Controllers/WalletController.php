<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WalletController extends Controller
{
    public function nonce(Request $request): JsonResponse
    {
        $request->validate([
            'wallet_address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
        ]);

        $nonce = Str::random(24);
        $message = "Sign in to Moon Launchpad\n\nWallet: {$request->wallet_address}\nNonce: {$nonce}\nTimestamp: ".now()->toIso8601String();

        $request->session()->put('wallet_nonce', $nonce);
        $request->session()->put('wallet_nonce_address', strtolower($request->wallet_address));

        return response()->json([
            'nonce' => $nonce,
            'message' => $message,
        ]);
    }

    public function connect(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'wallet_address' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
        ]);

        if ($user = $request->user()) {
            $taken = \App\Models\User::where('wallet_address', $validated['wallet_address'])
                ->where('id', '!=', $user->id)
                ->exists();

            if ($taken) {
                return response()->json([
                    'message' => 'This wallet address is already linked to another account.',
                ], 422);
            }

            $user->update(['wallet_address' => $validated['wallet_address']]);
        }

        return response()->json([
            'wallet_address' => $validated['wallet_address'],
            'connected' => true,
        ]);
    }

    public function disconnect(Request $request): JsonResponse
    {
        if ($user = $request->user()) {
            $user->update(['wallet_address' => null]);
        }

        return response()->json(['connected' => false]);
    }
}
