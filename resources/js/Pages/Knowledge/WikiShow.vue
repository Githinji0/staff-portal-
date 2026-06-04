<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({ article: Object });

const formatDate = (d) => d ? new Date(d).toLocaleDateString() : '-';
</script>

<template>
    <Head :title="article.title" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('knowledge.wiki')" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Back to Wiki</Link>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">{{ article.title }}</h2>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <span v-if="article.category" class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-700">{{ article.category?.name }}</span>
                            <span class="text-xs text-gray-400">Version {{ article.version }}</span>
                            <span class="text-xs text-gray-400">By: {{ article.user?.name }}</span>
                            <span class="text-xs text-gray-400">Published: {{ formatDate(article.published_at) }}</span>
                        </div>
                    </div>
                    <div class="prose prose-sm max-w-none px-6 py-6 dark:prose-invert">
                        <div class="whitespace-pre-wrap text-gray-700 dark:text-gray-300">{{ article.content }}</div>
                    </div>
                </div>

                <div v-if="article.revisions?.length" class="mt-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Revision History ({{ article.revisions.length }})</h3>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <div v-for="rev in article.revisions" :key="rev.id" class="flex items-center justify-between px-6 py-3">
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                <span class="font-medium text-gray-900 dark:text-gray-100">v{{ rev.version }}</span>
                                by {{ rev.user?.name }}
                            </div>
                            <span class="text-xs text-gray-400">{{ formatDate(rev.created_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
