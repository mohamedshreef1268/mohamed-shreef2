<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    enrolledCourses: Array,
    createdCourses: Array,
});
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
        </template>

        <div v-if="createdCourses.length" class="mb-10">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Courses you teach</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <Link v-for="course in createdCourses" :key="course.id" :href="route('courses.show', course.slug)"
                      class="block bg-white p-5 rounded-lg shadow-sm hover:shadow-md border border-gray-100">
                    <h4 class="font-semibold text-gray-900">{{ course.title }}</h4>
                    <p class="text-sm text-gray-500 mt-1">{{ course.students_count }} students enrolled</p>
                </Link>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Your enrolled courses</h3>
            <div v-if="enrolledCourses.length" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <Link v-for="enrollment in enrolledCourses" :key="enrollment.id"
                      :href="route('courses.show', enrollment.course.slug)"
                      class="block bg-white p-5 rounded-lg shadow-sm hover:shadow-md border border-gray-100">
                    <h4 class="font-semibold text-gray-900">{{ enrollment.course.title }}</h4>
                    <div class="w-full bg-gray-100 rounded-full h-2 mt-3">
                        <div class="bg-indigo-600 h-2 rounded-full" :style="{ width: enrollment.progress + '%' }" />
                    </div>
                    <p class="text-xs text-gray-500 mt-1">{{ enrollment.progress }}% complete</p>
                </Link>
            </div>
            <p v-else class="text-gray-500 text-sm">
                You're not enrolled in any course yet.
                <Link :href="route('courses.index')" class="text-indigo-600 font-medium">Browse courses</Link>
            </p>
        </div>
    </AuthenticatedLayout>
</template>
