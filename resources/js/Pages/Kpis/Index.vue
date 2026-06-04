<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Chart, registerables } from 'chart.js';
import { Line } from 'vue-chartjs';
import { Button } from '@/Components/ui/button/index.js';
import { Badge } from '@/Components/ui/badge/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Target, Save, ClipboardCheck, Trash2 } from 'lucide-vue-next';

Chart.register(...registerables);

const props = defineProps({ kpis: Array, entries: Array, trends: Array, employees: Array, isAdmin: Boolean, periods: Array, currentPeriod: String });

const selectedPeriod = ref(props.currentPeriod);
const filterUser = ref('');
const editingId = ref(null);
const assigningId = ref(null);

const filteredEntries = computed(() => {
    let list = props.entries;
    if (filterUser.value) list = list.filter(e => e.user_id === parseInt(filterUser.value));
    return list;
});

const chartEntries = computed(() => filteredEntries.value.filter(e => e.score !== null));

const avgScore = computed(() => {
    const withScore = chartEntries.value;
    return withScore.length ? (withScore.reduce((s, e) => s + e.score, 0) / withScore.length).toFixed(1) : null;
});

const changePeriod = (p) => {
    selectedPeriod.value = p;
    router.get(route('kpis.index'), { period: p, user: filterUser.value || undefined }, { preserveState: true, replace: true });
};

const changeFilter = () => {
    router.get(route('kpis.index'), { period: selectedPeriod.value, user: filterUser.value || undefined }, { preserveState: true, replace: true });
};

const barColor = (score) => {
    if (score >= 100) return '#16a34a';
    if (score >= 80) return '#2563eb';
    if (score >= 60) return '#ca8a04';
    return '#dc2626';
};

const scoreColor = (s) => {
    if (s === null || s === undefined) return 'text-gray-400';
    if (s >= 100) return 'text-green-600';
    if (s >= 80) return 'text-blue-600';
    if (s >= 60) return 'text-yellow-600';
    return 'text-red-600';
};

const ratingLabel = (r) => {
    const map = { far_below: 'Far Below', below: 'Below', meets: 'Meets', exceeds: 'Exceeds', far_exceeds: 'Far Exceeds' };
    return map[r] || r;
};

const ratingColor = (r) => {
    const map = { far_below: 'bg-red-100 text-red-700', below: 'bg-yellow-100 text-yellow-700', meets: 'bg-blue-100 text-blue-700', exceeds: 'bg-green-100 text-green-700', far_exceeds: 'bg-purple-100 text-purple-700' };
    return map[r] || 'bg-gray-100 text-gray-700';
};

const lineOptions = (trend) => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: (ctx) => {
                    const d = trend.data[ctx.dataIndex];
                    return `Score: ${d.score}%  |  Actual: ${d.actual} / Target: ${d.target} ${trend.unit}`;
                }
            }
        }
    },
    scales: {
        y: {
            min: 0,
            max: 150,
            ticks: { callback: (v) => v + '%' },
            grid: { color: 'rgba(0,0,0,0.06)' },
        },
        x: {
            grid: { display: false },
        }
    },
    elements: {
        line: { tension: 0.3 },
        point: { radius: 3, hoverRadius: 5 },
    },
});

const chartData = (trend) => ({
    labels: trend.data.map(d => d.label),
    datasets: [
        {
            data: trend.data.map(d => d.score),
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            fill: true,
            borderWidth: 2,
        },
    ],
});

const assignForm = useForm({ kpi_id: '', user_id: '', target_value: '', weight: '1.00', period: props.currentPeriod });
const startAssign = () => {
    assignForm.kpi_id = '';
    assignForm.user_id = '';
    assignForm.target_value = '';
    assignForm.weight = '1.00';
    assignForm.period = props.currentPeriod;
    assigningId.value = 'new';
};
const saveAssign = () => {
    assignForm.post(route('kpis.store'), {
        preserveScroll: true,
        onSuccess: () => { assigningId.value = null; assignForm.reset(); }
    });
};

