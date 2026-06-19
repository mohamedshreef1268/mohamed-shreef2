<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const roles = computed(() => page.props.auth.roles ?? []);
const mobileOpen = ref(false);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center gap-8">
                        <Link :href="route('home')" class="text-xl font-bold text-indigo-600">
                            IWLMS
                        </Link>
                        <div class="hidden sm:flex gap-6 text-sm font-medium text-gray-600">
                            <Link :href="route('courses.index')" class="hover:text-indigo-600">Courses</Link>
                            <Link :href="route('dashboard')" class="hover:text-indigo-600">Dashboard</Link>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span v-if="roles.length" class="hidden sm:inline-block text-xs font-semibold uppercase tracking-wide text-indigo-500 bg-indigo-50 px-2 py-1 rounded">
                            {{ roles[0] }}
                        </span>
                        <span class="text-sm text-gray-700">{{ user?.name }}</span>
                        <Link :href="route('logout')" method="post" as="button"
                              class="text-sm font-medium text-gray-500 hover:text-red-600">
                            Log out
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <header v-if="$slots.header" class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
