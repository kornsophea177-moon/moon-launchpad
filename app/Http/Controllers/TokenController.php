<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordDeploymentRequest;
use App\Http\Requests\StoreLaunchPoolRequest;
use App\Http\Requests\StoreTokenRequest;
use App\Models\ActivityLog;
use App\Models\LaunchPool;
use App\Models\Token;
use App\Services\TokenLaunchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class TokenController extends Controller
{
    public function __construct(
        protected TokenLaunchService $launchService
    ) {}

    public function create(): Response
    {
        return Inertia::render('Tokens/Create');
    }

    public function store(StoreTokenRequest $request): RedirectResponse
    {
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = '/storage/'.$request->file('logo')->store('tokens/logos', 'public');
        }

        $token = $this->launchService->createToken(
            $request->user(),
            $request->validated(),
            $logoPath
        );

        $message = $token->status === 'draft'
            ? "{$token->name} ({$token->symbol}) saved as draft with generated ERC-20 Solidity contract."
            : "{$token->name} ({$token->symbol}) successfully launched on {$token->chain->name}!";

        return redirect()
            ->route('tokens.show', $token->slug)
            ->with('success', $message);
    }

    public function show(Token $token): Response
    {
        $token->load([
            'chain',
            'user:id,name,wallet_address,bio',
            'allocations',
            'activePool.contributions' => fn ($q) => $q->with('user:id,name')->latest()->take(20),
            'activityLogs' => fn ($q) => $q->with('user:id,name')->latest()->take(20),
        ]);

        return Inertia::render('Tokens/Show', [
            'token' => $token,
            'isOwner' => auth()->check() && auth()->id() === $token->user_id,
        ]);
    }

    public function simulateDeploy(Request $request, Token $token): RedirectResponse
    {
        $this->authorizeOwner($request, $token);

        if ($token->contract_address) {
            return back()->with('info', 'This token already has a deployed contract address.');
        }

        $this->launchService->simulateDeploy($token, $request->user());

        return back()->with('success', "Simulated deployment completed for {$token->symbol}!");
    }

    public function recordDeployment(RecordDeploymentRequest $request, Token $token): RedirectResponse
    {
        $this->authorizeOwner($request, $token);

        $validated = $request->validated();

        $token->update([
            'deployment_mode' => 'onchain',
            'status' => $token->activePool ? 'presale' : 'deployed',
            'contract_address' => $validated['contract_address'],
            'tx_hash' => $validated['tx_hash'],
            'deployer_wallet' => $validated['deployer_wallet'] ?? $request->user()->wallet_address,
            'deployed_at' => now(),
            'holders_count' => max(1, $token->holders_count),
        ]);

        ActivityLog::create([
            'token_id' => $token->id,
            'user_id' => $request->user()->id,
            'event_type' => 'onchain_deployed',
            'title' => "{$token->symbol} verified on-chain deployment recorded",
            'description' => "Contract recorded at {$validated['contract_address']}.",
            'tx_hash' => $validated['tx_hash'],
        ]);

        return back()->with('success', 'On-chain deployment details recorded.');
    }

    public function storePool(StoreLaunchPoolRequest $request, Token $token): RedirectResponse
    {
        $this->authorizeOwner($request, $token);

        $validated = $request->validated();

        $pool = LaunchPool::create(array_merge($validated, [
            'token_id' => $token->id,
            'raised_amount' => 0,
            'participants_count' => 0,
            'status' => now()->gte($validated['starts_at']) ? 'active' : 'upcoming',
        ]));

        $token->update([
            'status' => 'presale',
            'launched_at' => $token->launched_at ?? now(),
        ]);

        ActivityLog::create([
            'token_id' => $token->id,
            'user_id' => $request->user()->id,
            'event_type' => 'pool_created',
            'title' => "{$token->symbol} ".str_replace('_', ' ', $pool->pool_type).' pool launched',
            'description' => "Hard cap set to {$pool->hard_cap} {$token->chain->symbol}.",
        ]);

        return back()->with('success', 'Launch pool created successfully!');
    }

    public function downloadSolidity(Token $token): HttpResponse
    {
        $filename = preg_replace('/[^A-Za-z0-9]/', '', ucwords($token->name)).'.sol';
        $content = $token->solidity_source ?? '';

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function destroy(Request $request, Token $token): RedirectResponse
    {
        $this->authorizeOwner($request, $token);

        if ($token->status !== 'draft') {
            return back()->with('error', 'Only draft tokens can be deleted.');
        }

        if ($token->logo_url && str_starts_with($token->logo_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $token->logo_url));
        }

        $symbol = $token->symbol;
        $token->delete();

        return redirect()->route('dashboard')->with('success', "{$symbol} draft deleted.");
    }

    protected function authorizeOwner(Request $request, Token $token): void
    {
        if ($token->user_id !== $request->user()?->id && $request->user()?->role !== 'admin') {
            abort(403, 'You do not have permission to manage this token.');
        }
    }
}
