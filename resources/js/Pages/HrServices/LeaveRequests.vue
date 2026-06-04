<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Button } from '@/Components/ui/button/index.js';
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card/index.js';
import { Badge } from '@/Components/ui/badge/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Select } from '@/Components/ui/select/index.js';
import { Dialog } from '@/Components/ui/dialog/index.js';
import { CalendarPlus, Send, CheckCircle, XCircle, Eye } from 'lucide-vue-next';

const props = defineProps({ leaveRequests: Array });

const user = usePage().props.auth.user;
const isManager = user.roles?.some(r => ['super-admin', 'admin', 'manager'].includes(r));
const showForm = ref(false);
const showDetailDialog = ref(false);
const detailLeave = ref(null);
const showRejectDialog = ref(false);
const rejectingId = ref(null);
const rejectNotes = ref('');

const form = useForm({ type: 'annual', start_date: '', end_date: '', reason: '' });

const duration = computed(() => {
    if (!form.start_date || !form.end_date) return 0;
    const s = new Date(form.start_date);
    const e = new Date(form.end_date);
    return Math.max(0, Math.ceil((e - s) / (1000 * 60 * 60 * 24)) + 1);
});

const submit = () => {
    form.post(route('hr.leave-requests.store'), {
        onSuccess: () => { form.reset(); showForm.value = false; },
    });
};

const viewDetail = (lr) => {
    detailLeave.value = lr;
    showDetailDialog.value = true;
};

const approve = (id) => {
    router.patch(route('hr.leave-requests.update', id), { status: 'approved' }, { preserveScroll: true });
};

const openRejectDialog = (id) => {
    rejectingId.value = id;
    rejectNotes.value = '';
    showRejectDialog.value = true;
};

const confirmReject = () => {
    if (!rejectingId.value) return;
    router.patch(route('hr.leave-requests.update', rejectingId.value), { status: 'rejected', notes: rejectNotes.value }, {
        preserveScroll: true,
        onSuccess: () => { showRejectDialog.value = false; rejectingId.value = null; rejectNotes.value = ''; },
    });
};

const leaveTypeOptions = [
    { value: 'annual', label: 'Annual' }, { value: 'sick', label: 'Sick' },
    { value: 'personal', label: 'Personal' }, { value: 'maternity', label: 'Maternity' },
    { value: 'paternity', label: 'Paternity' }, { value: 'other', label: 'Other' },
];

const statusBadge = { pending: 'pending', approved: 'success', rejected: 'destructive', cancelled: 'neutral' };
</script>

