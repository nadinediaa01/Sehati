<template>
    <main dir="rtl" class="add-tip-screen">
        <button type="button" class="add-tip-back" aria-label="الرجوع" @click="$emit('back')">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 18 15 12 9 6"/>
            </svg>
        </button>

        <section class="add-tip-hero">
            <h1>إضافة نصيحة</h1>
            <p>
                أدخل تفاصيل النصيحة بشكل واضح وجذاب
            </p>
            <span class="add-tip-hero-flower" aria-hidden="true"></span>
        </section>

        <form class="add-tip-card" @submit.prevent="saveTip">
            <section class="add-tip-field">
                <label for="tip-title">
                    <span class="add-tip-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                        </svg>
                    </span>
                    <strong>عنوان النصيحة</strong>
                </label>
                <input
                    id="tip-title"
                    v-model.trim="form.title"
                    type="text"
                    placeholder="مثال: اشرب الماء بانتظام"
                    @input="errors.title = ''"
                >
                <small v-if="errors.title">{{ errors.title }}</small>
            </section>

            <section class="add-tip-field">
                <label for="tip-description">
                    <span class="add-tip-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M7 3h7l5 5v13H7z"/>
                            <path d="M14 3v5h5M10 13h6M10 17h6"/>
                        </svg>
                    </span>
                    <strong>وصف النصيحة</strong>
                </label>
                <div class="add-tip-textarea-wrap">
                    <textarea
                        id="tip-description"
                        v-model="form.description"
                        maxlength="500"
                        placeholder="اكتب وصفاً واضحاً ومفيداً للنصيحة..."
                        @input="errors.description = ''"
                    ></textarea>
                    <span>{{ descriptionCount }} / 500</span>
                </div>
                <small v-if="errors.description">{{ errors.description }}</small>
            </section>

            <section class="add-tip-field">
                <label>
                    <span class="add-tip-field-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <circle cx="8.5" cy="10.5" r="1.5"/>
                            <path d="m21 15-4.5-4.5L8 19"/>
                        </svg>
                    </span>
                    <strong>الصورة التوضيحية</strong>
                </label>

                <div
                    class="add-tip-upload"
                    :class="{ 'has-image': imagePreview }"
                    role="button"
                    tabindex="0"
                    @click="openImagePicker"
                    @keydown.enter.prevent="openImagePicker"
                    @keydown.space.prevent="openImagePicker"
                >
                    <button
                        v-if="imagePreview"
                        type="button"
                        class="add-tip-remove-image"
                        aria-label="إزالة الصورة"
                        @click.stop="removeImage"
                    >
                        ×
                    </button>

                    <img v-if="imagePreview" class="add-tip-preview" :src="imagePreview" alt="الصورة التوضيحية">

                    <template v-else>
                        <div class="add-tip-camera-illustration" aria-hidden="true">
                            <span class="plant plant-right"></span>
                            <span class="camera-body">
                                <span></span>
                            </span>
                            <span class="plant plant-left"></span>
                        </div>
                        <h2>أضف صورة توضيحية للنصيحة</h2>
                        <p>يمكنك التقاط صورة جديدة أو اختيار من معرض الصور</p>
                    </template>
                    <span class="add-tip-upload-hint">اضغط لإرفاق صورة</span>
                </div>
                <small v-if="errors.image">{{ errors.image }}</small>
            </section>

            <button type="submit" class="add-tip-submit">
                <span>إضافة نصيحة</span>
            </button>
        </form>

        <SuccessTipModal v-model="showSuccessModal" />

        <input ref="cameraInput" class="add-tip-hidden-input" type="file" accept="image/*" capture="environment" @change="handleImage">
        <input ref="galleryInput" class="add-tip-hidden-input" type="file" accept="image/*" @change="handleImage">

        <transition name="add-tip-picker">
            <div v-if="showImagePicker" class="add-tip-picker-overlay" @click.self="closeImagePicker">
                <section class="add-tip-picker" aria-label="اختيار مصدر الصورة">
                    <button type="button" @click="chooseCamera">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 8h4l2-3h4l2 3h4v11H4z"/>
                            <circle cx="12" cy="13" r="3"/>
                        </svg>
                        <span>التقاط صورة</span>
                    </button>
                    <button type="button" @click="chooseGallery">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <circle cx="8.5" cy="10.5" r="1.5"/>
                            <path d="m21 15-4.5-4.5L8 19"/>
                        </svg>
                        <span>اختيار من المعرض</span>
                    </button>
                    <button type="button" class="add-tip-picker-cancel" @click="closeImagePicker">إلغاء</button>
                </section>
            </div>
        </transition>
    </main>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import SuccessTipModal from './components/SuccessTipModal.vue';

