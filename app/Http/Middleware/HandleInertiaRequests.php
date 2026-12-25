<?php

namespace App\Http\Middleware;

use App\Models\Chain;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => config('app.name', 'Moon Launchpad'),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'wallet_address' => $request->user()->wallet_address,
                    'role' => $request->user()->role,
                    'bio' => $request->user()->bio,
                ] : null,
            ],
            'chains' => fn () => Chain::active()->get([
                'id', 'name', 'slug', 'chain_id', 'symbol', 'explorer_url',
                'rpc_url', 'is_testnet', 'launch_fee', 'badge_color',
            ]),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
            ],
        ];
    }
}
