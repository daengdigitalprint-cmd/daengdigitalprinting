<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';

interface Props {
    endTime: Date;
}

const props = defineProps<Props>();

const timeLeft = ref({
    hours: 0,
    minutes: 0,
    seconds: 0
});

let timer: ReturnType<typeof setInterval>;

const calculateTimeLeft = () => {
    const now = new Date().getTime();
    const end = new Date(props.endTime).getTime();
    const difference = end - now;

    if (difference > 0) {
        const hours = Math.floor(difference / (1000 * 60 * 60));
        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((difference % (1000 * 60)) / 1000);

        timeLeft.value = { hours, minutes, seconds };
    } else {
        timeLeft.value = { hours: 0, minutes: 0, seconds: 0 };
        clearInterval(timer);
    }
};

const formatTime = (time: number) => {
    return time.toString().padStart(2, '0');
};

onMounted(() => {
    calculateTimeLeft();
    timer = setInterval(calculateTimeLeft, 1000);
});

onUnmounted(() => {
    if (timer) {
        clearInterval(timer);
    }
});
</script>

<template>
    <div class="flex items-center space-x-2">
        <!-- Modern Timer -->
        <div class="flex items-center space-x-2">
            <!-- Hours -->
            <div class="relative group">
                <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 shadow-lg border border-white/20 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                    <span class="font-mono text-lg font-bold text-gray-800 block">{{ formatTime(timeLeft.hours) }}</span>
                </div>
            </div>
            
            <!-- Separator -->
            <div class="flex flex-col items-center space-y-1">
                <div class="w-1 h-1 bg-gray-400 rounded-full"></div>
                <div class="w-1 h-1 bg-gray-400 rounded-full"></div>
            </div>
            
            <!-- Minutes -->
            <div class="relative group">
                <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 shadow-lg border border-white/20 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                    <span class="font-mono text-lg font-bold text-gray-800 block">{{ formatTime(timeLeft.minutes) }}</span>
                </div>
            </div>
            
            <!-- Separator -->
            <div class="flex flex-col items-center space-y-1">
                <div class="w-1 h-1 bg-gray-400 rounded-full"></div>
                <div class="w-1 h-1 bg-gray-400 rounded-full"></div>
            </div>
            
            <!-- Seconds -->
            <div class="relative group">
                <div class="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-2 shadow-lg border border-white/20 transform transition-all duration-300 group-hover:scale-105 group-hover:shadow-xl">
                    <span class="font-mono text-lg font-bold text-gray-800 block">{{ formatTime(timeLeft.seconds) }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Glassmorphism effect */
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

/* Hover effects */
.group:hover .bg-white\/90 {
    background-color: rgba(255, 255, 255, 0.95);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .text-lg {
        font-size: 0.875rem;
    }
    
    .px-3 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    .py-2 {
        padding-top: 0.375rem;
        padding-bottom: 0.375rem;
    }
}
</style> 
