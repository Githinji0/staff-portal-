<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/Components/ui/button/index.js';
import { Card } from '@/Components/ui/card/index.js';
import { Badge } from '@/Components/ui/badge/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Select } from '@/Components/ui/select/index.js';
import { PlusCircle, Check, Save, Pencil, Trash2 } from 'lucide-vue-next';

const props = defineProps({ tasks: Array, assignableUsers: Array, departments: Array, isHod: Boolean });
const user = usePage().props.auth.user;

const showForm = ref(false);
const editingTask = ref(null);

const form = useForm({ title: '', description: '', priority: 'medium', assignee_id: '', company_id: '', due_date: '', planned_date: '', planned_start: '', planned_end: '' });
const editForm = useForm({ title: '', description: '', priority: 'medium', status: 'backlog', assignee_id: '', due_date: '', planned_date: '', planned_start: '', planned_end: '' });

const createTask = () => {
    form.post(route('tasks.store'), { onSuccess: () => { form.reset(); showForm.value = false; } });
};

const startEdit = (task) => {
    editingTask.value = task.id;
    editForm.title = task.title;
    editForm.description = task.description;
    editForm.priority = task.priority;
    editForm.status = task.status;
    editForm.assignee_id = '';
    editForm.due_date = task.due_date;
    editForm.planned_date = task.planned_date;
    editForm.planned_start = task.planned_start;
    editForm.planned_end = task.planned_end;
};

const updateTask = (taskId) => {
    editForm.patch(route('tasks.update', taskId), { onSuccess: () => { editingTask.value = null; } });
};

const changeStatus = (taskId, status) => {
    useForm({ status }).patch(route('tasks.update', taskId));
};

const deleteTask = (taskId) => {
    if (confirm('Delete this task?')) {
        useForm({}).delete(route('tasks.destroy', taskId));
    }
};

const canAssign = user.roles?.some(r => ['super-admin', 'admin'].includes(r)) || props.isHod;

const priorityOptions = [
    { value: 'low', label: 'Low' }, { value: 'medium', label: 'Medium' },
    { value: 'high', label: 'High' }, { value: 'critical', label: 'Critical' },
];
const statusOptions = [
    { value: 'backlog', label: 'Backlog' }, { value: 'todo', label: 'To Do' },
    { value: 'in_progress', label: 'In Progress' }, { value: 'review', label: 'Review' },
    { value: 'completed', label: 'Completed' },
];
const priorityBadge = { low: 'neutral', medium: 'default', high: 'pending', critical: 'destructive' };
const statusBadge = { backlog: 'neutral', todo: 'pending', in_progress: 'default', review: 'pending', completed: 'success' };
</script>

