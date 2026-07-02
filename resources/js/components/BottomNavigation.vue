<template>
    <nav
        dir="rtl"
        class="fixed inset-x-3 bottom-3 z-[60] mx-auto grid min-h-[94px] max-w-[928px] grid-cols-5 items-end gap-1 rounded-t-[28px] rounded-b-[20px] border border-[#E5E7EB] bg-white/95 px-2 pb-2 pt-3 shadow-[0_-10px_38px_rgba(11,31,77,0.12)] backdrop-blur-md"
        aria-label="التنقل الرئيسي"
    >
        <button
            v-for="item in navItems"
            :key="item.key"
            type="button"
            class="relative grid min-w-0 justify-items-center gap-1 bg-transparent p-0 font-black leading-tight transition active:scale-95"
            :class="item.key === 'report' ? '-top-8 text-white' : item.active ? 'text-[#12BFA5]' : 'text-[#6B7280]'"
            @click="handleClick(item)"
        >
            <template v-if="item.key === 'report'">
                <span class="relative grid h-[78px] w-[78px] place-items-center rounded-full border-[5px] border-white bg-[#DC2626] shadow-[0_14px_30px_rgba(220,38,38,0.32)]">
                    <span class="absolute inset-0 animate-ping rounded-full bg-[#DC2626]/25"></span>
                    <svg class="relative h-10 w-10 fill-none stroke-current stroke-[2.2]" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 2.8 20h18.4Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01"/>
                    </svg>
                    <strong class="absolute bottom-3 text-sm font-black">إبلاغ</strong>
                </span>
            </template>

            <template v-else>
                <span
                    class="grid h-9 w-9 place-items-center rounded-full"
                    :class="item.active ? 'bg-[#12BFA5] text-white shadow-[0_8px_18px_rgba(18,191,165,0.24)]' : 'text-[#6B7280]'"
                    aria-hidden="true"
                >
                    <svg class="h-6 w-6 fill-none stroke-current stroke-[2.3]" viewBox="0 0 24 24">
                        <template v-if="item.icon === 'home'">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10v10h14V10"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20v-6h6v6"/>
                        </template>
                        <template v-else-if="item.icon === 'users'">
                            <circle cx="9" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 21c1.6-4.8 4.2-7 7-7s5.4 2.2 7 7"/>
                            <circle cx="17" cy="9" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 15c2.7.5 4.8 2.6 6 6"/>
                        </template>
                        <template v-else-if="item.icon === 'map-pin'">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </template>
                        <template v-else>
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21c1.8-5 5-7 8-7s6.2 2 8 7"/>
                        </template>
                    </svg>
                </span>
                <span class="text-[12px] sm:text-sm">{{ item.label }}</span>
                <small v-if="item.caption" class="text-[9px] font-extrabold text-[#6B7280] sm:text-[10px]">{{ item.caption }}</small>
                <span v-if="item.active" class="h-0.5 w-11 rounded-full bg-[#12BFA5]"></span>
            </template>
        </button>
    </nav>
</template>

<script setup>
const emit = defineEmits(['navigate', 'report']);

const navItems = [
    { key: 'profile', label: 'حسابي', icon: 'user', view: 'profile' },
    { key: 'health-guide', label: 'دليلي صحي', caption: 'أقرب المراكز', icon: 'map-pin', view: 'health-guide' },
    { key: 'report', label: 'إبلاغ' },
    { key: 'community', label: 'المجتمع', icon: 'users', view: 'community' },
    { key: 'home', label: 'الرئيسية', icon: 'home', view: 'home', active: true },
];

function handleClick(item) {
    if (item.key === 'report') {
        emit('report');
        return;
    }

    emit('navigate', item.view);
}
</script>