defineEmits(['back']);

const form = reactive({
    title: '',
    description: '',
    image: null,
});

const errors = reactive({
    title: '',
    description: '',
    image: '',
});

const imagePreview = ref('');
const showSuccessModal = ref(false);
const showImagePicker = ref(false);
const cameraInput = ref(null);
const galleryInput = ref(null);
const descriptionCount = computed(() => form.description.length);

function openImagePicker() {
    showImagePicker.value = true;
}

function closeImagePicker() {
    showImagePicker.value = false;
}

function chooseCamera() {
    closeImagePicker();
    cameraInput.value?.click();
}

function chooseGallery() {
    closeImagePicker();
    galleryInput.value?.click();
}

async function handleImage(event) {
    const [file] = event.target.files || [];
    if (!file) {
        return;
    }

    const isValidRatio = await hasTwoToOneRatio(file);

    if (!isValidRatio) {
        removeImage();
        errors.image = 'يجب أن تكون أبعاد الصورة بنسبة 2:1 حتى تتمكن من إرفاقها.';
        event.target.value = '';
        return;
    }

    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
    }

    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
    errors.image = '';
    event.target.value = '';
}

function hasTwoToOneRatio(file) {
    return new Promise((resolve) => {
        const imageUrl = URL.createObjectURL(file);
        const image = new Image();

        image.onload = () => {
            const ratio = image.naturalWidth / image.naturalHeight;
            URL.revokeObjectURL(imageUrl);
            resolve(Math.abs(ratio - 2) <= 0.01);
        };

        image.onerror = () => {
            URL.revokeObjectURL(imageUrl);
            resolve(false);
        };

        image.src = imageUrl;
    });
}

function removeImage() {
    if (imagePreview.value) {
        URL.revokeObjectURL(imagePreview.value);
    }

    imagePreview.value = '';
    form.image = null;
    errors.image = 'إرفاق صورة مطلوب';
}

function saveTip() {
    errors.title = form.title ? '' : 'عنوان النصيحة مطلوب';
    errors.description = form.description.trim() ? '' : 'وصف النصيحة مطلوب';
    errors.image = form.image ? '' : 'إرفاق صورة مطلوب';

    if (errors.title || errors.description || errors.image) {
        showSuccessModal.value = false;
        return;
    }

    queueTipForApproval();
    showSuccessModal.value = true;
}

function queueTipForApproval() {
    const message = [
        'طلب موافقة على نصيحة صحية جديدة',
        '',
        `عنوان النصيحة: ${form.title}`,
        '',
        `وصف النصيحة: ${form.description.trim()}`,
        '',
        `الصورة التوضيحية: ${form.image?.name || 'مرفقة داخل النموذج'}`,
        '',
        'يرجى مراجعة النصيحة والموافقة عليها.'
    ].join('\n');

    const pendingTips = JSON.parse(window.localStorage.getItem('sehatna_pending_tip_approvals') || '[]');
    pendingTips.push({
        phone: '970595521236',
        title: form.title,
        description: form.description.trim(),
        imageName: form.image?.name || '',
        message,
        createdAt: new Date().toISOString(),
    });
    window.localStorage.setItem('sehatna_pending_tip_approvals', JSON.stringify(pendingTips));
}
</script>

<style scoped>
.add-tip-screen {
    position: relative;
    isolation: isolate;
    min-height: 100svh;
    overflow: hidden auto;
    background: url('/assets/images/addtip.png') center top / cover no-repeat;
    color: #0a4e9d;
    font-family: 'Cairo', sans-serif;
    padding: max(1rem, env(safe-area-inset-top)) 1.2rem max(1.6rem, env(safe-area-inset-bottom));
}

.add-tip-screen * {
    box-sizing: border-box;
}

.add-tip-bg-curve {
    position: absolute;
    inset-block-start: -12rem;
    inset-inline-start: -10rem;
    z-index: -2;
    width: 28rem;
    height: 34rem;
    border-radius: 0 0 999px 0;
    background: rgba(255, 255, 255, 0.82);
    transform: rotate(-8deg);
}

