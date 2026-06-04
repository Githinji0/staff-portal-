<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    profileUser: Object,
});
</script>

<template>
    <Head title="Profile" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">My Profile</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Personal Information</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Name</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Employee ID</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.employee_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.phone || '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Department</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.department?.name || '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Position</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.position || '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Manager</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.manager?.name || '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Hire Date</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.profile?.hire_date || '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Roles</label>
                            <div class="mt-1 flex gap-1">
                                <span v-for="role in (profileUser.roles || [])" class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-700">{{ role }}</span>
                                <span v-if="!profileUser.roles?.length" class="text-sm text-gray-500">-</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Member Since</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ profileUser.created_at }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
