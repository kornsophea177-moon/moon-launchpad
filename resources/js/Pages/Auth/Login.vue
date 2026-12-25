<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Rocket, LogIn, Sparkles } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

function fillDemo() {
    form.email = 'demo@moonlaunchpad.io';
    form.password = 'password123';
}

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <AppLayout>
        <Head title="Sign In" />

        <div class="mx-auto max-w-md px-4 py-16 sm:py-24">
            <div class="glass-card p-7 sm:p-8">
                <div class="text-center mb-6">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-moon-gradient shadow-glow mb-3">
                        <Rocket class="h-6 w-6 text-white -rotate-12" />
                    </div>
                    <h1 class="font-display text-2xl font-bold text-white">Welcome Back</h1>
                    <p class="mt-1 text-sm text-slate-400">Sign in to manage tokens, pools, and deployments.</p>
                </div>

                <!-- Demo Helper -->
                <button
                    type="button"
                    @click="fillDemo"
                    class="w-full mb-5 flex items-center justify-between rounded-xl border border-cyan-500/25 bg-cyan-500/10 px-3.5 py-2.5 text-xs text-cyan-200 transition hover:bg-cyan-500/15"
                >
                    <span class="flex items-center gap-1.5 font-medium">
                        <Sparkles class="h-3.5 w-3.5 text-cyan-300" />
                        Use Seeded Demo Account
                    </span>
                    <span class="font-mono text-[11px] text-cyan-300/80">Fill →</span>
                </button>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="input-label">Email Address</label>
                        <input v-model="form.email" type="email" required autocomplete="email" class="input-field" placeholder="you@example.com" />
                        <p v-if="form.errors.email" class="mt-1 text-xs text-rose-400">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label class="input-label">Password</label>
                        <input v-model="form.password" type="password" required autocomplete="current-password" class="input-field" placeholder="••••••••" />
                        <p v-if="form.errors.password" class="mt-1 text-xs text-rose-400">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-slate-400 cursor-pointer">
                        <input v-model="form.remember" type="checkbox" class="rounded border-white/20 bg-obsidian-900 text-moon-violet focus:ring-moon-violet" />
                        Keep me signed in
                    </label>

                    <button type="submit" :disabled="form.processing" class="btn-primary w-full !py-3">
                        <LogIn class="h-4 w-4" />
                        {{ form.processing ? 'Signing in...' : 'Sign In' }}
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-400">
                    New to Moon Launchpad?
                    <Link href="/register" class="font-semibold text-cyan-300 hover:text-cyan-200">Create an account</Link>
                </p>
            </div>
        </div>
    </AppLayout>
</template>
