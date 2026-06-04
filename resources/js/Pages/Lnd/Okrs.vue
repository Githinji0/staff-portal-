<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/Components/ui/button/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Plus, Send } from 'lucide-vue-next';

const props = defineProps({ okrs: Array });
const showForm = ref(false);
const form = useForm({ title: '', description: '', quarter: new Date().getMonth() < 3 ? 1 : new Date().getMonth() < 6 ? 2 : new Date().getMonth() < 9 ? 3 : 4, year: new Date().getFullYear(), type: 'personal', key_results: null });

const submit = () => {
    form.post(route('lnd.okrs.store'), {
        onSuccess: () => { form.reset(); showForm.value = false; },
    });
};

const updateProgress = (okr) => {
    useForm({ progress: okr.progress, status: okr.progress >= 100 ? 'completed' : 'active' }).patch(route('lnd.okrs.update', okr.id));
};

const statusColors = { draft: 'bg-gray-100 text-gray-700', active: 'bg-blue-100 text-blue-700', completed: 'bg-green-100 text-green-700', archived: 'bg-yellow-100 text-yellow-700' };
</script>

<template>
    <Head title="OKRs" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Objectives & Key Results</h2>
                <Button @click="showForm = !showForm" :variant="showForm ? 'outline' : 'default'" size="pill">
                    <template v-if="!showForm"><Plus class="h-4 w-4" /> New OKR</template>
                    <template v-else>Cancel</template>
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="showForm" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-gray-100">Create OKR</h3>
                        <form @submit.prevent="submit" class="space-y-4">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label><input v-model="form.title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label><select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"><option value="personal">Personal</option><option value="team">Team</option><option value="company">Company</option></select></div>
                            </div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label><textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea></div>
                            <div class="flex justify-end"><Button type="submit" size="pill" :disabled="form.processing"><Send class="h-4 w-4" /> Create</Button></div>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div v-for="okr in okrs" :key="okr.id" class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', statusColors[okr.status]]">{{ okr.status }}</span>
                                    <span class="text-xs text-gray-500">{{ okr.type }}</span>
                                    <span class="text-xs text-gray-500">{{ okr.quarter }}</span>
                                </div>
                                <span class="text-sm font-medium text-gray-500">{{ okr.user }}</span>
                            </div>
                            <h3 class="mt-3 text-lg font-medium text-gray-900 dark:text-gray-100">{{ okr.title }}</h3>
                            <div class="mt-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                        <div class="h-full rounded-full bg-indigo-500 transition-all" :style="{ width: okr.progress + '%' }"></div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" v-model.number="okr.progress" min="0" max="100" class="w-16 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200" @change="updateProgress(okr)">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ okr.progress }}%</span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="okr.key_results && Array.isArray(okr.key_results)" class="mt-4 space-y-2 border-t border-gray-200 pt-4 dark:border-gray-700">
                                <div v-for="(val, key) in okr.key_results" :key="key" class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ key }}</span>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ val }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="okrs.length === 0" class="col-span-2 rounded-lg bg-white px-6 py-8 text-center text-sm text-gray-500 shadow dark:bg-gray-800">No OKRs found</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
