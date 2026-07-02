<template>
    <section class="sehatna-splash" aria-label="شاشة بدء تطبيق صحتنا">
        <span class="ambient-drop ambient-drop-one" aria-hidden="true"></span>
        <span class="ambient-drop ambient-drop-two" aria-hidden="true"></span>
        <span class="ambient-shine" aria-hidden="true"></span>

        <div class="splash-visual" aria-hidden="true">
            <div class="splash-glow"></div>
            <img class="splash-wash-image" :src="'/assets/images/wash.png'" alt="">
            <span class="inner-drop-pulse"></span>
            <span class="faucet-drip"></span>
        </div>

        <div class="splash-text">
            <h1>تعلّم • شارك • تحدَّ نفسك</h1>
            <p>واصنع أثراً صحياً في مجتمعك.</p>
        </div>

        <div class="splash-water" aria-hidden="true">
            <span class="bubble bubble-one"></span>
            <span class="bubble bubble-two"></span>
            <span class="bubble bubble-three"></span>
            <span class="bubble bubble-four"></span>
            <span class="bubble bubble-five"></span>
            <img class="splash-water-image" :src="'/assets/images/water.png'" alt="">
        </div>
    </section>
</template>

<style scoped>
.sehatna-splash {
    position: relative;
    display: flex;
    min-height: 100svh;
    overflow: hidden;
    isolation: isolate;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: max(1.5rem, env(safe-area-inset-top)) 1.35rem max(11.4rem, calc(9rem + env(safe-area-inset-bottom)));
    background:
        radial-gradient(circle at 50% 34%, rgba(158, 221, 247, 0.28), transparent 18rem),
        radial-gradient(circle at 18% 18%, rgba(255, 255, 255, 0.92), transparent 9rem),
        linear-gradient(180deg, #ffffff 0%, #f8fcff 46%, #eaf7ff 100%);
    color: #0b6fae;
    direction: rtl;
    text-align: center;
    animation: splash-bg-in 620ms ease-out both;
}

.ambient-drop,
.ambient-shine {
    position: absolute;
    pointer-events: none;
}

.ambient-drop {
    z-index: 0;
    width: 0.72rem;
    height: 0.72rem;
    border-radius: 50% 50% 55% 55%;
    background: rgba(65, 190, 239, 0.26);
    box-shadow: 0 0 1rem rgba(65, 190, 239, 0.25);
    transform: rotate(45deg);
    animation: ambient-drop-float 4.8s ease-in-out infinite;
}

.ambient-drop-one {
    inset-block-start: 18%;
    inset-inline-start: 18%;
}

.ambient-drop-two {
    inset-block-start: 27%;
    inset-inline-end: 16%;
    width: 0.52rem;
    height: 0.52rem;
    animation-delay: 1.4s;
}

.ambient-shine {
    inset-block-start: 12%;
    inset-inline-start: 50%;
    z-index: 0;
    width: min(72vw, 24rem);
    height: min(72vw, 24rem);
    border-radius: 999px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.7), rgba(94, 203, 241, 0.08) 52%, transparent 72%);
    transform: translateX(50%);
    animation: ambient-shine-breathe 3.8s ease-in-out infinite;
}

.splash-visual {
    position: relative;
    width: min(92vw, 25rem);
    aspect-ratio: 0.68;
    transform-origin: center;
    animation: splash-visual-in 760ms cubic-bezier(0.22, 1, 0.36, 1) 170ms both;
}

.splash-glow {
    position: absolute;
    inset: 14% 11% 13%;
    border-radius: 999px;
    background:
        radial-gradient(circle at 50% 42%, rgba(255, 255, 255, 0.92), transparent 45%),
        radial-gradient(circle at 50% 58%, rgba(113, 204, 240, 0.22), transparent 62%);
    filter: blur(2px);
    animation: glow-breathe 2.8s ease-in-out 900ms infinite;
}

.splash-wash-image {
    position: relative;
    z-index: 1;
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    mix-blend-mode: multiply;
    filter:
        brightness(1.17)
        contrast(1)
        saturate(1.07)
        drop-shadow(0 1.35rem 2rem rgba(8, 63, 117, 0.13));
    animation: wash-float 3.1s ease-in-out 1s infinite;
}

.inner-drop-pulse {
    position: absolute;
    z-index: 2;
    top: 35.2%;
    left: 50%;
    width: 18.5%;
    aspect-ratio: 0.72;
    border-radius: 55% 55% 62% 62%;
    background:
        radial-gradient(circle at 50% 42%, rgba(255, 255, 255, 0.32), transparent 36%),
        rgba(48, 181, 235, 0.36);
    box-shadow:
        0 0 0 0.22rem rgba(74, 195, 239, 0.18),
        0 0 1.7rem rgba(8, 118, 185, 0.4);
    filter: blur(0.5px);
    transform: translateX(-50%) rotate(45deg);
    animation: inner-drop-pulse 1.55s ease-in-out 820ms infinite;
}

.faucet-drip {
    position: absolute;
    z-index: 4;
    top: 61.4%;
    left: 54.6%;
    width: 0.62rem;
    height: 0.62rem;
    border-radius: 50% 50% 58% 58%;
    background:
        radial-gradient(circle at 35% 30%, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0) 34%),
        #078fd8;
    box-shadow:
        0 0 0.4rem rgba(7, 143, 216, 0.75),
        0 0 0.12rem rgba(255, 255, 255, 0.9);
    transform: translateX(-50%) rotate(45deg) scale(0.72);
    animation: faucet-drip-fall 1.15s ease-in infinite;
}

