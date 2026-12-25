<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
});

const meta = computed(() => {
    const map = {
        live: { label: 'Live', classes: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', dot: 'bg-emerald-400 animate-pulse' },
        presale: { label: 'Presale', classes: 'bg-violet-500/15 text-violet-300 border-violet-500/30', dot: 'bg-violet-400 animate-pulse' },
        active: { label: 'Active', classes: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', dot: 'bg-emerald-400 animate-pulse' },
        upcoming: { label: 'Upcoming', classes: 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30', dot: 'bg-cyan-400' },
        deployed: { label: 'Deployed', classes: 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30', dot: 'bg-indigo-400' },
        filled: { label: 'Filled', classes: 'bg-amber-500/15 text-amber-300 border-amber-500/30', dot: 'bg-amber-400' },
        finalized: { label: 'Finalized', classes: 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30', dot: 'bg-emerald-400' },
        draft: { label: 'Draft', classes: 'bg-slate-500/15 text-slate-300 border-slate-500/30', dot: 'bg-slate-400' },
        ended: { label: 'Ended', classes: 'bg-rose-500/15 text-rose-300 border-rose-500/30', dot: 'bg-rose-400' },
    };
    return map[props.status] || { label: props.status, classes: 'bg-slate-500/15 text-slate-300 border-slate-500/30', dot: 'bg-slate-400' };
});
</script>

<template>
    <span :class="['inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide', meta.classes]">
        <span :class="['h-1.5 w-1.5 rounded-full', meta.dot]" />
        {{ meta.label }}
    </span>
</template>
