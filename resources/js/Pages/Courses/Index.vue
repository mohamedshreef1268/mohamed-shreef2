<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    courses: Array,
});

const user = computed(() => usePage().props.auth.user);
</script>

<template>
    <AuthenticatedLayout v-if="user">
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Courses</h2>
        </template>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <Link v-for="course in courses" :key="course.id" :href="route('courses.show', course.slug)"
                  class="bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md overflow-hidden">
                <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-500"></div>
                <div class="p-5">
                    <h3 class="font-semibold text-gray-900">{{ course.title }}</h3>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ course.description }}</p>
                    <p class="text-xs text-gray-400 mt-3">by {{ course.instructor?.name }}</p>
                </div>
            </Link>
        </div>
    </AuthenticatedLayout>

    <div v-else class="max-w-5xl mx-auto py-10 px-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Courses</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <Link v-for="course in courses" :key="course.id" :href="route('courses.show', course.slug)"
                  class="bg-white rounded-lg shadow-sm border border-gray-100 hover:shadow-md overflow-hidden">
                <div class="h-32 bg-gradient-to-br from-indigo-500 to-purple-500"></div>
                <div class="p-5">
                    <h3 class="font-semibold text-gray-900">{{ course.title }}</h3>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ course.description }}</p>
                </div>
            </Link>
        </div>
    </div>
</template>
