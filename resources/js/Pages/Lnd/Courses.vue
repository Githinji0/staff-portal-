<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/Components/ui/button/index.js';
import { BookOpen } from 'lucide-vue-next';

const props = defineProps({ courses: Array, myEnrollments: Array });

const enroll = (courseId) => {
    useForm({}).post(route('lnd.courses.enroll', courseId));
};

const isEnrolled = (courseId) => props.myEnrollments.some(e => e.course_id === courseId);

const levelColors = { beginner: 'bg-green-100 text-green-700', intermediate: 'bg-yellow-100 text-yellow-700', advanced: 'bg-red-100 text-red-700' };
</script>

<template>
    <Head title="Courses" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Learning & Development</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="myEnrollments.length" class="mb-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">My Enrolled Courses</h3>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <div v-for="en in myEnrollments" :key="en.id" class="flex items-center justify-between px-6 py-4">
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ en.title }}</p>
                                <p class="text-xs text-gray-500">Status: {{ en.status }} | Score: {{ en.score ?? '-' }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="h-2 w-24 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                    <div :class="['h-full rounded-full', en.progress === 100 ? 'bg-green-500' : 'bg-indigo-500']" :style="{ width: en.progress + '%' }"></div>
                                </div>
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ en.progress }}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="course in courses" :key="course.id" class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="flex items-center gap-2">
                                <span :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', levelColors[course.level]]">{{ course.level }}</span>
                                <span class="text-xs text-gray-500">{{ course.category }}</span>
                                <span v-if="course.is_mandatory" class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Mandatory</span>
                            </div>
                            <h3 class="mt-3 text-lg font-medium text-gray-900 dark:text-gray-100">{{ course.title }}</h3>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ course.description }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-700">
                                <div class="text-xs text-gray-500">
                                    <p>{{ course.provider }}</p>
                                    <p>{{ course.duration }} min</p>
                                </div>
                                <Button v-if="!isEnrolled(course.id)" size="pill-sm" @click="enroll(course.id)"><BookOpen class="h-3.5 w-3.5" /> Enroll</Button>
                                <span v-else class="text-sm font-medium text-green-600">Enrolled</span>
                            </div>
                        </div>
                    </div>
                    <div v-if="courses.length === 0" class="col-span-3 rounded-lg bg-white px-6 py-8 text-center text-sm text-gray-500 shadow dark:bg-gray-800">No courses available</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
