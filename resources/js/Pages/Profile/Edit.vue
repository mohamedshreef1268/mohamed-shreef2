<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: Object,
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
});

const submit = () => form.patch(route('profile.update'));
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Profile</h2>
        </template>

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 max-w-lg">
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input v-model="form.name" type="text"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                </div>
                <button type="submit" :disabled="form.processing"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-indigo-700">
                    Save
                </button>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
