<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import {
    Sparkles, Shield, PieChart, Rocket, ChevronRight, ChevronLeft,
    Upload, Plus, Trash2, Check, Code2, Wallet, Flame, AlertTriangle
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import ChainBadge from '@/Components/ChainBadge.vue';
import TokenomicsChart from '@/Components/TokenomicsChart.vue';
import SolidityViewer from '@/Components/SolidityViewer.vue';
import { useWallet } from '@/composables/useWallet';
import { generateSolidityPreview } from '@/composables/useSolidityPreview';
import { formatSupply, LOGO_GRADIENTS } from '@/utils/format';

const page = usePage();
const wallet = useWallet();
const chains = computed(() => page.props.chains || []);

const step = ref(1);
const steps = [
    { id: 1, title: 'Identity & Chain', icon: Sparkles },
    { id: 2, title: 'Supply & Features', icon: Shield },
    { id: 3, title: 'Tokenomics & Pool', icon: PieChart },
    { id: 4, title: 'Review & Launch', icon: Rocket },
];

const logoPreview = ref(null);
const palette = ['#7C3AED', '#06B6D4', '#10B981', '#F59E0B', '#F43F5E', '#6366F1'];

const defaultStart = new Date(Date.now() + 60 * 60 * 1000).toISOString().slice(0, 16);
const defaultEnd = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString().slice(0, 16);

const form = useForm({
    name: '',
    symbol: '',
    chain_id: chains.value[2]?.id || chains.value[0]?.id || 1,
    description: '',
    logo: null,
    logo_gradient: LOGO_GRADIENTS[0].class,
    total_supply: '1000000000',
    decimals: 18,
    token_type: 'standard',
    is_mintable: false,
    is_burnable: true,
    is_pausable: false,
    has_max_tx: false,
    has_max_wallet: false,
    max_tx_bps: 200,
    max_wallet_bps: 300,
    buy_tax_bps: 0,
    sell_tax_bps: 0,
    marketing_wallet: '',
    website: '',
    twitter: '',
    telegram: '',
    discord: '',
    deployment_mode: 'simulated',
    launch_now: true,
    contract_address: '',
    tx_hash: '',
    deployer_wallet: '',
    initial_price_usd: 0.001,
    allocations: [
        { label: 'Public Presale', percentage: 40, vesting_months: 0, color: '#7C3AED' },
        { label: 'DEX Liquidity', percentage: 30, vesting_months: 12, color: '#06B6D4' },
        { label: 'Ecosystem & Rewards', percentage: 15, vesting_months: 24, color: '#10B981' },
        { label: 'Core Team', percentage: 10, vesting_months: 18, color: '#F59E0B' },
        { label: 'Marketing', percentage: 5, vesting_months: 6, color: '#F43F5E' },
    ],
    enable_pool: true,
    pool_type: 'presale',
    soft_cap: 20,
    hard_cap: 80,
    min_contribution: 0.1,
    max_contribution: 5,
    presale_rate: 250000,
    listing_rate: 200000,
    liquidity_percent: 65,
    lock_days: 180,
    starts_at: defaultStart,
    ends_at: defaultEnd,
});

const selectedChain = computed(() =>
    chains.value.find((c) => Number(c.id) === Number(form.chain_id)) || chains.value[0]
);

const totalAllocation = computed(() =>
    form.allocations.reduce((sum, a) => sum + Number(a.percentage || 0), 0)
);

const solidityPreview = computed(() => generateSolidityPreview(form));

const contractFilename = computed(() => {
    const clean = (form.name || 'MoonToken').replace(/[^A-Za-z0-9]/g, '');
    return `${clean || 'MoonToken'}.sol`;
});

function onLogoChange(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    form.logo = file;
    logoPreview.value = URL.createObjectURL(file);
}

function selectTokenType(type) {
    form.token_type = type;
    if (type === 'standard') {
        form.is_mintable = false;
        form.is_burnable = false;
        form.buy_tax_bps = 0;
        form.sell_tax_bps = 0;
    } else if (type === 'mintable') {
        form.is_mintable = true;
    } else if (type === 'burnable') {
        form.is_burnable = true;
    } else if (type === 'taxable') {
        form.buy_tax_bps = form.buy_tax_bps || 200;
        form.sell_tax_bps = form.sell_tax_bps || 300;
        form.has_max_tx = true;
    }
}

function addAllocation() {
    if (form.allocations.length >= 8) return;
    form.allocations.push({
        label: 'Reserve',
        percentage: 0,
        vesting_months: 0,
        color: palette[form.allocations.length % palette.length],
    });
}

function removeAllocation(idx) {
    if (form.allocations.length <= 1) return;
    form.allocations.splice(idx, 1);
}

function nextStep() {
    if (step.value < 4) step.value++;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function prevStep() {
    if (step.value > 1) step.value--;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function submit() {
    if (!form.deployer_wallet && wallet.address.value) {
        form.deployer_wallet = wallet.address.value;
    }
    if (!form.marketing_wallet && (form.buy_tax_bps > 0 || form.sell_tax_bps > 0) && wallet.address.value) {
        form.marketing_wallet = wallet.address.value;
    }
    form.post('/tokens', {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <AppLayout>
        <Head title="Create Token" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <!-- Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-cyan-400 mb-1">
                        <Rocket class="h-3.5 w-3.5" /> Token Factory Wizard
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">Create & Launch Your Token</h1>
                    <p class="mt-1 text-sm text-slate-400">
                        Design your ERC-20 token with live OpenZeppelin v5 Solidity preview and instant sandbox or MetaMask launch.
                    </p>
                </div>
            </div>

            <!-- Stepper -->
            <div class="glass-card p-3 mb-8 grid grid-cols-2 sm:grid-cols-4 gap-2">
                <button
                    v-for="s in steps"
                    :key="s.id"
                    type="button"
                    @click="step = s.id"
                    :class="[
                        'flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left transition',
                        step === s.id
                            ? 'bg-moon-gradient text-white shadow-glow'
                            : step > s.id
                                ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/20'
                                : 'bg-white/[0.02] text-slate-400 hover:bg-white/[0.06]',
                    ]"
                >
                    <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-black/25 text-xs font-bold">
                        <Check v-if="step > s.id" class="h-4 w-4" />
                        <span v-else>{{ s.id }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] uppercase tracking-wider opacity-75">Step {{ s.id }}</p>
                        <p class="text-xs font-semibold truncate">{{ s.title }}</p>
                    </div>
                </button>
            </div>

            <!-- Global validation alert -->
            <div
                v-if="Object.keys(form.errors).length"
                class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-950/50 p-4 text-sm text-rose-200"
            >
                <p class="font-semibold flex items-center gap-2 mb-1">
                    <AlertTriangle class="h-4 w-4 text-rose-400" /> Please fix the following fields:
                </p>
                <ul class="list-disc pl-5 text-xs space-y-0.5 text-rose-300">
                    <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
                </ul>
            </div>

            <div class="grid gap-6 lg:grid-cols-12 items-start">
                <!-- Left Main Form -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- STEP 1: Identity & Chain -->
                    <div v-show="step === 1" class="glass-card p-6 sm:p-7 space-y-6">
                        <h2 class="font-display text-xl font-bold text-white">1. Token Identity & Network</h2>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="input-label">Token Name *</label>
                                <input v-model="form.name" type="text" class="input-field" placeholder="e.g. Lunar Protocol" />
                            </div>
                            <div>
                                <label class="input-label">Token Symbol / Ticker *</label>
                                <input v-model="form.symbol" type="text" maxlength="12" class="input-field font-mono uppercase" placeholder="e.g. LUNA" />
                            </div>
                        </div>

                        <div>
                            <label class="input-label">Select Blockchain Network *</label>
                            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                                <button
                                    v-for="c in chains"
                                    :key="c.id"
                                    type="button"
                                    @click="form.chain_id = c.id"
                                    :class="[
                                        'flex items-center justify-between rounded-xl border p-3 text-left transition',
                                        Number(form.chain_id) === Number(c.id)
                                            ? 'border-moon-cyan bg-moon-cyan/10 shadow-glow-cyan'
                                            : 'border-white/10 bg-obsidian-900/70 hover:border-white/25',
                                    ]"
                                >
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="h-3 w-3 rounded-full shrink-0" :style="{ backgroundColor: c.badge_color }" />
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-white truncate">{{ c.name }}</p>
                                            <p class="text-[10px] text-slate-400">
                                                {{ c.is_testnet ? 'Free Testnet' : `Fee: ${c.launch_fee} ${c.symbol}` }}
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="input-label">Project Description</label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="input-field"
                                placeholder="Describe your project vision, utility, and community goals..."
                            />
                        </div>

                        <!-- Logo Upload / Gradient -->
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="input-label">Token Logo Image (Optional)</label>
                                <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-white/20 bg-obsidian-900/60 px-4 py-4 text-xs text-slate-300 transition hover:border-moon-violet hover:text-white">
                                    <Upload class="h-4 w-4 text-moon-cyan" />
                                    <span>{{ form.logo ? form.logo.name : 'Upload PNG/JPG/WebP (max 2MB)' }}</span>
                                    <input type="file" accept="image/*" class="hidden" @change="onLogoChange" />
                                </label>
                            </div>
                            <div>
                                <label class="input-label">Avatar Gradient Preset</label>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <button
                                        v-for="g in LOGO_GRADIENTS"
                                        :key="g.class"
                                        type="button"
                                        @click="form.logo_gradient = g.class; logoPreview = null; form.logo = null"
                                        :class="[
                                            'h-9 w-9 rounded-xl bg-gradient-to-br transition',
                                            g.class,
                                            form.logo_gradient === g.class && !logoPreview ? 'ring-2 ring-white ring-offset-2 ring-offset-obsidian-850 scale-105' : 'opacity-70 hover:opacity-100',
                                        ]"
                                        :title="g.label"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Socials -->
                        <div class="pt-2 border-t border-white/[0.06]">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Community & Social Links (Optional)</p>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <input v-model="form.website" type="url" class="input-field" placeholder="https://yourproject.io" />
                                <input v-model="form.twitter" type="url" class="input-field" placeholder="https://x.com/yourproject" />
                                <input v-model="form.telegram" type="url" class="input-field" placeholder="https://t.me/yourcommunity" />
                                <input v-model="form.discord" type="url" class="input-field" placeholder="https://discord.gg/invite" />
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Supply & Smart Contract Features -->
                    <div v-show="step === 2" class="glass-card p-6 sm:p-7 space-y-6">
                        <h2 class="font-display text-xl font-bold text-white">2. Supply & Smart Contract Rules</h2>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="input-label">Total Supply *</label>
                                <input v-model="form.total_supply" type="text" class="input-field font-mono" placeholder="1000000000" />
                                <p class="mt-1 text-[11px] text-slate-500">Preview: {{ formatSupply(form.total_supply) }} tokens</p>
                            </div>
                            <div>
                                <label class="input-label">Decimals</label>
                                <input v-model.number="form.decimals" type="number" min="0" max="18" class="input-field font-mono" />
                            </div>
                        </div>

                        <div>
                            <label class="input-label">Contract Template Type</label>
                            <div class="grid gap-2.5 sm:grid-cols-4">
                                <button
                                    v-for="t in [
                                        { id: 'standard', label: 'Standard', desc: 'Clean ERC-20' },
                                        { id: 'mintable', label: 'Mintable', desc: 'Expandable supply' },
                                        { id: 'burnable', label: 'Burnable', desc: 'Deflationary' },
                                        { id: 'taxable', label: 'Taxable', desc: 'Auto buy/sell fee' },
                                    ]"
                                    :key="t.id"
                                    type="button"
                                    @click="selectTokenType(t.id)"
                                    :class="[
                                        'rounded-xl border p-3 text-left transition',
                                        form.token_type === t.id
                                            ? 'border-moon-violet bg-moon-violet/15'
                                            : 'border-white/10 bg-obsidian-900/70 hover:border-white/25',
                                    ]"
                                >
                                    <p class="text-sm font-semibold text-white">{{ t.label }}</p>
                                    <p class="text-[11px] text-slate-400">{{ t.desc }}</p>
                                </button>
                            </div>
                        </div>

                        <!-- Feature toggles -->
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-obsidian-900/60 p-3.5 cursor-pointer hover:border-white/20">
                                <input v-model="form.is_mintable" type="checkbox" class="mt-0.5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                                <div>
                                    <p class="text-sm font-semibold text-white">Mintable</p>
                                    <p class="text-xs text-slate-400">Owner can mint new tokens via onlyOwner.</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-obsidian-900/60 p-3.5 cursor-pointer hover:border-white/20">
                                <input v-model="form.is_burnable" type="checkbox" class="mt-0.5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                                <div>
                                    <p class="text-sm font-semibold text-white">Burnable</p>
                                    <p class="text-xs text-slate-400">Holders can permanently burn tokens.</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-obsidian-900/60 p-3.5 cursor-pointer hover:border-white/20">
                                <input v-model="form.is_pausable" type="checkbox" class="mt-0.5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                                <div>
                                    <p class="text-sm font-semibold text-white">Pausable</p>
                                    <p class="text-xs text-slate-400">Emergency stop switch for transfers.</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-obsidian-900/60 p-3.5 cursor-pointer hover:border-white/20">
                                <input v-model="form.has_max_wallet" type="checkbox" class="mt-0.5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                                <div>
                                    <p class="text-sm font-semibold text-white">Anti-Whale Max Wallet</p>
                                    <p class="text-xs text-slate-400">Caps wallet holding at {{ (form.max_wallet_bps / 100).toFixed(1) }}% of supply.</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-obsidian-900/60 p-3.5 cursor-pointer hover:border-white/20 sm:col-span-2">
                                <input v-model="form.has_max_tx" type="checkbox" class="mt-0.5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-white">Max Transaction Limit</p>
                                    <p class="text-xs text-slate-400">Prevents large dumps above {{ (form.max_tx_bps / 100).toFixed(1) }}% per transfer.</p>
                                </div>
                            </label>
                        </div>

                        <!-- Tax sliders -->
                        <div class="rounded-2xl border border-white/10 bg-obsidian-900/60 p-4 space-y-4">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-white">Transaction Tax (Optional · capped at 10%)</p>
                                <span class="font-mono text-xs text-cyan-300">
                                    Buy {{ (form.buy_tax_bps / 100).toFixed(1) }}% · Sell {{ (form.sell_tax_bps / 100).toFixed(1) }}%
                                </span>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="text-xs text-slate-400">Buy Tax ({{ (form.buy_tax_bps / 100).toFixed(1) }}%)</label>
                                    <input v-model.number="form.buy_tax_bps" type="range" min="0" max="1000" step="50" class="w-full accent-violet-500 mt-1" />
                                </div>
                                <div>
                                    <label class="text-xs text-slate-400">Sell Tax ({{ (form.sell_tax_bps / 100).toFixed(1) }}%)</label>
                                    <input v-model.number="form.sell_tax_bps" type="range" min="0" max="1000" step="50" class="w-full accent-cyan-500 mt-1" />
                                </div>
                            </div>
                            <div v-if="form.buy_tax_bps > 0 || form.sell_tax_bps > 0">
                                <label class="input-label">Marketing / Fee Receiver Wallet (0x...)</label>
                                <input v-model="form.marketing_wallet" type="text" class="input-field font-mono text-xs" placeholder="0x... (defaults to your connected wallet)" />
                            </div>
                        </div>

                        <!-- Live Mini Solidity Preview -->
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2 flex items-center gap-1.5">
                                <Code2 class="h-4 w-4 text-moon-cyan" /> Live Solidity Contract Preview
                            </p>
                            <SolidityViewer :code="solidityPreview" :filename="contractFilename" max-height="260px" />
                        </div>
                    </div>

                    <!-- STEP 3: Tokenomics & Launch Pool -->
                    <div v-show="step === 3" class="space-y-6">
                        <div class="glass-card p-6 sm:p-7 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="font-display text-xl font-bold text-white">3. Tokenomics Allocation</h2>
                                    <p class="text-xs text-slate-400 mt-0.5">Allocations must total exactly 100%.</p>
                                </div>
                                <span
                                    :class="[
                                        'rounded-full px-3 py-1 font-mono text-xs font-bold',
                                        Math.abs(totalAllocation - 100) < 0.05
                                            ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                            : 'bg-rose-500/15 text-rose-300 border border-rose-500/30',
                                    ]"
                                >
                                    Total: {{ totalAllocation.toFixed(1) }}%
                                </span>
                            </div>

                            <TokenomicsChart :allocations="form.allocations" />

                            <div class="space-y-2.5 pt-2">
                                <div
                                    v-for="(alloc, idx) in form.allocations"
                                    :key="idx"
                                    class="grid grid-cols-12 gap-2 items-center"
                                >
                                    <input
                                        v-model="alloc.color"
                                        type="color"
                                        class="col-span-1 h-9 w-full rounded-lg cursor-pointer bg-transparent border border-white/10"
                                    />
                                    <input
                                        v-model="alloc.label"
                                        type="text"
                                        class="col-span-5 input-field !py-2"
                                        placeholder="Bucket label"
                                    />
                                    <div class="col-span-3 relative">
                                        <input
                                            v-model.number="alloc.percentage"
                                            type="number"
                                            min="0"
                                            max="100"
                                            step="1"
                                            class="input-field !py-2 !pr-7 font-mono"
                                        />
                                        <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs text-slate-500">%</span>
                                    </div>
                                    <input
                                        v-model.number="alloc.vesting_months"
                                        type="number"
                                        min="0"
                                        class="col-span-2 input-field !py-2 font-mono"
                                        title="Vesting months"
                                        placeholder="Mo"
                                    />
                                    <button
                                        type="button"
                                        @click="removeAllocation(idx)"
                                        class="col-span-1 flex justify-center text-slate-500 hover:text-rose-400"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>

                            <button
                                v-if="form.allocations.length < 8"
                                type="button"
                                @click="addAllocation"
                                class="btn-secondary !py-2 !text-xs"
                            >
                                <Plus class="h-3.5 w-3.5" /> Add Allocation Bucket
                            </button>
                        </div>

                        <!-- Optional Launch Pool -->
                        <div class="glass-card p-6 sm:p-7 space-y-5">
                            <label class="flex items-center justify-between cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/15 text-violet-300">
                                        <Flame class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <h3 class="font-display text-lg font-bold text-white">Configure Launch Pool</h3>
                                        <p class="text-xs text-slate-400">Open a Presale, Fair Launch, or Bonding Curve right after deploy.</p>
                                    </div>
                                </div>
                                <input v-model="form.enable_pool" type="checkbox" class="h-5 w-5 rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                            </label>

                            <div v-if="form.enable_pool" class="space-y-4 pt-3 border-t border-white/[0.06]">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <button
                                        v-for="pt in [
                                            { id: 'presale', label: 'Presale' },
                                            { id: 'fair_launch', label: 'Fair Launch' },
                                            { id: 'bonding_curve', label: 'Bonding Curve' },
                                        ]"
                                        :key="pt.id"
                                        type="button"
                                        @click="form.pool_type = pt.id"
                                        :class="[
                                            'rounded-xl border px-3 py-2.5 text-sm font-semibold transition',
                                            form.pool_type === pt.id
                                                ? 'border-moon-cyan bg-moon-cyan/15 text-white'
                                                : 'border-white/10 bg-obsidian-900/60 text-slate-400 hover:border-white/20',
                                        ]"
                                    >
                                        {{ pt.label }}
                                    </button>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="input-label">Soft Cap ({{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.soft_cap" type="number" step="0.1" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Hard Cap ({{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.hard_cap" type="number" step="0.1" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Min Buy ({{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.min_contribution" type="number" step="0.01" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Max Buy ({{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.max_contribution" type="number" step="0.1" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Presale Rate (tokens / 1 {{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.presale_rate" type="number" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Listing Rate (tokens / 1 {{ selectedChain?.symbol }})</label>
                                        <input v-model.number="form.listing_rate" type="number" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Liquidity Allocation (%)</label>
                                        <input v-model.number="form.liquidity_percent" type="number" min="51" max="100" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">LP Lock Duration (days)</label>
                                        <input v-model.number="form.lock_days" type="number" min="30" class="input-field font-mono" />
                                    </div>
                                    <div>
                                        <label class="input-label">Pool Starts</label>
                                        <input v-model="form.starts_at" type="datetime-local" class="input-field text-xs" />
                                    </div>
                                    <div>
                                        <label class="input-label">Pool Ends</label>
                                        <input v-model="form.ends_at" type="datetime-local" class="input-field text-xs" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: Review & Launch -->
                    <div v-show="step === 4" class="glass-card p-6 sm:p-7 space-y-6">
                        <h2 class="font-display text-xl font-bold text-white">4. Review & Choose Deployment Mode</h2>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="form.deployment_mode = 'simulated'"
                                :class="[
                                    'rounded-2xl border p-4 text-left transition',
                                    form.deployment_mode === 'simulated'
                                        ? 'border-emerald-400/60 bg-emerald-500/10'
                                        : 'border-white/10 bg-obsidian-900/60 hover:border-white/25',
                                ]"
                            >
                                <p class="text-sm font-bold text-white">Simulated Launch (Sandbox)</p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Generates ERC-20 Solidity contract, mock 0x address, tx hash & live pool immediately in MySQL. Zero gas fees.
                                </p>
                            </button>
                            <button
                                type="button"
                                @click="form.deployment_mode = 'onchain'"
                                :class="[
                                    'rounded-2xl border p-4 text-left transition',
                                    form.deployment_mode === 'onchain'
                                        ? 'border-moon-cyan/60 bg-moon-cyan/10'
                                        : 'border-white/10 bg-obsidian-900/60 hover:border-white/25',
                                ]"
                            >
                                <p class="text-sm font-bold text-white flex items-center gap-1.5">
                                    <Wallet class="h-4 w-4 text-moon-cyan" /> On-Chain MetaMask Ready
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Save as ready-to-deploy draft, download .sol for Remix/Hardhat, and record your live contract address & tx hash.
                                </p>
                            </button>
                        </div>

                        <div v-if="form.deployment_mode === 'onchain'" class="grid gap-3 sm:grid-cols-2 rounded-xl border border-white/10 bg-obsidian-900/60 p-4">
                            <div>
                                <label class="input-label">Already Deployed Address (Optional)</label>
                                <input v-model="form.contract_address" type="text" class="input-field font-mono text-xs" placeholder="0x..." />
                            </div>
                            <div>
                                <label class="input-label">Deployment Tx Hash (Optional)</label>
                                <input v-model="form.tx_hash" type="text" class="input-field font-mono text-xs" placeholder="0x..." />
                            </div>
                        </div>

                        <label v-if="form.deployment_mode === 'simulated'" class="flex items-center gap-2.5 text-sm text-slate-300 cursor-pointer">
                            <input v-model="form.launch_now" type="checkbox" class="rounded border-white/20 bg-obsidian-900 text-moon-violet" />
                            Deploy immediately (uncheck to save as Draft)
                        </label>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Final ERC-20 Smart Contract (OpenZeppelin v5)
                            </p>
                            <SolidityViewer :code="solidityPreview" :filename="contractFilename" max-height="320px" />
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex items-center justify-between pt-2">
                        <button
                            v-if="step > 1"
                            type="button"
                            @click="prevStep"
                            class="btn-secondary"
                        >
                            <ChevronLeft class="h-4 w-4" /> Previous
                        </button>
                        <div v-else />

                        <button
                            v-if="step < 4"
                            type="button"
                            @click="nextStep"
                            class="btn-primary !px-6"
                        >
                            Continue <ChevronRight class="h-4 w-4" />
                        </button>
                        <button
                            v-else
                            type="button"
                            @click="submit"
                            :disabled="form.processing"
                            class="btn-primary !px-8 !py-3 !text-base"
                        >
                            <Rocket class="h-5 w-5" />
                            {{
                                form.processing
                                    ? 'Launching...'
                                    : form.deployment_mode === 'simulated' && form.launch_now
                                        ? 'Launch Token Now'
                                        : 'Save Token & Contract'
                            }}
                        </button>
                    </div>
                </div>

                <!-- Right Live Preview Card -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
                    <div class="glass-card p-5">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400 mb-3">
                            Live Token Card Preview
                        </p>
                        <div class="rounded-2xl border border-white/10 bg-obsidian-900/90 p-4 space-y-3.5">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="logoPreview"
                                    :src="logoPreview"
                                    alt="preview"
                                    class="h-12 w-12 rounded-2xl object-cover border border-white/10"
                                />
                                <div
                                    v-else
                                    :class="['flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-sm font-display font-bold text-white shadow-lg', form.logo_gradient]"
                                >
                                    {{ (form.symbol || 'TKN').slice(0, 3).toUpperCase() }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-white truncate">
                                        {{ form.name || 'Your Token Name' }}
                                    </h3>
                                    <p class="font-mono text-xs text-slate-400">
                                        ${{ (form.symbol || 'TICKER').toUpperCase() }} · {{ formatSupply(form.total_supply) }}
                                    </p>
                                </div>
                            </div>

                            <p class="text-xs text-slate-400 line-clamp-3 leading-relaxed">
                                {{ form.description || 'Your token description will appear here on the Explore and Launchpad pages.' }}
                            </p>

                            <div class="flex flex-wrap gap-1.5">
                                <ChainBadge v-if="selectedChain" :chain="selectedChain" size="xs" />
                                <span class="rounded-full border border-white/10 bg-white/[0.04] px-2 py-0.5 text-[10px] uppercase text-slate-300">
                                    {{ form.token_type }}
                                </span>
                                <span
                                    v-if="form.is_burnable"
                                    class="rounded-full border border-orange-500/20 bg-orange-500/10 px-2 py-0.5 text-[10px] text-orange-300"
                                >
                                    Burnable
                                </span>
                                <span
                                    v-if="form.is_mintable"
                                    class="rounded-full border border-cyan-500/20 bg-cyan-500/10 px-2 py-0.5 text-[10px] text-cyan-300"
                                >
                                    Mintable
                                </span>
                            </div>

                            <div class="border-t border-white/[0.06] pt-3 space-y-1.5 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Tax (Buy / Sell)</span>
                                    <span class="font-mono text-slate-200">
                                        {{ (form.buy_tax_bps / 100).toFixed(1) }}% / {{ (form.sell_tax_bps / 100).toFixed(1) }}%
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Launch Pool</span>
                                    <span class="text-emerald-300 font-medium capitalize">
                                        {{ form.enable_pool ? form.pool_type.replace('_', ' ') : 'None' }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Est. Platform Fee</span>
                                    <span class="font-mono text-cyan-300">
                                        {{
                                            form.deployment_mode === 'simulated'
                                                ? 'FREE (Sandbox)'
                                                : selectedChain?.is_testnet
                                                    ? '0 (Testnet)'
                                                    : `${selectedChain?.launch_fee} ${selectedChain?.symbol}`
                                        }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
