<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Chart, registerables } from 'chart.js';
import { Line } from 'vue-chartjs';
import { Button } from '@/Components/ui/button/index.js';
import { Card } from '@/Components/ui/card/index.js';
import { Badge } from '@/Components/ui/badge/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Select } from '@/Components/ui/select/index.js';
import { Dialog } from '@/Components/ui/dialog/index.js';
import { Skeleton } from '@/Components/ui/skeleton/index.js';
import { Send, Plus } from 'lucide-vue-next';

Chart.register(...registerables);

const props = defineProps({
    announcements: Array, stats: Object, activeOkrs: Array,
    courseEnrollments: Array, kpiTrends: Array, tasks: Array,
    plannedTasks: Array, weekDays: Array,
});

const user = usePage().props.auth.user;
const loading = ref(false);

router.on('start', () => { loading.value = true; });
router.on('finish', () => { loading.value = false; });

const leaveForm = useForm({ type: 'annual', start_date: '', end_date: '', reason: '' });

const leaveDuration = computed(() => {
    if (!leaveForm.start_date || !leaveForm.end_date) return 0;
    const s = new Date(leaveForm.start_date);
    const e = new Date(leaveForm.end_date);
    return Math.max(0, Math.ceil((e - s) / (1000 * 60 * 60 * 24)) + 1);
});

const submitLeave = () => {
    leaveForm.post(route('hr.leave-requests.store'), { onSuccess: () => leaveForm.reset() });
};

const reloadDashboard = () => router.reload({ preserveScroll: true, only: ['plannedTasks', 'tasks', 'weekDays'] });

const updateTaskStatus = (task, status) => {
    router.patch(route('tasks.update', task.id), { status }, { preserveScroll: true, onSuccess: () => reloadDashboard() });
};

const scheduleTask = (task, date, time) => {
    router.patch(route('tasks.update', task.id), { planned_date: date, planned_start: time, planned_end: '' }, { preserveScroll: true, onSuccess: () => reloadDashboard() });
};

const unscheduleTask = (task) => {
    router.patch(route('tasks.update', task.id), { planned_date: '', planned_start: '', planned_end: '' }, { preserveScroll: true, onSuccess: () => reloadDashboard() });
};

// Day Planner
const timeSlots = ['6-8am', '8-10am', '10-12pm', '12-2pm', '2-4pm', '4-6pm'];
const slotStart = ['06:00', '08:00', '10:00', '12:00', '14:00', '16:00'];
const slotEnd = ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'];

// Calendar
const now = new Date();
const todayStr = now.toISOString().slice(0, 10);
const calYear = ref(now.getFullYear());
const calMonth = ref(now.getMonth());

const plannedDates = computed(() => [...new Set(props.plannedTasks.map(t => t.planned_date).filter(Boolean))]);

const calendarGrid = computed(() => {
    const year = calYear.value;
    const month = calMonth.value;
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const grid = [];
    for (let i = 0; i < firstDay; i++) grid.push(null);
    for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
        grid.push({ day: d, date: dateStr, isToday: dateStr === todayStr, hasTask: plannedDates.value.includes(dateStr) });
    }
    return grid;
});

const calMonthLabel = computed(() =>
    new Date(calYear.value, calMonth.value).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
);

const prevMonth = () => { if (calMonth.value === 0) { calMonth.value = 11; calYear.value--; } else calMonth.value--; };
const nextMonth = () => { if (calMonth.value === 11) { calMonth.value = 0; calYear.value++; } else calMonth.value++; };
const goToday = () => { calYear.value = now.getFullYear(); calMonth.value = now.getMonth(); };

const tasksByDayAndSlot = computed(() => {
    const map = {};
    for (const t of props.plannedTasks) {
        const day = t.planned_date;
        let slotIdx = -1;
        if (t.planned_start) {
            const h = parseInt(t.planned_start.split(':')[0]);
            slotIdx = Math.floor((h - 6) / 2);
            if (slotIdx < 0) slotIdx = 0;
            if (slotIdx >= timeSlots.length) slotIdx = timeSlots.length - 1;
        }
        if (!map[day]) map[day] = {};
        if (!map[day][slotIdx]) map[day][slotIdx] = [];
        map[day][slotIdx].push(t);
    }
    return map;
});

