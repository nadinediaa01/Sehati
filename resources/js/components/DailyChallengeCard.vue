<template>
    <article class="water-challenge-card" dir="rtl" aria-label="تحدي حماية المياه">
        <section class="water-challenge-hero">
            <div class="water-challenge-progress" :aria-label="`تقدم التحدي ${progressPercent}%`">
                <svg viewBox="0 0 44 44" aria-hidden="true">
                    <circle cx="22" cy="22" r="18"></circle>
                    <circle cx="22" cy="22" r="18" :style="{ strokeDasharray: `${progressDash} 113.04` }"></circle>
                </svg>
                <strong>{{ completedCount }}/3</strong>
            </div>

            <div class="water-challenge-title">
                <span>تحدي</span>
                <h2>حماية المياه</h2>
                <p>خطوات بسيطة لصحة أفضل</p>
            </div>
        </section>

        <section class="water-task-list" aria-label="مهام تحدي حماية المياه">
            <button
                v-for="(task, index) in tasks"
                :key="task.text"
                type="button"
                class="water-task-item"
                :class="{ completed: isCompleted(index) }"
                :aria-label="isCompleted(index) ? 'إزالة علامة اكتمال المهمة' : 'تحديد المهمة كمكتملة'"
                @click="toggleTask(index)"
            >
                <span class="water-task-status" aria-hidden="true">
                    <svg v-if="isCompleted(index)" viewBox="0 0 24 24">
                        <path d="m6 12 4 4 8-8"></path>
                    </svg>
                    <svg v-else viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                </span>
                <span class="water-task-text">{{ task.text }}</span>
            </button>
        </section>

        <footer class="water-challenge-footer">
            <div class="water-meta-box">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"></path>
                </svg>
                <span>15 نقطة</span>
            </div>

        </footer>
    </article>
</template>

<script setup>
import { computed, ref } from 'vue';

const completedTasks = ref([0]);

const tasks = [
    { text: 'أغلق الحنفيات بإحكام' },
    { text: 'تأكد من نظافة مصادر المياه' },
    { text: 'تجنب تعريض المياه لأشعة الشمس' },
];

const completedCount = computed(() => completedTasks.value.length);
const progressPercent = computed(() => Math.round((completedCount.value / tasks.length) * 100));
const progressDash = computed(() => ((completedCount.value / tasks.length) * 113.04).toFixed(2));

function isCompleted(index) {
    return completedTasks.value.includes(index);
}

function toggleTask(index) {
    if (isCompleted(index)) {
        completedTasks.value = completedTasks.value.filter((taskIndex) => taskIndex !== index);
        return;
    }

    completedTasks.value = [...completedTasks.value, index].sort((first, second) => first - second);
}

</script>
