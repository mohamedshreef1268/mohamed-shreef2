<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    course: Object,
});
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">{{ course.title }}</h2>
        </template>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 mb-6">
            <p class="text-gray-600">{{ course.description }}</p>
            <p class="text-xs text-gray-400 mt-3">Instructor: {{ course.instructor?.name }}</p>
        </div>

        <h3 class="text-lg font-semibold text-gray-800 mb-3">Lessons</h3>
        <ol class="space-y-3">
            <li v-for="lesson in course.lessons" :key="lesson.id"
                class="bg-white border border-gray-100 rounded-lg p-4 flex items-center gap-3">
                <span class="w-7 h-7 flex items-center justify-center rounded-full bg-indigo-100 text-indigo-600 text-sm font-semibold">
                    {{ lesson.order }}
                </span>
                <span class="font-medium text-gray-800">{{ lesson.title }}</span>
            </li>
        </ol>
    </AuthenticatedLayout>
</template>
