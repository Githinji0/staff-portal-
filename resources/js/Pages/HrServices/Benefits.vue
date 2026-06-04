<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    benefits: Array,
    myBenefits: Array,
});
</script>

<template>
    <Head title="Benefits" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Benefits</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Available Benefits</h3>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <div v-for="b in benefits" :key="b.id" class="px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ b.name }}</p>
                                        <p class="text-xs text-gray-500">{{ b.type }} - {{ b.provider }}</p>
                                    </div>
                                    <span v-if="b.coverage" class="text-sm font-medium text-green-600">${{ Number(b.coverage).toLocaleString() }}</span>
                                </div>
                            </div>
                            <div v-if="benefits.length === 0" class="px-6 py-8 text-center text-sm text-gray-500">No benefits available</div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">My Enrolled Benefits</h3>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <div v-for="mb in myBenefits" :key="mb.id" class="px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ mb.name }}</p>
                                        <p class="text-xs text-gray-500">Enrolled: {{ mb.enrolled_at }}</p>
                                    </div>
                                    <span :class="['inline-flex rounded-full px-2 py-1 text-xs font-medium', mb.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700']">{{ mb.status }}</span>
                                </div>
                            </div>
                            <div v-if="myBenefits.length === 0" class="px-6 py-8 text-center text-sm text-gray-500">No benefits enrolled</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
