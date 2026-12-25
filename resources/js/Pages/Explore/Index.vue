<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Search, Rocket, SlidersHorizontal, RotateCcw } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import TokenCard from '@/Components/TokenCard.vue';

const props = defineProps({
    tokens: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const chains = computed(() => page.props.chains || []);

const search = ref(props.filters.search || '');
const chain = ref(props.filters.chain || '');
const status = ref(props.filters.status || '');
const type = ref(props.filters.type || '');
const sort = ref(props.filters.sort || 'market_cap');

const statusTabs = [
    { value: '', label: 'All' },
    { value: 'live', label: 'Live' },
    { value: 'presale', label: 'Presale' },
    { value: 'deployed', label: 'Deployed' },
    { value: 'draft', label: 'Draft' },
];

let searchTimer = null;

function applyFilters() {
    router.get(
        '/explore',
        {
            search: search.value || undefined,
            chain: chain.value || undefined,
            status: status.value || undefined,
            type: type.value || undefined,
            sort: sort.value !== 'market_cap' ? sort.value : undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true }
    );
}

watch(search, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 300);
});

watch([chain, status, type, sort], applyFilters);

function resetFilters() {
    search.value = '';
    chain.value = '';
    status.value = '';
    type.value = '';
    sort.value = 'market_cap';
}
</script>

<template>
    <AppLayout>
        <Head title="Explore Tokens" />

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">Explore Tokens</h1>
                    <p class="mt-1.5 text-sm text-slate-400">
                        Discover community-created ERC-20 tokens, live presales, and deployed contracts across EVM networks.
                    </p>
                </div>
                <Link href="/tokens/create" class="btn-primary shrink-0">
                    <Rocket class="h-4 w-4" />
                    Create Token
                </Link>
            </div>

            <!-- Filter Bar -->
            <div class="glass-card p-4 mb-8 space-y-4">
                <div class="grid gap-3 md:grid-cols-12">
                    <div class="relative md:col-span-5">
                        <Search class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-500" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search by name, symbol, or 0x contract address..."
                            class="input-field !pl-10"
                        />
                    </div>
                    <div class="md:col-span-3">
                        <select v-model="chain" class="input-field">
                            <option value="">All Networks</option>
                            <option v-for="c in chains" :key="c.id" :value="c.slug">{{ c.name }}</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <select v-model="type" class="input-field">
                            <option value="">All Types</option>
                            <option value="standard">Standard</option>
                            <option value="mintable">Mintable</option>
                            <option value="burnable">Burnable</option>
                            <option value="taxable">Taxable</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <select v-model="sort" class="input-field">
                            <option value="market_cap">Market Cap</option>
                            <option value="volume">24h Volume</option>
                            <option value="holders">Most Holders</option>
                            <option value="score">Launch Score</option>
                            <option value="newest">Newest</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            v-for="tab in statusTabs"
                            :key="tab.value"
                            @click="status = tab.value"
                            :class="[
                                'rounded-xl px-3.5 py-1.5 text-xs font-semibold transition',
                                status === tab.value
                                    ? 'bg-moon-gradient text-white shadow-glow'
                                    : 'bg-white/[0.04] text-slate-400 hover:bg-white/[0.08] hover:text-white',
                            ]"
                        >
                            {{ tab.label }}
                        </button>
                    </div>

                    <button
                        v-if="search || chain || status || type"
                        @click="resetFilters"
                        class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-white"
                    >
                        <RotateCcw class="h-3.5 w-3.5" /> Reset Filters
                    </button>
                </div>
            </div>

            <!-- Grid -->
            <div v-if="tokens.data.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <TokenCard v-for="token in tokens.data" :key="token.id" :token="token" />
            </div>

            <!-- Empty -->
            <div v-else class="glass-card p-14 text-center">
                <SlidersHorizontal class="mx-auto h-10 w-10 text-slate-600 mb-3" />
                <h3 class="font-display text-lg font-semibold text-white">No tokens match your filters</h3>
                <p class="mt-1 text-sm text-slate-400">Try clearing filters or launch the very first token in this category.</p>
                <div class="mt-5 flex justify-center gap-3">
                    <button @click="resetFilters" class="btn-secondary">Clear Filters</button>
                    <Link href="/tokens/create" class="btn-primary">Create Token</Link>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="tokens.links && tokens.links.length > 3" class="mt-10 flex flex-wrap justify-center gap-1.5">
                <template v-for="(link, idx) in tokens.links" :key="idx">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        preserve-scroll
                        :class="[
                            'rounded-xl px-3.5 py-2 text-xs font-medium border transition',
                            link.active
                                ? 'bg-moon-violet border-moon-violet text-white'
                                : 'bg-obsidian-850 border-white/10 text-slate-300 hover:border-white/25 hover:text-white',
                        ]"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="rounded-xl px-3.5 py-2 text-xs text-slate-600 border border-white/5"
                        v-html="link.label"
                    />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