.splash-text {
    position: relative;
    z-index: 4;
    margin-top: clamp(0.3rem, 1.8vh, 0.9rem);
    font-family: 'Cairo', sans-serif;
    animation: splash-text-in 680ms cubic-bezier(0.22, 1, 0.36, 1) 920ms both;
}

.splash-text h1 {
    margin: 0;
    color: #0876b9;
    font-size: clamp(1.72rem, 7.6vw, 2.55rem);
    font-weight: 900;
    line-height: 1.35;
    letter-spacing: 0;
}

.splash-text p {
    margin: 0.52rem 0 0;
    color: #5f6770;
    font-size: clamp(1rem, 4.35vw, 1.26rem);
    font-weight: 500;
    line-height: 1.75;
    letter-spacing: 0;
}

.splash-water {
    position: absolute;
    inset-inline: -10%;
    inset-block-end: 0;
    z-index: 2;
    height: clamp(14.8rem, 34vh, 20.5rem);
    overflow: hidden;
    pointer-events: none;
}

.splash-water::before {
    content: '';
    position: absolute;
    inset-inline: 0;
    inset-block-start: 0;
    z-index: 1;
    height: 12%;
    background: linear-gradient(180deg, rgba(234, 247, 255, 0.34), rgba(234, 247, 255, 0));
}

.splash-water-image {
    position: absolute;
    inset-inline-start: 50%;
    inset-block-end: -0.35rem;
    display: block;
    width: min(150%, 88rem);
    min-width: 52rem;
    height: auto;
    object-fit: contain;
    object-position: center bottom;
    transform: translateX(-50%) translateY(-1.25rem) scale(1.04);
    opacity: 1;
    filter: saturate(1.32) contrast(1.16) drop-shadow(0 -0.75rem 1.35rem rgba(8, 118, 185, 0.18));
}

.bubble {
    position: absolute;
    z-index: 3;
    display: block;
    border: 2px solid rgba(8, 118, 185, 0.52);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.46);
    animation: bubble-rise 3.3s ease-in infinite;
}

.bubble-one {
    inset-inline-start: 13%;
    inset-block-end: 1.8rem;
    width: 0.78rem;
    height: 0.78rem;
}

.bubble-two {
    inset-inline-start: 25%;
    inset-block-end: 1rem;
    width: 1.1rem;
    height: 1.1rem;
    animation-delay: 900ms;
}

.bubble-three {
    inset-inline-end: 18%;
    inset-block-end: 1.2rem;
    width: 0.92rem;
    height: 0.92rem;
    animation-delay: 1.5s;
}

.bubble-four {
    inset-inline-end: 29%;
    inset-block-end: 0.55rem;
    width: 0.58rem;
    height: 0.58rem;
    animation-delay: 2.1s;
}

.bubble-five {
    inset-inline-start: 38%;
    inset-block-end: 0.8rem;
    width: 0.66rem;
    height: 0.66rem;
    animation-delay: 2.6s;
}

@keyframes splash-bg-in {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

@keyframes splash-visual-in {
    from {
        opacity: 0;
        transform: scale(0.92);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes wash-float {
    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-0.42rem);
    }
}

@keyframes glow-breathe {
    0%,
    100% {
        opacity: 0.72;
        transform: scale(0.98);
    }

    50% {
        opacity: 1;
        transform: scale(1.03);
    }
}

@keyframes ambient-shine-breathe {
    0%,
    100% {
        opacity: 0.62;
        transform: translateX(50%) scale(0.98);
    }

    50% {
        opacity: 1;
        transform: translateX(50%) scale(1.04);
    }
}

@keyframes ambient-drop-float {
    0%,
    100% {
        opacity: 0.22;
        transform: translateY(0) rotate(45deg) scale(0.85);
    }

    50% {
        opacity: 0.68;
        transform: translateY(-0.85rem) rotate(45deg) scale(1.08);
    }
}

@keyframes inner-drop-pulse {
    0%,
    100% {
        opacity: 0.24;
        transform: translateX(-50%) rotate(45deg) scale(0.9);
    }

    50% {
        opacity: 0.72;
        transform: translateX(-50%) rotate(45deg) scale(1.12);
    }
}

@keyframes faucet-drip-fall {
    0% {
        opacity: 0;
        transform: translateX(-50%) translateY(-0.18rem) rotate(45deg) scale(0.52);
    }

    18% {
        opacity: 1;
    }

    74% {
        opacity: 1;
        transform: translateX(-50%) translateY(1.9rem) rotate(45deg) scale(0.82);
    }

    100% {
        opacity: 0;
        transform: translateX(-50%) translateY(2.25rem) rotate(45deg) scale(0.52);
    }
}

@keyframes splash-text-in {
    from {
        opacity: 0;
        transform: translateY(0.85rem);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bubble-rise {
    0% {
        opacity: 0;
        transform: translateY(0) scale(0.72);
    }

    18% {
        opacity: 0.95;
    }

    100% {
        opacity: 0;
        transform: translateY(-5.4rem) scale(1.05);
    }
}

@media (max-height: 720px) {
    .sehatna-splash {
        padding-block-start: 0.85rem;
        padding-block-end: 9.2rem;
    }

    .splash-visual {
        width: min(84vw, 20.5rem);
    }

    .splash-text {
        margin-top: 0.15rem;
    }

    .splash-water {
        height: 11.2rem;
        inset-block-end: 0.35rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sehatna-splash,
    .ambient-drop,
    .ambient-shine,
    .splash-visual,
    .splash-wash-image,
    .splash-glow,
    .inner-drop-pulse,
    .faucet-drip,
    .splash-text,
    .bubble {
        animation-duration: 1ms;
        animation-iteration-count: 1;
    }
}
</style>
