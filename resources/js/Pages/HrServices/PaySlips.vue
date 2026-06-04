<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    paySlips: Array,
});
</script>

<template>
    <Head title="Pay Slips" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Pay Slips</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Period</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gross</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Deductions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Net</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="ps in paySlips" :key="ps.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ ps.period }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ ps.currency }} {{ Number(ps.gross).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-red-600">{{ ps.currency }} {{ Number(ps.deductions).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-green-600">{{ ps.currency }} {{ Number(ps.net).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4"><span :class="['inline-flex rounded-full px-2 py-1 text-xs font-medium', ps.status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700']">{{ ps.status }}</span></td>
                                </tr>
                                <tr v-if="paySlips.length === 0"><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">No pay slips</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
