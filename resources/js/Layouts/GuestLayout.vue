<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4">
        <Link :href="route('home')" class="text-2xl font-bold text-indigo-600 mb-6">IWLMS</Link>

        <div class="w-full sm:max-w-md bg-white px-6 py-8 shadow-md rounded-lg">
            <slot />
        </div>
    </div>
</template>
