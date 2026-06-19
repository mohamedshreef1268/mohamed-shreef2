<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-gray-50 flex flex-col">
        <nav class="max-w-7xl w-full mx-auto px-6 py-6 flex justify-between items-center">
            <span class="text-xl font-bold text-indigo-600">IWLMS</span>
            <div class="flex gap-4 text-sm font-medium">
                <Link v-if="canLogin" :href="route('login')" class="text-gray-600 hover:text-indigo-600">Log in</Link>
                <Link v-if="canRegister" :href="route('register')"
                      class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Get started
                </Link>
            </div>
        </nav>

        <main class="flex-1 flex flex-col items-center justify-center text-center px-6">
            <p class="text-indigo-600 font-semibold tracking-wide uppercase text-sm mb-3">
                Interactive Web Workshops &middot; Session 1
            </p>
            <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 max-w-3xl">
                Building the Foundation with AI
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl">
                An AI-Powered Learning Management System built with Laravel, Inertia.js, Vue
                and Tailwind &mdash; the foundation for everything we'll build in this workshop.
            </p>

            <div class="mt-8 flex gap-4">
                <Link :href="route('courses.index')"
                      class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                    Browse courses
                </Link>
                <Link :href="route('register')"
                      class="border border-gray-300 px-6 py-3 rounded-lg font-semibold text-gray-700 hover:bg-gray-100">
                    Create an account
                </Link>
            </div>
        </main>

        <footer class="text-center text-sm text-gray-400 py-6">
            Dr. Ashraf Abd Elaziz &middot; Eng. Ahmed Sultan
        </footer>
    </div>
</template>
