<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Rocket, Compass, ShieldCheck, Code2, Flame, Layers,
    ArrowRight, Sparkles, Zap, Users, Lock
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import TokenCard from '@/Components/TokenCard.vue';
import ChainBadge from '@/Components/ChainBadge.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { formatUsd, formatNumber, timeRemaining } from '@/utils/format';

defineProps({
    featuredTokens: { type: Array, default: () => [] },
    trendingTokens: { type: Array, default: () => [] },
    activePools: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
});

const page = usePage();
const chains = computed(() => page.props.chains || []);

const steps = [
    {
        num: '01',
        title: 'Design Your Token',
        desc: 'Configure name, ticker, supply, decimals, tax rules, anti-whale caps, and logo with live preview.',
        icon: Sparkles,
        color: 'from-violet-600 to-indigo-500',
    },
    {
        num: '02',
        title: 'Generate & Review Solidity',
        desc: 'Clean OpenZeppelin v5 ERC-20 code is compiled live in-browser. Copy, download .sol, or inspect every guard.',
        icon: Code2,
        color: 'from-indigo-500 to-cyan-500',
    },
    {
        num: '03',
        title: 'Launch & Raise Liquidity',
        desc: 'Deploy instantly in sandbox mode or connect MetaMask for on-chain launch, then open your presale pool.',
        icon: Rocket,
        color: 'from-cyan-500 to-emerald-500',
    },
];
</script>