.add-tip-faucet {
    position: absolute;
    inset-block-start: 4.8rem;
    inset-inline-end: -2.7rem;
    z-index: -1;
    width: min(16.5rem, 54vw);
    opacity: 0.9;
    mix-blend-mode: multiply;
    pointer-events: none;
}

.add-tip-leaves {
    position: absolute;
    z-index: -1;
    pointer-events: none;
}

.add-tip-leaves span {
    position: absolute;
    width: 2.8rem;
    height: 1.3rem;
    border-radius: 100% 0 100% 0;
    background: linear-gradient(135deg, #2d8f31, #9ddd52);
    box-shadow: inset -0.28rem 0.08rem 0.45rem rgba(255, 255, 255, 0.28);
    transform-origin: right center;
}

.add-tip-leaves-top {
    inset-block-start: 0;
    inset-inline-start: 0;
    width: 8.5rem;
    height: 7.5rem;
}

.add-tip-leaves-top span:nth-child(1) { inset: 0.2rem auto auto 0.1rem; transform: rotate(18deg); }
.add-tip-leaves-top span:nth-child(2) { inset: 1.9rem auto auto 1.3rem; transform: rotate(-24deg) scale(0.9); }
.add-tip-leaves-top span:nth-child(3) { inset: 3.1rem auto auto -0.2rem; transform: rotate(38deg) scale(0.85); }
.add-tip-leaves-top span:nth-child(4) { inset: 0.1rem auto auto 4rem; transform: rotate(-12deg) scale(0.78); }

.add-tip-leaves-bottom {
    inset-block-end: 0.5rem;
    inset-inline-end: 0.1rem;
    width: 8rem;
    height: 7rem;
}

.add-tip-leaves-bottom span:nth-child(1) { inset: 2.2rem 0 auto auto; transform: rotate(-28deg) scale(0.9); }
.add-tip-leaves-bottom span:nth-child(2) { inset: 3.8rem 1.6rem auto auto; transform: rotate(18deg) scale(0.75); }
.add-tip-leaves-bottom span:nth-child(3) { inset: 5rem -0.5rem auto auto; transform: rotate(-48deg) scale(0.82); }

.add-tip-wave {
    position: absolute;
    inset-inline: -12%;
    inset-block-end: -2.6rem;
    z-index: -1;
    height: 7.5rem;
    border-radius: 50% 50% 0 0;
    background:
        radial-gradient(circle at 72% 22%, rgba(255, 255, 255, 0.85) 0 0.35rem, transparent 0.38rem),
        radial-gradient(circle at 79% 33%, rgba(22, 132, 232, 0.35) 0 0.22rem, transparent 0.25rem),
        linear-gradient(180deg, rgba(234, 246, 255, 0.2), rgba(22, 132, 232, 0.2));
    box-shadow: inset 0 1rem 2rem rgba(22, 132, 232, 0.16);
}

.add-tip-bubbles {
    position: absolute;
    inset-inline-end: 0.6rem;
    inset-block-end: 7rem;
    z-index: -1;
    width: 5rem;
    height: 7rem;
    pointer-events: none;
}

.add-tip-bubbles span {
    position: absolute;
    border: 2px solid rgba(22, 132, 232, 0.32);
    border-radius: 999px;
}

.add-tip-bubbles span:nth-child(1) { width: 0.8rem; height: 0.8rem; inset: 0.2rem 1.2rem auto auto; }
.add-tip-bubbles span:nth-child(2) { width: 0.45rem; height: 0.45rem; inset: 2rem 0.1rem auto auto; }
.add-tip-bubbles span:nth-child(3) { width: 1rem; height: 1rem; inset: 3.7rem 1.6rem auto auto; }
.add-tip-bubbles span:nth-child(4) { width: 0.55rem; height: 0.55rem; inset: 5.4rem 0.6rem auto auto; }

.add-tip-back {
    position: absolute;
    inset-block-start: max(1rem, env(safe-area-inset-top));
    inset-inline-start: 1.15rem;
    z-index: 4;
    display: grid;
    width: 3.75rem;
    height: 3.75rem;
    place-items: center;
    border: 1px solid rgba(255, 255, 255, 0.72);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.74);
    color: #0b63c7;
    cursor: pointer;
    box-shadow: 0 0.9rem 1.75rem rgba(11, 99, 199, 0.12);
    backdrop-filter: blur(10px);
}

