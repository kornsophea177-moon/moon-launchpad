<script setup>
import { ref } from 'vue';
import { Code2, Copy, Check, Download } from 'lucide-vue-next';
import { useToast } from '@/composables/useToast';

const props = defineProps({
    code: {
        type: String,
        default: '',
    },
    filename: {
        type: String,
        default: 'MoonToken.sol',
    },
    downloadUrl: {
        type: String,
        default: null,
    },
    maxHeight: {
        type: String,
        default: '440px',
    },
});

const copied = ref(false);
const toast = useToast();

async function copyCode() {
    await navigator.clipboard.writeText(props.code || '');
    copied.value = true;
    toast.success('Solidity contract copied to clipboard!');
    setTimeout(() => { copied.value = false; }, 1800);
}

function downloadLocal() {
    if (props.downloadUrl) {
        window.location.href = props.downloadUrl;
        return;
    }
    const blob = new Blob([props.code || ''], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = props.filename;
    a.click();
    URL.revokeObjectURL(url);
}
</script>

<template>
    <div class="overflow-hidden rounded-2xl border border-white/10 bg-[#050811]">
        <div class="flex items-center justify-between gap-2 border-b border-white/[0.07] bg-obsidian-850/90 px-4 py-2.5">
            <div class="flex items-center gap-2 text-xs font-mono text-slate-300">
                <Code2 class="h-4 w-4 text-moon-cyan" />
                <span>{{ filename }}</span>
                <span class="hidden sm:inline rounded bg-emerald-500/15 px-1.5 py-0.5 text-[10px] font-sans font-semibold text-emerald-300">
                    Solidity ^0.8.20
                </span>
            </div>
            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    @click="copyCode"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-slate-200 transition hover:bg-white/10"
                >
                    <Check v-if="copied" class="h-3.5 w-3.5 text-emerald-400" />
                    <Copy v-else class="h-3.5 w-3.5" />
                    {{ copied ? 'Copied' : 'Copy' }}
                </button>
                <button
                    type="button"
                    @click="downloadLocal"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-moon-cyan/30 bg-moon-cyan/10 px-2.5 py-1 text-xs text-cyan-200 transition hover:bg-moon-cyan/20"
                >
                    <Download class="h-3.5 w-3.5" />
                    .sol
                </button>
            </div>
        </div>
        <pre
            class="overflow-auto p-4 font-mono text-[12.5px] leading-relaxed text-slate-200"
            :style="{ maxHeight }"
        ><code>{{ code }}</code></pre>
    </div>
</template>
