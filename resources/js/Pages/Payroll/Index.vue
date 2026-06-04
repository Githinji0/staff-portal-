<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Chart, registerables } from 'chart.js';
import { Doughnut } from 'vue-chartjs';
import { Button } from '@/Components/ui/button/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Wallet, Pencil, Save, CheckCircle2, FileText, PieChart } from 'lucide-vue-next';

Chart.register(...registerables);

const props = defineProps({ payslips: Array, salary: Object, allSalaries: Array, employees: Array, isAdmin: Boolean, unpaidPeriods: Array, latestPeriod: String });

const generateForm = useForm({ period: props.unpaidPeriods?.[0]?.value || '' });
const selectedPeriod = ref(props.unpaidPeriods?.[0]?.value || '');

const generate = () => {
    if (!selectedPeriod.value) return;
    generateForm.period = selectedPeriod.value;
    generateForm.post(route('payroll.generate'));
};

const salaryForm = useForm({ user_id: '', base_salary: '', currency: 'KES', payment_cycle: 'monthly' });
const editingUserId = ref(null);

const editSalary = (emp) => {
    editingUserId.value = emp.id;
    salaryForm.user_id = emp.id;
    salaryForm.base_salary = emp.salary || '';
    salaryForm.currency = emp.currency || 'KES';
    salaryForm.cycle = emp.cycle || 'monthly';
};

const saveSalary = () => {
    salaryForm.post(route('payroll.salary.store'), {
        preserveScroll: true,
        onSuccess: () => { editingUserId.value = null; salaryForm.reset(); }
    });
};

const cancelEdit = () => { editingUserId.value = null; salaryForm.reset(); };

const statusChartData = computed(() => {
    const counts = { draft: 0, published: 0, paid: 0 };
    props.payslips.forEach(p => { counts[p.status] = (counts[p.status] || 0) + 1; });
    const labels = Object.keys(counts).filter(k => counts[k] > 0);
    const data = labels.map(l => counts[l]);
    const colors = { draft: '#9ca3af', published: '#3b82f6', paid: '#22c55e' };
    return {
        labels: labels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
        datasets: [{ data, backgroundColor: labels.map(l => colors[l]), borderWidth: 0 }],
    };
});

