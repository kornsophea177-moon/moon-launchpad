<script setup>
import { Link } from '@inertiajs/vue3';
import { BadgeCheck, ArrowUpRight, Users, TrendingUp } from 'lucide-vue-next';
import ChainBadge from './ChainBadge.vue';
import StatusBadge from './StatusBadge.vue';
import { formatUsd, formatPrice, formatSupply } from '@/utils/format';

defineProps({
    token: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Link :href="`/tokens/${token.slug}`" class="glass-card-hover group flex flex-col overflow-hidden p-5">
        <!-- Header -->
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div
                    v-if="!token.logo_url"
                    :class="['flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-base font-display font-bold text-white shadow-lg', token.logo_gradient || 'from-violet-600 to-cyan-500']"
                >
                    {{ (token.symbol || '?').slice(0, 3) }}
                </div>
                <img
                    v-else
                    :src="token.logo_url"
                    :alt="token.name"
                    class="h-12 w-12 shrink-0 rounded-2xl object-cover border border-white/10"
                />
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h3 class="font-display text-base font-bold text-white truncate group-hover:text-cyan-300 transition">
                            {{ token.name }}
                        </h3>
                        <BadgeCheck v-if="token.is_verified" class="h-4 w-4 shrink-0 text-cyan-400" />
                    </div>
                    <p class="font-mono text-xs text-slate-400">${{ token.symbol }} · {{ formatSupply(token.total_supply) }}</p>
                </div>
            </div>
            <StatusBadge :status="token.status" />
        </div>

        <!-- Description -->
        <p class="mt-3.5 text-sm text-slate-400 line-clamp-2 leading-relaxed min-h-[40px]">
            {{ token.description || 'ERC-20 crypto token launched on Moon Launchpad.' }}
        </p>

        <!-- Chain & type tags -->
        <div class="mt-3.5 flex flex-wrap items-center gap-2">
            <ChainBadge v-if="token.chain" :chain="token.chain" size="xs" />
            <span class="rounded-full border border-white/10 bg-white/[0.03] px-2 py-0.5 text-[10px] font-medium uppercase text-slate-300">
                {{ token.token_type }}
            </span>
            <span
                v-if="token.buy_tax_bps > 0 || token.sell_tax_bps > 0"
                class="rounded-full border border-amber-500/20 bg-amber-500/10 px-2 py-0.5 text-[10px] font-medium text-amber-300"
            >
                Tax {{ (token.buy_tax_bps / 100).toFixed(1) }}%/{{ (token.sell_tax_bps / 100).toFixed(1) }}%
            </span>
        </div>

        <!-- Active Pool Progress -->
        <div v-if="token.active_pool" class="mt-4 rounded-xl bg-obsidian-900/80 border border-white/[0.06] p-3">
            <div class="flex items-center justify-between text-xs mb-1.5">
                <span class="text-slate-400 uppercase tracking-wider font-semibold text-[10px]">
                    {{ token.active_pool.pool_type.replace('_', ' ') }}
                </span>
                <span class="font-mono text-cyan-300 font-semibold">
                    {{ token.active_pool.progress_percent }}%
                </span>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-white/10">
                <div
                    class="h-full rounded-full bg-moon-gradient transition-all duration-500"
                    :style="{ width: `${Math.min(100, token.active_pool.progress_percent)}%` }"
                />
            </div>
            <div class="mt-1.5 flex items-center justify-between text-[11px] font-mono text-slate-400">
                <span>{{ token.active_pool.raised_amount }} {{ token.chain?.symbol }}</span>
                <span>{{ token.active_pool.hard_cap }} {{ token.chain?.symbol }}</span>
            </div>
        </div>

        <!-- Footer Metrics -->
        <div class="mt-auto pt-4 flex items-center justify-between border-t border-white/[0.06] text-xs">
            <div class="flex items-center gap-4">
                <div>
                    <p class="text-[10px] uppercase text-slate-500">Market Cap</p>
                    <p class="font-mono font-semibold text-white">{{ formatUsd(token.market_cap_usd) }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase text-slate-500">Price</p>
                    <p class="font-mono font-semibold text-white">{{ formatPrice(token.current_price_usd) }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div v-if="token.price_change_24h !== 0" class="flex items-center gap-0.5 font-mono text-[11px]" :class="token.price_change_24h > 0 ? 'text-emerald-400' : 'text-rose-400'">
                    <TrendingUp class="h-3 w-3" />
                    {{ token.price_change_24h > 0 ? '+' : '' }}{{ token.price_change_24h }}%
                </div>
                <div v-else class="flex items-center gap-1 text-slate-400">
                    <Users class="h-3.5 w-3.5" />
                    <span>{{ token.holders_count }}</span>
                </div>
                <ArrowUpRight class="h-4 w-4 text-slate-500 transition group-hover:text-cyan-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
            </div>
        </div>
    </Link>
</template>
