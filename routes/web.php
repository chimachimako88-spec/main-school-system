<?php

declare(strict_types=1);

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AccountantController;
use App\Http\Controllers\AccountantDashboardController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\AdminBulkDeleteController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceRecordController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseStructureController;
use App\Http\Controllers\FeeCategoryController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceReceiptController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveHistoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParentAttendanceController;
use App\Http\Controllers\ParentChildController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\ParentGuardianController;
use App\Http\Controllers\ParentHistoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentReceiptController;
use App\Http\Controllers\PaystackPaymentController;
use App\Http\Controllers\PortalSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectResultController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\TeacherPortalController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// guest only login and password

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

});

// any signed in: active user: logout, own password, own profile

Route::middleware(['auth.active', 'monitor'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/account/password', [AuthController::class, 'showUpdatePassword'])->name('account.password.edit');
    Route::put('/account/password', [AuthController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/account/settings', [AccountSettingsController::class, 'edit'])->name('account.settings.edit');
    Route::put('/account/settings', [AccountSettingsController::class, 'update'])->name('account.settings.update');

    // Fallback for roles that do not have their own dashboard yet (used by AuthController::dashboardUrl)
    Route::get('/dashboard', function () {
        $role = auth()->user()->role->value;

        return Route::has($role.'.dashboard')
            ? redirect()->route($role.'.dashboard')
            : redirect()->route('profile.show');
    })->middleware('role.permission')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/portal/search', PortalSearchController::class)
        ->middleware('role.permission')
        ->name('portal.search');
    Route::get('/payments/{payment}/receipt', [PaymentReceiptController::class, 'show'])
        ->middleware('role.permission')
        ->whereNumber('payment')
        ->name('payments.receipt.show');
    Route::get('/payments/{payment}/receipt/download', [PaymentReceiptController::class, 'download'])
        ->middleware('role.permission')
        ->whereNumber('payment')
        ->name('payments.receipt.download');
    Route::get('/invoices/{invoice}/receipt', [InvoiceReceiptController::class, 'show'])
        ->middleware('role.permission')
        ->whereNumber('invoice')
        ->name('invoices.receipt');
    Route::get('/invoices/{invoice}/receipt/download', [InvoiceReceiptController::class, 'download'])
        ->middleware('role.permission')
        ->whereNumber('invoice')
        ->name('invoices.receipt.download');
});

// Admin control area

Route::middleware(['auth.active', 'monitor', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('role-permissions', [RolePermissionController::class, 'index'])
            ->name('role-permissions.index');
        Route::get('role-permissions/{role}/edit', [RolePermissionController::class, 'edit'])
            ->name('role-permissions.edit');
        Route::put('role-permissions/{role}', [RolePermissionController::class, 'update'])
            ->name('role-permissions.update');
        Route::resource('roles', RoleController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        // Dashboard (name: admin.dashboard, URL: /admin/dashboard)
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::delete('bulk-delete/{resource}', [AdminBulkDeleteController::class, 'destroy'])
            ->name('bulk-delete');

        // users

        Route::delete('users/bulk-delete', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::patch('users/{user}/status', [UserController::class, 'changeStatus'])
            ->name('users.status');
        Route::resource('users', UserController::class);
        //    academic year
        Route::patch('academic-years/{academic_year}/set-current', [AcademicYearController::class, 'setCurrent'])
            ->name('academic-years.set-current');

        Route::resource('academic-years', AcademicYearController::class);

        // accountants
        Route::resource('accountants', AccountantController::class);

        // admissions
        Route::patch('admissions/{admission}/reject', [AdmissionController::class, 'reject'])
            ->name('admissions.reject');
        Route::resource('admissions', AdmissionController::class);

        // Announcements: approve / reject (admin only)
        Route::patch('announcements/{announcement}/approve', [AnnouncementController::class, 'approve'])
            ->name('announcements.approve');

        Route::patch('announcements/{announcement}/reject', [AnnouncementController::class, 'reject'])
            ->name('announcements.reject');

        // assignments
        Route::resource('assignments', AssignmentController::class);

        // Attendance sessions (names: admin.attendance.*)
        Route::resource('attendances', AttendanceController::class);

        Route::resource('finance-report', FinancialReportController::class);

        // attendanceRecords
        Route::resource('attendance-records', AttendanceRecordController::class);

        // Attendance reports (names: admin.attendance-reports.*)
        Route::resource('attendanceReport', AttendanceReportController::class);

        // school classes (names: admin.school-classes.*)
        Route::resource('classes', SchoolClassController::class)
            ->parameters(['classes' => 'school_class']);

        Route::resource('timetables', TimetableController::class)
            ->parameters(['timetables' => 'timetable']);

        // Event (names: admin.events.*)
        Route::resource('events', EventController::class);

        // EXam (names: admin.exams.*)
        Route::resource('exams', ExamController::class);

        // EXpense (names: admin.expenses.*)
        Route::resource('expenses', ExpenseController::class);

        // ExpenseCategory (names: admin.expensecategory.*)
        Route::resource('expense-categories', ExpenseCategoryController::class);

        // EXpenseStructure (names: admin.expensestructure.*)
        Route::resource('expense-structures', ExpenseStructureController::class);

        // Fee (names: admin.fee.*)
        Route::resource('fees', FeeController::class);

        // FeeCategory (names: admin.feecategory.*)
        Route::resource('fee-categories', FeeCategoryController::class);

        // FeeStructure (names: admin.expensestructure.*)
        Route::resource('fee-structures', FeeStructureController::class);

        // invoice
        Route::resource('invoices', InvoiceController::class);

        Route::resource('leaves', LeaveController::class)
            ->except(['destroy'])
            ->parameters(['leaves' => 'leaveRequest']);
        Route::post('leaves/{leaveRequest}/approve', [LeaveController::class, 'approve'])
            ->name('leaves.approve');
        Route::post('leaves/{leaveRequest}/reject', [LeaveController::class, 'reject'])
            ->name('leaves.reject');
        Route::post('leaves/{leaveRequest}/cancel', [LeaveController::class, 'cancel'])
            ->name('leaves.cancel');
        Route::get('leave-history', [LeaveHistoryController::class, 'index'])
            ->name('leave-history.index');

        // notification

        Route::post(
            'notifications/{notification}/send',
            [NotificationController::class, 'send']
        )->name('notifications.send');

        Route::patch(
            'notifications/{notification}/mark-failed',
            [NotificationController::class, 'markFailed']
        )->name('notifications.mark-failed');

        // Change this:
        Route::patch('notifications/{id}/mark-failed', [NotificationController::class, 'markFailed']);

        // To this:
        Route::post('notifications/{id}/mark-failed', [NotificationController::class, 'markFailed']);

        Route::resource('notifications', NotificationController::class);

        // parent
        Route::resource('parents', ParentGuardianController::class)
            ->parameters(['parents' => 'parent_guardian']);

        // payment
        Route::resource('payments', PaymentController::class);

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

        Route::patch('report-cards/publication/bulk', [ReportCardController::class, 'publishBulk'])
            ->name('report-cards.publication.bulk');
        Route::patch('report-cards/{report_card}/publication', [ReportCardController::class, 'updatePublication'])
            ->name('report-cards.publication.update');
        Route::resource('report-cards', ReportCardController::class);
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('staff', StaffController::class);
        Route::resource('students', StudentController::class);
        Route::patch(
            'studentEnrollment/{student_enrollment}/approve',
            [StudentEnrollmentController::class, 'approve']
        )->name('studentEnrollment.approve');
        Route::patch(
            'studentEnrollment/{student_enrollment}/reject',
            [StudentEnrollmentController::class, 'reject']
        )->name('studentEnrollment.reject');
        Route::resource('studentEnrollment', StudentEnrollmentController::class)
            ->parameters(['studentEnrollment' => 'student_enrollment']);
        Route::resource('subject-results', SubjectResultController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('teachers', TeacherController::class);

        // transaction
        Route::resource('transactions', TransactionController::class);

    });

// Accountant control area

Route::middleware(['auth.active', 'monitor', 'role:accountant', 'role.permission'])
    ->prefix('accountant')
    ->name('accountant.')
    ->group(function () {
        // Dashboard (name: admin.dashboard, URL: /admin/dashboard)
        Route::get('dashboard', [AccountantDashboardController::class, 'index'])->name('dashboard');

        // EXpense (names: admin.expenses.*)
        Route::resource('expenses', ExpenseController::class);

        // ExpenseCategory (names: admin.expensecategory.*)
        Route::resource('expense-categories', ExpenseCategoryController::class);

        // EXpenseStructure (names: admin.expensestructure.*)
        Route::resource('expense-structures', ExpenseStructureController::class);

        // Fee (names: admin.fee.*)
        Route::resource('fees', FeeController::class);

        // FeeCategory (names: admin.feecategory.*)
        Route::resource('fee-categories', FeeCategoryController::class);

        // FeeStructure (names: admin.expensestructure.*)
        Route::resource('fee-structures', FeeStructureController::class);

        // invoice
        Route::resource('invoices', InvoiceController::class);

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

        // payment
        Route::resource('payments', PaymentController::class);

        Route::resource('finance-report', FinancialReportController::class);

        Route::resource('leaves', LeaveController::class)
            ->except(['destroy'])
            ->parameters(['leaves' => 'leaveRequest']);
        Route::post('leaves/{leaveRequest}/cancel', [LeaveController::class, 'cancel'])
            ->name('leaves.cancel');
        Route::get('leave-history', [LeaveHistoryController::class, 'index'])
            ->name('leave-history.index');

        Route::get('/finance-report/{finance_report}', [FinancialReportController::class, 'show'])
            ->name('finance-report.show');

        Route::get('/finance-report/{finance_report}/edit', [FinancialReportController::class, 'edit'])
            ->name('finance-report.edit');

        Route::put('/finance-report/{finance_report}', [FinancialReportController::class, 'update'])
            ->name('finance-report.update');

        Route::delete('/finance-report/{finance_report}', [FinancialReportController::class, 'destroy'])
            ->name('finance-report.destroy');

        Route::resource('finance-report', FinancialReportController::class);

        Route::resource('finance-report', FinancialReportController::class)
            ->parameters(['finance-report' => 'financial_report']);

        Route::delete('/finance-report/{finance_report}',
            [FinancialReportController::class, 'destroy']
        )->name('finance-report.destroy');

        Route::resource('finance-report', FinancialReportController::class)
            ->parameters(['finance-report' => 'financialReport']);

        // transaction
        Route::resource('transactions', TransactionController::class);

    });

// student

Route::middleware(['auth.active', 'monitor', 'role:student', 'role.permission'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        Route::get('classes', [StudentPortalController::class, 'classes'])->name('classes.index');
        Route::get('classes/{schoolClass}', [StudentPortalController::class, 'classShow'])
            ->whereNumber('schoolClass')->name('classes.show');
        Route::get('subjects', [StudentPortalController::class, 'subjects'])->name('subjects.index');
        Route::get('subjects/{subject}', [StudentPortalController::class, 'subjectShow'])
            ->whereNumber('subject')->name('subjects.show');
        Route::get('assignments', [StudentPortalController::class, 'assignments'])->name('assignments.index');
        Route::get('assignments/{assignment}', [StudentPortalController::class, 'assignmentShow'])
            ->whereNumber('assignment')->name('assignments.show');
        Route::get('attendances', [StudentPortalController::class, 'attendances'])->name('attendances.index');
        Route::get('attendances/{record}', [StudentPortalController::class, 'attendanceShow'])
            ->whereNumber('record')->name('attendances.show');
        Route::get('subject-results', [StudentPortalController::class, 'results'])->name('subject-results.index');
        Route::get('subject-results/{result}', [StudentPortalController::class, 'resultShow'])
            ->whereNumber('result')->name('subject-results.show');
        Route::get('invoices', [StudentPortalController::class, 'invoices'])->name('invoices.index');
        Route::get('invoices/{invoice}', [StudentPortalController::class, 'invoiceShow'])
            ->whereNumber('invoice')->name('invoices.show');
        Route::get('payments', [StudentPortalController::class, 'payments'])->name('payments.index');
        Route::get('payments/{payment}', [StudentPortalController::class, 'paymentShow'])
            ->whereNumber('payment')->name('payments.show');
        Route::get('report-cards', [StudentPortalController::class, 'reportCards'])->name('report-cards.index');
        Route::get('report-cards/{reportCard}', [StudentPortalController::class, 'reportCardShow'])
            ->whereNumber('reportCard')->name('report-cards.show');
        Route::get('exams', [StudentPortalController::class, 'exams'])->name('exams.index');
        Route::get('exams/{exam}', [StudentPortalController::class, 'examShow'])
            ->whereNumber('exam')->name('exams.show');
        Route::get('timetable', [StudentPortalController::class, 'timetable'])->name('timetable');
        Route::get('announcements', [StudentPortalController::class, 'announcements'])->name('announcements.index');
        Route::get('announcements/{announcement}', [StudentPortalController::class, 'announcementShow'])
            ->whereNumber('announcement')->name('announcements.show');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.inbox');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

    });

// teacher

Route::middleware(['auth.active', 'monitor', 'role:teacher', 'role.permission'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::resource('leaves', LeaveController::class)
            ->except(['destroy'])
            ->parameters(['leaves' => 'leaveRequest']);
        Route::post('leaves/{leaveRequest}/cancel', [LeaveController::class, 'cancel'])
            ->name('leaves.cancel');
        Route::get('leave-history', [LeaveHistoryController::class, 'index'])
            ->name('leave-history.index');
        Route::get('classes', [TeacherPortalController::class, 'classes'])->name('classes.index');
        Route::get('subjects', [TeacherPortalController::class, 'subjects'])->name('subjects.index');
        Route::get('students', [TeacherPortalController::class, 'students'])->name('students.index');
        Route::get('students/{student}', [TeacherPortalController::class, 'studentShow'])->whereNumber('student')->name('students.show');
        Route::get('attendances', [TeacherPortalController::class, 'attendances'])->name('attendances.index');
        Route::get('attendances/create', [TeacherPortalController::class, 'attendanceCreate'])->name('attendances.create');
        Route::post('attendances', [TeacherPortalController::class, 'attendanceStore'])->name('attendances.store');
        Route::get('attendances/{attendance}', [TeacherPortalController::class, 'attendanceShow'])->whereNumber('attendance')->name('attendances.show');
        Route::get('assignments', [TeacherPortalController::class, 'assignments'])->name('assignments.index');
        Route::get('assignments/create', [TeacherPortalController::class, 'assignmentCreate'])->name('assignments.create');
        Route::post('assignments', [TeacherPortalController::class, 'assignmentStore'])->name('assignments.store');
        Route::get('assignments/{assignment}', [TeacherPortalController::class, 'assignmentShow'])->whereNumber('assignment')->name('assignments.show');
        Route::get('subject-results', [TeacherPortalController::class, 'subjectResults'])->name('subject-results.index');
        Route::get('subject-results/create', [TeacherPortalController::class, 'subjectResultCreate'])->name('subject-results.create');
        Route::post('subject-results', [TeacherPortalController::class, 'subjectResultStore'])->name('subject-results.store');
        Route::get('subject-results/{subjectResult}', [TeacherPortalController::class, 'subjectResultShow'])->whereNumber('subjectResult')->name('subject-results.show');
        Route::get('report-cards', [TeacherPortalController::class, 'reportCards'])->name('report-cards.index');
        Route::get('report-cards/{reportCard}', [TeacherPortalController::class, 'reportCardShow'])
            ->whereNumber('reportCard')->name('report-cards.show');
        Route::resource('exams', ExamController::class);

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.inbox');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

    });

// parent

Route::middleware(['auth.active', 'monitor', 'role:parent', 'role.permission'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {
        Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('dashboard');
        Route::get('children', [ParentChildController::class, 'index'])->name('children.children');
        Route::get('children/{student}', [ParentChildController::class, 'show'])->name('children.show');
        Route::get('attendances', [ParentAttendanceController::class, 'index'])->name('attendances.index');
        Route::get('attendances/{record}', [ParentHistoryController::class, 'attendanceShow'])->whereNumber('record')->name('attendances.show');
        Route::get('report-cards', [ParentHistoryController::class, 'reportCardsIndex'])->name('report-cards.index');
        Route::get('report-cards/{record}', [ParentHistoryController::class, 'reportCardShow'])->whereNumber('record')->name('report-cards.show');
        Route::get('invoices', [ParentHistoryController::class, 'invoicesIndex'])->name('invoices.index');
        Route::get('invoices/{record}', [ParentHistoryController::class, 'invoiceShow'])->whereNumber('record')->name('invoices.show');
        Route::get('payments', [ParentHistoryController::class, 'paymentsIndex'])->name('payments.index');
        Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::get('payments/{record}', [ParentHistoryController::class, 'paymentShow'])->whereNumber('record')->name('payments.show');
        Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');

        Route::get('notifications', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/read-all', [UserNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::get('notifications/{id}', [UserNotificationController::class, 'show'])->name('notifications.show');
        Route::patch('notifications/{id}/read', [UserNotificationController::class, 'markRead'])->name('notifications.read');
        Route::delete('notifications/{id}', [UserNotificationController::class, 'destroy'])->name('notifications.destroy');

        Route::get('assignments', [ParentHistoryController::class, 'assignmentsIndex'])->name('assignments.index');
        Route::get('assignments/{record}', [ParentHistoryController::class, 'assignmentShow'])->whereNumber('record')->name('assignments.show');
        Route::get('subject-results', [ParentHistoryController::class, 'subjectResultsIndex'])->name('subject-results.index');
        Route::get('subject-results/{record}', [ParentHistoryController::class, 'subjectResultShow'])->whereNumber('record')->name('subject-results.show');
        Route::get('exams', [ParentHistoryController::class, 'examsIndex'])->name('exams.index');
        Route::get('exams/{record}', [ParentHistoryController::class, 'examShow'])->whereNumber('record')->name('exams.show');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.inbox');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

    });

// staff

Route::middleware(['auth.active', 'monitor', 'role:staff', 'role.permission'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::resource('leaves', LeaveController::class)
            ->except(['destroy'])
            ->parameters(['leaves' => 'leaveRequest']);
        Route::post('leaves/{leaveRequest}/cancel', [LeaveController::class, 'cancel'])
            ->name('leaves.cancel');
        Route::get('leave-history', [LeaveHistoryController::class, 'index'])
            ->name('leave-history.index');
        Route::resource('exams', ExamController::class);

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.inbox');

        // ADD THIS LINE:
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');

        // ADD/VERIFY THIS LINE FOR SINGLE NOTIFICATIONS:
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');

        Route::get('/notify', [UserNotificationController::class, 'index'])->name('notify.index');
        Route::patch('/notify/read-all', [UserNotificationController::class, 'readAll'])->name('notify.read-all');
        Route::patch('/notify/{id}/read', [UserNotificationController::class, 'read'])->name('notify.read');
        Route::delete('/notify/{id}', [UserNotificationController::class, 'destroy'])->name('notify.destroy');

        // ADD THIS IF YOU WANT A SPECIFIC SHOW PAGE:
        Route::get('/notify/{id}', [UserNotificationController::class, 'show'])->name('notify.show');

    });

/*
|--------------------------------------------------------------------------
| Announcements (admin prefix, names: admin.announcements.*)
| The feed is for every signed-in role. Writing is for authors only.
| Approve / reject are in the admin-only group above.
| The feed route must stay before the resource so "feed" is not read as an id.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth.active', 'monitor', 'role.permission'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('announcements/feed', [AnnouncementController::class, 'feed'])->name('announcements.feed');
    });

Route::middleware(['auth.active', 'monitor', 'role.permission'])
    ->get('/announcements', [AnnouncementController::class, 'feed'])
    ->name('announcements.feed');

Route::middleware(['auth.active', 'monitor', 'role:admin,accountant,staff,teacher', 'role.permission'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('announcements', AnnouncementController::class);
    });

Route::middleware(['auth', 'auth.active', 'monitor'])->prefix('payments/paystack')->name('payments.paystack.')->group(function () {
    Route::post('initialize', [PaystackPaymentController::class, 'initialize'])
        ->middleware('role.permission')
        ->name('initialize');
    Route::get('callback', [PaystackPaymentController::class, 'callback'])->name('callback');
});

// Public: Paystack calls this itself (no login, no CSRF token)
Route::post('webhooks/paystack', [PaystackPaymentController::class, 'webhook'])->name('paystack.webhook');
