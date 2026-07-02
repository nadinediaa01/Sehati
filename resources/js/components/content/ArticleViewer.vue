<template>
    <transition name="sw-article-viewer">
        <section
            v-if="article"
            class="sw-article-viewer"
            aria-label="قراءة المقال"
            @click.self="$emit('close')"
        >
            <article class="sw-article-viewer-card">
                <header>
                    <button type="button" class="sw-article-back" @click="$emit('close')">
                        رجوع
                    </button>
                </header>

                <h2>{{ article.title }}</h2>
                <template v-for="block in contentBlocks" :key="block.key">
                    <h3 v-if="block.type === 'heading'" :class="['sw-article-section-title', block.tone]">
                        {{ block.text }}
                    </h3>
                    <p v-else>{{ block.text }}</p>
                </template>
            </article>
        </section>
    </transition>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    article: {
        type: Object,
        default: null,
    },
});

defineEmits(['close']);

const contentBlocks = computed(() => {
    if (!props.article) {
        return [];
    }

    if (props.article.sections?.length) {
        return props.article.sections.flatMap((section, sectionIndex) => [
            ...(sectionIndex === 0 && section.heading === props.article.title ? [] : [{
                key: `${sectionIndex}-heading`,
                type: 'heading',
                text: section.heading,
                tone: section.tone || '',
            }]),
            ...section.items.map((item, itemIndex) => ({
                key: `${sectionIndex}-item-${itemIndex}`,
                type: 'paragraph',
                text: item,
            })),
        ]);
    }

    return props.article.content.split(/\n+/).filter(Boolean).map((paragraph, index) => ({
        key: `paragraph-${index}`,
        type: 'paragraph',
        text: paragraph,
    }));
});
</script>
