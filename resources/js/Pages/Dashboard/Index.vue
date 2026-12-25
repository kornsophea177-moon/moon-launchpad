<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    Rocket, Wallet, Coins, Users, TrendingUp, Trash2, ExternalLink, Code2, Flame
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import ChainBadge from '@/Components/ChainBadge.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import CopyButton from '@/Components/CopyButton.vue';
import { useWallet } from '@/composables/useWallet';
import { formatUsd, formatNumber, shortenAddress, timeAgo } from '@/utils/format';

defineProps({
    myTokens: { type: Array, default: () => [] },
    myContributions: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
});

const page = usePage();
const wallet = useWallet();
const user = computed(() => page.props.auth?.user);
const activeTab = ref('tokens');

function deleteDraft(token) {
    if (confirm(`Delete draft "${token.name}"? This cannot be undone.`)) {
        router.delete(`/tokens/${token.slug}`, { preserveScroll: true });
    }
}

function deploySimulated(token) {
    router.post(`/tokens/${token.slug}/deploy-simulated`, {}, { preserveScroll: true });
}
</script>

<template>
    <AppLayout>
        <Head title="Creator Dashboard" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-display text-3xl font-bold text-white">Creator Dashboard</h1>
                    <p class="mt-1 text-sm text-slate-400">
                        Welcome back, <strong class="text-white">{{ user?.name }}</strong>. Manage your ERC-20 tokens, launch pools, and wallet.
                    </p>
                </div>
                <div class="flex items-center gap-2.5">
                    <button @click="wallet.openModal()" class="btn-secondary">
                        <Wallet class="h-4 w-4 text-moon-cyan" />
                        {{ wallet.isConnected.value ? shortenAddress(wallet.address.value) : 'Connect Wallet' }}
                    </button>
                    <Link href="/tokens/create" class="btn-primary">
                        <Rocket class="h-4 w-4" /> New Token
                    </Link>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="glass-card p-5">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                        <Coins class="h-4 w-4 text-violet-400" /> Created Tokens
                    </div>
                    <p class="font-display text-3xl font-bold text-white">{{ stats.created_tokens || 0 }}</p>
                </div>
                <div class="glass-card p-5">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                        <Flame class="h-4 w-4 text-cyan-400" /> Live / Presale
                    </div>
                    <p class="font-display text-3xl font-bold text-emerald-400">{{ stats.live_or_presale || 0 }}</p>
                </div>
                <div class="glass-card p-5">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                        <TrendingUp class="h-4 w-4 text-amber-400" /> Portfolio Market Cap
                    </div>
                    <p class="font-display text-3xl font-bold text-white">{{ formatUsd(stats.total_market_cap) }}</p>
                </div>
                <div class="glass-card p-5">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                        <Users class="h-4 w-4 text-rose-400" /> Total Holders
                    </div>
                    <p class="font-display text-3xl font-bold text-white">{{ formatNumber(stats.total_holders) }}</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="flex gap-2 mb-6">
                <button
                    @click="activeTab = 'tokens'"
                    :class="[
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        activeTab === 'tokens' ? 'bg-moon-gradient text-white shadow-glow' : 'bg-white/[0.04] text-slate-400 hover:text-white',
                    ]"
                >
                    My Tokens ({{ myTokens.length }})
                </button>
                <button
                    @click="activeTab = 'contributions'"
                    :class="[
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        activeTab === 'contributions' ? 'bg-moon-gradient text-white shadow-glow' : 'bg-white/[0.04] text-slate-400 hover:text-white',
                    ]"
                >
                    My Contributions ({{ myContributions.length }})
                </button>
            </div>

            <!-- My Tokens Table -->
            <div v-if="activeTab === 'tokens'" class="glass-card overflow-hidden">
                <div v-if="myTokens.length" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/[0.07] bg-obsidian-900/60 text-left text-[11px] uppercase tracking-wider text-slate-400">
                                <th class="px-5 py-3.5">Token</th>
                                <th class="px-5 py-3.5">Network</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Contract</th>
                                <th class="px-5 py-3.5">Market Cap</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.05]">
                            <tr v-for="t in myTokens" :key="t.id" class="hover:bg-white/[0.02] transition">
                                <td class="px-5 py-4">
                                    <Link :href="`/tokens/${t.slug}`" class="flex items-center gap-3 group">
                                        <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br text-xs font-bold text-white', t.logo_gradient]">
                                            {{ t.symbol.slice(0, 3) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white group-hover:text-cyan-300">{{ t.name }}</p>
                                            <p class="font-mono text-xs text-slate-400">${{ t.symbol }}</p>
                                        </div>
                                    </Link>
                                </td>
                                <td class="px-5 py-4"><ChainBadge :chain="t.chain" size="xs" /></td>
                                <td class="px-5 py-4"><StatusBadge :status="t.status" /></td>
                                <td class="px-5 py-4 font-mono text-xs text-slate-300">
                                    <div v-if="t.contract_address" class="flex items-center gap-1">
                                        {{ shortenAddress(t.contract_address) }}
                                        <CopyButton :text="t.contract_address" />
                                    </div>
                                    <span v-else class="text-slate-500 italic">Not deployed</span>
                                </td>
                                <td class="px-5 py-4 font-mono text-white">{{ formatUsd(t.market_cap_usd) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            v-if="!t.contract_address"
                                            @click="deploySimulated(t)"
                                            class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1.5 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/20"
                                        >
                                            Deploy
                                        </button>
                                        <a
                                            :href="`/tokens/${t.slug}/solidity`"
                                            class="rounded-lg border border-white/10 bg-white/5 p-1.5 text-slate-300 hover:text-cyan-300"
                                            title="Download Solidity"
                                        >
                                            <Code2 class="h-4 w-4" />
                                        </a>
                                        <Link
                                            :href="`/tokens/${t.slug}`"
                                            class="rounded-lg border border-white/10 bg-white/5 p-1.5 text-slate-300 hover:text-white"
                                            title="View Token"
                                        >
                                            <ExternalLink class="h-4 w-4" />
                                        </Link>
                                        <button
                                            v-if="t.status === 'draft'"
                                            @click="deleteDraft(t)"
                                            class="rounded-lg border border-rose-500/20 bg-rose-500/10 p-1.5 text-rose-400 hover:bg-rose-500/20"
                                            title="Delete Draft"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="p-14 text-center">
                    <Rocket class="mx-auto h-10 w-10 text-slate-600 mb-3" />
                    <h3 class="font-display text-lg font-semibold text-white">You haven't created any tokens yet</h3>
                    <p class="mt-1 text-sm text-slate-400">Launch your first ERC-20 token in under 2 minutes.</p>
                    <Link href="/tokens/create" class="btn-primary mt-5">Launch First Token</Link>
                </div>
            </div>

            <!-- My Contributions Table -->
            <div v-if="activeTab === 'contributions'" class="glass-card overflow-hidden">
                <div v-if="myContributions.length" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/[0.07] bg-obsidian-900/60 text-left text-[11px] uppercase tracking-wider text-slate-400">
                                <th class="px-5 py-3.5">Token Pool</th>
                                <th class="px-5 py-3.5">Contributed</th>
                                <th class="px-5 py-3.5">Tokens Allocated</th>
                                <th class="px-5 py-3.5">Mode</th>
                                <th class="px-5 py-3.5 text-right">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.05]">
                            <tr v-for="c in myContributions" :key="c.id" class="hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <Link :href="`/tokens/${c.launch_pool.token.slug}`" class="font-semibold text-white hover:text-cyan-300">
                                        {{ c.launch_pool.token.name }} (${{ c.launch_pool.token.symbol }})
                                    </Link>
                                </td>
                                <td class="px-5 py-4 font-mono text-emerald-300">
                                    {{ c.amount_native }} {{ c.launch_pool.token.chain?.symbol }}
                                </td>
                                <td class="px-5 py-4 font-mono text-white">
                                    {{ formatNumber(c.tokens_allocated) }} {{ c.launch_pool.token.symbol }}
                                </td>
                                <td class="px-5 py-4 capitalize text-slate-400">{{ c.mode }}</td>
                                <td class="px-5 py-4 text-right text-xs text-slate-500">{{ timeAgo(c.created_at) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="p-14 text-center">
                    <Flame class="mx-auto h-10 w-10 text-slate-600 mb-3" />
                    <h3 class="font-display text-lg font-semibold text-white">No contributions yet</h3>
                    <p class="mt-1 text-sm text-slate-400">Explore active launchpad pools and participate in sandbox or testnet presales.</p>
                    <Link href="/launches" class="btn-primary mt-5">Browse Launch Pools</Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
