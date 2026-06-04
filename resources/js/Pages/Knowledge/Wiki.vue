<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({ articles: Array, categories: Array, activeCategory: String });
const selected = ref(props.activeCategory || '');

const filteredArticles = computed(() =>
    !selected.value ? props.articles : props.articles.filter(a => a.category_slug === selected.value)
);

const selectCategory = (slug) => {
    selected.value = slug;
    router.get(route('knowledge.wiki.index'), { category: slug || undefined }, { preserveState: true, replace: true });
};
</script>

<template>
    <Head title="Wiki" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Knowledge Wiki</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
                    <div class="lg:col-span-1">
                        <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                            <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Categories</h3>
                            </div>
                            <div class="px-4 py-2">
                                <button @click="selectCategory('')" :class="['block w-full rounded px-2 py-1.5 text-left text-sm transition', !selected ? 'bg-indigo-50 font-medium text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700']">All Articles</button>
                                <div v-for="cat in categories" :key="cat.id" class="mt-0.5">
                                    <button @click="selectCategory(cat.slug)" :class="['block w-full rounded px-2 py-1.5 text-left text-sm transition', selected === cat.slug ? 'bg-indigo-50 font-medium text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700']">{{ cat.name }}</button>
                                    <p v-if="cat.children?.length" class="ml-4 text-xs text-gray-400">{{ cat.children.map(c => c.name).join(', ') }}</p>
                                </div>
                                <div v-if="categories.length === 0" class="py-4 text-center text-sm text-gray-500">No categories</div>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4 lg:col-span-3">
                        <div v-for="article in filteredArticles" :key="article.id" class="overflow-hidden rounded-lg bg-white shadow transition hover:shadow-md dark:bg-gray-800">
                            <Link :href="route('knowledge.wiki.show', article.id)" class="block p-6">
                                <div class="flex items-center gap-2"><span v-if="article.category" class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-700">{{ article.category }}</span><span class="text-xs text-gray-400">v{{ article.version }}</span></div>
                                <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">{{ article.title }}</h3>
                                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500"><span>By: {{ article.author }}</span><span>{{ article.published_at }}</span></div>
                            </Link>
                        </div>
                        <div v-if="filteredArticles.length === 0" class="rounded-lg bg-white px-6 py-8 text-center text-sm text-gray-500 shadow dark:bg-gray-800">No articles in this category</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