.add-tip-back svg {
    width: 1.8rem;
    height: 1.8rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.6;
}

.add-tip-hero {
    display: grid;
    justify-items: center;
    gap: 0.55rem;
    padding-block: 4.1rem 1rem;
    text-align: center;
}

.add-tip-hero h1 {
    margin: 0;
    color: #0a4e9d;
    font-size: clamp(1.75rem, 9vw, 2.65rem);
    font-weight: 900;
    line-height: 1.15;
}

.add-tip-hero p {
    margin: 0;
    color: #5c7490;
    font-size: clamp(0.86rem, 3.8vw, 1.05rem);
    font-weight: 700;
    line-height: 1.7;
}

.add-tip-hero-flower {
    position: relative;
    display: block;
    width: 2.15rem;
    height: 1.1rem;
    margin-top: -0.2rem;
}

.add-tip-hero-flower::before,
.add-tip-hero-flower::after {
    position: absolute;
    content: '';
    border-radius: 100% 0 100% 0;
    background: linear-gradient(135deg, #63c878, #b8e8c6);
    box-shadow: 0 0.25rem 0.55rem rgba(99, 200, 120, 0.22);
}

.add-tip-hero-flower::before {
    inset-inline-start: 0.25rem;
    width: 1.25rem;
    height: 0.58rem;
    transform: rotate(-36deg);
}

.add-tip-hero-flower::after {
    inset-inline-end: 0.2rem;
    inset-block-start: 0.35rem;
    width: 1.15rem;
    height: 0.55rem;
    transform: rotate(24deg);
}

.add-tip-card {
    display: grid;
    gap: 1rem;
    width: 100%;
    max-width: 42rem;
    margin-inline: auto;
    border: 1px solid rgba(255, 255, 255, 0.72);
    border-radius: 1.55rem;
    background: rgba(255, 255, 255, 0.82);
    box-shadow: 0 0.85rem 2rem rgba(11, 99, 199, 0.08);
    padding: clamp(1rem, 4vw, 1.55rem);
}

.add-tip-field {
    display: grid;
    gap: 0.62rem;
}

.add-tip-field label {
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    gap: 0.55rem;
    color: #0a4e9d;
    font-size: clamp(0.95rem, 4.2vw, 1.16rem);
    font-weight: 900;
}

.add-tip-field-icon {
    display: grid;
    width: 2.2rem;
    height: 2.2rem;
    place-items: center;
    border-radius: 999px;
    background: #dcefff;
    color: #1684e8;
}

.add-tip-field-icon svg {
    width: 1.12rem;
    height: 1.12rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.15;
}

.add-tip-field input,
.add-tip-field textarea {
    width: 100%;
    border: 1px solid #cfe0ef;
    border-radius: 1.25rem;
    background: rgba(255, 255, 255, 0.92);
    color: #0a4e9d;
    font: inherit;
    font-size: 1rem;
    font-weight: 800;
    outline: none;
    text-align: right;
    transition:
        border-color 170ms ease,
        box-shadow 170ms ease,
        background 170ms ease;
}

.add-tip-field input {
    min-height: 3.85rem;
    padding: 1rem 1.15rem;
}

.add-tip-field textarea {
    min-height: 8.8rem;
    resize: vertical;
    padding: 1.1rem 1.15rem 2.4rem;
}

.add-tip-field input::placeholder,
.add-tip-field textarea::placeholder {
    color: #91a8c1;
}

.add-tip-field input:focus,
.add-tip-field textarea:focus {
    border-color: #1684e8;
    background: #ffffff;
    box-shadow: 0 0 0 0.28rem rgba(22, 132, 232, 0.12);
}

.add-tip-field small {
    color: #dc2626;
    font-size: 0.82rem;
    font-weight: 800;
}

.add-tip-textarea-wrap {
    position: relative;
}

.add-tip-textarea-wrap span {
    position: absolute;
    inset-inline-start: 1rem;
    inset-block-end: 0.85rem;
    color: #7c99b8;
    font-size: 0.92rem;
    font-weight: 800;
}

.add-tip-upload {
    position: relative;
    display: grid;
    justify-items: center;
    gap: 0.52rem;
    overflow: hidden;
    min-height: 16.5rem;
    border: 1px solid rgba(151, 200, 248, 0.8);
    border-radius: 1.35rem;
    background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.88), rgba(234, 246, 255, 0.72)),
        rgba(255, 255, 255, 0.78);
    padding: 1.05rem 0.8rem 0.85rem;
    text-align: center;
    transition:
        border-color 170ms ease,
        box-shadow 170ms ease,
        transform 170ms ease;
}

