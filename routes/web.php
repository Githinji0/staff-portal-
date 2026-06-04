<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PaySlipController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\WikiController;
use App\Http\Controllers\SopController;
use App\Http\Controllers\OkrController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\KpiController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->intended(route('dashboard', absolute: false));
    }

    return Inertia::render('Auth/Login', [
        'canResetPassword' => Route::has('password.request'),
        'status' => session('status'),
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/analytics', function () {
        return Inertia::render('AnalyticsDashboard');
    })->name('analytics');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/hr/leave-requests', [LeaveRequestController::class, 'index'])->name('hr.leave-requests');
    Route::post('/hr/leave-requests', [LeaveRequestController::class, 'store'])->name('hr.leave-requests.store');
    Route::patch('/hr/leave-requests/{leaveRequest}', [LeaveRequestController::class, 'update'])->name('hr.leave-requests.update');

    Route::get('/hr/pay-slips', [PaySlipController::class, 'index'])->name('hr.pay-slips');
    Route::get('/hr/benefits', [BenefitController::class, 'index'])->name('hr.benefits');

    Route::get('/comms/announcements', [AnnouncementController::class, 'index'])->name('comms.announcements');
    Route::post('/comms/announcements', [AnnouncementController::class, 'store'])->name('comms.announcements.store');

    Route::get('/knowledge/wiki', [WikiController::class, 'index'])->name('knowledge.wiki');
    Route::get('/knowledge/wiki/{wikiArticle}', [WikiController::class, 'show'])->name('knowledge.wiki.show');

    Route::get('/knowledge/sops', [SopController::class, 'index'])->name('knowledge.sops');

    Route::get('/lnd/okrs', [OkrController::class, 'index'])->name('lnd.okrs');
    Route::post('/lnd/okrs', [OkrController::class, 'store'])->name('lnd.okrs.store');
    Route::patch('/lnd/okrs/{okr}', [OkrController::class, 'update'])->name('lnd.okrs.update');

    Route::get('/lnd/courses', [CourseController::class, 'index'])->name('lnd.courses');
    Route::post('/lnd/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('lnd.courses.enroll');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/employees', [AdminController::class, 'store'])->name('admin.employees.store');
    Route::patch('/admin/employees/{user}', [AdminController::class, 'update'])->name('admin.employees.update');
    Route::post('/admin/departments', [AdminController::class, 'storeDepartment'])->name('admin.departments.store');
    Route::patch('/admin/departments/{department}/head', [AdminController::class, 'updateDepartmentHead'])->name('admin.departments.head');
    Route::delete('/admin/departments/{department}', [AdminController::class, 'destroyDepartment'])->name('admin.departments.destroy');
    Route::patch('/admin/employees/{user}/password', [AdminController::class, 'resetPassword'])->name('admin.employees.password');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
    Route::post('/payroll/salary', [PayrollController::class, 'storeSalary'])->name('payroll.salary.store');
    Route::post('/payroll/{payslip}/mark-paid', [PayrollController::class, 'markAsPaid'])->name('payroll.mark-paid');
    Route::get('/payroll/{payslip}', [PayrollController::class, 'show'])->name('payroll.show');

    Route::get('/kpis', [KpiController::class, 'index'])->name('kpis.index');
    Route::post('/kpis', [KpiController::class, 'store'])->name('kpis.store');
    Route::put('/kpis/{kpiEntry}', [KpiController::class, 'updateResult'])->name('kpis.result.update');
    Route::delete('/kpis/{kpiEntry}', [KpiController::class, 'destroy'])->name('kpis.destroy');
});

require __DIR__.'/auth.php';