<template>
    <Head title="Tasks" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Tasks</h2>
                <Button v-if="canAssign" @click="showForm = !showForm" :variant="showForm ? 'outline' : 'default'" size="pill">
                    <template v-if="!showForm"><PlusCircle class="h-4 w-4" /> Assign Task</template>
                    <template v-else>Cancel</template>
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Transition enter-active-class="transition-all duration-300 ease-out" enter-from-class="opacity-0 scale-95 -translate-y-2" enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition-all duration-200 ease-in" leave-from-class="opacity-100 scale-100 translate-y-0" leave-to-class="opacity-0 scale-95 -translate-y-2">
                    <Card v-if="showForm" class="mb-6 animate-fade-in">
                        <div class="border-b px-6 py-4"><h3 class="text-lg font-semibold">New Task</h3></div>
                        <form @submit.prevent="createTask" class="space-y-4 p-6">
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-muted-foreground">Title</label>
                                    <Input v-model="form.title" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Priority</label>
                                    <Select v-model="form.priority" :options="priorityOptions" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Assignee</label>
                                    <select v-model="form.assignee_id" class="mt-1 flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                        <option value="">Unassigned</option>
                                        <option v-for="u in assignableUsers" :key="u.id" :value="u.id">{{ u.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Department</label>
                                    <select v-model="form.company_id" class="mt-1 flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                        <option value="">--</option>
                                        <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Due Date</label>
                                    <Input v-model="form.due_date" type="date" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Planned Date</label>
                                    <Input v-model="form.planned_date" type="date" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Start Time</label>
                                    <Input v-model="form.planned_start" type="time" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">End Time</label>
                                    <Input v-model="form.planned_end" type="time" class="mt-1" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground">Description</label>
                                <textarea v-model="form.description" rows="3" class="mt-1 block w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                            </div>
                            <div class="flex justify-end"><Button type="submit" size="pill" :disabled="form.processing"><Check class="h-4 w-4" /> Create</Button></div>
                        </form>
                    </Card>
                </Transition>

                <div class="grid grid-cols-1 gap-4">
                    <TransitionGroup enter-active-class="transition-all duration-300 ease-out" enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100"
                        leave-active-class="transition-all duration-200 ease-in" leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
                        <Card v-for="task in tasks" :key="task.id">
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div v-if="editingTask === task.id" class="space-y-3">
                                            <Input v-model="editForm.title" />
                                            <textarea v-model="editForm.description" rows="2" class="block w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                                            <div class="flex flex-wrap gap-2">
                                                <Select v-model="editForm.priority" :options="priorityOptions" class="w-28" />
                                                <Select v-model="editForm.status" :options="statusOptions" class="w-32" />
                                                <Input v-model="editForm.due_date" type="date" class="w-36" />
                                                <Input v-model="editForm.planned_date" type="date" class="w-36" />
                                                <Input v-model="editForm.planned_start" type="time" class="w-28" />
                                                <Input v-model="editForm.planned_end" type="time" class="w-28" />
                                            </div>
                                            <div class="flex gap-2">
                                                <Button size="pill-sm" variant="default" @click="updateTask(task.id)"><Save class="h-3.5 w-3.5" /> Save</Button>
                                                <Button size="pill-sm" variant="outline" @click="editingTask = null">Cancel</Button>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <h3 class="text-lg font-semibold text-foreground">{{ task.title }}</h3>
                                                <Badge :variant="priorityBadge[task.priority] || 'neutral'">{{ task.priority }}</Badge>
                                                <Badge :variant="statusBadge[task.status] || 'neutral'">{{ task.status.replace('_', ' ') }}</Badge>
                                            </div>
                                            <p v-if="task.description" class="mt-2 text-sm text-muted-foreground">{{ task.description }}</p>
                                            <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-muted-foreground">
                                                <span>Creator: {{ task.creator }}</span>
                                                <span v-if="task.assignee">Assignee: {{ task.assignee }}</span>
                                                <span v-if="task.company">Dept: {{ task.company }}</span>
                                                <span v-if="task.due_date">Due: {{ task.due_date }}</span>
                                                <span v-if="task.planned_date">Plan: {{ task.planned_date }} {{ task.planned_start || '' }}</span>
                                                <span>{{ task.created_at }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="editingTask !== task.id" class="ml-4 flex shrink-0 gap-1">
                                        <Button size="pill-sm" variant="ghost" @click="startEdit(task)"><Pencil class="h-3.5 w-3.5" /> Edit</Button>
                                        <Button v-if="task.status !== 'completed'" size="pill-sm" variant="ghost" class="text-green-600 hover:text-green-800" @click="changeStatus(task.id, 'completed')"><Check class="h-3.5 w-3.5" /> Done</Button>
                                        <Button v-if="canAssign" size="pill-sm" variant="ghost" class="text-destructive hover:text-destructive/80" @click="deleteTask(task.id)"><Trash2 class="h-3.5 w-3.5" /> Del</Button>
                                    </div>
                                </div>
                            </div>
                        </Card>
                    </TransitionGroup>
                    <div v-if="tasks.length === 0" class="rounded-lg border bg-card px-6 py-8 text-center text-sm text-muted-foreground">No tasks assigned</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