<template>
    <Head title="Leave Requests" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Leave Requests</h2>
                <Button @click="showForm = !showForm" :variant="showForm ? 'outline' : 'default'" size="pill">
                    <template v-if="!showForm"><CalendarPlus class="h-4 w-4" /> New Request</template>
                    <template v-else>Cancel</template>
                </Button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <Transition enter-active-class="transition-all duration-300 ease-out" enter-from-class="opacity-0 scale-95 -translate-y-2" enter-to-class="opacity-100 scale-100 translate-y-0"
                    leave-active-class="transition-all duration-200 ease-in" leave-from-class="opacity-100 scale-100 translate-y-0" leave-to-class="opacity-0 scale-95 -translate-y-2">
                    <Card v-if="showForm" class="mb-6 animate-fade-in">
                        <div class="p-6">
                            <h3 class="mb-4 text-lg font-semibold">New Leave Request</h3>
                            <form @submit.prevent="submit" class="space-y-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                                    <div>
                                        <label class="block text-sm font-medium text-muted-foreground">Type</label>
                                        <Select v-model="form.type" :options="leaveTypeOptions" placeholder="Select type" class="mt-1" />
                                        <p v-if="form.errors.type" class="mt-1 text-xs text-destructive">{{ form.errors.type }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-muted-foreground">Start Date</label>
                                        <Input v-model="form.start_date" type="date" class="mt-1" />
                                        <p v-if="form.errors.start_date" class="mt-1 text-xs text-destructive">{{ form.errors.start_date }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-muted-foreground">End Date</label>
                                        <Input v-model="form.end_date" type="date" class="mt-1" />
                                        <p v-if="form.errors.end_date" class="mt-1 text-xs text-destructive">{{ form.errors.end_date }}</p>
                                    </div>
                                    <div class="flex items-end pb-2">
                                        <div v-if="duration > 0" class="rounded-lg bg-primary/10 px-4 py-2 text-sm">
                                            <span class="font-semibold text-primary">{{ duration }}</span>
                                            <span class="text-muted-foreground"> day{{ duration !== 1 ? 's' : '' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground">Reason</label>
                                    <textarea v-model="form.reason" rows="3" class="mt-1 block w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"></textarea>
                                    <p v-if="form.errors.reason" class="mt-1 text-xs text-destructive">{{ form.errors.reason }}</p>
                                </div>
                                <div v-if="form.errors.root" class="rounded-md bg-destructive/10 p-3 text-sm text-destructive">{{ form.errors.root }}</div>
                                <div class="flex justify-end">
                                    <Button type="submit" size="pill" :disabled="form.processing || !form.start_date || !form.end_date"><Send class="h-4 w-4" /> Submit</Button>
                                </div>
                            </form>
                        </div>
                    </Card>
                </Transition>

                <Card class="animate-fade-in overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full caption-bottom text-sm">
                            <thead class="border-b bg-muted/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-muted-foreground">Employee</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-muted-foreground">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-muted-foreground">Dates</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-muted-foreground">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase text-muted-foreground"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr v-for="lr in leaveRequests" :key="lr.id" class="transition-colors hover:bg-muted/30">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-foreground">{{ lr.user }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm capitalize text-foreground">{{ lr.type }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-muted-foreground">{{ lr.start_date }} to {{ lr.end_date }}</td>
                                    <td class="whitespace-nowrap px-6 py-4"><Badge :variant="statusBadge[lr.status] || 'neutral'">{{ lr.status }}</Badge></td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm">
                                        <div class="flex items-center gap-2">
                                            <Button v-if="isManager || lr.reason" variant="ghost" size="pill-sm" @click="viewDetail(lr)"><Eye class="h-3.5 w-3.5" /> View</Button>
                                            <template v-if="lr.status === 'pending' && isManager">
                                                <Button variant="ghost" size="pill-sm" class="text-green-600 hover:text-green-800 hover:bg-green-100" @click="approve(lr.id)"><CheckCircle class="h-3.5 w-3.5" /></Button>
                                                <Button variant="ghost" size="pill-sm" class="text-destructive hover:bg-destructive/10" @click="openRejectDialog(lr.id)"><XCircle class="h-3.5 w-3.5" /></Button>
                                            </template>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="leaveRequests.length === 0"><td colspan="5" class="px-6 py-8 text-center text-sm text-muted-foreground">No leave requests yet</td></tr>
                            </tbody>
                        </table>
                    </div>
                </Card>
            </div>
        </div>
        <Dialog v-model:open="showDetailDialog" :title="detailLeave ? detailLeave.type.charAt(0).toUpperCase() + detailLeave.type.slice(1) + ' Leave — ' + detailLeave.user : ''" description="Full leave request details">
            <div v-if="detailLeave" class="space-y-4 py-2">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium uppercase text-muted-foreground">Employee</p>
                        <p class="mt-1 text-sm font-medium text-foreground">{{ detailLeave.user }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-muted-foreground">Status</p>
                        <div class="mt-1"><Badge :variant="statusBadge[detailLeave.status] || 'neutral'">{{ detailLeave.status }}</Badge></div>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-muted-foreground">Type</p>
                        <p class="mt-1 text-sm capitalize text-foreground">{{ detailLeave.type }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase text-muted-foreground">Duration</p>
                        <p class="mt-1 text-sm text-foreground">{{ detailLeave.start_date }} to {{ detailLeave.end_date }}</p>
                    </div>
                </div>

                <div v-if="detailLeave.reason">
                    <p class="text-xs font-medium uppercase text-muted-foreground">Reason for leave</p>
                    <p class="mt-1 rounded-lg bg-muted p-3 text-sm text-foreground">{{ detailLeave.reason }}</p>
                </div>

                <div v-if="detailLeave.notes">
                    <p class="text-xs font-medium uppercase text-muted-foreground">Rejection reason</p>
                    <p class="mt-1 rounded-lg bg-destructive/10 p-3 text-sm text-foreground">{{ detailLeave.notes }}</p>
                </div>

                <div v-if="detailLeave.status === 'pending' && isManager" class="flex items-center justify-end gap-3 border-t pt-4">
                    <Button variant="outline" size="pill-sm" @click="showDetailDialog = false">Close</Button>
                    <Button variant="ghost" size="pill-sm" class="text-green-600 hover:text-green-800 hover:bg-green-100" @click="approve(detailLeave.id); showDetailDialog = false"><CheckCircle class="h-3.5 w-3.5" /> Approve</Button>
                    <Button variant="destructive" size="pill-sm" @click="showDetailDialog = false; openRejectDialog(detailLeave.id)"><XCircle class="h-3.5 w-3.5" /> Reject</Button>
                </div>
                <div v-else class="flex justify-end border-t pt-4">
                    <Button variant="outline" size="pill-sm" @click="showDetailDialog = false">Close</Button>
                </div>
            </div>
        </Dialog>

        <Dialog v-model:open="showRejectDialog" title="Reject Leave Request" description="Provide a reason for rejecting this leave request.">
            <div class="space-y-4 py-2">
                <textarea v-model="rejectNotes" rows="4" class="block w-full rounded-xl border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="Reason for rejection..."></textarea>
                <div class="flex justify-end gap-3">
                    <Button variant="outline" size="pill-sm" @click="showRejectDialog = false">Cancel</Button>
                    <Button variant="destructive" size="pill-sm" @click="confirmReject"><XCircle class="h-3.5 w-3.5" /> Reject</Button>
                </div>
            </div>
        </Dialog>
    </AuthenticatedLayout>
</template>