.add-tip-upload:hover,
.add-tip-upload:focus-within {
    border-color: #1684e8;
    box-shadow: 0 0.85rem 1.8rem rgba(22, 132, 232, 0.11);
}

.add-tip-upload:focus-visible {
    outline: 3px solid rgba(22, 132, 232, 0.22);
    outline-offset: 3px;
}

.add-tip-camera-illustration {
    position: relative;
    display: grid;
    width: 10rem;
    max-width: 86%;
    height: 4.9rem;
    place-items: center;
}

.camera-body {
    position: relative;
    display: grid;
    width: 4.8rem;
    height: 3.15rem;
    place-items: center;
    border: 0.18rem solid #9ccbf9;
    border-radius: 0.78rem;
    background: #dcefff;
    color: #0b63c7;
}

.camera-body::before {
    content: '';
    position: absolute;
    inset-block-start: -0.65rem;
    width: 1.9rem;
    height: 0.75rem;
    border: 0.18rem solid #9ccbf9;
    border-bottom: 0;
    border-radius: 0.7rem 0.7rem 0 0;
    background: #dcefff;
}

.camera-body::after {
    content: '';
    position: absolute;
    inset-inline-end: 0.75rem;
    inset-block-start: 0.75rem;
    width: 0.7rem;
    height: 0.35rem;
    border-radius: 999px;
    background: #8abff6;
}

