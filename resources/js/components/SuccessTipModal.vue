<template>
    <Teleport to="body">
        <transition name="success-tip-overlay">
            <div
                v-if="modelValue"
                class="success-tip-overlay fixed inset-0 z-[80] flex items-center justify-center bg-slate-950/35 px-5 py-8 font-['Cairo'] backdrop-blur-md"
                dir="rtl"
                role="presentation"
                @click.self="close"
            >
                <transition name="success-tip-modal" appear>
                    <section
                        v-if="modelValue"
                        class="success-tip-card relative w-full max-w-[390px] overflow-hidden rounded-[2rem] bg-transparent px-6 pb-7 pt-8 text-center shadow-[0_28px_80px_rgba(15,46,70,0.28)] sm:max-w-[420px] sm:px-8"
                        role="dialog"
                        aria-modal="true"
                        :aria-labelledby="titleId"
                        :aria-describedby="messageId"
                    >
                        <div class="success-tip-illustration relative mx-auto mb-6 grid place-items-center">
                            <img :src="'/assets/images/agree.png'" alt="" aria-hidden="true">
                        </div>

                        <h2 :id="titleId" class="mb-4 text-[1.65rem] font-black leading-snug text-black">
                            {{ title }}
                        </h2>
                        <p :id="messageId" class="mx-auto mb-7 max-w-[18rem] text-base font-semibold leading-8 text-neutral-800">
                            {{ message }}
                        </p>

                        <button
                            ref="confirmButton"
                            type="button"
                            class="success-tip-button mx-auto flex min-h-[3.55rem] w-[82%] items-center justify-center rounded-[1.15rem] bg-gradient-to-l from-[#38C987] to-[#1FA56A] text-lg font-black text-white shadow-[0_16px_28px_rgba(31,165,106,0.28)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_18px_34px_rgba(31,165,106,0.34)] active:translate-y-0 active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-[#38C987]/25"
                            @click="close"
                        >
                            حسناً
                        </button>
                    </section>
                </transition>
            </div>
        </transition>
    </Teleport>
</template>

<script setup>
import { nextTick, ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'تمت إضافة النصيحة بنجاح!',
    },
    message: {
        type: String,
        default: 'سيتم عرض النصيحة في حال تم الموافقة عليها',
    },
});

const emit = defineEmits(['update:modelValue', 'close']);
const confirmButton = ref(null);
const titleId = `success-tip-title-${Math.random().toString(36).slice(2, 9)}`;
const messageId = `success-tip-message-${Math.random().toString(36).slice(2, 9)}`;

watch(
    () => props.modelValue,
    async (visible) => {
        if (visible) {
            await nextTick();
            confirmButton.value?.focus();
        }
    },
);

function close() {
    emit('update:modelValue', false);
    emit('close');
}
</script>

<style scoped>
.success-tip-card {
    background: url('/assets/images/messtip.png') center / cover no-repeat;
}

.success-tip-card > * {
    position: relative;
}

.success-tip-illustration {
    width: 11rem;
    height: 11rem;
    overflow: visible;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.success-tip-illustration img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 0.8rem 1.2rem rgba(10, 78, 157, 0.14));
}

.success-tip-overlay-enter-active,
.success-tip-overlay-leave-active {
    transition: opacity 180ms ease;
}

.success-tip-overlay-enter-from,
.success-tip-overlay-leave-to {
    opacity: 0;
}

.success-tip-modal-enter-active,
.success-tip-modal-leave-active {
    transition: opacity 200ms ease, transform 200ms ease;
}

.success-tip-modal-enter-from,
.success-tip-modal-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(0.5rem);
}
</style>
