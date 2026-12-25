<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import {
    BadgeCheck, ExternalLink, Globe, Twitter, Send, MessageSquare,
    ShieldCheck, Flame, Code2, PieChart, Activity, Wallet, Rocket, CheckCircle2, Lock
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import ChainBadge from '@/Components/ChainBadge.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import CopyButton from '@/Components/CopyButton.vue';
import TokenomicsChart from '@/Components/TokenomicsChart.vue';
import SolidityViewer from '@/Components/SolidityViewer.vue';
import { useWallet } from '@/composables/useWallet';
import {
    shortenAddress, formatUsd, formatPrice, formatSupply, formatNumber,
    timeRemaining, timeAgo, explorerAddressUrl, explorerTxUrl
} from '@/utils/format';

const props = defineProps({
    token: { type: Object, required: true },
    isOwner: { type: Boolean, default: false },
});

const wallet = useWallet();
const activeTab = ref('overview');

const pool = computed(() => props.token.active_pool);
const explorerContract = computed(() => explorerAddressUrl(props.token.chain, props.token.contract_address));
const contractFilename = computed(() => {
    const clean = (props.token.name || 'MoonToken').replace(/[^A-Za-z0-9]/g, '');
    return `${clean || 'MoonToken'}.sol`;
});

const contributeForm = useForm({
    amount_native: pool.value?.min_contribution || 0.25,
    wallet_address: wallet.address.value || '',
    mode: 'simulated',
    tx_hash: '',
});

const estimatedTokens = computed(() => {
    if (!pool.value) return 0;
    return Number(contributeForm.amount_native || 0) * Number(pool.value.presale_rate || 0);
});

function submitContribution() {
    if (!contributeForm.wallet_address && wallet.address.value) {
        contributeForm.wallet_address = wallet.address.value;
    }
    if (!contributeForm.wallet_address) {
        wallet.openModal();
        return;
    }
    contributeForm.post(`/pools/${pool.value.id}/contribute`, {
        preserveScroll: true,
        onSuccess: () => contributeForm.reset('tx_hash'),
    });
}

const recordForm = useForm({
    contract_address: '',
    tx_hash: '',
    deployer_wallet: wallet.address.value || '',
});

function submitRecordDeployment() {
    recordForm.post(`/tokens/${props.token.slug}/record-deployment`, {
        preserveScroll: true,
    });
}

function triggerSimulatedDeploy() {
    router.post(`/tokens/${props.token.slug}/deploy-simulated`, {}, { preserveScroll: true });
}

function finalizePool() {
    if (!pool.value) return;
    router.post(`/pools/${pool.value.id}/finalize`, {}, { preserveScroll: true });
}

const securityChecks = computed(() => [
    { label: 'OpenZeppelin v5 Standard', passed: true },
    { label: 'Fixed Supply (Non-Mintable)', passed: !props.token.is_mintable },
    { label: 'Fair Tax Cap (≤ 3%)', passed: props.token.buy_tax_bps <= 300 && props.token.sell_tax_bps <= 300 },
    { label: 'Anti-Whale Protection', passed: props.token.has_max_tx || props.token.has_max_wallet },
    { label: 'Liquidity Lock Configured', passed: Boolean(pool.value && pool.value.lock_days >= 180) },
]);
</script>

<template>
    <AppLayout>
        <Head :title="`${token.name} ($${token.symbol})`" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            <!-- Breadcrumb -->
            <div class="mb-5 flex items-center gap-2 text-xs text-slate-400">
                <Link href="/explore" class="hover:text-white">Explore</Link>
                <span>/</span>
                <span class="text-slate-200">{{ token.name }}</span>
            </div>

            <!-- Token Header Banner -->
            <div class="glass-card p-6 sm:p-8 mb-6 relative overflow-hidden">
                <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-moon-violet/15 blur-[90px]" />

                <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-4 min-w-0">
                        <img
                            v-if="token.logo_url"
                            :src="token.logo_url"
                            :alt="token.name"
                            class="h-16 w-16 sm:h-20 sm:w-20 shrink-0 rounded-2xl object-cover border border-white/10 shadow-xl"
                        />
                        <div
                            v-else
                            :class="['flex h-16 w-16 sm:h-20 sm:w-20 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-xl sm:text-2xl font-display font-bold text-white shadow-xl', token.logo_gradient]"
                        >
                            {{ token.symbol.slice(0, 3) }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h1 class="font-display text-2xl sm:text-3xl font-bold text-white">{{ token.name }}</h1>
                                <BadgeCheck v-if="token.is_verified" class="h-5 w-5 text-cyan-400" />
                                <StatusBadge :status="token.status" />
                                <ChainBadge v-if="token.chain" :chain="token.chain" size="xs" />
                            </div>
                            <div class="mt-1.5 flex flex-wrap items-center gap-3 text-xs font-mono text-slate-400">
                                <span class="text-cyan-300 font-semibold">${{ token.symbol }}</span>
                                <span>Supply: {{ formatSupply(token.total_supply) }}</span>
                                <span>Decimals: {{ token.decimals }}</span>
                                <span class="uppercase rounded bg-white/5 px-2 py-0.5 text-[10px] font-sans text-slate-300">
                                    {{ token.deployment_mode }}
                                </span>
                            </div>

                            <!-- Contract address -->
                            <div v-if="token.contract_address" class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                <div class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-obsidian-900/90 px-3 py-1.5 font-mono text-slate-200">
                                    <span class="text-slate-500 font-sans text-[11px]">Contract:</span>
                                    <span>{{ shortenAddress(token.contract_address, 8, 6) }}</span>
                                    <CopyButton :text="token.contract_address" label="Contract address copied!" />
                                    <a
                                        v-if="explorerContract"
                                        :href="explorerContract"
                                        target="_blank"
                                        class="text-cyan-400 hover:text-cyan-300"
                                        title="View on Explorer"
                                    >
                                        <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Socials + Owner Action -->
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <a v-if="token.website" :href="token.website" target="_blank" class="btn-secondary !p-2.5" title="Website">
                            <Globe class="h-4 w-4 text-cyan-300" />
                        </a>
                        <a v-if="token.twitter" :href="token.twitter" target="_blank" class="btn-secondary !p-2.5" title="Twitter / X">
                            <Twitter class="h-4 w-4 text-sky-400" />
                        </a>
                        <a v-if="token.telegram" :href="token.telegram" target="_blank" class="btn-secondary !p-2.5" title="Telegram">
                            <Send class="h-4 w-4 text-blue-400" />
                        </a>
                        <a v-if="token.discord" :href="token.discord" target="_blank" class="btn-secondary !p-2.5" title="Discord">
                            <MessageSquare class="h-4 w-4 text-indigo-400" />
                        </a>

                        <button
                            v-if="isOwner && !token.contract_address"
                            @click="triggerSimulatedDeploy"
                            class="btn-primary"
                        >
                            <Rocket class="h-4 w-4" />
                            Deploy (Simulated)
                        </button>
                    </div>
                </div>
            </div>

            <!-- KPI Strip -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Price</p>
                    <p class="mt-1 font-mono text-base font-bold text-white">{{ formatPrice(token.current_price_usd) }}</p>
                </div>
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Market Cap</p>
                    <p class="mt-1 font-mono text-base font-bold text-white">{{ formatUsd(token.market_cap_usd) }}</p>
                </div>
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Liquidity</p>
                    <p class="mt-1 font-mono text-base font-bold text-white">{{ formatUsd(token.liquidity_usd) }}</p>
                </div>
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">24h Volume</p>
                    <p class="mt-1 font-mono text-base font-bold text-white">{{ formatUsd(token.volume_24h_usd) }}</p>
                </div>
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Holders</p>
                    <p class="mt-1 font-mono text-base font-bold text-white">{{ formatNumber(token.holders_count) }}</p>
                </div>
                <div class="glass-card p-4">
                    <p class="text-[10px] uppercase tracking-wider text-slate-400">Launch Score</p>
                    <p class="mt-1 font-mono text-base font-bold text-emerald-400">{{ token.launch_score }}/100</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="mb-6 flex flex-wrap gap-2 border-b border-white/[0.07] pb-3">
                <button
                    v-for="tab in [
                        { id: 'overview', label: 'Overview & Pool', icon: Flame },
                        { id: 'tokenomics', label: 'Tokenomics', icon: PieChart },
                        { id: 'contract', label: 'Smart Contract (.sol)', icon: Code2 },
                        { id: 'activity', label: 'Activity Feed', icon: Activity },
                    ]"
                    :key="tab.id"
                    @click="activeTab = tab.id"
                    :class="[
                        'inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition',
                        activeTab === tab.id
                            ? 'bg-moon-gradient text-white shadow-glow'
                            : 'bg-white/[0.03] text-slate-400 hover:bg-white/[0.07] hover:text-white',
                    ]"
                >
                    <component :is="tab.icon" class="h-4 w-4" />
                    {{ tab.label }}
                </button>
            </div>

            <div class="grid gap-6 lg:grid-cols-12 items-start">
                <!-- Left Main Tab Area -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- OVERVIEW TAB -->
                    <template v-if="activeTab === 'overview'">
                        <div class="glass-card p-6 space-y-4">
                            <h2 class="font-display text-lg font-bold text-white">About {{ token.name }}</h2>
                            <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                                {{ token.description || 'No project description provided yet.' }}
                            </p>

                            <div class="grid gap-3 sm:grid-cols-2 pt-3 border-t border-white/[0.06] text-xs">
                                <div class="flex justify-between rounded-xl bg-obsidian-900/70 px-3.5 py-2.5">
                                    <span class="text-slate-400">Token Standard</span>
                                    <span class="font-semibold text-white">ERC-20 / {{ token.token_type }}</span>
                                </div>
                                <div class="flex justify-between rounded-xl bg-obsidian-900/70 px-3.5 py-2.5">
                                    <span class="text-slate-400">Buy / Sell Tax</span>
                                    <span class="font-mono text-white">{{ (token.buy_tax_bps / 100).toFixed(1) }}% / {{ (token.sell_tax_bps / 100).toFixed(1) }}%</span>
                                </div>
                                <div class="flex justify-between rounded-xl bg-obsidian-900/70 px-3.5 py-2.5">
                                    <span class="text-slate-400">Mintable / Burnable</span>
                                    <span class="text-white">{{ token.is_mintable ? 'Yes' : 'No' }} / {{ token.is_burnable ? 'Yes' : 'No' }}</span>
                                </div>
                                <div class="flex justify-between rounded-xl bg-obsidian-900/70 px-3.5 py-2.5">
                                    <span class="text-slate-400">Creator</span>
                                    <span class="text-cyan-300">{{ token.user?.name || 'Anonymous' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Contributors -->
                        <div v-if="pool?.contributions?.length" class="glass-card p-6">
                            <h3 class="font-display text-lg font-bold text-white mb-4">Recent Pool Contributions</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-xs">
                                    <thead>
                                        <tr class="border-b border-white/[0.07] text-left text-slate-500 uppercase tracking-wider">
                                            <th class="pb-2.5 pr-4">Wallet</th>
                                            <th class="pb-2.5 pr-4">Amount</th>
                                            <th class="pb-2.5 pr-4">Allocation</th>
                                            <th class="pb-2.5 pr-4">Mode</th>
                                            <th class="pb-2.5 text-right">Time</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/[0.05]">
                                        <tr v-for="c in pool.contributions" :key="c.id">
                                            <td class="py-2.5 pr-4 font-mono text-slate-200">{{ shortenAddress(c.wallet_address) }}</td>
                                            <td class="py-2.5 pr-4 font-mono text-emerald-300 font-semibold">{{ c.amount_native }} {{ token.chain?.symbol }}</td>
                                            <td class="py-2.5 pr-4 font-mono text-white">{{ formatNumber(c.tokens_allocated) }} {{ token.symbol }}</td>
                                            <td class="py-2.5 pr-4 capitalize text-slate-400">{{ c.mode }}</td>
                                            <td class="py-2.5 text-right text-slate-500">{{ timeAgo(c.created_at) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>

                    <!-- TOKENOMICS TAB -->
                    <div v-if="activeTab === 'tokenomics'" class="glass-card p-6 space-y-6">
                        <h2 class="font-display text-lg font-bold text-white">Tokenomics Distribution</h2>
                        <TokenomicsChart v-if="token.allocations?.length" :allocations="token.allocations" />
                        <p v-else class="text-sm text-slate-400">No custom allocation chart configured.</p>
                    </div>

                    <!-- SMART CONTRACT TAB -->
                    <div v-if="activeTab === 'contract'" class="space-y-6">
                        <div class="glass-card p-6 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="font-display text-lg font-bold text-white">Generated ERC-20 Smart Contract</h2>
                                <span class="rounded-full bg-emerald-500/15 border border-emerald-500/25 px-3 py-1 text-xs font-semibold text-emerald-300">
                                    OpenZeppelin v5 Compatible
                                </span>
                            </div>
                            <SolidityViewer
                                :code="token.solidity_source || ''"
                                :filename="contractFilename"
                                :download-url="`/tokens/${token.slug}/solidity`"
                                max-height="500px"
                            />
                        </div>

                        <!-- Record On-Chain Deployment (Owner) -->
                        <div v-if="isOwner" class="glass-card p-6 space-y-4">
                            <h3 class="font-display text-base font-bold text-white">Record Verified On-Chain Deployment</h3>
                            <p class="text-xs text-slate-400">
                                Deployed this contract via Remix, Hardhat, or MetaMask? Save the live contract address and transaction hash below.
                            </p>
                            <form @submit.prevent="submitRecordDeployment" class="grid gap-3 sm:grid-cols-2">
                                <input v-model="recordForm.contract_address" type="text" required class="input-field font-mono text-xs" placeholder="Contract address (0x...)" />
                                <input v-model="recordForm.tx_hash" type="text" required class="input-field font-mono text-xs" placeholder="Tx hash (0x...)" />
                                <button type="submit" :disabled="recordForm.processing" class="btn-primary sm:col-span-2">
                                    Save On-Chain Deployment
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- ACTIVITY TAB -->
                    <div v-if="activeTab === 'activity'" class="glass-card p-6">
                        <h2 class="font-display text-lg font-bold text-white mb-4">Launch Activity Log</h2>
                        <div v-if="token.activity_logs?.length" class="space-y-3">
                            <div
                                v-for="log in token.activity_logs"
                                :key="log.id"
                                class="flex items-start justify-between gap-4 rounded-xl border border-white/[0.06] bg-obsidian-900/70 p-3.5"
                            >
                                <div>
                                    <p class="text-sm font-semibold text-white">{{ log.title }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ log.description }}</p>
                                    <a
                                        v-if="log.tx_hash && explorerTxUrl(token.chain, log.tx_hash)"
                                        :href="explorerTxUrl(token.chain, log.tx_hash)"
                                        target="_blank"
                                        class="mt-1 inline-flex items-center gap-1 font-mono text-[11px] text-cyan-400 hover:underline"
                                    >
                                        tx: {{ shortenAddress(log.tx_hash, 10, 6) }}
                                        <ExternalLink class="h-3 w-3" />
                                    </a>
                                </div>
                                <span class="text-[11px] text-slate-500 shrink-0">{{ timeAgo(log.created_at) }}</span>
                            </div>
                        </div>
                        <p v-else class="text-sm text-slate-400">No activity recorded yet.</p>
                    </div>
                </div>

                <!-- Right Sidebar: Active Pool & Security Checklist -->
                <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                    <!-- Launch Pool Card -->
                    <div v-if="pool" class="glass-card p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-violet-400">
                                    {{ pool.pool_type.replace('_', ' ') }}
                                </p>
                                <h3 class="font-display text-lg font-bold text-white">{{ timeRemaining(pool.ends_at) }}</h3>
                            </div>
                            <StatusBadge :status="pool.status" />
                        </div>

                        <div>
                            <div class="flex justify-between text-xs mb-1.5">
                                <span class="text-slate-400">{{ pool.participants_count }} contributors</span>
                                <span class="font-mono font-bold text-cyan-300">{{ pool.progress_percent }}%</span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-white/10">
                                <div
                                    class="h-full rounded-full bg-moon-gradient transition-all duration-500"
                                    :style="{ width: `${Math.min(100, pool.progress_percent)}%` }"
                                />
                            </div>
                            <div class="mt-2 flex justify-between text-xs font-mono">
                                <span class="text-white">{{ pool.raised_amount }} {{ token.chain?.symbol }}</span>
                                <span class="text-slate-400">{{ pool.hard_cap }} {{ token.chain?.symbol }}</span>
                            </div>
                        </div>

                        <div class="space-y-1.5 border-y border-white/[0.06] py-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Soft / Hard Cap</span>
                                <span class="font-mono text-white">{{ pool.soft_cap }} / {{ pool.hard_cap }} {{ token.chain?.symbol }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Buy Range</span>
                                <span class="font-mono text-white">{{ pool.min_contribution }} – {{ pool.max_contribution }} {{ token.chain?.symbol }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Presale Rate</span>
                                <span class="font-mono text-cyan-300">1 {{ token.chain?.symbol }} = {{ formatNumber(pool.presale_rate) }} {{ token.symbol }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">LP Lock</span>
                                <span class="text-emerald-300 flex items-center gap-1">
                                    <Lock class="h-3 w-3" /> {{ pool.liquidity_percent }}% · {{ pool.lock_days }}d
                                </span>
                            </div>
                        </div>

                        <!-- Contribute Form -->
                        <form v-if="pool.status === 'active'" @submit.prevent="submitContribution" class="space-y-3">
                            <div>
                                <label class="input-label">Amount ({{ token.chain?.symbol }})</label>
                                <input
                                    v-model.number="contributeForm.amount_native"
                                    type="number"
                                    :min="pool.min_contribution"
                                    :max="pool.max_contribution"
                                    step="0.01"
                                    class="input-field font-mono"
                                />
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Receive approx: <strong class="text-cyan-300">{{ formatNumber(estimatedTokens) }} {{ token.symbol }}</strong>
                                </p>
                            </div>

                            <div v-if="!wallet.isConnected.value">
                                <button type="button" @click="wallet.openModal()" class="btn-secondary w-full">
                                    <Wallet class="h-4 w-4 text-moon-cyan" /> Connect Wallet to Contribute
                                </button>
                            </div>
                            <button
                                v-else
                                type="submit"
                                :disabled="contributeForm.processing"
                                class="btn-primary w-full !py-3"
                            >
                                {{ contributeForm.processing ? 'Submitting...' : 'Contribute (Sandbox)' }}
                            </button>
                        </form>

                        <button
                            v-if="isOwner && (pool.status === 'filled' || pool.status === 'active')"
                            @click="finalizePool"
                            class="btn-secondary w-full !border-emerald-500/30 !text-emerald-300 hover:!bg-emerald-500/15"
                        >
                            Finalize Pool & Go Live
                        </button>
                    </div>

                    <!-- Security Checklist -->
                    <div class="glass-card p-5 space-y-3">
                        <h3 class="font-display text-sm font-bold text-white flex items-center gap-2">
                            <ShieldCheck class="h-4 w-4 text-emerald-400" />
                            Contract Readiness Checklist
                        </h3>
                        <ul class="space-y-2 text-xs">
                            <li v-for="check in securityChecks" :key="check.label" class="flex items-center justify-between gap-2">
                                <span :class="check.passed ? 'text-slate-200' : 'text-slate-500'">{{ check.label }}</span>
                                <CheckCircle2 v-if="check.passed" class="h-4 w-4 shrink-0 text-emerald-400" />
                                <span v-else class="h-2 w-2 rounded-full bg-slate-600 mr-1" />
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
