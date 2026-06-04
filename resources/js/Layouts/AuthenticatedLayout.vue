<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const collapsed = ref(false);
const mobileOpen = ref(false);

const page = usePage();
const user = page.props.auth.user;
const isAdmin = user?.roles?.some(r => ['super-admin', 'admin', 'hr', 'hod'].includes(r));

const isActive = (item) => {
    if (item.pattern) return route().current(item.pattern);
    return route().current(item.route);
};

const linkClass = (item) => {
    const active = isActive(item);
    return [
        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200',
        active ? 'bg-white/10 text-white shadow-sm' : 'text-indigo-200/70 hover:bg-white/5 hover:text-white',
    ];
};
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-gradient-to-br from-[#051F20] via-[#0B2B26] to-[#0A2622]">
        <div v-if="mobileOpen" class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" @click="mobileOpen = false"></div>

        <aside :class="[
            'fixed inset-y-0 left-0 z-40 flex flex-col bg-gradient-to-br from-[#051F20] via-[#0B2B26] to-[#0A2622] text-white shadow-2xl transition-all duration-300 lg:static lg:rounded-2xl',
            collapsed ? 'w-[4.5rem]' : 'w-72',
            mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        ]">
            <div class="flex h-20 items-center justify-between px-5">
                <Link :href="route('dashboard')" class="flex shrink-0 items-center gap-3">
                    <ApplicationLogo class="h-10 w-auto fill-white drop-shadow-md" />
                    <span v-show="!collapsed" class="text-lg font-bold tracking-tight text-white">Staff Portal</span>
                </Link>
                <button @click="collapsed = !collapsed" class="hidden rounded-xl p-2 text-indigo-300 hover:bg-white/10 hover:text-white transition-colors lg:block">
                    <svg class="h-4 w-4 transition-transform duration-300" :class="{ 'rotate-180': collapsed }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>
                <button @click="mobileOpen = false" class="rounded-xl p-2 text-indigo-300 hover:bg-white/10 hover:text-white transition-colors lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="mx-4 mb-4 mt-2 h-px bg-gradient-to-r from-white/10 to-transparent"></div>

            <nav class="flex-1 overflow-y-auto space-y-1 px-3 pb-4">
                <Link :href="route('dashboard')" :class="linkClass({ route: 'dashboard' })" :title="collapsed ? 'Dashboard' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span v-show="!collapsed">Dashboard</span>
                </Link>
                <Link :href="route('tasks.index')" :class="linkClass({ pattern: 'tasks.*' })" :title="collapsed ? 'Tasks' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                    <span v-show="!collapsed">Tasks</span>
                </Link>
                <Link :href="route('payroll.index')" :class="linkClass({ pattern: 'payroll.*' })" :title="collapsed ? 'Payroll' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span v-show="!collapsed">Payroll</span>
                </Link>
                <Link :href="route('kpis.index')" :class="linkClass({ pattern: 'kpis.*' })" :title="collapsed ? 'KPIs' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    <span v-show="!collapsed">KPIs</span>
                </Link>

                <div class="my-3 h-px bg-gradient-to-r from-white/10 to-transparent"></div>

                <Link :href="route('hr.leave-requests')" :class="linkClass({ pattern: 'hr.*' })" :title="collapsed ? 'HR Services' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span v-show="!collapsed">HR Services</span>
                </Link>
                <Link :href="route('comms.announcements')" :class="linkClass({ pattern: 'comms.*' })" :title="collapsed ? 'Comms' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    <span v-show="!collapsed">Comms</span>
                </Link>
                <Link :href="route('knowledge.wiki')" :class="linkClass({ pattern: 'knowledge.*' })" :title="collapsed ? 'Knowledge' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    <span v-show="!collapsed">Knowledge</span>
                </Link>
                <Link :href="route('lnd.okrs')" :class="linkClass({ pattern: 'lnd.*' })" :title="collapsed ? 'L&D' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                    <span v-show="!collapsed">L&amp;D</span>
                </Link>

                <div class="my-3 h-px bg-gradient-to-r from-white/10 to-transparent"></div>

                <Link v-if="isAdmin" :href="route('admin.index')" :class="linkClass({ pattern: 'admin.*' })" :title="collapsed ? 'Admin' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span v-show="!collapsed">Admin</span>
                </Link>

                <div class="my-3 h-px bg-gradient-to-r from-white/10 to-transparent"></div>

                <Link :href="route('logout')" method="post" as="button" :class="linkClass({ route: 'logout' })" :title="collapsed ? 'Log Out' : ''">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span v-show="!collapsed">Log Out</span>
                </Link>
            </nav>

            <div class="mx-4 mt-2 h-px bg-gradient-to-r from-white/10 to-transparent"></div>

            <div class="p-4">
                <div v-if="!collapsed" class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-sm font-bold text-white shadow-lg">
                        {{ user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ user?.name }}</p>
                        <p class="truncate text-xs text-indigo-300/70">{{ user?.email }}</p>
                    </div>
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="flex rounded-xl p-1.5 text-indigo-300 hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.index')">My Profile</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                        </template>
                    </Dropdown>
                </div>
                <button v-else @click="mobileOpen = false; router.get(route('profile.index'))" class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-sm font-bold text-white shadow-lg hover:shadow-xl transition-all" :title="user?.name">
                    {{ user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                </button>
            </div>
        </aside>

        <div class="relative z-10 flex flex-1 flex-col overflow-hidden bg-[#DAF1DE] shadow-2xl lg:rounded-2xl lg:ml-4">
                <div class="flex items-center border-b border-forest-700/10 bg-[#DAF1DE] px-8 py-5">
                <button @click="mobileOpen = true" class="mr-4 rounded-xl p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <header v-if="$slots.header" class="flex-1">
                    <slot name="header" />
                </header>
            </div>

            <main class="flex-1 overflow-y-auto p-8">
                <slot />
            </main>
        </div>
    </div>
</template>