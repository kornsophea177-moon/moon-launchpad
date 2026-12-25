<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { X, Wallet, Sparkles, LogOut, ShieldCheck, Copy } from 'lucide-vue-next';
import { useWallet } from '@/composables/useWallet';
import { useToast } from '@/composables/useToast';
import { shortenAddress } from '@/utils/format';

const wallet = useWallet();
const toast = useToast();
const page = usePage();
const chains = computed(() => page.props.chains || []);

async function copyAddress() {
    if (!wallet.address.value) return;
    await navigator.clipboard.writeText(wallet.address.value);
    toast.success('Wallet address copied!');
}
</script>

<template>
    <transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="wallet.modalOpen.value"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-4"
            @click.self="wallet.closeModal()"
        >
            <div class="glass-card w-full max-w-md p-6 border-white/10 shadow-2xl">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-moon-gradient/20 border border-moon-violet/30">
                            <Wallet class="h-4 w-4 text-moon-cyan" />
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-white">
                                {{ wallet.isConnected.value ? 'Connected Wallet' : 'Connect Wallet' }}
                            </h3>
                            <p class="text-xs text-slate-400">EVM networks via MetaMask or sandbox demo</p>
                        </div>
                    </div>
                    <button @click="wallet.closeModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/5 hover:text-white">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Not connected -->
                <div v-if="!wallet.isConnected.value" class="space-y-3">
                    <button
                        @click="wallet.connectMetaMask()"
                        :disabled="wallet.isConnecting.value"
                        class="w-full flex items-center justify-between rounded-xl border border-white/10 bg-obsidian-800/80 p-4 text-left transition hover:border-orange-400/50 hover:bg-obsidian-700/80"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400 font-bold text-lg">
                                M
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">MetaMask / Browser Wallet</p>
                                <p class="text-xs text-slate-400">
                                    {{ wallet.hasMetaMask.value ? 'Detected & ready to connect' : 'Extension not detected in browser' }}
                                </p>
                            </div>
                        </div>
                        <span
                            :class="[
                                'rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase',
                                wallet.hasMetaMask.value
                                    ? 'bg-emerald-500/15 text-emerald-300'
                                    : 'bg-slate-500/20 text-slate-400',
                            ]"
                        >
                            {{ wallet.hasMetaMask.value ? 'Ready' : 'Install' }}
                        </span>
                    </button>

                    <button
                        @click="wallet.connectDemoWallet()"
                        class="w-full flex items-center justify-between rounded-xl border border-moon-violet/30 bg-moon-violet/10 p-4 text-left transition hover:border-moon-violet/60 hover:bg-moon-violet/20"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-moon-gradient text-white">
                                <Sparkles class="h-5 w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">Use Demo Sandbox Wallet</p>
                                <p class="text-xs text-slate-300/80">Instant test address · zero gas or extension needed</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-cyan-500/20 px-2.5 py-0.5 text-[10px] font-semibold uppercase text-cyan-300">
                            Sandbox
                        </span>
                    </button>

                    <p class="flex items-center justify-center gap-1.5 pt-2 text-[11px] text-slate-500">
                        <ShieldCheck class="h-3.5 w-3.5 text-emerald-400" />
                        Moon Launchpad never asks for your seed phrase or private key.
                    </p>
                </div>

                <!-- Connected -->
                <div v-else class="space-y-4">
                    <div class="rounded-xl border border-white/10 bg-obsidian-900/90 p-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs uppercase tracking-wider text-slate-400">
                                {{ wallet.walletMode.value === 'demo' ? 'Demo Sandbox Wallet' : 'MetaMask Connected' }}
                            </span>
                            <button @click="copyAddress" class="inline-flex items-center gap-1 text-xs text-moon-cyan hover:text-cyan-300">
                                <Copy class="h-3 w-3" /> Copy
                            </button>
                        </div>
                        <p class="font-mono text-sm text-white break-all">{{ wallet.address.value }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Switch Network</p>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                v-for="chain in chains"
                                :key="chain.id"
                                @click="wallet.switchChain(chain)"
                                :class="[
                                    'flex items-center gap-2 rounded-xl border px-3 py-2 text-xs font-medium transition',
                                    wallet.chainId.value === chain.chain_id
                                        ? 'border-moon-cyan/60 bg-moon-cyan/10 text-white'
                                        : 'border-white/10 bg-obsidian-800/60 text-slate-300 hover:border-white/25',
                                ]"
                            >
                                <span class="h-2.5 w-2.5 rounded-full shrink-0" :style="{ backgroundColor: chain.badge_color }" />
                                <span class="truncate">{{ chain.name }}</span>
                            </button>
                        </div>
                    </div>

                    <button
                        @click="wallet.disconnect(); wallet.closeModal()"
                        class="w-full btn-secondary !border-rose-500/30 !text-rose-300 hover:!bg-rose-500/15"
                    >
                        <LogOut class="h-4 w-4" />
                        Disconnect Wallet ({{ shortenAddress(wallet.address.value) }})
                    </button>
                </div>
            </div>
        </div>
    </transition>
</template>