const unscheduled = computed(() => props.tasks.filter(t => t.status !== 'completed').filter(t => !props.plannedTasks.some(pt => pt.id === t.id)));

const showPlanModal = ref(false);
const planSlot = ref({ date: '', timeIdx: 0 });
const planForm = useForm({ title: '', planned_date: '', planned_start: '', planned_end: '' });

const openPlanModal = (date, timeIdx) => {
    planSlot.value = { date, timeIdx };
    planForm.planned_date = date;
    planForm.planned_start = slotStart[timeIdx];
    planForm.planned_end = slotEnd[timeIdx];
    planForm.title = '';
    showPlanModal.value = true;
};

const submitPlan = () => {
    planForm.post(route('tasks.store'), {
        preserveScroll: true,
        onSuccess: () => { showPlanModal.value = false; planForm.reset(); reloadDashboard(); },
    });
};

// Hours Tracker
const todayDate = computed(() => new Date().toISOString().slice(0, 10));

const trackedHours = computed(() => {
    const todayTasks = props.plannedTasks.filter(t => t.planned_date === todayDate.value);
    let total = 0;
    for (const t of todayTasks) {
        if (t.planned_start && t.planned_end) {
            const [sh, sm] = t.planned_start.split(':').map(Number);
            const [eh, em] = t.planned_end.split(':').map(Number);
            total += (eh * 60 + em - sh * 60 - sm) / 60;
        }
    }
    return Math.min(total, 8);
});

const hoursRing = computed(() => {
    const r = 52;
    const circ = 2 * Math.PI * r;
    const progress = trackedHours.value / 8;
    return { dashoffset: circ * (1 - progress), circumference: circ, radius: r };
});

const priorityBadge = { low: 'neutral', medium: 'default', high: 'pending', critical: 'destructive' };
const leaveTypeOptions = [
    { value: 'annual', label: 'Annual' }, { value: 'sick', label: 'Sick' },
    { value: 'personal', label: 'Personal' }, { value: 'maternity', label: 'Maternity' },
    { value: 'paternity', label: 'Paternity' }, { value: 'other', label: 'Other' },
];

const lineOptions = (trend) => ({
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false }, tooltip: { callbacks: { label: (ctx) => { const d = trend.data[ctx.dataIndex]; return `Score: ${d.score}%  |  Actual: ${d.actual} / Target: ${d.target} ${trend.unit}`; } } } },
    scales: { y: { min: 0, max: 150, ticks: { callback: (v) => v + '%' }, grid: { color: 'rgba(0,0,0,0.06)' } }, x: { grid: { display: false } } },
    elements: { line: { tension: 0.3 }, point: { radius: 3, hoverRadius: 5 } },
});

const chartData = (trend) => ({
    labels: trend.data.map(d => d.label),
    datasets: [{ data: trend.data.map(d => d.score), borderColor: '#4f46e5', backgroundColor: 'rgba(79, 70, 229, 0.1)', fill: true, borderWidth: 2 }],
});
</script>

