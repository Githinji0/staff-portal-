<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import { Chart, registerables } from 'chart.js';
import { Line, Doughnut, Bar } from 'vue-chartjs';
import {
    TrendingUp, TrendingDown, Users, DollarSign, Activity,
    Cloud, Droplets, Thermometer, Wind, Sun, Leaf,
    Zap, ArrowUpRight, ArrowDownRight, Eye, BarChart3,
    Calendar, Clock, Bell, MoreHorizontal,
} from 'lucide-vue-next';

Chart.register(...registerables);

const currentTime = ref(new Date());
onMounted(() => {
    setInterval(() => { currentTime.value = new Date(); }, 1000);
});

const timeStr = computed(() =>
    currentTime.value.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' })
);
const dateStr = computed(() =>
    currentTime.value.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })
);

// Stat cards
const stats = [
    { label: 'Total Revenue', value: '$184.2K', change: '+12.5%', up: true, icon: DollarSign },
    { label: 'Active Users', value: '24,563', change: '+8.2%', up: true, icon: Users },
    { label: 'Conversion Rate', value: '3.24%', change: '-0.8%', up: false, icon: Activity },
    { label: 'Avg Session', value: '4m 32s', change: '+6.1%', up: true, icon: Clock },
    { label: 'Bounce Rate', value: '18.7%', change: '-2.3%', up: true, icon: TrendingDown },
    { label: 'Page Views', value: '892.4K', change: '+15.3%', up: true, icon: Eye },
];

// Climate metrics
const climateMetrics = [
    { label: 'Temperature', value: '22.4°C', sub: 'Feels like 21°C', icon: Thermometer, color: '#E8594E' },
    { label: 'Humidity', value: '58%', sub: 'Dew point 13°C', icon: Droplets, color: '#4A90D9' },
    { label: 'Wind Speed', value: '12.6 km/h', sub: 'Gusts 18 km/h', icon: Wind, color: '#8EB69B' },
    { label: 'UV Index', value: '3.2', sub: 'Moderate', icon: Sun, color: '#F5A623' },
    { label: 'Air Quality', value: '42', sub: 'Good (AQI)', icon: Leaf, color: '#7ED321' },
    { label: 'Rainfall', value: '0.3 mm', sub: 'Chance 15%', icon: Cloud, color: '#5B9BD5' },
];

// Revenue chart data
const revenueChartData = {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    datasets: [{
        label: 'Revenue 2025',
        data: [18, 22, 28, 35, 42, 48, 52, 58, 62, 68, 72, 78],
        borderColor: '#235347',
        backgroundColor: (ctx) => {
            if (!ctx.chart.chartArea) return 'rgba(35, 83, 71, 0.08)';
            const g = ctx.chart.ctx.createLinearGradient(0, ctx.chart.chartArea.top, 0, ctx.chart.chartArea.bottom);
            g.addColorStop(0, 'rgba(35, 83, 71, 0.25)');
            g.addColorStop(1, 'rgba(35, 83, 71, 0.01)');
            return g;
        },
        fill: true,
        tension: 0.4,
        borderWidth: 3,
        pointRadius: 0,
        pointHoverRadius: 6,
        pointHoverBackgroundColor: '#235347',
        pointHoverBorderColor: '#DAF1DE',
        pointHoverBorderWidth: 3,
    }],
};

const revenueChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0B2B26', titleColor: '#DAF1DE', bodyColor: '#8EB69B', padding: 12, cornerRadius: 12, displayColors: false } },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(142, 182, 155, 0.1)' }, ticks: { color: '#8EB69B', callback: (v) => '$' + v + 'K', font: { size: 11 } } },
        x: { grid: { display: false }, ticks: { color: '#8EB69B', font: { size: 11 } } },
    },
    interaction: { intersect: false, mode: 'index' },
};

// User acquisition chart
const userAcqData = {
    labels: ['Organic', 'Paid Ads', 'Social', 'Referral', 'Direct'],
    datasets: [{
        data: [42, 25, 18, 10, 5],
        backgroundColor: ['#235347', '#163B32', '#8EB69B', '#5B9BD5', '#E8594E'],
        borderWidth: 0,
        hoverOffset: 8,
    }],
};

const userAcqOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '68%',
    plugins: {
        legend: { display: false },
        tooltip: { backgroundColor: '#0B2B26', titleColor: '#DAF1DE', bodyColor: '#8EB69B', padding: 12, cornerRadius: 12 },
    },
};

