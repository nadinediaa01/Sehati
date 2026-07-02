<template>
    <article
        dir="rtl"
        class="relative grid min-h-[212px] grid-cols-[minmax(112px,0.9fr)_minmax(0,1fr)] overflow-hidden rounded-[28px] border border-[#E9D5FF] bg-gradient-to-br from-[#F1E9FF] via-[#FAF7FF] to-white p-4 shadow-[0_16px_38px_rgba(11,31,77,0.08)]"
    >
        <!-- Expected production asset when available: /assets/images/home/doctor-educator-3d.png -->
        <div class="relative z-10 self-end justify-self-center h-[172px] w-[128px]" aria-hidden="true">
            <span class="absolute bottom-0 left-1/2 h-[96px] w-[96px] -translate-x-1/2 rounded-t-[34px] rounded-b-2xl bg-gradient-to-br from-white to-[#EAF3FF] shadow-inner"></span>
            <span class="absolute bottom-[24px] left-1/2 h-12 w-3 -translate-x-1/2 rounded-full bg-gradient-to-b from-[#0EA5E9] to-[#0B1F4D]"></span>
            <span class="absolute left-1/2 top-3 h-[58px] w-[52px] -translate-x-1/2 rounded-[45%] bg-gradient-to-br from-[#FFD2A8] to-[#F1A06C] shadow-[inset_-5px_-3px_8px_rgba(137,56,26,0.14)]"></span>
            <span class="absolute left-1/2 top-0 h-8 w-[62px] -translate-x-1/2 rounded-t-full rounded-b-[18px] bg-gradient-to-br from-[#2B1A13] to-[#6B351E]"></span>
            <span class="absolute left-1/2 top-[42px] h-1.5 w-7 -translate-x-1/2 rounded-full border-x-[3px] border-[#18223A]"></span>
            <span class="absolute left-1/2 top-[54px] h-2 w-5 -translate-x-1/2 rounded-b-full border-b-[3px] border-[#8F2E2E]"></span>
            <span class="absolute right-0 top-[70px] grid h-8 w-10 place-items-center rounded-full bg-white text-sm font-black text-[#7C3AED] shadow-[0_8px_18px_rgba(124,58,237,0.14)]">•••</span>
        </div>

        <div class="relative z-10 grid content-center gap-3">
            <h2 class="text-[22px] font-black leading-tight text-[#7C3AED]">
                المثقف الصحي
                <span aria-hidden="true">🎓</span>
            </h2>
            <p class="text-[16px] font-black leading-8 text-[#0B1F4D]">
                لدينا إجابة لكل سؤال<br>
                واستفسار عن صحتك<br>
                ونمط حياتك
            </p>
            <button
                type="button"
                class="inline-flex min-h-12 w-full max-w-[168px] items-center justify-center gap-2 rounded-full bg-gradient-to-br from-[#7C3AED] to-[#A78BFA] px-5 text-sm font-black text-white shadow-[0_12px_24px_rgba(124,58,237,0.24)] transition active:scale-95"
                @click="$emit('ask')"
            >
                <span>اسأل الآن</span>
                <svg class="h-5 w-5 fill-none stroke-current stroke-[2.4]" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01"/>
                </svg>
            </button>
        </div>
    </article>
</template>

<script setup>
defineEmits(['ask']);
</script>