<template>
    <Head title="Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-forest-800">Welcome back, {{ user.name.split(' ')[0] }} 👋</h2>
                <span class="text-sm text-forest-700">{{ new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
            </div>
        </template>

        <div class="py-12">
                <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 text-forest-800">
                <!-- Stats -->
                <div v-if="loading" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
                    <Card v-for="i in 5" :key="i" class="animate-pulse p-6">
                        <Skeleton class="mb-2 h-4 w-24" />
                        <Skeleton class="mt-2 h-8 w-16" />
                    </Card>
                </div>
                <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
                    <Card class="animate-slide-up overflow-hidden border-l-4 border-forest-700 p-0 shadow-none" style="animation-delay: 0s">
                        <div class="flex flex-col items-center px-5 pb-5 pt-6">
                            <svg class="mb-3 h-6 w-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="text-3xl font-bold text-forest-800">{{ stats.pendingLeaves }}</div>
                            <div class="mt-1 text-xs font-medium text-forest-700/60">Pending Leaves</div>
                        </div>
                    </Card>
                    <Card class="animate-slide-up overflow-hidden border-l-4 border-forest-700 p-0 shadow-none" style="animation-delay: 0.1s">
                        <div class="flex flex-col items-center px-5 pb-5 pt-6">
                            <svg class="mb-3 h-6 w-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="text-3xl font-bold text-forest-800">{{ stats.approvedLeaves }}</div>
                            <div class="mt-1 text-xs font-medium text-forest-700/60">Approved Leaves</div>
                        </div>
                    </Card>
                    <Card class="animate-slide-up overflow-hidden border-l-4 border-forest-700 p-0 shadow-none" style="animation-delay: 0.2s">
                        <div class="flex flex-col items-center px-5 pb-5 pt-6">
                            <svg class="mb-3 h-6 w-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <div class="text-3xl font-bold text-forest-800">{{ stats.activeOkrs }}</div>
                            <div class="mt-1 text-xs font-medium text-forest-700/60">Active OKRs</div>
                        </div>
                    </Card>
                    <Card class="animate-slide-up overflow-hidden border-l-4 border-forest-700 p-0 shadow-none" style="animation-delay: 0.3s">
                        <div class="flex flex-col items-center px-5 pb-5 pt-6">
                            <svg class="mb-3 h-6 w-6 text-forest-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <div class="text-3xl font-bold text-forest-800">{{ stats.courses }}</div>
                            <div class="mt-1 text-xs font-medium text-forest-700/60">Courses</div>
                        </div>
                    </Card>
                    <Card class="animate-slide-up overflow-hidden border-2 border-forest-700/20 p-0 shadow-none" style="animation-delay: 0.4s">
                        <div class="flex flex-col items-center px-5 pb-5 pt-6">
                            <svg class="mb-3 h-6 w-6 text-forest-700" width="130" height="48" viewBox="0 0 130 48">
                                <circle cx="65" cy="26" :r="hoursRing.radius" fill="none" stroke="currentColor" stroke-width="10" class="text-forest-700/20" />
                                <circle cx="65" cy="26" :r="hoursRing.radius" fill="none" stroke="currentColor" stroke-width="10"
                                    :stroke-dasharray="hoursRing.circumference"
                                    :stroke-dashoffset="hoursRing.dashoffset"
                                    stroke-linecap="round" class="text-forest-700 transition-all duration-700 ease-out" />
                            </svg>
                            <div class="-mt-1 flex flex-col items-center">
                                <span class="text-3xl font-bold tracking-tight text-forest-800">{{ trackedHours.toFixed(1) }}</span>
                                <span class="text-xs font-medium text-forest-700/60">of 8 hrs</span>
                            </div>
                            <div class="mt-2 text-xs font-medium text-forest-700/60">Today's Hours</div>
                        </div>
                    </Card>
                </div>

                <!-- Day Planner + Calendar -->
                <Card v-if="loading" class="mt-8 animate-pulse overflow-hidden">
                    <div class="border-b px-6 py-4"><Skeleton class="h-5 w-32" /></div>
                    <div class="p-6">
                        <div class="grid gap-2" style="grid-template-columns: 80px repeat(7, 1fr);">
                            <Skeleton v-for="i in 40" :key="i" class="h-12 rounded" />
                        </div>
                    </div>
                </Card>
                <Card v-else class="mt-8 animate-fade-in overflow-hidden">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-lg font-semibold text-forest-800">Day Planner</h3>
                        <span class="text-xs text-forest-700/60">This Week</span>
                    </div>
                    <div class="grid grid-cols-1 gap-0 lg:grid-cols-[1fr_280px]">
                        <!-- Planner -->
                        <div class="overflow-x-auto border-r border-forest-700/10">
                            <div class="grid min-w-[700px]" style="grid-template-columns: 70px repeat(7, 1fr);">
                                <div class="border-b border-r border-forest-700/10 bg-forest-700/10 p-1.5" />
                                <div v-for="(day, di) in weekDays" :key="day.date"
                                    :class="['border-b border-r border-forest-700/10 p-1.5 text-center', day.is_today ? 'bg-forest-700/15 ring-1 ring-inset ring-forest-400/30' : di >= 5 ? 'bg-forest-800/30' : 'bg-forest-100/30']">
                                    <div :class="['text-[10px] font-medium', day.is_today ? 'text-forest-700' : di >= 5 ? 'text-forest-400' : 'text-forest-700/60']">{{ day.label }}</div>
                                    <div :class="['text-xs font-bold', day.is_today ? 'text-forest-800' : 'text-forest-700']">{{ day.date.slice(8) }}</div>
                                </div>
                                <template v-for="(slot, si) in timeSlots" :key="si">
                                    <div :class="['flex items-center justify-end border-b border-r border-forest-700/10 px-1.5', si % 2 === 0 ? 'bg-forest-700/5' : '']" style="height: 56px;">
                                        <span :class="['text-[10px] font-semibold uppercase tracking-wider', si < 2 ? 'text-forest-700' : si < 4 ? 'text-forest-700' : 'text-forest-700']">{{ slot }}</span>
                                    </div>
                                    <div v-for="(day, di) in weekDays" :key="day.date + '-' + si"
                                        :class="[
                                            'relative border-b border-r border-forest-700/10 p-0.5 transition-all duration-150 hover:bg-forest-700/10',
                                            day.is_today ? 'bg-forest-700/10 ring-1 ring-inset ring-forest-400/20' : '',
                                            si % 2 === 0 && !day.is_today ? 'bg-forest-700/5' : '',
                                            di >= 5 && !day.is_today ? 'bg-forest-800/20' : '',
                                        ]"
                                        style="height: 56px;"
                                        @dblclick="openPlanModal(day.date, si)">
                                        <div v-for="task in (tasksByDayAndSlot[day.date]?.[si] || [])" :key="task.id"
                                            :class="[
                                                'mb-0.5 cursor-pointer rounded px-1.5 py-0.5 text-[10px] font-medium shadow-sm transition-all duration-150 hover:shadow-md',
                                                task.status === 'completed' ? 'line-through opacity-50' : '',
                                                task.priority === 'critical' ? 'bg-gradient-to-r from-red-500 to-red-600 text-white' :
                                                task.priority === 'high' ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white' :
                                                task.priority === 'medium' ? 'bg-gradient-to-r from-blue-500 to-sky-500 text-white' :
                                                'bg-gradient-to-r from-gray-400 to-gray-500 text-white'
                                            ]"
                                            :title="task.title">
                                            <div class="flex items-center gap-1">
                                                <span class="truncate font-semibold max-w-[60px] inline-block">{{ task.title }}</span>
                                                <button v-if="task.status !== 'completed'" @click.stop="updateTaskStatus(task, 'completed')" class="shrink-0 rounded-full bg-white/20 p-0.5 text-white hover:bg-white/30 leading-none text-[8px]" title="Mark done">✓</button>
                                                <button @click.stop="unscheduleTask(task)" class="shrink-0 rounded-full bg-black/10 p-0.5 text-white/70 hover:bg-black/20 hover:text-white leading-none text-[8px]" title="Remove">×</button>
                                            </div>
                                        </div>
                                        <button @click="openPlanModal(day.date, si)" class="absolute inset-0 flex items-center justify-center opacity-0 transition-all duration-200 hover:opacity-100 group">
                                            <span class="rounded-full border-2 border-dashed border-forest-400 bg-forest-100/80 px-2 py-0.5 text-[10px] font-medium text-forest-700 backdrop-blur-sm transition-all duration-200 group-hover:border-forest-700 group-hover:bg-forest-100">+</span>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Calendar -->
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-semibold text-forest-800">Calendar</h4>
                                <div class="flex items-center gap-1">
                                    <button @click="prevMonth" class="rounded p-1 text-forest-700/60 hover:bg-forest-700/10 transition-colors">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button @click="goToday" class="rounded px-1.5 py-0.5 text-[10px] font-medium text-forest-700 hover:bg-forest-700/10 transition-colors">Today</button>
                                    <button @click="nextMonth" class="rounded p-1 text-forest-700/60 hover:bg-forest-700/10 transition-colors">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </div>
                            <p class="text-sm font-medium text-forest-800 mb-2 text-center">{{ calMonthLabel }}</p>
                            <div class="grid grid-cols-7 gap-px text-center">
                                <div v-for="d in ['S','M','T','W','T','F','S']" :key="d" class="py-1 text-[10px] font-medium text-forest-700/60">{{ d }}</div>
                                <div v-for="(cell, ci) in calendarGrid" :key="ci"
                                    :class="[
                                        'relative rounded py-1.5 text-xs transition-colors',
                                        cell ? 'hover:bg-forest-700/10 cursor-pointer' : '',
                                        cell?.isToday ? 'bg-forest-700 font-bold text-forest-100' : '',
                                        cell?.hasTask && !cell?.isToday ? 'bg-forest-700/15 font-semibold text-forest-800' : '',
                                        cell && !cell?.isToday && !cell?.hasTask ? 'text-forest-700' : '',
                                        cell?.isToday ? '' : '',
                                    ]"
                                    :title="cell?.hasTask ? 'Has planned tasks' : ''">
                                    <span>{{ cell?.day ?? '' }}</span>
                                    <span v-if="cell?.hasTask && !cell?.isToday" class="absolute bottom-0.5 left-1/2 -translate-x-1/2 h-1 w-1 rounded-full bg-forest-700"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="unscheduled.length" class="border-t border-forest-700/10 bg-forest-700/5 px-6 py-3">
                        <div class="mb-2 flex items-center gap-2 text-xs font-medium text-muted-foreground">
                            <svg class="h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Unscheduled Tasks
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="t in unscheduled" :key="t.id"
                                :class="[
                                    'inline-flex cursor-pointer items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium shadow-sm transition-all duration-150 hover:shadow hover:-translate-y-0.5',
                                    t.priority === 'critical' ? 'bg-red-100 text-red-700 ring-1 ring-red-300 dark:bg-red-900/30 dark:text-red-400' :
                                    t.priority === 'high' ? 'bg-orange-100 text-orange-700 ring-1 ring-orange-300 dark:bg-orange-900/30 dark:text-orange-400' :
                                    t.priority === 'medium' ? 'bg-blue-100 text-blue-700 ring-1 ring-blue-300 dark:bg-blue-900/30 dark:text-blue-400' :
                                    'bg-gray-100 text-gray-600 ring-1 ring-gray-300 dark:bg-gray-800 dark:text-gray-300'
                                ]"
                                @click="scheduleTask(t, weekDays.find(d => d.is_today)?.date || weekDays[0].date, '09:00')">
                                {{ t.title }}
                                <button @click.stop="scheduleTask(t, weekDays.find(d => d.is_today)?.date || weekDays[0].date, '09:00')" class="rounded-full bg-indigo-100 px-1.5 py-0.5 text-[10px] font-bold text-indigo-700 hover:bg-indigo-200 dark:bg-indigo-800 dark:text-indigo-300">+Today</button>
                            </span>
                        </div>
                    </div>
                </Card>

                <!-- Quick Actions -->
                <div v-if="loading" class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <Card class="animate-pulse"><div class="border-b px-6 py-4"><Skeleton class="h-5 w-40" /></div><div class="p-6 space-y-4"><Skeleton v-for="i in 3" :key="i" class="h-9 w-full" /><Skeleton class="h-9 w-24" /></div></Card>
                    <Card class="animate-pulse"><div class="border-b px-6 py-4"><Skeleton class="h-5 w-24" /></div><div class="space-y-3 p-6"><Skeleton v-for="i in 4" :key="i" class="h-10 w-full" /></div></Card>
                </div>
                <div v-else class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <Card class="animate-fade-in">
                        <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                            <h3 class="text-lg font-semibold text-forest-800">Quick Leave Request</h3>
                            <Link :href="route('hr.leave-requests')" class="text-sm font-medium text-forest-700 hover:text-forest-800">All Requests →</Link>
                        </div>
                        <div class="p-6">
                            <form @submit.prevent="submitLeave" class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                    <div>
                                        <label class="block text-xs font-medium text-forest-700/60">Type</label>
                                        <Select v-model="leaveForm.type" :options="leaveTypeOptions" placeholder="Select type" class="mt-1" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-forest-700/60">Start</label>
                                        <Input v-model="leaveForm.start_date" type="date" class="mt-1" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-forest-700/60">End</label>
                                        <Input v-model="leaveForm.end_date" type="date" class="mt-1" />
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <Input v-model="leaveForm.reason" placeholder="Reason (optional)" class="flex-1" />
                                    <div v-if="leaveDuration > 0" class="whitespace-nowrap text-sm font-medium text-forest-700">{{ leaveDuration }} day{{ leaveDuration !== 1 ? 's' : '' }}</div>
                                    <Button type="submit" size="pill" :disabled="leaveForm.processing || !leaveForm.start_date || !leaveForm.end_date"><Send class="h-4 w-4" /> Submit</Button>
                                </div>
                                <p v-if="leaveForm.errors.start_date || leaveForm.errors.end_date" class="text-xs text-forest-700">Please select valid dates.</p>
                            </form>
                        </div>
                    </Card>

                    <Card class="animate-fade-in" style="animation-delay: 0.1s">
                        <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                            <h3 class="text-lg font-semibold text-forest-800">My Tasks</h3>
                            <Link :href="route('tasks.index')" class="text-sm font-medium text-forest-700 hover:text-forest-800">All Tasks →</Link>
                        </div>
                        <div class="divide-y divide-forest-700/10">
                            <div v-for="task in tasks" :key="task.id" class="flex items-center gap-3 px-6 py-3 transition-colors hover:bg-forest-700/5">
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    <Badge :variant="priorityBadge[task.priority] || 'neutral'">{{ task.priority }}</Badge>
                                    <span class="truncate text-sm text-forest-800">{{ task.title }}</span>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <span v-if="task.due_date" class="text-xs text-forest-700/60">{{ task.due_date }}</span>
                                    <select :value="task.status" @change="updateTaskStatus(task, ($event.target).value)"
                                        class="h-8 rounded-md border border-forest-400/30 bg-forest-100 px-2 text-xs text-forest-800 ring-offset-forest-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-700/20">
                                        <option value="backlog">Backlog</option>
                                        <option value="todo">To Do</option>
                                        <option value="in_progress">In Progress</option>
                                        <option value="review">Review</option>
                                        <option value="completed">Done</option>
                                    </select>
                                </div>
                            </div>
                            <div v-if="tasks.length === 0" class="px-6 py-8 text-center text-sm text-muted-foreground">No pending tasks</div>
                        </div>
                    </Card>
                </div>

                <!-- KPI Trends -->
                <Card v-if="loading" class="mt-8 animate-pulse"><div class="border-b border-forest-700/10 px-6 py-4"><Skeleton class="h-5 w-48" /></div><div class="grid grid-cols-2 gap-6 p-6"><Skeleton v-for="i in 4" :key="i" class="h-44 rounded-lg" /></div></Card>
                <Card v-else-if="kpiTrends?.length" class="mt-8 animate-fade-in">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-lg font-semibold text-forest-800">My KPI Trends (12 months)</h3>
                        <Link :href="route('kpis.index')" class="text-sm font-medium text-forest-700 hover:text-forest-800">View all KPIs →</Link>
                    </div>
                    <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">
                        <div v-for="trend in kpiTrends" :key="trend.kpi_id" class="rounded-lg border border-forest-400/20 p-4 transition-all duration-200 hover:shadow-md">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-sm font-semibold text-forest-800">{{ trend.kpi_name }}</h4>
                                <span class="text-xs text-forest-700/60">{{ trend.unit }}</span>
                            </div>
                            <div class="h-44">
                                <Line v-if="trend.data.length" :data="chartData(trend)" :options="lineOptions(trend)" />
                                <div v-else class="flex h-full items-center justify-center text-sm text-forest-700/60">No data</div>
                            </div>
                        </div>
                    </div>
                </Card>

                <!-- Bottom Grid: Announcements + OKRs -->
                <div v-if="loading" class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <Card class="animate-pulse"><div class="border-b border-forest-700/10 px-6 py-4"><Skeleton class="h-5 w-44" /></div><div class="space-y-4 p-6"><Skeleton v-for="i in 3" :key="i" class="h-12 w-full" /></div></Card>
                    <Card class="animate-pulse"><div class="border-b border-forest-700/10 px-6 py-4"><Skeleton class="h-5 w-28" /></div><div class="space-y-4 p-6"><Skeleton v-for="i in 3" :key="i" class="h-12 w-full" /></div></Card>
                </div>
                <div v-else class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <Card class="animate-fade-in">
                        <div class="border-b border-forest-700/10 px-6 py-4">
                            <h3 class="text-lg font-semibold text-forest-800">Recent Announcements</h3>
                        </div>
                        <div class="divide-y divide-forest-700/10">
                            <div v-for="ann in announcements" :key="ann.id" class="px-6 py-4 transition-colors hover:bg-forest-700/5">
                                <div class="flex items-center gap-2">
                                    <Badge v-if="ann.is_pinned" variant="pending" class="text-[10px]">PINNED</Badge>
                                    <Badge :variant="ann.priority === 'urgent' ? 'destructive' : ann.priority === 'high' ? 'pending' : 'default'" class="text-[10px]">{{ ann.priority }}</Badge>
                                    <span class="text-xs text-forest-700/60">{{ ann.type }}</span>
                                </div>
                                <Link :href="route('comms.announcements')" class="mt-1 block text-sm font-medium text-forest-800 hover:text-forest-700">{{ ann.title }}</Link>
                                <p class="mt-1 text-xs text-forest-700/60">{{ ann.published_at }}</p>
                            </div>
                            <div v-if="announcements.length === 0" class="px-6 py-8 text-center text-sm text-forest-700/60">No announcements</div>
                        </div>
                    </Card>

                    <Card class="animate-fade-in" style="animation-delay: 0.1s">
                        <div class="border-b border-forest-700/10 px-6 py-4">
                            <h3 class="text-lg font-semibold text-forest-800">Active OKRs</h3>
                        </div>
                        <div class="divide-y divide-forest-700/10">
                            <div v-for="okr in activeOkrs" :key="okr.id" class="px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-forest-800">{{ okr.title }}</p>
                                    <span class="text-xs text-forest-700/60">{{ okr.type }}</span>
                                </div>
                                <div class="mt-2 flex items-center gap-2">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-forest-700/15">
                                        <div class="h-full rounded-full bg-forest-700 transition-all duration-500" :style="{ width: okr.progress + '%' }"></div>
                                    </div>
                                    <span class="text-xs text-forest-700/60">{{ okr.progress }}%</span>
                                </div>
                            </div>
                            <div v-if="activeOkrs.length === 0" class="px-6 py-8 text-center text-sm text-forest-700/60">No active OKRs</div>
                        </div>
                    </Card>
                </div>

                <!-- Courses -->
                <Card v-if="loading" class="mt-6 animate-pulse"><div class="border-b border-forest-700/10 px-6 py-4"><Skeleton class="h-5 w-28" /></div><div class="space-y-4 p-6"><Skeleton v-for="i in 3" :key="i" class="h-12 w-full" /></div></Card>
                <Card v-else class="mt-6 animate-fade-in">
                    <div class="border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-lg font-semibold text-forest-800">My Courses</h3>
                    </div>
                    <div class="divide-y divide-forest-700/10">
                        <div v-for="course in courseEnrollments" :key="course.id" class="flex items-center justify-between px-6 py-4 transition-colors hover:bg-forest-700/5">
                            <div>
                                <p class="text-sm font-medium text-forest-800">{{ course.title }}</p>
                                <p class="text-xs text-forest-700/60">Status: {{ course.status }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-24 overflow-hidden rounded-full bg-forest-700/15">
                                    <div class="h-full rounded-full bg-green-500 transition-all duration-500" :style="{ width: course.progress + '%' }"></div>
                                </div>
                                <span class="text-xs text-forest-700/60">{{ course.progress }}%</span>
                            </div>
                        </div>
                        <div v-if="courseEnrollments.length === 0" class="px-6 py-8 text-center text-sm text-forest-700/60">No course enrollments</div>
                    </div>
                </Card>

                <!-- Quick Plan Dialog -->
                <Dialog :open="showPlanModal" @update:open="showPlanModal = $event"
                    :title="'Add Task for ' + planSlot.date + ' ' + (slotStart[planSlot.timeIdx] || '') + '–' + (slotEnd[planSlot.timeIdx] || '')">
                    <form @submit.prevent="submitPlan" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-foreground">Title</label>
                            <Input v-model="planForm.title" required class="mt-1" />
                            <p v-if="planForm.errors.title" class="mt-1 text-xs text-destructive">{{ planForm.errors.title }}</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-foreground">Start</label>
                                <Input v-model="planForm.planned_start" type="time" class="mt-1" />
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-foreground">End</label>
                                <Input v-model="planForm.planned_end" type="time" class="mt-1" />
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <Button type="button" variant="outline" @click="showPlanModal = false">Cancel</Button>
                            <Button type="submit" size="pill" :disabled="planForm.processing"><Plus class="h-4 w-4" /> Add</Button>
                        </div>
                    </form>
                </Dialog>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
