<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/Components/ui/button/index.js';
import { Input } from '@/Components/ui/input/index.js';
import { Select } from '@/Components/ui/select/index.js';
import { Badge } from '@/Components/ui/badge/index.js';
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card/index.js';
import { UserPlus, Pencil, Save, Trash2, Plus, KeyRound } from 'lucide-vue-next';
import { Dialog } from '@/Components/ui/dialog/index.js';

const props = defineProps({ stats: Object, users: Array, logs: Array, departments: Array, availableRoles: Array, allUsers: Array, canAdd: Boolean });

const showForm = ref(false);
const editingId = ref(null);
const form = useForm({
    name: '', email: '', password: 'password', role: 'employee',
    employee_id: '', position: '', department_id: '', phone: '', hire_date: '',
});

const submit = () => {
    form.post(route('admin.employees.store'), {
        onSuccess: () => { form.reset(); form.password = 'password'; form.role = 'employee'; showForm.value = false; },
    });
};

const editForm = useForm({
    name: '', email: '', role: 'employee',
    employee_id: '', position: '', department_id: '', phone: '', hire_date: '',
});

const editUser = (u) => {
    editingId.value = u.id;
    editForm.name = u.name;
    editForm.email = u.email;
    editForm.role = u.roles?.[0] || 'employee';
    editForm.employee_id = u.employee_id || '';
    editForm.position = u.position || '';
    editForm.department_id = u.department_id || '';
    editForm.phone = u.phone || '';
    editForm.hire_date = u.hire_date || '';
};

const saveEdit = () => {
    editForm.patch(route('admin.employees.update', editingId.value), {
        preserveScroll: true,
        onSuccess: () => { editingId.value = null; editForm.reset(); }
    });
};

const cancelEdit = () => { editingId.value = null; editForm.reset(); };

const deptForm = useForm({ name: '', user_id: '' });
const addDept = () => {
    deptForm.post(route('admin.departments.store'), {
        preserveScroll: true,
        onSuccess: () => { deptForm.reset(); }
    });
};
const deleteDept = (id) => {
    if (confirm('Delete this department? Employees in it will lose their department reference.')) {
        router.delete(route('admin.departments.destroy', id), { preserveScroll: true });
    }
};
const changeHeadForm = useForm({ user_id: '' });
const changeHead = (deptId) => {
    changeHeadForm.patch(route('admin.departments.head', deptId), {
        preserveScroll: true,
        onSuccess: () => { changeHeadForm.reset(); }
    });
};

const showResetDialog = ref(false);
const resettingUser = ref(null);
const resetForm = useForm({ password: '', password_confirmation: '' });

const openResetDialog = (u) => {
    resettingUser.value = u;
    resetForm.reset();
    showResetDialog.value = true;
};

const submitResetPassword = () => {
    resetForm.patch(route('admin.employees.password', resettingUser.value.id), {
        preserveScroll: true,
        onSuccess: () => { showResetDialog.value = false; resettingUser.value = null; resetForm.reset(); },
    });
};
</script>