.camera-body span {
    width: 1.55rem;
    height: 1.55rem;
    border: 0.28rem solid #ffffff;
    border-radius: 999px;
    background: radial-gradient(circle at 35% 30%, #ffffff 0 0.35rem, #1684e8 0.38rem, #0759b8 100%);
    box-shadow: 0 0.2rem 0.7rem rgba(11, 99, 199, 0.2);
}

.plant {
    position: absolute;
    inset-block-end: 0.35rem;
    width: 2.45rem;
    height: 2.8rem;
}

.plant::before,
.plant::after {
    content: '';
    position: absolute;
    width: 1.75rem;
    height: 0.75rem;
    border-radius: 100% 0 100% 0;
    background: linear-gradient(135deg, #63c878, #a7e3bc);
}

.plant-right {
    inset-inline-end: 0;
}

.plant-left {
    inset-inline-start: 0;
    transform: scaleX(-1);
}

.plant::before { inset: 0.55rem 0.2rem auto auto; transform: rotate(-42deg); }
.plant::after { inset: 1.7rem 0.5rem auto auto; transform: rotate(-12deg) scale(0.85); }

.add-tip-upload h2 {
    margin: 0;
    color: #0a4e9d;
    font-size: 0.95rem;
    font-weight: 900;
}

.add-tip-upload p {
    max-width: 20rem;
    margin: 0;
    color: #7c99b8;
    font-size: 0.78rem;
    font-weight: 800;
    line-height: 1.7;
}

.add-tip-hidden-input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.add-tip-upload-hint {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 2.15rem;
    padding-inline: 1rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.82);
    color: #0b63c7;
    font-size: 0.78rem;
    font-weight: 900;
    box-shadow: 0 0.45rem 1rem rgba(11, 99, 199, 0.08);
}

.add-tip-picker-overlay {
    position: fixed;
    inset: 0;
    z-index: 90;
    display: grid;
    place-items: end center;
    background: rgba(8, 32, 48, 0.34);
    padding: 1rem;
    backdrop-filter: blur(8px);
}

.add-tip-picker {
    display: grid;
    width: min(100%, 24rem);
    gap: 0.65rem;
    border: 1px solid rgba(255, 255, 255, 0.72);
    border-radius: 1.45rem;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 1.5rem 3rem rgba(10, 78, 157, 0.2);
    padding: 0.85rem;
}

.add-tip-picker button {
    display: inline-flex;
    min-height: 3.35rem;
    align-items: center;
    justify-content: center;
    gap: 0.55rem;
    border: 0;
    border-radius: 1rem;
    background: linear-gradient(180deg, #f4fbff, #ffffff);
    color: #0a4e9d;
    cursor: pointer;
    font: inherit;
    font-size: 0.95rem;
    font-weight: 900;
    box-shadow: inset 0 0 0 1px rgba(168, 205, 246, 0.7);
}

.add-tip-picker button svg {
    width: 1.15rem;
    height: 1.15rem;
    fill: none;
    stroke: currentColor;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-width: 2.15;
}

.add-tip-picker .add-tip-picker-cancel {
    min-height: 2.85rem;
    background: transparent;
    color: #7c99b8;
    box-shadow: none;
}

.add-tip-picker-enter-active,
.add-tip-picker-leave-active {
    transition: opacity 170ms ease;
}

.add-tip-picker-enter-active .add-tip-picker,
.add-tip-picker-leave-active .add-tip-picker {
    transition: transform 170ms ease, opacity 170ms ease;
}

.add-tip-picker-enter-from,
.add-tip-picker-leave-to {
    opacity: 0;
}

.add-tip-picker-enter-from .add-tip-picker,
.add-tip-picker-leave-to .add-tip-picker {
    opacity: 0;
    transform: translateY(0.8rem);
}

.add-tip-preview {
    width: 100%;
    max-height: 16rem;
    border-radius: 1.15rem;
    object-fit: cover;
    box-shadow: 0 0.85rem 1.8rem rgba(11, 99, 199, 0.12);
}

.add-tip-remove-image {
    position: absolute;
    inset-block-start: 0.75rem;
    inset-inline-start: 0.75rem;
    z-index: 2;
    display: grid;
    width: 2.15rem;
    height: 2.15rem;
    place-items: center;
    border: 0;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.92);
    color: #0a4e9d;
    cursor: pointer;
    font-size: 1.4rem;
    font-weight: 900;
    box-shadow: 0 0.45rem 1rem rgba(11, 99, 199, 0.12);
}

.add-tip-submit {
    position: relative;
    display: grid;
    width: min(100%, 15rem);
    min-height: 2.55rem;
    margin-inline: auto;
    place-items: center;
    overflow: hidden;
    border: 0;
    border-radius: 1rem;
    background:
        linear-gradient(135deg, rgba(255, 255, 255, 0.22), transparent 35%),
        linear-gradient(135deg, #1684e8 0%, #0b63c7 52%, #0759b8 100%);
    color: #ffffff;
    cursor: pointer;
    font: inherit;
    font-size: 0.78rem;
    font-weight: 900;
    box-shadow:
        0 0.65rem 1.25rem rgba(7, 89, 184, 0.22),
        inset 0 1px 0 rgba(255, 255, 255, 0.26);
    transition:
        transform 170ms ease,
        box-shadow 170ms ease,
        filter 170ms ease;
}

.add-tip-submit::before {
    position: absolute;
    inset: 0.28rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 0.72rem;
    content: '';
    pointer-events: none;
}

.add-tip-submit::after {
    position: absolute;
    inset-block-start: -55%;
    inset-inline-start: -14%;
    width: 4.8rem;
    height: 5.8rem;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.24), transparent);
    content: '';
    transform: rotate(24deg);
}

.add-tip-submit span {
    position: relative;
    z-index: 1;
    color: #ffffff;
    text-shadow: 0 1px 0 rgba(0, 92, 61, 0.12);
}

.add-tip-submit:hover,
.add-tip-submit:focus-visible {
    transform: translateY(-1px);
    filter: saturate(1.04);
    box-shadow:
        0 1.1rem 2.15rem rgba(7, 89, 184, 0.34),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    outline: none;
}

.add-tip-submit:active {
    transform: translateY(1px) scale(0.99);
}

.add-tip-success {
    position: fixed;
    inset-inline: 1rem;
    inset-block-end: calc(1rem + env(safe-area-inset-bottom));
    z-index: 10;
    max-width: 28rem;
    margin-inline: auto;
    border-radius: 1rem;
    background: rgba(22, 132, 232, 0.94);
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 900;
    padding: 0.95rem 1rem;
    text-align: center;
    box-shadow: 0 0.85rem 1.8rem rgba(7, 89, 184, 0.22);
    backdrop-filter: blur(10px);
}

.add-tip-toast-enter-active,
.add-tip-toast-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.add-tip-toast-enter-from,
.add-tip-toast-leave-to {
    opacity: 0;
    transform: translateY(0.8rem);
}

@media (max-width: 360px) {
    .add-tip-screen {
        padding-inline: 1rem;
    }

    .add-tip-card {
        padding: 1.15rem;
        border-radius: 1.55rem;
    }

}
</style>
