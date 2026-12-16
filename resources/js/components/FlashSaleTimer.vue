<script setup lang="ts">
import { computed } from 'vue';

// Hitung mundur ke waktu berakhir flash sale yang sebenarnya.
// `now` dikirim dari induk agar semua hitungan di section memakai detik yang sama.
interface Props {
    endTime: string | Date;
    now: number;
}

const props = defineProps<Props>();

const remaining = computed(() => Math.max(0, new Date(props.endTime).getTime() - props.now));

const parts = computed(() => {
    const total = Math.floor(remaining.value / 1000);
    return {
        days: Math.floor(total / 86400),
        hours: Math.floor((total % 86400) / 3600),
        minutes: Math.floor((total % 3600) / 60),
        seconds: total % 60,
    };
});

const pad = (n: number) => n.toString().padStart(2, '0');

const label = computed(() => {
    const p = parts.value;
    return p.days > 0
        ? `${p.days} hari ${p.hours} jam ${p.minutes} menit lagi`
        : `${p.hours} jam ${p.minutes} menit ${p.seconds} detik lagi`;
});
</script>

<template>
    <div class="flex items-center gap-1 font-mono text-sm font-bold" role="timer" :aria-label="`Berakhir dalam ${label}`">
        <template v-if="parts.days > 0">
            <span class="bg-white text-red-600 rounded-md px-1.5 py-1 tabular-nums whitespace-nowrap">{{ parts.days }} hari</span>
        </template>
        <span class="bg-white text-red-600 rounded-md px-1.5 py-1 tabular-nums">{{ pad(parts.hours) }}</span>
        <span class="text-white/80" aria-hidden="true">:</span>
        <span class="bg-white text-red-600 rounded-md px-1.5 py-1 tabular-nums">{{ pad(parts.minutes) }}</span>
        <span class="text-white/80" aria-hidden="true">:</span>
        <span class="bg-white text-red-600 rounded-md px-1.5 py-1 tabular-nums">{{ pad(parts.seconds) }}</span>
    </div>
</template>