<template>
    <Head title="Admin" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Admin Portal</h2>
                <div class="flex items-center gap-3">
                    <span v-if="$page.props.auth.user.roles?.includes('hr')" class="text-xs font-medium text-indigo-600 dark:text-indigo-400">HR</span>
                    <span v-if="$page.props.auth.user.roles?.includes('hod')" class="text-xs font-medium text-indigo-600 dark:text-indigo-400">HOD</span>
                    <Button v-if="canAdd" @click="showForm = !showForm" :variant="showForm ? 'outline' : 'default'" size="pill">
                        <template v-if="!showForm"><UserPlus class="h-4 w-4" /> Add Employee</template>
                        <template v-else>Cancel</template>
                    </Button>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="showForm" class="mb-6 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">New Employee</h3>
                    </div>
                    <form @submit.prevent="submit" class="p-6">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name</label>
                                <input v-model="form.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                                <input v-model="form.email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                                <input v-model="form.employee_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                <p v-if="form.errors.employee_id" class="mt-1 text-xs text-red-600">{{ form.errors.employee_id }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                                <select v-model="form.role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                    <option v-for="r in availableRoles" :key="r.id" :value="r.name">{{ r.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Position</label>
                                <input v-model="form.position" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department</label>
                                <select v-model="form.department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                    <option value="">-- Select --</option>
                                    <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                                <input v-model="form.phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hire Date</label>
                                <input v-model="form.hire_date" type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                                <input v-model="form.password" type="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <Button type="submit" size="pill" :disabled="form.processing"><UserPlus class="h-4 w-4" /> Create Employee</Button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Users</div>
                            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.totalUsers }}</div>
                        </div>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Roles</div>
                            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.totalRoles }}</div>
                        </div>
                    </div>
                    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                        <div class="p-6">
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Activity Log Entries</div>
                            <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ stats.recentLogs }}</div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Users ({{ users.length }})</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Roles</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Joined</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <template v-for="u in users" :key="u.id">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ u.name }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ u.email }}</td>
                                        <td class="whitespace-nowrap px-6 py-4"><div class="flex gap-1"><span v-for="role in u.roles" :class="['inline-flex rounded-full px-2 py-0.5 text-xs font-medium', role === 'hr' || role === 'hod' ? 'bg-teal-100 text-teal-700' : 'bg-indigo-100 text-indigo-700']">{{ role }}</span></div></td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ u.department || '-' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ u.created_at }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-1">
                                                <Button size="pill-sm" variant="ghost" @click="openResetDialog(u)"><KeyRound class="h-3.5 w-3.5" /> Reset Password</Button>
                                                <Button size="pill-sm" variant="ghost" @click="editUser(u)"><Pencil class="h-3.5 w-3.5" /> Edit</Button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="editingId === u.id">
                                        <td colspan="6" class="bg-gray-50 px-6 py-4 dark:bg-gray-700">
                                            <form @submit.prevent="saveEdit" class="grid grid-cols-2 gap-4 md:grid-cols-4">
                                                <div>
                                                    <label class="block text-xs text-gray-500">Name</label>
                                                    <input v-model="editForm.name" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Email</label>
                                                    <input v-model="editForm.email" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Role</label>
                                                    <select v-model="editForm.role" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                                        <option v-for="r in availableRoles" :key="r.id" :value="r.name">{{ r.name }}</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Employee ID</label>
                                                    <input v-model="editForm.employee_id" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Position</label>
                                                    <input v-model="editForm.position" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Department</label>
                                                    <select v-model="editForm.department_id" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                                        <option value="">--</option>
                                                        <option v-for="d in departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Phone</label>
                                                    <input v-model="editForm.phone" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div>
                                                    <label class="block text-xs text-gray-500">Hire Date</label>
                                                    <input v-model="editForm.hire_date" type="date" class="mt-1 w-full rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                                </div>
                                                <div class="col-span-2 flex items-end gap-2 md:col-span-4">
                                                    <Button type="submit" size="pill-sm" :disabled="editForm.processing"><Save class="h-3.5 w-3.5" /> Save</Button>
                                                    <Button type="button" size="pill-sm" variant="outline" @click="cancelEdit">Cancel</Button>
                                                    <p v-if="editForm.errors.name || editForm.errors.email" class="ml-2 text-xs text-red-500">{{ editForm.errors.name || editForm.errors.email }}</p>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Departments -->
                <div v-if="canAdd" class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Departments ({{ departments.length }})</h3>
                            <form @submit.prevent="addDept" class="flex items-center gap-2">
                                <input v-model="deptForm.name" placeholder="Dept name" class="rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200" />
                                <select v-model="deptForm.user_id" class="rounded border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                    <option value="">Select HOD</option>
                                    <option v-for="u in allUsers" :key="u.id" :value="u.id">{{ u.name }}</option>
                                </select>
                                <Button type="submit" size="pill-sm" :disabled="deptForm.processing || !deptForm.name || !deptForm.user_id"><Plus class="h-3.5 w-3.5" /> Add</Button>
                            </form>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 p-6 lg:grid-cols-2">
                        <div v-for="d in departments" :key="d.id" class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ d.name }}</h4>
                                    <p class="text-xs text-gray-500">Code: {{ d.code }} · {{ d.employee_count }} employees</p>
                                </div>
                                <Button size="pill-sm" variant="ghost" class="text-destructive hover:bg-destructive/10" @click="deleteDept(d.id)"><Trash2 class="h-3.5 w-3.5" /> Delete</Button>
                            </div>
                            <div class="mt-3 border-t border-gray-100 pt-3 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xs text-gray-500">HOD:</span>
                                        <span class="ml-1 text-sm font-medium text-gray-900 dark:text-gray-100">{{ d.head || 'Not assigned' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <select v-model="changeHeadForm.user_id" @change="changeHead(d.id)" class="rounded border-gray-200 text-xs dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200">
                                            <option value="">Change HOD</option>
                                            <option v-for="u in allUsers" :key="u.id" :value="u.id">{{ u.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div v-if="d.employees?.length" class="mt-2">
                                <p class="mb-1 text-xs font-medium text-gray-500">Team:</p>
                                <div class="flex flex-wrap gap-1">
                                    <span v-for="emp in d.employees" :key="emp.id" class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                        {{ emp.name }}
                                        <span v-if="emp.position" class="text-gray-400">· {{ emp.position }}</span>
                                    </span>
                                </div>
                            </div>
                            <p v-else class="mt-2 text-xs text-gray-400">No employees assigned</p>
                        </div>
                        <div v-if="departments.length === 0" class="col-span-full py-8 text-center text-sm text-gray-500">No departments yet</div>
                    </div>
                </div>

                <!-- Recent Activity Logs -->
                <div class="mt-8 overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recent Activity Logs</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Action</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Subject</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="log in logs" :key="log.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ log.user }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ log.action }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ log.subject_type }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">{{ log.created_at }}</td>
                                </tr>
                                <tr v-if="logs.length === 0"><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">No activity logs</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

    <Dialog v-model:open="showResetDialog" :title="'Reset Password — ' + (resettingUser?.name || '')" description="Set a new password for this employee.">
        <form @submit.prevent="submitResetPassword" class="space-y-4 py-2">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                <input v-model="resetForm.password" type="password" required minlength="8" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200" placeholder="Min. 8 characters" />
                <p v-if="resetForm.errors.password" class="mt-1 text-xs text-red-600">{{ resetForm.errors.password }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                <input v-model="resetForm.password_confirmation" type="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200" placeholder="Confirm new password" />
            </div>
            <div class="flex justify-end gap-3">
                <Button type="button" variant="outline" size="pill-sm" @click="showResetDialog = false">Cancel</Button>
                <Button type="submit" size="pill-sm" :disabled="resetForm.processing"><KeyRound class="h-3.5 w-3.5" /> Reset Password</Button>
            </div>
        </form>
    </Dialog>
</template>
