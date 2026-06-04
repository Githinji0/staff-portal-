<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/Components/ui/button/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Megaphone, Send } from 'lucide-vue-next';

const props = defineProps({ announcements: Array });
const showForm = ref(false);
const form = useForm({ title: '', content: '', type: 'announcement', priority: 'normal' });

const submit = () => {
    form.post(route('comms.announcements.store'), {
        onSuccess: () => { form.reset(); showForm.value = false; },
    });
};

const priorityColors = { low: 'bg-gray-100 text-gray-700', normal: 'bg-blue-100 text-blue-700', high: 'bg-orange-100 text-orange-700', urgent: 'bg-red-100 text-red-700' };
</script>

<template>
    <Head title="Announcements" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Announcements</h2>
                <Button @click="showForm = !showForm" :variant="showForm ? 'outline' : 'default'" size="pill">
                    <template v-if="!showForm"><Megaphone class="h-4 w-4" /> New Announcement</template>
                    <template v-else>Cancel</template>
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="showForm" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-6">
                        <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-gray-100">Create Announcement</h3>
                        <form @submit.prevent="submit" class="space-y-4">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                                    <select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"><option value="news">News</option><option value="announcement">Announcement</option><option value="alert">Alert</option></select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Priority</label>
                                    <select v-model="form.priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"><option value="low">Low</option><option value="normal">Normal</option><option value="high">High</option><option value="urgent">Urgent</option></select>
                                </div>
                                <div class="md:col-span-1"><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label><input v-model="form.title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></div>
                            </div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Content</label><textarea v-model="form.content" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea></div>
                            <div class="flex justify-end"><Button type="submit" size="pill" :disabled="form.processing"><Send class="h-4 w-4" /> Publish</Button></div>
                        </form>
                    </div>
                </div>

                <div class="space-y-4">
                    <div v-for="ann in announcements" :key="ann.id" class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="flex items-center gap-2">
                                <span v-if="ann.is_pinned" class="text-xs font-medium text-yellow-600">PINNED</span>
                                <span :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', priorityColors[ann.priority]]">{{ ann.priority }}</span>
                                <span class="text-xs text-gray-500">{{ ann.type }}</span>
                                <span class="ml-auto text-xs text-gray-400">{{ ann.published_at }}</span>
                            </div>
                            <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">{{ ann.title }}</h3>
                            <p class="mt-2 whitespace-pre-wrap text-sm text-gray-600 dark:text-gray-400">{{ ann.content }}</p>
                            <p class="mt-2 text-xs text-gray-400">By: {{ ann.author }}</p>
                        </div>
                    </div>
                    <div v-if="announcements.length === 0" class="rounded-lg bg-white px-6 py-8 text-center text-sm text-gray-500 shadow dark:bg-gray-800">No announcements</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
