<script setup>
import { CheckCircle2, AlertCircle, Info, X } from 'lucide-vue-next';
import { useToast } from '@/composables/useToast';

const { toasts, remove } = useToast();
</script>

<template>
    <div class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
        <transition-group
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-4 opacity-0 scale-95"
            enter-to-class="translate-y-0 opacity-100 scale-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="translate-x-4 opacity-0 scale-95"
        >
            <div
                v-for="item in toasts"
                :key="item.id"
                :class="[
                    'pointer-events-auto flex items-start gap-3 rounded-xl border px-4 py-3 shadow-2xl backdrop-blur-xl text-sm',
                    item.type === 'success' && 'bg-emerald-950/90 border-emerald-500/30 text-emerald-100',
                    item.type === 'error' && 'bg-rose-950/90 border-rose-500/30 text-rose-100',
                    item.type === 'info' && 'bg-obsidian-800/95 border-cyan-500/30 text-cyan-100',
                ]"
            >
                <CheckCircle2 v-if="item.type === 'success'" class="h-4 w-4 shrink-0 text-emerald-400 mt-0.5" />
                <AlertCircle v-else-if="item.type === 'error'" class="h-4 w-4 shrink-0 text-rose-400 mt-0.5" />
                <Info v-else class="h-4 w-4 shrink-0 text-cyan-400 mt-0.5" />
                <span class="flex-1 leading-snug">{{ item.message }}</span>
                <button @click="remove(item.id)" class="text-white/50 hover:text-white">
                    <X class="h-4 w-4" />
                </button>
            </div>
        </transition-group>
    </div>
</template>
