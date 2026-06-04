<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Chart, registerables } from 'chart.js';
import { Doughnut } from 'vue-chartjs';
import { Printer, ArrowLeft } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button/index.js';

Chart.register(...registerables);

const props = defineProps({ payslip: Object });

const allowanceItems = props.payslip.items.filter(i => i.type === 'allowance' || i.type === 'reimbursement');
const deductionItems = props.payslip.items.filter(i => i.type === 'deduction');

const breakdownChartData = computed(() => {
    const labels = ['Net Pay', ...deductionItems.map(i => i.name)];
    const data = [Number(props.payslip.net), ...deductionItems.map(i => Number(i.amount))];
    const colors = ['#22c55e', '#ef4444', '#f97316', '#eab308', '#a855f7'];
    return {
        labels,
        datasets: [{
            data,
            backgroundColor: colors.slice(0, data.length),
            borderColor: '#ffffff',
            borderWidth: 2,
        }],
    };
});

const breakdownChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: { padding: 16, usePointStyle: true, font: { size: 12 } },
        },
        tooltip: {
            callbacks: {
                label: (ctx) => {
                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                    const pct = ((ctx.parsed / total) * 100).toFixed(1);
                    return ` ${ctx.label}: ${Number(ctx.parsed).toLocaleString()} (${pct}%)`;
                },
            },
        },
    },
    cutout: '65%',
};

const print = () => window.print();
</script>

<template>
    <Head :title="'Payslip - ' + payslip.period" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Payslip &mdash; {{ payslip.period }}</h2>
                <div class="flex items-center gap-2">
                    <Link :href="route('payroll.index')">
                        <Button size="pill" variant="outline"><ArrowLeft class="h-4 w-4" /> Back</Button>
                    </Link>
                    <Button size="pill" @click="print"><Printer class="h-4 w-4" /> Print / PDF</Button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8 print:max-w-full print:px-0">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800 print:shadow-none print:rounded-none">
                    <div class="border-b border-gray-200 p-8 dark:border-gray-700 print:p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">PAYSLIP</h1>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Period: {{ payslip.period }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-gray-900 dark:text-white">Staff Portal</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Payroll Department</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-b border-gray-200 p-8 dark:border-gray-700 print:p-6">
                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Employee Details</h3>
                        <div class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Employee Name</label>
                                <p class="mt-1 text-sm font-medium text-gray-900 dark:text-gray-100">{{ payslip.employee_name }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Employee ID</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ payslip.employee_id }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ payslip.employee_email }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-500">Status</label>
                                <p class="mt-1">
                                    <span :class="['inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium', payslip.status === 'paid' ? 'bg-green-100 text-green-700' : payslip.status === 'published' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700']">{{ payslip.status }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-b border-gray-200 p-8 dark:border-gray-700 print:p-6">
                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Earnings</h3>
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:border-gray-700">
                                    <th class="pb-2">Description</th>
                                    <th class="pb-2 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr v-for="item in allowanceItems" :key="item.name" class="text-sm">
                                    <td class="py-2 text-gray-900 dark:text-gray-100">{{ item.name }}</td>
                                    <td class="py-2 text-right font-medium text-gray-900 dark:text-gray-100">{{ Number(item.amount).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="border-b border-gray-200 p-8 dark:border-gray-700 print:p-6">
                        <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Deductions</h3>
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:border-gray-700">
                                    <th class="pb-2">Description</th>
                                    <th class="pb-2 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                <tr v-for="item in deductionItems" :key="item.name" class="text-sm">
                                    <td class="py-2 text-gray-900 dark:text-gray-100">{{ item.name }}</td>
                                    <td class="py-2 text-right font-medium text-red-600">-{{ Number(item.amount).toLocaleString() }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="grid gap-8 border-b border-gray-200 p-8 dark:border-gray-700 sm:grid-cols-2 print:hidden">
                        <div>
                            <h3 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">Breakdown</h3>
                            <div class="mx-auto" style="max-width: 260px">
                                <Doughnut v-if="breakdownChartData" :data="breakdownChartData" :options="breakdownChartOptions" />
                            </div>
                        </div>
                        <div class="flex flex-col justify-center space-y-3">
                            <div v-for="(item, i) in breakdownChartData.labels" :key="item" class="flex items-center gap-3 text-sm">
                                <span class="h-3 w-3 rounded-full shrink-0" :style="{ backgroundColor: breakdownChartData.datasets[0].backgroundColor[i] }"></span>
                                <span class="text-gray-500 dark:text-gray-400">{{ item }}</span>
                                <span class="ml-auto font-medium text-gray-900 dark:text-gray-100">{{ Number(breakdownChartData.datasets[0].data[i]).toLocaleString() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 print:p-6">
                        <div class="ml-auto w-full max-w-sm space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Gross Pay</span>
                                <span class="font-medium text-gray-900 dark:text-gray-100">{{ Number(payslip.gross).toLocaleString() }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Total Deductions</span>
                                <span class="font-medium text-red-600">-{{ Number(payslip.deductions).toLocaleString() }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-2 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <span class="text-base font-bold text-gray-900 dark:text-white">Net Pay</span>
                                    <span class="text-xl font-bold text-green-600">{{ Number(payslip.net).toLocaleString() }}</span>
                                </div>
                            </div>
                            <div v-if="payslip.status === 'paid' && payslip.paid_at" class="border-t border-gray-200 pt-2 dark:border-gray-700">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-500">Paid on</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ payslip.paid_at }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
@media print {
    body { background: white !important; }
    @page { margin: 0.5in; }
}
</style>