<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Flame, Clock, Users, Lock, ArrowRight, Rocket } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import ChainBadge from '@/Components/ChainBadge.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import { timeRemaining, formatNumber } from '@/utils/format';

const props = defineProps({
    pools: { type: Object, required: true },
    summary: { type: Object, default: () => ({}) },
    filters: { type: Object, default: () => ({}) },
});

const status = ref(props.filters.status || '');
const poolType = ref(props.filters.pool_type || '');

watch([status, poolType], () => {
    router.get(
        '/launches',
        {
            status: status.value || undefined,
            pool_type: poolType.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
});
</script>

<template>
    <AppLayout>
        <Head title="Launchpad Pools" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-violet-400 mb-1">
                        <Flame class="h-3.5 w-3.5" /> Presales · Fair Launches · Bonding Curves
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">Launchpad Pools</h1>
                </div>
                <Link href="/tokens/create" class="btn-primary shrink-0">
                    <Rocket class="h-4 w-4" /> Start a Launch Pool
                </Link>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="glass-card p-5">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Active Pools</p>
                    <p class="mt-1 font-display text-2xl font-bold text-emerald-400">{{ summary.active_count || 0 }}</p>
                </div>
                <div class="glass-card p-5">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Upcoming</p>
                    <p class="mt-1 font-display text-2xl font-bold text-cyan-400">{{ summary.upcoming_count || 0 }}</p>
                </div>
                <div class="glass-card p-5">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Filled / Finalized</p>
                    <p class="mt-1 font-display text-2xl font-bold text-violet-300">{{ summary.finalized_count || 0 }}</p>
                </div>
                <div class="glass-card p-5">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400">Total Contributors</p>
                    <p class="mt-1 font-display text-2xl font-bold text-white">{{ formatNumber(summary.total_participants) }}</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <div class="flex flex-wrap gap-1.5">
                    <button
                        v-for="opt in [
                            { v: '', l: 'All Statuses' },
                            { v: 'active', l: 'Active' },
                            { v: 'upcoming', l: 'Upcoming' },
                            { v: 'filled', l: 'Filled' },
                            { v: 'finalized', l: 'Finalized' },
                        ]"
                        :key="opt.v"
                        @click="status = opt.v"
                        :class="[
                            'rounded-xl px-3.5 py-1.5 text-xs font-semibold transition',
                            status === opt.v
                                ? 'bg-moon-gradient text-white'
                                : 'bg-white/[0.04] text-slate-400 hover:bg-white/[0.08] hover:text-white',
                        ]"
                    >
                        {{ opt.l }}
                    </button>
                </div>

                <select v-model="poolType" class="input-field !w-auto !py-2">
                    <option value="">All Pool Types</option>
                    <option value="presale">Presale</option>
                    <option value="fair_launch">Fair Launch</option>
                    <option value="bonding_curve">Bonding Curve</option>
                </select>
            </div>

            <!-- Pools Grid -->
            <div v-if="pools.data.length" class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="pool in pools.data"
                    :key="pool.id"
                    :href="`/tokens/${pool.token.slug}`"
                    class="glass-card-hover flex flex-col p-5"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div
                                :class="['flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-sm font-display font-bold text-white', pool.token.logo_gradient]"
                            >
                                {{ pool.token.symbol.slice(0, 3) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-display text-base font-bold text-white truncate">{{ pool.token.name }}</h3>
                                <p class="text-xs font-mono text-slate-400">${{ pool.token.symbol }}</p>
                            </div>
                        </div>
                        <StatusBadge :status="pool.status" />
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5">
                        <ChainBadge :chain="pool.token.chain" size="xs" />
                        <span class="rounded-full border border-violet-500/20 bg-violet-500/10 px-2 py-0.5 text-[10px] font-semibold uppercase text-violet-300">
                            {{ pool.pool_type.replace('_', ' ') }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-xl bg-obsidian-900/80 border border-white/[0.06] p-3.5">
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="text-slate-400">Raised</span>
                            <span class="font-mono font-semibold text-cyan-300">{{ pool.progress_percent }}%</span>
                        </div>
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-white/10">
                            <div
                                class="h-full rounded-full bg-moon-gradient"
                                :style="{ width: `${Math.min(100, pool.progress_percent)}%` }"
                            />
                        </div>
                        <div class="mt-2 flex justify-between text-[11px] font-mono text-slate-300">
                            <span>{{ pool.raised_amount }} {{ pool.token.chain?.symbol }}</span>
                            <span class="text-slate-500">Cap: {{ pool.hard_cap }} {{ pool.token.chain?.symbol }}</span>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-slate-400">
                        <div class="flex items-center gap-1.5">
                            <Users class="h-3.5 w-3.5 text-moon-cyan" />
                            <span>{{ pool.participants_count }} backers</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <Lock class="h-3.5 w-3.5 text-emerald-400" />
                            <span>{{ pool.lock_days }}d lock</span>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-white/[0.06] flex items-center justify-between text-xs">
                        <span class="flex items-center gap-1 text-slate-300">
                            <Clock class="h-3.5 w-3.5 text-amber-400" />
                            {{ timeRemaining(pool.ends_at) }}
                        </span>
                        <span class="inline-flex items-center gap-1 font-semibold text-cyan-300">
                            View Pool <ArrowRight class="h-3.5 w-3.5" />
                        </span>
                    </div>
                </Link>
            </div>
            <div v-else class="glass-card p-12 text-center text-slate-400">
                No launch pools match your selected filter.
            </div>
        </div>
    </AppLayout>
</template>