// Weekly traffic bar chart
const weeklyTrafficData = {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    datasets: [{
        label: 'Visitors',
        data: [4200, 5100, 4800, 6300, 5900, 3800, 2100],
        backgroundColor: ['#235347', '#163B32', '#235347', '#163B32', '#235347', '#8EB69B', '#8EB69B'],
        borderRadius: 8,
        borderSkipped: false,
        barPercentage: 0.6,
    }],
};

const weeklyTrafficOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#0B2B26', titleColor: '#DAF1DE', bodyColor: '#8EB69B', padding: 12, cornerRadius: 12 } },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(142, 182, 155, 0.1)' }, ticks: { color: '#8EB69B', font: { size: 11 }, callback: (v) => (v / 1000) + 'K' } },
        x: { grid: { display: false }, ticks: { color: '#8EB69B', font: { size: 11 } } },
    },
};

// Secondary line chart data (page views trend)
const pageViewsData = {
    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
    datasets: [
        {
            label: 'Desktop',
            data: [45, 52, 48, 58, 62, 55, 68, 72],
            borderColor: '#235347',
            backgroundColor: 'rgba(35, 83, 71, 0.05)',
            fill: true,
            tension: 0.4,
            borderWidth: 2.5,
            pointRadius: 0,
        },
        {
            label: 'Mobile',
            data: [32, 38, 35, 42, 48, 44, 52, 58],
            borderColor: '#8EB69B',
            backgroundColor: 'rgba(142, 182, 155, 0.05)',
            fill: true,
            tension: 0.4,
            borderWidth: 2.5,
            pointRadius: 0,
        },
    ],
};

const pageViewsOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { labels: { color: '#8EB69B', boxWidth: 8, boxHeight: 8, usePointStyle: true, padding: 16, font: { size: 11 } } },
        tooltip: { backgroundColor: '#0B2B26', titleColor: '#DAF1DE', bodyColor: '#8EB69B', padding: 12, cornerRadius: 12 },
    },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(142, 182, 155, 0.1)' }, ticks: { color: '#8EB69B', font: { size: 11 }, callback: (v) => v + 'K' } },
        x: { grid: { display: false }, ticks: { color: '#8EB69B', font: { size: 11 } } },
    },
    interaction: { intersect: false, mode: 'index' },
};

// Acquisition channels list
const channels = [
    { name: 'Organic Search', pct: 42, color: '#235347', value: '10,452' },
    { name: 'Paid Advertising', pct: 25, color: '#163B32', value: '6,224' },
    { name: 'Social Media', pct: 18, color: '#8EB69B', value: '4,481' },
    { name: 'Referral Links', pct: 10, color: '#5B9BD5', value: '2,489' },
    { name: 'Direct Traffic', pct: 5, color: '#E8594E', value: '1,245' },
];

// Recent activities
const activities = [
    { action: 'New user registered', detail: 'Sarah Johnson created an account', time: '2 min ago', type: 'user' },
    { action: 'Payment received', detail: '$2,450.00 from Acme Corp', time: '15 min ago', type: 'payment' },
    { action: 'Server alert', detail: 'CPU usage spiked to 82% on app-server-03', time: '28 min ago', type: 'alert' },
    { action: 'Deployment complete', detail: 'v3.2.1 pushed to production', time: '1 hour ago', type: 'deploy' },
    { action: 'New feedback', detail: '4.8★ rating from 12 responses this week', time: '2 hours ago', type: 'feedback' },
    { action: 'Database backup', detail: 'Weekly backup completed (2.4 GB)', time: '3 hours ago', type: 'backup' },
    { action: 'SSL cert renewed', detail: 'wildcard.example.com — expires Dec 2026', time: '5 hours ago', type: 'security' },
];

// Top pages table
const topPages = [
    { page: '/dashboard', views: '12,458', bounce: '12.3%', avgTime: '4m 52s' },
    { page: '/analytics/reports', views: '8,734', bounce: '8.7%', avgTime: '6m 12s' },
    { page: '/settings/profile', views: '6,210', bounce: '22.1%', avgTime: '2m 34s' },
    { page: '/pricing', views: '5,892', bounce: '35.6%', avgTime: '1m 48s' },
    { page: '/docs/api', views: '4,567', bounce: '18.4%', avgTime: '3m 05s' },
    { page: '/blog', views: '3,921', bounce: '42.1%', avgTime: '1m 22s' },
];

// Real-time visitors
const realTimeVisitors = ref(847);
const visitorChange = ref('+12');

