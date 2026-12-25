<script setup>
import { ref } from 'vue';
import { Copy, Check } from 'lucide-vue-next';
import { useToast } from '@/composables/useToast';

const props = defineProps({
    text: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        default: 'Copied to clipboard!',
    },
});

const copied = ref(false);
const toast = useToast();

async function handleCopy() {
    if (!props.text) return;
    await navigator.clipboard.writeText(props.text);
    copied.value = true;
    toast.success(props.label);
    setTimeout(() => { copied.value = false; }, 1800);
}
</script>

<template>
    <button
        type="button"
        @click.stop="handleCopy"
        class="inline-flex items-center gap-1 rounded-lg px-1.5 py-1 text-slate-400 transition hover:bg-white/10 hover:text-white"
        title="Copy"
    >
        <Check v-if="copied" class="h-3.5 w-3.5 text-emerald-400" />
        <Copy v-else class="h-3.5 w-3.5" />
        <slot />
    </button>
</template>
