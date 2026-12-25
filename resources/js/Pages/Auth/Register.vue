<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Rocket, UserPlus, Wallet } from 'lucide-vue-next';
import { useWallet } from '@/composables/useWallet';
import AppLayout from '@/Layouts/AppLayout.vue';

const wallet = useWallet();

const form = useForm({
    name: '',
    email: '',
    wallet_address: wallet.address.value || '',
    password: '',
    password_confirmation: '',
});

function useConnectedWallet() {
    if (wallet.address.value) {
        form.wallet_address = wallet.address.value;
    } else {
        wallet.openModal();
    }
}

function submit() {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <AppLayout>
        <Head title="Create Account" />

        <div class="mx-auto max-w-md px-4 py-14 sm:py-20">
            <div class="glass-card p-7 sm:p-8">
                <div class="text-center mb-6">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-moon-gradient shadow-glow mb-3">
                        <Rocket class="h-6 w-6 text-white -rotate-12" />
                    </div>
                    <h1 class="font-display text-2xl font-bold text-white">Create Your Builder Account</h1>
                    <p class="mt-1 text-sm text-slate-400">Launch ERC-20 tokens and track presale pools.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="input-label">Display Name</label>
                        <input v-model="form.name" type="text" required class="input-field" placeholder="Satoshi Builder" />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-rose-400">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="input-label">Email Address</label>
                        <input v-model="form.email" type="email" required class="input-field" placeholder="you@example.com" />
                        <p v-if="form.errors.email" class="mt-1 text-xs text-rose-400">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label class="input-label">EVM Wallet Address (Optional)</label>
                            <button type="button" @click="useConnectedWallet" class="text-[11px] text-cyan-300 hover:text-cyan-200 flex items-center gap-1 mb-1">
                                <Wallet class="h-3 w-3" />
                                {{ wallet.address.value ? 'Use Connected' : 'Connect' }}
                            </button>
                        </div>
                        <input v-model="form.wallet_address" type="text" class="input-field font-mono text-xs" placeholder="0x..." />
                        <p v-if="form.errors.wallet_address" class="mt-1 text-xs text-rose-400">{{ form.errors.wallet_address }}</p>
                    </div>

                    <div>
                        <label class="input-label">Password</label>
                        <input v-model="form.password" type="password" required class="input-field" placeholder="Minimum 8 characters" />
                        <p v-if="form.errors.password" class="mt-1 text-xs text-rose-400">{{ form.errors.password }}</p>
                    </div>

                    <div>
                        <label class="input-label">Confirm Password</label>
                        <input v-model="form.password_confirmation" type="password" required class="input-field" placeholder="Repeat password" />
                    </div>

                    <button type="submit" :disabled="form.processing" class="btn-primary w-full !py-3">
                        <UserPlus class="h-4 w-4" />
                        {{ form.processing ? 'Creating Account...' : 'Create Account' }}
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-400">
                    Already have an account?
                    <Link href="/login" class="font-semibold text-cyan-300 hover:text-cyan-200">Sign In</Link>
                </p>
            </div>
        </div>
    </AppLayout>
</template>