onMounted(() => {
    setInterval(() => {
        realTimeVisitors.value = Math.floor(800 + Math.random() * 200);
        visitorChange.value = (Math.random() > 0.5 ? '+' : '-') + Math.floor(Math.random() * 25);
    }, 5000);
});

const performanceScore = 94;
const scoreColor = performanceScore >= 90 ? '#235347' : performanceScore >= 70 ? '#F5A623' : '#E8594E';
</script>

<template>
    <Head title="Analytics Dashboard" />
    <div class="analytics min-h-screen bg-gradient-to-br from-[#051F20] via-[#0B2B26] to-[#0A2622] p-6 font-sans text-card-foreground selection:bg-forest-700/30 selection:text-forest-100">
        <div class="mx-auto max-w-[1600px]">
            <!-- Header -->
            <div class="mb-8 flex animate-fade-in items-start justify-between">
                <div>
                    <div class="mb-1 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-forest-800/60 backdrop-blur-sm ring-1 ring-forest-400/20">
                            <BarChart3 class="h-5 w-5 text-forest-400" />
                        </div>
                        <h1 class="text-2xl font-bold tracking-tight text-forest-100">Analytics</h1>
                        <div class="ml-2 rounded-full bg-forest-800/60 px-3 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-forest-400 ring-1 ring-forest-400/20">Live</div>
                    </div>
                    <p class="mt-1 text-sm text-forest-400">{{ dateStr }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 rounded-2xl bg-forest-800/60 px-4 py-2.5 backdrop-blur-sm ring-1 ring-forest-400/20">
                        <div class="h-2 w-2 animate-pulse rounded-full bg-green-400 shadow-[0_0_8px_rgba(74,222,128,0.5)]"></div>
                        <span class="text-sm font-semibold text-forest-100 tabular-nums">{{ realTimeVisitors }}</span>
                        <span class="text-xs text-forest-400">active</span>
                        <span :class="['ml-1 text-xs font-medium', visitorChange.startsWith('+') ? 'text-green-400' : 'text-red-400']">{{ visitorChange }}</span>
                    </div>
                    <button class="flex h-10 w-10 items-center justify-center rounded-2xl bg-forest-800/60 backdrop-blur-sm ring-1 ring-forest-400/20 text-forest-400 transition-all duration-200 hover:bg-forest-700/60 hover:text-forest-100">
                        <Bell class="h-4 w-4" />
                    </button>
                    <button class="flex h-10 w-10 items-center justify-center rounded-2xl bg-forest-800/60 backdrop-blur-sm ring-1 ring-forest-400/20 text-forest-400 transition-all duration-200 hover:bg-forest-700/60 hover:text-forest-100">
                        <MoreHorizontal class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Row 1: Stat Cards (Bento) -->
            <div class="mb-6 grid animate-fade-in grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                <div v-for="(stat, i) in stats" :key="stat.label"
                    class="group relative overflow-hidden rounded-3xl bg-forest-100 p-5 shadow-lg shadow-black/10 transition-all duration-500 hover:-translate-y-1 hover:shadow-xl hover:shadow-black/15"
                    :style="{ animationDelay: i * 80 + 'ms' }">
                    <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-forest-700/5 transition-all duration-500 group-hover:scale-150 group-hover:bg-forest-700/10"></div>
                    <div class="relative z-10">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-[11px] font-medium uppercase tracking-wider text-forest-700/60">{{ stat.label }}</span>
                            <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-forest-700/10 text-forest-700">
                                <component :is="stat.icon" class="h-4 w-4" />
                            </div>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-bold tracking-tight text-forest-800">{{ stat.value }}</span>
                            <span :class="[
                                'inline-flex items-center gap-0.5 rounded-full px-1.5 py-0.5 text-[10px] font-semibold',
                                stat.up ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600'
                            ]">
                                <component :is="stat.up ? ArrowUpRight : ArrowDownRight" class="h-3 w-3" />
                                {{ stat.change }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Revenue Chart (large) + Climate Metrics -->
            <div class="mb-6 grid animate-fade-in grid-cols-1 gap-4 lg:grid-cols-3" style="animation-delay: 0.1s">
                <!-- Revenue Chart - spans 2 cols -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 p-6 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15 lg:col-span-2">
                    <div class="mb-5 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-forest-800">Revenue Overview</h3>
                            <p class="mt-0.5 text-[11px] text-forest-700/60">Monthly revenue in thousands</p>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl bg-forest-700/10 px-3 py-1.5 text-xs">
                            <span class="font-medium text-forest-700">$184.2K</span>
                            <span class="flex items-center gap-1 text-green-600">
                                <TrendingUp class="h-3.5 w-3.5" />
                                12.5%
                            </span>
                        </div>
                    </div>
                    <div class="h-72">
                        <Line :data="revenueChartData" :options="revenueChartOptions" />
                    </div>
                </div>

                <!-- Climate Metrics - spans 1 col -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="border-b border-forest-700/10 px-6 py-4">
                        <div class="flex items-center gap-2">
                            <Cloud class="h-4 w-4 text-forest-700" />
                            <h3 class="text-sm font-semibold text-forest-800">Climate Metrics</h3>
                        </div>
                    </div>
                    <div class="divide-y divide-forest-700/10">
                        <div v-for="metric in climateMetrics" :key="metric.label"
                            class="flex items-center justify-between px-6 py-3.5 transition-colors duration-200 hover:bg-forest-700/5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-xl" :style="{ backgroundColor: metric.color + '15' }">
                                    <component :is="metric.icon" class="h-4 w-4" :style="{ color: metric.color }" />
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-forest-800">{{ metric.label }}</p>
                                    <p class="text-[10px] text-forest-700/60">{{ metric.sub }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-bold text-forest-800">{{ metric.value }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: User Acquisition Doughnut + Weekly Traffic Bar + Activity Feed -->
            <div class="mb-6 grid animate-fade-in grid-cols-1 gap-4 lg:grid-cols-3" style="animation-delay: 0.2s">
                <!-- User Acquisition Doughnut -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">User Acquisition</h3>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex justify-center">
                            <div class="relative h-44 w-44">
                                <Doughnut :data="userAcqData" :options="userAcqOptions" />
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-2xl font-bold text-forest-800">24.5K</span>
                                    <span class="text-[10px] text-forest-700/60">Total Users</span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div v-for="ch in channels" :key="ch.name"
                                class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-colors hover:bg-forest-700/5">
                                <div class="h-2.5 w-2.5 rounded-full shrink-0" :style="{ backgroundColor: ch.color }"></div>
                                <span class="flex-1 text-xs font-medium text-forest-800">{{ ch.name }}</span>
                                <span class="text-xs text-forest-700/60">{{ ch.pct }}%</span>
                                <span class="text-xs font-semibold text-forest-800 tabular-nums">{{ ch.value }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Weekly Traffic Bar Chart -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">Weekly Traffic</h3>
                        <span class="text-[10px] font-medium text-forest-700/60">This week</span>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex items-baseline gap-3">
                            <span class="text-3xl font-bold text-forest-800">32.2K</span>
                            <span class="flex items-center gap-1 text-xs font-medium text-green-600">
                                <TrendingUp class="h-3.5 w-3.5" />
                                +8.3%
                            </span>
                        </div>
                        <div class="h-48">
                            <Bar :data="weeklyTrafficData" :options="weeklyTrafficOptions" />
                        </div>
                    </div>
                </div>

                <!-- Activity Feed -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">Activity Feed</h3>
                        <span class="text-[10px] font-medium text-forest-700/60">Live</span>
                    </div>
                    <div class="max-h-[380px] overflow-y-auto">
                        <div v-for="(act, i) in activities" :key="i"
                            class="flex items-start gap-3 border-b border-forest-700/10 px-6 py-3.5 transition-colors duration-200 last:border-0 hover:bg-forest-700/5">
                            <div :class="[
                                'mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-xl',
                                act.type === 'user' ? 'bg-blue-100 text-blue-600' :
                                act.type === 'payment' ? 'bg-green-100 text-green-600' :
                                act.type === 'alert' ? 'bg-red-100 text-red-500' :
                                act.type === 'deploy' ? 'bg-purple-100 text-purple-600' :
                                act.type === 'feedback' ? 'bg-amber-100 text-amber-600' :
                                'bg-forest-700/10 text-forest-700'
                            ]">
                                <Zap class="h-3.5 w-3.5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-forest-800">{{ act.action }}</p>
                                <p class="mt-0.5 text-[11px] text-forest-700/60 truncate">{{ act.detail }}</p>
                            </div>
                            <span class="shrink-0 text-[10px] text-forest-700/40">{{ act.time }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 4: Traffic Sources Line Chart + Top Pages Table + Performance -->
            <div class="mb-6 grid animate-fade-in grid-cols-1 gap-4 lg:grid-cols-3" style="animation-delay: 0.3s">
                <!-- Traffic Sources Line -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15 lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">Traffic Sources — 8 Weeks</h3>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-1.5">
                                <div class="h-2.5 w-2.5 rounded-full bg-forest-700"></div>
                                <span class="text-[10px] text-forest-700/60">Desktop</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="h-2.5 w-2.5 rounded-full bg-forest-400"></div>
                                <span class="text-[10px] text-forest-700/60">Mobile</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="h-52">
                            <Line :data="pageViewsData" :options="pageViewsOptions" />
                        </div>
                    </div>
                </div>

                <!-- Performance Score -->
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">Performance</h3>
                    </div>
                    <div class="flex flex-col items-center justify-center p-8">
                        <div class="relative mb-4">
                            <svg class="h-36 w-36 -rotate-90" viewBox="0 0 120 120">
                                <circle cx="60" cy="60" r="52" fill="none" stroke="#DAF1DE" stroke-width="8" />
                                <circle cx="60" cy="60" r="52" fill="none"
                                    :stroke="scoreColor" stroke-width="8"
                                    stroke-linecap="round"
                                    :stroke-dasharray="2 * Math.PI * 52"
                                    :stroke-dashoffset="2 * Math.PI * 52 * (1 - performanceScore / 100)"
                                    class="transition-all duration-1000 ease-out" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-3xl font-bold text-forest-800">{{ performanceScore }}</span>
                                <span class="text-[10px] font-medium text-forest-700/60">/ 100</span>
                            </div>
                        </div>
                        <div class="grid w-full grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-forest-700/10 p-3 text-center">
                                <p class="text-lg font-bold text-forest-800">98</p>
                                <p class="text-[10px] text-forest-700/60">LCP</p>
                            </div>
                            <div class="rounded-2xl bg-forest-700/10 p-3 text-center">
                                <p class="text-lg font-bold text-forest-800">92</p>
                                <p class="text-[10px] text-forest-700/60">FID</p>
                            </div>
                            <div class="rounded-2xl bg-forest-700/10 p-3 text-center">
                                <p class="text-lg font-bold text-forest-800">95</p>
                                <p class="text-[10px] text-forest-700/60">CLS</p>
                            </div>
                            <div class="rounded-2xl bg-forest-700/10 p-3 text-center">
                                <p class="text-lg font-bold text-forest-800">89</p>
                                <p class="text-[10px] text-forest-700/60">TTFB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 5: Top Pages Table -->
            <div class="animate-fade-in" style="animation-delay: 0.4s">
                <div class="overflow-hidden rounded-3xl bg-forest-100 shadow-lg shadow-black/10 transition-all duration-500 hover:shadow-xl hover:shadow-black/15">
                    <div class="flex items-center justify-between border-b border-forest-700/10 px-6 py-4">
                        <h3 class="text-sm font-semibold text-forest-800">Top Pages</h3>
                        <span class="text-[10px] font-medium text-forest-700/60">Last 30 days</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-forest-700/10 bg-forest-700/5">
                                    <th class="px-6 py-3.5 font-semibold text-forest-800">Page</th>
                                    <th class="px-6 py-3.5 font-semibold text-forest-800">Page Views</th>
                                    <th class="px-6 py-3.5 font-semibold text-forest-800">Bounce Rate</th>
                                    <th class="px-6 py-3.5 font-semibold text-forest-800">Avg. Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-forest-700/10">
                                <tr v-for="page in topPages" :key="page.page"
                                    class="transition-colors duration-200 hover:bg-forest-700/5">
                                    <td class="px-6 py-4 font-medium text-forest-800">{{ page.page }}</td>
                                    <td class="px-6 py-4 tabular-nums text-forest-700/80">{{ page.views }}</td>
                                    <td class="px-6 py-4 tabular-nums">
                                        <span :class="parseFloat(page.bounce) > 30 ? 'text-red-500' : 'text-green-600'">
                                            {{ page.bounce }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 tabular-nums text-forest-700/80">{{ page.avgTime }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 flex animate-fade-in items-center justify-between border-t border-forest-400/10 py-4 text-xs text-forest-400/60" style="animation-delay: 0.5s">
                <span>Analytics Dashboard v2.0 — Data refreshed every 30 seconds</span>
                <span class="flex items-center gap-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-green-400"></span>
                    System healthy
                </span>
            </div>
        </div>
    </div>
</template>
