<script setup>
import { watch, onMounted, computed, ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import {
    Rocket, Compass, Flame, LayoutDashboard, Wallet, LogOut,
    Menu, X, ChevronDown, ShieldCheck, ExternalLink, Sun, Moon, MessageCircle
} from 'lucide-vue-next';
import { useWallet } from '@/composables/useWallet';
import { useToast } from '@/composables/useToast';
import { shortenAddress } from '@/utils/format';
import { useTheme } from '@/composables/useTheme';
import ToastContainer from '@/Components/ToastContainer.vue';
import WalletModal from '@/Components/WalletModal.vue';

const page = usePage();
const wallet = useWallet();
const toast = useToast();
const { isDark, toggleTheme } = useTheme();

const mobileOpen = ref(false);
const userMenuOpen = ref(false);

const user = computed(() => page.props.auth?.user);
const chains = computed(() => page.props.chains || []);
const currentUrl = computed(() => page.url);

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) toast.success(flash.success);
        if (flash?.error) toast.error(flash.error);
        if (flash?.info) toast.info(flash.info);
    },
    { deep: true, immediate: true }
);

onMounted(() => {
    wallet.hydrateFromUser(user.value?.wallet_address);
});

const navItems = [
    { label: 'Explore', href: '/explore', icon: Compass },
    { label: 'Launches', href: '/launches', icon: Flame },
    { label: 'Community', href: '/community', icon: MessageCircle },
    { label: 'Create Token', href: '/tokens/create', icon: Rocket },
];

function isActive(href) {
    if (href === '/') return currentUrl.value === '/';
    return currentUrl.value.startsWith(href);
}

function logout() {
    userMenuOpen.value = false;
    router.post('/logout');
}
</script>