<template>
    <AppLayout>
        <Head title="Create & Launch Crypto Tokens" />

        <!-- Hero Section -->
        <section class="relative overflow-hidden pt-16 pb-16 sm:pt-24 sm:pb-20">
            <!-- Ambient orbs -->
            <div class="pointer-events-none absolute top-10 left-1/4 h-72 w-72 rounded-full bg-moon-violet/20 blur-[120px]" />
            <div class="pointer-events-none absolute top-28 right-1/4 h-72 w-72 rounded-full bg-moon-cyan/15 blur-[120px]" />

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-flex items-center gap-2 rounded-full border border-moon-violet/30 bg-moon-violet/10 px-4 py-1.5 text-xs font-medium text-violet-200 mb-6">
                    <Sparkles class="h-3.5 w-3.5 text-cyan-300" />
                    <span>Multi-Chain EVM Token Creator · OpenZeppelin v5 · Laravel + Vue 3</span>
                </div>

                <h1 class="mx-auto max-w-4xl font-display text-4xl sm:text-6xl lg:text-7xl font-bold tracking-tight text-white leading-[1.08]">
                    Create & Launch Your
                    <span class="block text-gradient">Crypto Token to the Moon</span>
                </h1>

                <p class="mx-auto mt-6 max-w-2xl text-base sm:text-lg text-slate-400 leading-relaxed">
                    Build ERC-20 smart contracts in minutes with zero boilerplate. Preview Solidity live,
                    design tokenomics charts, test in sandbox mode, or deploy via MetaMask across 7 EVM networks.
                </p>

                <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                    <Link href="/tokens/create" class="btn-primary !px-7 !py-3.5 !text-base w-full sm:w-auto">
                        <Rocket class="h-5 w-5" />
                        Launch Your Token
                    </Link>
                    <Link href="/explore" class="btn-secondary !px-7 !py-3.5 !text-base w-full sm:w-auto">
                        <Compass class="h-5 w-5 text-moon-cyan" />
                        Explore Projects
                    </Link>
                </div>

                <!-- Live Platform Stats -->
                <div class="mx-auto mt-14 max-w-5xl grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="glass-card p-5 text-left">
                        <p class="text-[11px] uppercase tracking-wider text-slate-400">Tokens Launched</p>
                        <p class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white">
                            {{ stats.tokens_launched || 0 }}+
                        </p>
                        <p class="mt-1 text-xs text-emerald-400 flex items-center gap-1">
                            <Zap class="h-3 w-3" /> Instant Solidity generator
                        </p>
                    </div>
                    <div class="glass-card p-5 text-left">
                        <p class="text-[11px] uppercase tracking-wider text-slate-400">Total Market Cap</p>
                        <p class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white">
                            {{ formatUsd(stats.total_market_cap) }}
                        </p>
                        <p class="mt-1 text-xs text-cyan-300 flex items-center gap-1">
                            <Layers class="h-3 w-3" /> Across {{ chains.length }} networks
                        </p>
                    </div>
                    <div class="glass-card p-5 text-left">
                        <p class="text-[11px] uppercase tracking-wider text-slate-400">Total Liquidity</p>
                        <p class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white">
                            {{ formatUsd(stats.total_liquidity) }}
                        </p>
                        <p class="mt-1 text-xs text-violet-300 flex items-center gap-1">
                            <Lock class="h-3 w-3" /> Configurable LP locks
                        </p>
                    </div>
                    <div class="glass-card p-5 text-left">
                        <p class="text-[11px] uppercase tracking-wider text-slate-400">Community Holders</p>
                        <p class="mt-1 font-display text-2xl sm:text-3xl font-bold text-white">
                            {{ formatNumber(stats.total_holders) }}
                        </p>
                        <p class="mt-1 text-xs text-amber-300 flex items-center gap-1">
                            <Users class="h-3 w-3" /> {{ stats.active_pools || 0 }} active pools
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Supported Chains Strip -->
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pb-12">
            <div class="glass-card px-5 py-4 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 mr-1">
                    Deploy On:
                </span>
                <ChainBadge v-for="chain in chains" :key="chain.id" :chain="chain" />
            </div>
        </section>

        <!-- Featured Launches -->
        <section v-if="featuredTokens.length" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-cyan-400 mb-1.5">
                        <Flame class="h-3.5 w-3.5" /> Featured Spotlight
                    </div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white">
                        Trending Token Launches
                    </h2>
                </div>
                <Link href="/explore" class="inline-flex items-center gap-1.5 text-sm font-medium text-cyan-300 hover:text-cyan-200 transition">
                    View all projects <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <TokenCard v-for="token in featuredTokens" :key="token.id" :token="token" />
            </div>
        </section>

        <!-- Active Launch Pools -->
        <section v-if="activePools.length" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-violet-400 mb-1.5">
                        <Zap class="h-3.5 w-3.5" /> Launchpad Pools
                    </div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-white">
                        Live & Upcoming Presales
                    </h2>
                </div>
                <Link href="/launches" class="inline-flex items-center gap-1.5 text-sm font-medium text-violet-300 hover:text-violet-200 transition">
                    Browse all pools <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <Link
                    v-for="pool in activePools"
                    :key="pool.id"
                    :href="`/tokens/${pool.token.slug}`"
                    class="glass-card-hover p-5 flex flex-col gap-4"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                :class="['flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-sm font-display font-bold text-white', pool.token.logo_gradient]"
                            >
                                {{ pool.token.symbol.slice(0, 3) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-display text-lg font-bold text-white truncate">{{ pool.token.name }}</h3>
                                <div class="flex items-center gap-2 text-xs text-slate-400">
                                    <span class="font-mono">${{ pool.token.symbol }}</span>
                                    <span>·</span>
                                    <span class="capitalize">{{ pool.pool_type.replace('_', ' ') }}</span>
                                </div>
                            </div>
                        </div>
                        <StatusBadge :status="pool.status" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-slate-400">Progress ({{ pool.participants_count }} contributors)</span>
                            <span class="font-mono font-semibold text-cyan-300">{{ pool.progress_percent }}%</span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-white/10">
                            <div
                                class="h-full rounded-full bg-moon-gradient transition-all duration-500"
                                :style="{ width: `${Math.min(100, pool.progress_percent)}%` }"
                            />
                        </div>
                        <div class="mt-2 flex items-center justify-between text-xs font-mono">
                            <span class="text-white">{{ pool.raised_amount }} {{ pool.token.chain?.symbol }} raised</span>
                            <span class="text-slate-400">Hard Cap: {{ pool.hard_cap }} {{ pool.token.chain?.symbol }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-white/[0.06] pt-3 text-xs text-slate-400">
                        <span>LP Lock: <strong class="text-slate-200">{{ pool.lock_days }} days</strong> ({{ pool.liquidity_percent }}%)</span>
                        <span class="text-cyan-300 font-medium">{{ timeRemaining(pool.ends_at) }}</span>
                    </div>
                </Link>
            </div>
        </section>

        <!-- How It Works -->
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="font-display text-3xl font-bold text-white">From Idea to Live Token in 3 Steps</h2>
                <p class="mt-2 text-slate-400 text-sm sm:text-base">
                    No Solidity headaches required—every safeguard, tax cap, and tokenomics allocation is ready out of the box.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div v-for="step in steps" :key="step.num" class="glass-card p-6 relative overflow-hidden">
                    <span class="absolute top-4 right-5 font-display text-5xl font-bold text-white/[0.04]">{{ step.num }}</span>
                    <div :class="['flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br text-white shadow-lg mb-4', step.color]">
                        <component :is="step.icon" class="h-6 w-6" />
                    </div>
                    <h3 class="font-display text-lg font-bold text-white">{{ step.title }}</h3>
                    <p class="mt-2 text-sm text-slate-400 leading-relaxed">{{ step.desc }}</p>
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="relative overflow-hidden rounded-3xl border border-moon-violet/30 bg-gradient-to-br from-obsidian-850 via-violet-950/40 to-cyan-950/30 p-8 sm:p-12 text-center">
                <div class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/25 px-3 py-1 text-xs font-medium text-emerald-300 mb-4">
                    <ShieldCheck class="h-3.5 w-3.5" /> Sandbox Free · OpenZeppelin Standard
                </div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-white">
                    Ready to launch your next big token?
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-sm sm:text-base text-slate-300">
                    Spin up an ERC-20 token draft, inspect the generated Solidity contract, configure your presale pool,
                    and share a polished launch page with your community.
                </p>
                <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <Link href="/tokens/create" class="btn-primary !px-8 !py-3.5 !text-base">
                        <Rocket class="h-5 w-5" />
                        Open Token Creator
                    </Link>
                    <Link href="/register" class="btn-secondary !px-7 !py-3.5 !text-base">
                        Create Free Account
                    </Link>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
