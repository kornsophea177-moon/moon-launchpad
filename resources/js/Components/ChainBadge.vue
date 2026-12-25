<script setup>
defineProps({
    chain: {
        type: Object,
        required: true,
    },
    size: {
        type: String,
        default: 'sm',
    },
});
</script>

<template>
    <span
        v-if="chain"
        :class="[
            'inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.04] font-medium text-slate-200 whitespace-nowrap',
            size === 'xs' ? 'px-2 py-0.5 text-[10px]' : 'px-2.5 py-1 text-xs',
        ]"
    >
        <span
            class="rounded-full shrink-0"
            :class="size === 'xs' ? 'h-1.5 w-1.5' : 'h-2 w-2'"
            :style="{ backgroundColor: chain.badge_color || '#7C3AED' }"
        />
        <span>{{ chain.name }}</span>
        <span v-if="chain.is_testnet" class="text-[9px] uppercase text-amber-400">Test</span>
    </span>
</template>