const statusChartOptions = {
    responsive: true, maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, font: { size: 11 } } },
        tooltip: {
            callbacks: {
                label: (ctx) => {
                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                    const pct = ((ctx.parsed / total) * 100).toFixed(1);
                    return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`;
                },
            },
        },
    },
};

const markAsPaid = (id) => {
    if (confirm('Mark this payslip as paid?')) {
        router.post(route('payroll.mark-paid', id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Payroll" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Payroll & Financial Ledger</h2>
                <div v-if="isAdmin" class="flex items-center gap-3">
                    <span class="text-xs text-gray-500">Latest: {{ latestPeriod || 'None' }}</span>
                    <select v-model="selectedPeriod" class="rounded-md border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                        <option value="">Select period</option>
                        <option v-for="p in unpaidPeriods" :key="p.value" :value="p.value">{{ p.label }}</option>
                    </select>
                    <Button size="pill" @click="generate" :disabled="generateForm.processing || !selectedPeriod">
                        <Wallet class="h-4 w-4" /> {{ generateForm.processing ? 'Generating...' : 'Generate Payroll' }}
                    </Button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- My Salary -->
                <div v-if="salary" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700"><h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">My Salary Structure</h3></div>
                    <div class="grid grid-cols-3 gap-4 p-6">
                        <div><label class="block text-xs font-medium text-gray-500">Base Salary</label><p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">{{ salary.currency }} {{ Number(salary.salary).toLocaleString() }}</p></div>
                        <div><label class="block text-xs font-medium text-gray-500">Currency</label><p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ salary.currency }}</p></div>
                        <div><label class="block text-xs font-medium text-gray-500">Payment Cycle</label><p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ salary.cycle }}</p></div>
                    </div>
                </div>

                <!-- Status Summary -->
                <div v-if="payslips.length" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="flex items-center gap-3 border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <PieChart class="h-5 w-5 text-gray-400" />
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Payment Status Overview</h3>
                    </div>
                    <div class="flex items-center justify-center p-6">
                        <div style="width: 220px; height: 220px">
                            <Doughnut :data="statusChartData" :options="statusChartOptions" />
                        </div>
                    </div>
                </div>

                <!-- Payslips -->
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Payslips ({{ payslips.length }})</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Period</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gross</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Deductions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Net</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Paid Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="p in payslips" :key="p.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ p.period }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ Number(p.gross).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-red-600">{{ Number(p.deductions).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-green-600">{{ Number(p.net).toLocaleString() }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span :class="['inline-flex rounded-full px-2 py-1 text-xs font-medium', p.status === 'paid' ? 'bg-green-100 text-green-700' : p.status === 'published' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700']">{{ p.status }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ p.paid_at || '—' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <Link :href="route('payroll.show', p.id)">
                                                <Button size="pill-sm" variant="ghost"><FileText class="h-3.5 w-3.5" /> View</Button>
                                            </Link>
                                            <Button v-if="isAdmin && p.status === 'published'" size="pill-sm" variant="outline" @click="markAsPaid(p.id)">
                                                <CheckCircle2 class="h-3.5 w-3.5" /> Mark Paid
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="payslips.length === 0"><td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No payslips yet. Admin can generate from salary structures.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- All Employees (admin) -->
                <div v-if="isAdmin && employees.length" class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700"><h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">All Employees — Salary Structures</h3></div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Employee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Salary</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Currency</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Cycle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <template v-for="emp in employees" :key="emp.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ emp.name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ emp.employee_num || '—' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ emp.has_salary ? Number(emp.salary).toLocaleString() : '—' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ emp.currency }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ emp.cycle }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <Button v-if="editingUserId !== emp.id" size="pill-sm" variant="ghost" @click="editSalary(emp)"><Pencil class="h-3.5 w-3.5" /> Edit</Button>
                                        </td>
                                    </tr>
                                    <tr v-if="editingUserId === emp.id">
                                        <td colspan="6" class="bg-gray-50 px-6 py-3 dark:bg-gray-700">
                                            <form @submit.prevent="saveSalary" class="flex items-center gap-3">
                                                <input type="hidden" v-model="salaryForm.user_id" />
                                                <div><label class="block text-xs text-gray-500">Salary</label><input type="number" v-model="salaryForm.base_salary" class="w-36 rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" /></div>
                                                <div><label class="block text-xs text-gray-500">Currency</label>
                                                    <select v-model="salaryForm.currency" class="rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                                        <option>KES</option>
                                                    </select>
                                                </div>
                                                <div><label class="block text-xs text-gray-500">Cycle</label>
                                                    <select v-model="salaryForm.cycle" class="rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                                        <option value="monthly">Monthly</option><option value="bi-weekly">Bi-weekly</option><option value="weekly">Weekly</option>
                                                    </select>
                                                </div>
                                                <Button type="submit" size="pill-sm" class="mt-5" :disabled="salaryForm.processing"><Save class="h-3.5 w-3.5" /> Save</Button>
                                                <Button type="button" size="pill-sm" variant="outline" class="mt-5" @click="cancelEdit">Cancel</Button>
                                            </form>
                                            <p v-if="salaryForm.errors.base_salary" class="mt-1 text-xs text-red-500">{{ salaryForm.errors.base_salary }}</p>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Salary Structures Summary -->
                <div v-if="isAdmin && allSalaries.length" class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700"><h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">All Salary Structures</h3></div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Employee</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Salary</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Currency</th><th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Cycle</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="s in allSalaries" :key="s.user" class="hover:bg-gray-50"><td class="px-6 py-4 text-sm text-gray-900">{{ s.user }}</td><td class="px-6 py-4 text-sm text-gray-900">{{ Number(s.salary).toLocaleString() }}</td><td class="px-6 py-4 text-sm text-gray-500">{{ s.currency }}</td><td class="px-6 py-4 text-sm text-gray-500">{{ s.cycle }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
