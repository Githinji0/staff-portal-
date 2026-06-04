<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({ sops: Array, departments: Array });
const statusColors = { draft: 'bg-gray-100 text-gray-700', review: 'bg-yellow-100 text-yellow-700', published: 'bg-green-100 text-green-700', archived: 'bg-red-100 text-red-700' };
</script>

<template>
    <Head title="SOPs" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Standard Operating Procedures</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Version</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Effective</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Review</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="sop in sops" :key="sop.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ sop.title }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ sop.department }}</td>
                                    <td class="whitespace-nowrap px-6 py-4"><span :class="['inline-flex rounded-full px-2 py-1 text-xs font-medium', statusColors[sop.status]]">{{ sop.status }}</span></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">v{{ sop.version }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ sop.effective_date }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ sop.review_date }}</td>
                                </tr>
                                <tr v-if="sops.length === 0"><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No SOPs found</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
