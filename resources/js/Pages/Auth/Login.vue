<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <h1 class="text-xl font-bold text-gray-900 mb-6">Log in to IWLMS</h1>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input v-model="form.email" type="email" required autofocus
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                <p v-if="form.errors.email" class="text-sm text-red-600 mt-1">{{ form.errors.email }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input v-model="form.password" type="password" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                <p v-if="form.errors.password" class="text-sm text-red-600 mt-1">{{ form.errors.password }}</p>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input v-model="form.remember" type="checkbox" class="rounded border-gray-300">
                Remember me
            </label>

            <button type="submit" :disabled="form.processing"
                    class="w-full bg-indigo-600 text-white py-2 rounded-md font-semibold hover:bg-indigo-700 disabled:opacity-50">
                Log in
            </button>
        </form>

        <a :href="route('socialite.redirect', 'google')"
           class="mt-4 w-full flex items-center justify-center gap-2 border border-gray-300 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
            Continue with Google
        </a>

        <p class="mt-6 text-sm text-gray-500 text-center">
            Don't have an account?
            <Link :href="route('register')" class="text-indigo-600 font-medium">Sign up</Link>
        </p>
    </GuestLayout>
</template>
