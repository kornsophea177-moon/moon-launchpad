<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    allocations: {
        type: Array,
        default: () => [],
    },
});

const hoveredIndex = ref(null);
const radius = 64;
const circumference = 2 * Math.PI * radius;

const segments = computed(() => {
    let offset = 0;
    return props.allocations.map((item, idx) => {
        const pct = Math.max(0, Number(item.percentage || 0));
        const dash = (pct / 100) * circumference;
        const seg = {
            ...item,
            idx,
            pct,
            dasharray: `${dash} ${circumference - dash}`,
            dashoffset: -offset,
        };
        offset += dash;
        return seg;
    });
});

const totalPct = computed(() =>
    props.allocations.reduce((sum, a) => sum + Number(a.percentage || 0), 0)
);

const activeItem = computed(() =>
    hoveredIndex.value !== null ? segments.value[hoveredIndex.value] : null
);
</script>

<template>
    <div class="flex flex-col sm:flex-row items-center gap-6">
        <!-- SVG Donut -->
        <div class="relative h-44 w-44 shrink-0">
            <svg viewBox="0 0 160 160" class="h-full w-full -rotate-90">
                <circle
                    cx="80"
                    cy="80"
                    :r="radius"
                    fill="none"
                    stroke="rgba(255,255,255,0.06)"
                    stroke-width="20"
                />
                <circle
                    v-for="seg in segments"
                    :key="seg.idx"
                    cx="80"
                    cy="80"
                    :r="radius"
                    fill="none"
                    :stroke="seg.color || '#7C3AED'"
                    :stroke-width="hoveredIndex === seg.idx ? 24 : 20"
                    :stroke-dasharray="seg.dasharray"
                    :stroke-dashoffset="seg.dashoffset"
                    class="transition-all duration-200 cursor-pointer"
                    @mouseenter="hoveredIndex = seg.idx"
                    @mouseleave="hoveredIndex = null"
                />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-4">
                <span class="font-display text-2xl font-bold text-white">
                    {{ activeItem ? `${activeItem.pct}%` : `${Math.round(totalPct)}%` }}
                </span>
                <span class="text-[11px] text-slate-400 truncate max-w-[100px]">
                    {{ activeItem ? activeItem.label : 'Allocated' }}
                </span>
            </div>
        </div>

        <!-- Legend -->
        <div class="flex-1 w-full space-y-2.5">
            <div
                v-for="seg in segments"
                :key="seg.idx"
                @mouseenter="hoveredIndex = seg.idx"
                @mouseleave="hoveredIndex = null"
                :class="[
                    'flex items-center justify-between rounded-xl px-3 py-2 text-sm transition cursor-default',
                    hoveredIndex === seg.idx ? 'bg-white/[0.06]' : 'hover:bg-white/[0.04]',
                ]"
            >
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="h-3 w-3 rounded-full shrink-0" :style="{ backgroundColor: seg.color || '#7C3AED' }" />
                    <span class="text-slate-200 truncate">{{ seg.label }}</span>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span v-if="seg.vesting_months > 0" class="text-[11px] text-slate-500">
                        {{ seg.vesting_months }}mo vest
                    </span>
                    <span class="font-mono font-semibold text-white">{{ seg.pct }}%</span>
                </div>
            </div>
        </div>
    </div>
</template>