<template>
    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <header class="sticky top-0 z-40 border-b border-white/[0.07] bg-obsidian-950/75 backdrop-blur-xl">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between gap-4">
                    <!-- Brand -->
                    <Link href="/" class="flex items-center gap-2.5 group shrink-0">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-moon-gradient shadow-glow transition-transform group-hover:scale-105">
                            <Rocket class="h-5 w-5 text-white -rotate-12" />
                        </div>
                        <div class="leading-tight">
                            <span class="font-display text-lg font-bold tracking-tight text-white">
                                Moon<span class="text-gradient">Pad</span>
                            </span>
                            <span class="hidden sm:block text-[10px] uppercase tracking-[0.2em] text-slate-400">
                                Launchpad
                            </span>
                        </div>
                    </Link>

                    <!-- Desktop Nav -->
                    <nav class="hidden md:flex items-center gap-1">
                        <Link
                            v-for="item in navItems"
                            :key="item.href"
                            :href="item.href"
                            :class="[
                                'flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition-all',
                                isActive(item.href)
                                    ? 'bg-white/10 text-white shadow-inner'
                                    : 'text-slate-300 hover:bg-white/5 hover:text-white',
                            ]"
                        >
                            <component :is="item.icon" class="h-4 w-4 text-moon-cyan" />
                            {{ item.label }}
                        </Link>
                        <Link
                            v-if="user"
                            href="/dashboard"
                            :class="[
                                'flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-medium transition-all',
                                isActive('/dashboard')
                                    ? 'bg-white/10 text-white'
                                    : 'text-slate-300 hover:bg-white/5 hover:text-white',
                            ]"
                        >
                            <LayoutDashboard class="h-4 w-4 text-moon-violet" />
                            Dashboard
                        </Link>
                    </nav>

                    <!-- Right Actions -->
                    <div class="hidden md:flex items-center gap-2.5">
                        <button @click="toggleTheme" class="btn-ghost" :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'" :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'">
                            <Sun v-if="isDark" class="h-4 w-4" />
                            <Moon v-else class="h-4 w-4" />
                            <span class="hidden lg:inline">{{ isDark ? 'Light mode' : 'Dark mode' }}</span>
                        </button>
                        <!-- Wallet Connect Button -->
                        <button
                            v-if="!wallet.isConnected.value"
                            @click="wallet.openModal()"
                            class="btn-secondary !py-2 !px-3.5"
                        >
                            <Wallet class="h-4 w-4 text-moon-cyan" />
                            <span>Connect Wallet</span>
                        </button>
                        <button
                            v-else
                            @click="wallet.openModal()"
                            class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2 text-xs font-mono font-medium text-emerald-300 transition hover:bg-emerald-500/20"
                        >
                            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse" />
                            {{ shortenAddress(wallet.address.value) }}
                            <span
                                v-if="wallet.walletMode.value === 'demo'"
                                class="rounded bg-amber-500/20 px-1.5 py-0.5 text-[10px] font-sans text-amber-300"
                            >
                                DEMO
                            </span>
                        </button>

                        <!-- Auth Actions -->
                        <template v-if="!user">
                            <Link href="/login" class="btn-ghost">Sign In</Link>
                            <Link href="/tokens/create" class="btn-primary !py-2">
                                <Rocket class="h-4 w-4" />
                                Launch Token
                            </Link>
                        </template>
                        <div v-else class="relative">
                            <button
                                @click="userMenuOpen = !userMenuOpen"
                                class="flex items-center gap-2 rounded-xl border border-white/10 bg-obsidian-800/80 px-3 py-1.5 text-sm font-medium text-slate-100 hover:border-white/20"
                            >
                                <div class="flex h-6 w-6 items-center justify-center rounded-lg bg-moon-gradient text-xs font-bold text-white">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </div>
                                <span class="max-w-[110px] truncate">{{ user.name }}</span>
                                <ChevronDown class="h-3.5 w-3.5 text-slate-400" />
                            </button>

                            <div
                                v-if="userMenuOpen"
                                @click="userMenuOpen = false"
                                class="fixed inset-0 z-10"
                            />
                            <div
                                v-if="userMenuOpen"
                                class="absolute right-0 z-20 mt-2 w-56 glass-card p-1.5 shadow-2xl"
                            >
                                <div class="px-3 py-2 border-b border-white/[0.06]">
                                    <p class="text-sm font-semibold text-white truncate">{{ user.name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ user.email }}</p>
                                </div>
                                <Link
                                    href="/dashboard"
                                    @click="userMenuOpen = false"
                                    class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5"
                                >
                                    <LayoutDashboard class="h-4 w-4 text-moon-violet" />
                                    Creator Dashboard
                                </Link>
                                <Link
                                    href="/tokens/create"
                                    @click="userMenuOpen = false"
                                    class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-white/5"
                                >
                                    <Rocket class="h-4 w-4 text-moon-cyan" />
                                    Create New Token
                                </Link>
                                <button
                                    @click="logout"
                                    class="w-full flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-rose-400 hover:bg-rose-500/10"
                                >
                                    <LogOut class="h-4 w-4" />
                                    Sign Out
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Toggle -->
                    <button
                        @click="mobileOpen = !mobileOpen"
                        class="md:hidden rounded-xl border border-white/10 p-2 text-slate-300 hover:text-white"
                    >
                        <X v-if="mobileOpen" class="h-5 w-5" />
                        <Menu v-else class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div v-if="mobileOpen" class="md:hidden border-t border-white/[0.07] bg-obsidian-900/95 px-4 py-4 space-y-2">
                <button @click="toggleTheme" class="btn-secondary w-full" :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <Sun v-if="isDark" class="h-4 w-4" />
                    <Moon v-else class="h-4 w-4" />
                    {{ isDark ? 'Light mode' : 'Dark mode' }}
                </button>
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    @click="mobileOpen = false"
                    class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/5"
                >
                    <component :is="item.icon" class="h-4 w-4 text-moon-cyan" />
                    {{ item.label }}
                </Link>
                <Link
                    v-if="user"
                    href="/dashboard"
                    @click="mobileOpen = false"
                    class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/5"
                >
                    <LayoutDashboard class="h-4 w-4 text-moon-violet" />
                    Dashboard
                </Link>
                <div class="pt-2 border-t border-white/[0.07] flex flex-col gap-2">
                    <button @click="wallet.openModal(); mobileOpen = false" class="btn-secondary w-full">
                        <Wallet class="h-4 w-4 text-moon-cyan" />
                        {{ wallet.isConnected.value ? shortenAddress(wallet.address.value) : 'Connect Wallet' }}
                    </button>
                    <template v-if="!user">
                        <Link href="/login" @click="mobileOpen = false" class="btn-ghost w-full border border-white/10">
                            Sign In
                        </Link>
                        <Link href="/register" @click="mobileOpen = false" class="btn-primary w-full">
                            Create Account
                        </Link>
                    </template>
                    <button v-else @click="logout" class="btn-ghost w-full text-rose-400">
                        <LogOut class="h-4 w-4" /> Sign Out
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="mt-20 border-t border-white/[0.06] bg-obsidian-950/80">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 md:grid-cols-4">
                    <div class="md:col-span-2 space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-moon-gradient">
                                <Rocket class="h-4 w-4 text-white -rotate-12" />
                            </div>
                            <span class="font-display text-lg font-bold text-white">Moon<span class="text-gradient">Pad</span></span>
                        </div>
                        <p class="max-w-md text-sm text-slate-400 leading-relaxed">
                            Create, preview, and launch ERC-20 crypto tokens with OpenZeppelin v5 Solidity templates,
                            tokenomics builders, and multi-chain presale pools powered by Laravel, Vue 3, and MySQL.
                        </p>
                        <div class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs text-emerald-300">
                            <ShieldCheck class="h-3.5 w-3.5" />
                            Sandbox simulation & MetaMask on-chain ready
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Platform</h4>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><Link href="/explore" class="hover:text-white transition">Explore Tokens</Link></li>
                            <li><Link href="/launches" class="hover:text-white transition">Active Launches</Link></li>
                            <li><Link href="/tokens/create" class="hover:text-white transition">Token Creator</Link></li>
                            <li><Link href="/dashboard" class="hover:text-white transition">Creator Dashboard</Link></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-300 mb-3">Supported Networks</h4>
                        <ul class="space-y-1.5 text-sm text-slate-400">
                            <li v-for="c in chains.slice(0, 5)" :key="c.id" class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full" :style="{ backgroundColor: c.badge_color }" />
                                <span>{{ c.name }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-white/[0.06] pt-6 text-xs text-slate-500">
                    <p>© {{ new Date().getFullYear() }} Moon Launchpad. Built with Laravel 11, Vue 3, Inertia.js & MySQL.</p>
                    <p class="flex items-center gap-1">
                        Always audit smart contracts before mainnet deployment
                        <ExternalLink class="h-3 w-3" />
                    </p>
                </div>
            </div>
        </footer>

        <WalletModal />
        <ToastContainer />
    </div>
</template>