const resultForm = useForm({ actual_value: '', notes: '' });
const editResult = (entry) => {
    editingId.value = entry.id;
    resultForm.actual_value = entry.actual ?? '';
    resultForm.notes = entry.notes || '';
};
const saveResult = (id) => {
    resultForm.put(route('kpis.result.update', id), {
        preserveScroll: true,
        onSuccess: () => { editingId.value = null; resultForm.reset(); }
    });
};

const removeEntry = (id) => {
    if (confirm('Remove this KPI entry?')) {
        router.delete(route('kpis.destroy', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="KPIs" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Key Performance Indicators</h2>
                <div class="flex items-center gap-3">
                    <select v-if="isAdmin" v-model="filterUser" @change="changeFilter" class="rounded-md border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        <option value="">All Employees</option>
                        <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.name }}</option>
                    </select>
                    <select :value="selectedPeriod" @change="changePeriod($event.target.value)" class="rounded-md border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        <option v-for="p in periods" :key="p.value" :value="p.value">{{ p.label }}</option>
                    </select>
                    <Button v-if="isAdmin" size="pill" @click="startAssign"><Target class="h-4 w-4" /> Assign KPI</Button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Performance Trends (line charts) -->
                <div v-if="trends.length" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Performance Trends (12 months)</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">
                        <div v-for="trend in trends" :key="trend.kpi_id" class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ trend.kpi_name }}</h4>
                                <span class="text-xs text-gray-400">{{ trend.unit }}</span>
                            </div>
                            <div class="h-48">
                                <Line v-if="trend.data.length" :data="chartData(trend)" :options="lineOptions(trend)" />
                                <div v-else class="flex h-full items-center justify-center text-sm text-gray-400">No trend data</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current period bar chart -->
                <div v-if="chartEntries.length" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ selectedPeriod }} Overview</h3>
                            <div v-if="avgScore" class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Average Score:</span>
                                <span :class="['text-lg font-bold', scoreColor(parseFloat(avgScore))]">{{ avgScore }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-5">
                            <div v-for="entry in chartEntries" :key="entry.id">
                                <div class="mb-1 flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ entry.kpi_name }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-400">{{ entry.target.toLocaleString() }} {{ entry.kpi_unit }}</span>
                                        <span class="text-sm font-semibold" :class="scoreColor(entry.score)">{{ entry.score }}%</span>
                                        <span v-if="entry.rating" :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', ratingColor(entry.rating)]">{{ ratingLabel(entry.rating) }}</span>
                                    </div>
                                </div>
                                <div class="relative h-5 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-600">
                                    <div class="h-full rounded-full transition-all duration-500" :style="{ width: Math.min(entry.score, 100) + '%', backgroundColor: barColor(entry.score) }"></div>
                                    <div v-if="entry.score > 100" class="absolute inset-0 flex items-center justify-end pr-2">
                                        <span class="text-xs font-bold text-white drop-shadow-md">+{{ (entry.score - 100).toFixed(0) }}%</span>
                                    </div>
                                </div>
                                <div v-if="entry.score > 100" class="relative mt-0.5" :style="{ marginLeft: '100%' }">
                                    <div class="h-5 rounded-full bg-purple-500 opacity-60" :style="{ width: Math.min(entry.score - 100, 50) + '%' }"></div>
                                </div>
                                <div class="mt-1 flex text-xs text-gray-400">
                                    <span>Target: {{ entry.target.toLocaleString() }} {{ entry.kpi_unit }}</span>
                                    <span v-if="entry.actual !== null" class="ml-3">Actual: {{ entry.actual }} {{ entry.kpi_unit }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assign KPI form -->
                <div v-if="assigningId === 'new'" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700"><h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Assign KPI</h3></div>
                    <form @submit.prevent="saveAssign" class="p-6">
                        <div class="grid grid-cols-5 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500">KPI</label>
                                <select v-model="assignForm.kpi_id" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                    <option value="">Select KPI</option>
                                    <option v-for="k in kpis" :key="k.id" :value="k.id">{{ k.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Employee</label>
                                <select v-model="assignForm.user_id" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                    <option value="">Select</option>
                                    <option v-for="e in employees" :key="e.id" :value="e.id">{{ e.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Target</label>
                                <input type="number" v-model="assignForm.target_value" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Weight</label>
                                <input type="number" step="0.1" v-model="assignForm.weight" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                            </div>
                            <div class="flex items-end gap-2">
                                <Button type="submit" size="pill-sm" :disabled="assignForm.processing"><Save class="h-3.5 w-3.5" /> Save</Button>
                                <Button type="button" size="pill-sm" variant="outline" @click="assigningId = null">Cancel</Button>
                            </div>
                        </div>
                        <p v-if="assignForm.errors.kpi_id" class="mt-2 text-xs text-red-500">{{ assignForm.errors.kpi_id }}</p>
                    </form>
                </div>

                <!-- KPI Table -->
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ selectedPeriod }} — {{ filteredEntries.length }} entries</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">KPI</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Target</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Actual</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Score</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Rating</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <template v-for="entry in filteredEntries" :key="entry.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ entry.kpi_name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ entry.target.toLocaleString() }} <span class="text-xs text-gray-400">{{ entry.kpi_unit }}</span></td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ entry.actual ?? '—' }}</td>
                                        <td class="px-6 py-4 text-sm font-medium" :class="scoreColor(entry.score)">{{ entry.score !== null ? entry.score + '%' : '—' }}</td>
                                        <td class="px-6 py-4"><span v-if="entry.rating" :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', ratingColor(entry.rating)]">{{ ratingLabel(entry.rating) }}</span><span v-else class="text-xs text-gray-400">Pending</span></td>
                                        <td class="px-6 py-4 text-right">
                                            <Button v-if="isAdmin && editingId !== entry.id" size="pill-sm" variant="ghost" @click="editResult(entry)"><ClipboardCheck class="h-3.5 w-3.5" /> Record</Button>
                                            <Button v-if="isAdmin" size="pill-sm" variant="ghost" class="text-destructive hover:bg-destructive/10" @click="removeEntry(entry.id)"><Trash2 class="h-3.5 w-3.5" /> Remove</Button>
                                        </td>
                                    </tr>
                                    <tr v-if="editingId === entry.id">
                                        <td colspan="6" class="bg-gray-50 px-6 py-3 dark:bg-gray-700">
                                            <form @submit.prevent="saveResult(entry.id)" class="flex items-center gap-3">
                                                <div>
                                                    <label class="block text-xs text-gray-500">Actual ({{ entry.kpi_unit }})</label>
                                                    <input type="number" v-model="resultForm.actual_value" class="w-32 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Notes</label>
                                                    <input type="text" v-model="resultForm.notes" class="w-64 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" placeholder="Optional notes" />
                                                </div>
                                                <Button type="submit" size="pill-sm" class="mt-5" :disabled="resultForm.processing"><Save class="h-3.5 w-3.5" /> Save</Button>
                                                <Button type="button" size="pill-sm" variant="outline" class="mt-5" @click="editingId = null">Cancel</Button>
                                            </form>
                                            <p v-if="resultForm.errors.actual_value" class="mt-1 text-xs text-red-500">{{ resultForm.errors.actual_value }}</p>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-if="filteredEntries.length === 0"><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No KPI entries for this period. Admins can assign KPIs above.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- KPI Definitions -->
                <div class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700"><h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">KPI Definitions ({{ kpis.length }})</h3></div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">KPI</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Unit</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Default Target</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Weight</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Period</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="k in kpis" :key="k.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ k.name }}<p v-if="k.description" class="text-xs text-gray-500">{{ k.description }}</p></td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ k.unit }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ k.target_value }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ k.weight }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ k.period_type }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
