<?php

namespace App\Services\Dashboard;

use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMilestone;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Facades\DB;

class DashboardMetricsService
{
    public function buildFor(User $user): array
    {
        return match ($this->resolveDashboard($user)) {
            'client' => $this->buildClientDashboard($user),
            'developer' => $this->buildDeveloperDashboard($user),
            'accountant' => $this->buildAccountantDashboard(),
            'manager' => $this->buildManagerDashboard(),
            'admin' => $this->buildAdminDashboard($user),
            default => abort(403),
        };
    }

    private function buildAdminDashboard(User $user): array
    {
        $monthlyIncome = $this->monthlyIncome();
        $monthlyExpenses = $this->monthlyExpenses();
        ['labels' => $financeLabels, 'income' => $incomeSeries, 'expenses' => $expenseSeries] = $this->financeSeries();
        ['labels' => $projectStatusLabels, 'values' => $projectStatusValues] = $this->projectStatusSeries();

        $stats = [
            ['label' => 'Revenue Summary', 'value' => $this->money($monthlyIncome), 'note' => 'Payments recorded this month'],
            ['label' => 'Active Projects', 'value' => number_format($this->activeProjectsCount()), 'note' => 'Delivery workload across the company'],
            ['label' => 'Pending Payments', 'value' => $this->money($this->pendingReceivables()), 'note' => 'Invoices still awaiting collection'],
            ['label' => 'Employee Performance', 'value' => number_format(Employee::query()->where('status', 'active')->count()), 'note' => 'Active staff under supervision'],
            ['label' => 'Monthly Profit', 'value' => $this->money($monthlyIncome - $monthlyExpenses), 'note' => 'Collections minus recorded expenses'],
            ['label' => 'Overdue Projects', 'value' => number_format($this->overdueProjectsCount()), 'note' => 'Projects already past their due date'],
        ];

        $recentActivities = ActivityLog::query()
            ->with('user')
            ->latest()
            ->limit(6)
            ->get();

        $expiringServices = Reminder::query()
            ->whereIn('type', ['Domain Expiry', 'Hosting Expiry', 'SSL Expiry'])
            ->where('status', 'pending')
            ->where('remind_at', '>=', now())
            ->orderBy('remind_at')
            ->limit(6)
            ->get();

        $dueProjects = Project::query()
            ->with('client')
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $upcomingMeetings = $this->upcomingMeetings();

        return compact(
            'stats',
            'financeLabels',
            'incomeSeries',
            'expenseSeries',
            'projectStatusLabels',
            'projectStatusValues',
            'recentActivities',
            'expiringServices',
            'dueProjects',
            'upcomingMeetings',
        ) + [
            'view' => 'dashboard.admin',
            'title' => 'Admin Dashboard',
            'heading' => $user->hasRole('Super Admin') ? 'Super Admin Control Center' : 'Admin Command Center',
            'subheading' => 'Full operational visibility across finance, delivery, people, and system controls.',
        ];
    }

    private function buildManagerDashboard(): array
    {
        $monthlyIncome = $this->monthlyIncome();
        ['labels' => $projectStatusLabels, 'values' => $projectStatusValues] = $this->projectStatusSeries();
        ['labels' => $attendanceLabels, 'values' => $attendanceValues] = $this->attendanceStatusSeries();

        $stats = [
            ['label' => 'Revenue Summary', 'value' => $this->money($monthlyIncome), 'note' => 'Collections booked this month'],
            ['label' => 'Active Projects', 'value' => number_format($this->activeProjectsCount()), 'note' => 'Projects currently in delivery'],
            ['label' => 'Pending Payments', 'value' => $this->money($this->pendingReceivables()), 'note' => 'Outstanding invoice balances'],
            ['label' => 'Employee Performance', 'value' => number_format(Employee::query()->where('status', 'active')->count()), 'note' => 'Team members being tracked'],
            ['label' => 'Delayed Projects', 'value' => number_format($this->overdueProjectsCount()), 'note' => 'Projects already beyond due date'],
            ['label' => 'Attendance Today', 'value' => number_format($this->presentTodayCount()), 'note' => 'Present, late, or half day staff'],
        ];

        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $employeeScoreboard = Employee::query()
            ->where('status', 'active')
            ->withCount([
                'projects',
                'tasks as active_tasks_count' => fn ($query) => $query->whereIn('status', ['To Do', 'In Progress', 'Review']),
                'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'Completed'),
            ])
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (Employee $employee) use ($weekStart, $weekEnd): Employee {
                $employee->setAttribute('week_minutes', (int) $employee->attendances()
                    ->whereBetween('attendance_date', [$weekStart, $weekEnd])
                    ->sum('working_minutes'));

                return $employee;
            });

        $dueProjects = Project::query()
            ->with('client', 'employees')
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $paymentReminders = Reminder::query()
            ->where('type', 'Payment Due Date')
            ->where('status', 'pending')
            ->where('remind_at', '>=', now())
            ->orderBy('remind_at')
            ->limit(6)
            ->get();

        $upcomingMeetings = $this->upcomingMeetings();

        return compact(
            'stats',
            'projectStatusLabels',
            'projectStatusValues',
            'attendanceLabels',
            'attendanceValues',
            'employeeScoreboard',
            'dueProjects',
            'paymentReminders',
            'upcomingMeetings',
        ) + [
            'view' => 'dashboard.manager',
            'title' => 'Manager Dashboard',
            'heading' => 'Manager Operations Dashboard',
            'subheading' => 'Delivery pressure, team productivity, collections, and deadline risk in one workspace.',
        ];
    }

    private function buildAccountantDashboard(): array
    {
        $monthlyIncome = $this->monthlyIncome();
        $monthlyExpenses = $this->monthlyExpenses();
        ['labels' => $financeLabels, 'income' => $incomeSeries, 'expenses' => $expenseSeries] = $this->financeSeries();
        ['labels' => $expenseCategoryLabels, 'values' => $expenseCategoryValues] = $this->expenseCategorySeries();

        $stats = [
            ['label' => 'Monthly Income', 'value' => $this->money($monthlyIncome), 'note' => 'Payments received this month'],
            ['label' => 'Monthly Expenses', 'value' => $this->money($monthlyExpenses), 'note' => 'Operational spending this month'],
            ['label' => 'Outstanding Payments', 'value' => $this->money($this->pendingPaymentBalances()), 'note' => 'Open payment balances to follow up'],
            ['label' => 'Profit Summary', 'value' => $this->money($monthlyIncome - $monthlyExpenses), 'note' => 'Net cash movement for the month'],
        ];

        $duePayments = Payment::query()
            ->with(['client', 'project', 'invoice'])
            ->whereIn('status', ['Pending', 'Partially Paid'])
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $recentInvoices = Invoice::query()
            ->with(['client', 'project'])
            ->latest('invoice_date')
            ->limit(6)
            ->get();

        $clientBalances = Invoice::query()
            ->with('client')
            ->where('balance_due', '>', 0)
            ->orderByDesc('balance_due')
            ->limit(6)
            ->get();

        $recentQuotations = Quotation::query()
            ->with('client')
            ->latest('quotation_date')
            ->limit(6)
            ->get();

        return compact(
            'stats',
            'financeLabels',
            'incomeSeries',
            'expenseSeries',
            'expenseCategoryLabels',
            'expenseCategoryValues',
            'duePayments',
            'recentInvoices',
            'clientBalances',
            'recentQuotations',
        ) + [
            'view' => 'dashboard.accountant',
            'title' => 'Accountant Dashboard',
            'heading' => 'Accountant Finance Dashboard',
            'subheading' => 'Collections, balances, expenses, and document flow dedicated to the finance team.',
        ];
    }

    private function buildDeveloperDashboard(User $user): array
    {
        $employeeId = $user->employee_id;
        $employee = $user->employee;

        $assignedProjects = $employeeId
            ? Project::query()
                ->with('client')
                ->whereHas('employees', fn ($query) => $query->where('employees.id', $employeeId))
                ->orderBy('due_date')
                ->get()
            : new EloquentCollection();

        $projectIds = $assignedProjects->pluck('id');

        $stats = [
            ['label' => 'Today Tasks', 'value' => number_format($employeeId ? Task::query()->where('assigned_employee_id', $employeeId)->whereDate('due_date', today())->count() : 0), 'note' => 'Tasks scheduled to finish today'],
            ['label' => 'Pending Tasks', 'value' => number_format($employeeId ? Task::query()->where('assigned_employee_id', $employeeId)->whereIn('status', ['To Do', 'In Progress', 'Review'])->count() : 0), 'note' => 'Open work still in the queue'],
            ['label' => 'Completed Tasks', 'value' => number_format($employeeId ? Task::query()->where('assigned_employee_id', $employeeId)->where('status', 'Completed')->count() : 0), 'note' => 'Delivered tasks across assignments'],
            ['label' => 'Time Tracker', 'value' => $this->hours($employeeId ? (int) Attendance::query()->where('employee_id', $employeeId)->whereDate('attendance_date', today())->sum('working_minutes') : 0), 'note' => 'Tracked work time for today'],
        ];

        $taskBoard = collect(['To Do', 'In Progress', 'Review', 'Completed'])
            ->mapWithKeys(fn (string $status) => [
                $status => $employeeId
                    ? Task::query()
                        ->with('project.client')
                        ->where('assigned_employee_id', $employeeId)
                        ->where('status', $status)
                        ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                        ->orderBy('due_date')
                        ->limit(5)
                        ->get()
                    : new EloquentCollection(),
            ]);

        $latestComments = $employeeId
            ? TaskComment::query()
                ->with(['task.project', 'user'])
                ->whereHas('task', fn ($query) => $query->where('assigned_employee_id', $employeeId))
                ->latest()
                ->limit(5)
                ->get()
            : new EloquentCollection();

        $attendanceSummary = [
            'today_minutes' => $employeeId ? (int) Attendance::query()->where('employee_id', $employeeId)->whereDate('attendance_date', today())->sum('working_minutes') : 0,
            'week_minutes' => $employeeId ? (int) Attendance::query()->where('employee_id', $employeeId)->whereBetween('attendance_date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])->sum('working_minutes') : 0,
            'present_days' => $employeeId ? (int) Attendance::query()->where('employee_id', $employeeId)->whereBetween('attendance_date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])->whereIn('status', ['Present', 'Late', 'Half Day'])->count() : 0,
        ];

        $upcomingEvents = $projectIds->isNotEmpty()
            ? Event::query()
                ->with('project')
                ->whereIn('project_id', $projectIds)
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->orderBy('event_time')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        $projectCards = $assignedProjects->map(fn (Project $project) => [
            'project' => $project,
            'progress' => $this->statusProgress($project->status),
        ]);

        return compact(
            'stats',
            'employee',
            'taskBoard',
            'latestComments',
            'attendanceSummary',
            'upcomingEvents',
            'projectCards',
        ) + [
            'view' => 'dashboard.developer',
            'title' => 'Developer Dashboard',
            'heading' => 'Developer Workspace',
            'subheading' => 'Assigned delivery, task flow, attendance, and project context without management overhead.',
            'linkageWarning' => $employee ? null : 'This account is not linked to an employee profile yet. Assigned work and attendance widgets will remain empty until that linkage exists.',
        ];
    }

    private function buildClientDashboard(User $user): array
    {
        $clientId = $user->client_id;
        $client = $user->client;

        $projects = $clientId
            ? Project::query()
                ->with('employees')
                ->where('client_id', $clientId)
                ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                ->orderBy('due_date')
                ->get()
            : new EloquentCollection();

        $stats = [
            ['label' => 'Active Projects', 'value' => number_format($projects->whereNotIn('status', ['Completed', 'Cancelled'])->count()), 'note' => 'Projects currently in production'],
            ['label' => 'Pending Payments', 'value' => $this->money($clientId ? (float) Invoice::query()->where('client_id', $clientId)->whereIn('status', ['Pending', 'Partially Paid'])->sum('balance_due') : 0), 'note' => 'Outstanding invoice balance'],
            ['label' => 'Upcoming Meetings', 'value' => number_format($clientId ? Event::query()->where('client_id', $clientId)->where('event_type', 'Meeting')->whereDate('event_date', '>=', today())->count() : 0), 'note' => 'Scheduled coordination sessions'],
            ['label' => 'Latest Invoices', 'value' => number_format($clientId ? Invoice::query()->where('client_id', $clientId)->count() : 0), 'note' => 'Invoices available for review or download'],
        ];

        $projectCards = $projects->map(fn (Project $project) => [
            'project' => $project,
            'progress' => $this->statusProgress($project->status),
        ]);

        $paymentHistory = $clientId
            ? Payment::query()
                ->with(['project', 'invoice'])
                ->where('client_id', $clientId)
                ->latest('payment_date')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        $latestInvoices = $clientId
            ? Invoice::query()
                ->with('project')
                ->where('client_id', $clientId)
                ->latest('invoice_date')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        $latestQuotations = $clientId
            ? Quotation::query()
                ->with('project')
                ->where('client_id', $clientId)
                ->latest('quotation_date')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        $upcomingMeetings = $clientId
            ? Event::query()
                ->with('project')
                ->where('client_id', $clientId)
                ->where('event_type', 'Meeting')
                ->whereDate('event_date', '>=', today())
                ->orderBy('event_date')
                ->orderBy('event_time')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        $paymentMilestones = $clientId
            ? PaymentMilestone::query()
                ->with('payment.project')
                ->whereIn('status', ['Pending', 'Overdue'])
                ->whereHas('payment', fn ($query) => $query->where('client_id', $clientId))
                ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                ->orderBy('due_date')
                ->limit(6)
                ->get()
            : new EloquentCollection();

        return compact(
            'stats',
            'client',
            'projectCards',
            'paymentHistory',
            'latestInvoices',
            'latestQuotations',
            'upcomingMeetings',
            'paymentMilestones',
        ) + [
            'view' => 'dashboard.client',
            'title' => 'Client Dashboard',
            'heading' => 'Client Project Dashboard',
            'subheading' => 'Your projects, invoices, quotations, payments, and meetings in one client workspace.',
            'linkageWarning' => $client ? null : 'This account is not linked to a client record yet. Project, invoice, and payment widgets will remain empty until that linkage exists.',
        ];
    }

    private function resolveDashboard(User $user): string
    {
        if ($user->hasRole('Client') || $user->user_type === 'client') {
            return 'client';
        }

        if ($user->hasRole('Developer / Employee')) {
            return 'developer';
        }

        if ($user->hasRole('Accountant')) {
            return 'accountant';
        }

        if ($user->hasRole('Manager')) {
            return 'manager';
        }

        if ($user->hasAnyRole(['Super Admin', 'Admin'])) {
            return 'admin';
        }

        abort(403, 'No dashboard is assigned for this account.');
    }

    private function financeSeries(): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $incomeRows = Payment::query()
            ->whereYear('payment_date', now()->year)
            ->get(['payment_date', 'paid_amount'])
            ->groupBy(fn (Payment $payment) => $payment->payment_date?->month)
            ->map(fn ($group) => (float) $group->sum('paid_amount'));

        $expenseRows = Expense::query()
            ->whereYear('expense_date', now()->year)
            ->get(['expense_date', 'amount'])
            ->groupBy(fn (Expense $expense) => $expense->expense_date?->month)
            ->map(fn ($group) => (float) $group->sum('amount'));

        $income = [];
        $expenses = [];

        foreach (range(1, 12) as $month) {
            $income[] = (float) ($incomeRows[$month] ?? 0);
            $expenses[] = (float) ($expenseRows[$month] ?? 0);
        }

        return compact('labels', 'income', 'expenses');
    }

    private function projectStatusSeries(): array
    {
        $rows = Project::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => $rows->keys()->values()->all(),
            'values' => $rows->values()->map(fn ($value) => (int) $value)->all(),
        ];
    }

    private function attendanceStatusSeries(): array
    {
        $rows = Attendance::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereDate('attendance_date', today())
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => $rows->keys()->values()->all(),
            'values' => $rows->values()->map(fn ($value) => (int) $value)->all(),
        ];
    }

    private function expenseCategorySeries(): array
    {
        $rows = Expense::query()
            ->select('category', DB::raw('SUM(amount) as total'))
            ->whereYear('expense_date', now()->year)
            ->groupBy('category')
            ->pluck('total', 'category');

        return [
            'labels' => $rows->keys()->values()->all(),
            'values' => $rows->values()->map(fn ($value) => (float) $value)->all(),
        ];
    }

    private function upcomingMeetings(): EloquentCollection
    {
        return Event::query()
            ->with(['client', 'project'])
            ->where('event_type', 'Meeting')
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderBy('event_time')
            ->limit(6)
            ->get();
    }

    private function monthlyIncome(): float
    {
        return (float) Payment::query()
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('paid_amount');
    }

    private function monthlyExpenses(): float
    {
        return (float) Expense::query()
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');
    }

    private function activeProjectsCount(): int
    {
        return Project::query()
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->count();
    }

    private function overdueProjectsCount(): int
    {
        return Project::query()
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today())
            ->count();
    }

    private function pendingReceivables(): float
    {
        return (float) Invoice::query()
            ->whereIn('status', ['Pending', 'Partially Paid'])
            ->sum('balance_due');
    }

    private function pendingPaymentBalances(): float
    {
        return (float) Payment::query()
            ->whereIn('status', ['Pending', 'Partially Paid'])
            ->sum('balance_amount');
    }

    private function presentTodayCount(): int
    {
        return Attendance::query()
            ->whereDate('attendance_date', today())
            ->whereIn('status', ['Present', 'Late', 'Half Day'])
            ->count();
    }

    private function money(float $amount): string
    {
        return 'LKR ' . number_format($amount, 2);
    }

    private function hours(int $minutes): string
    {
        return number_format($minutes / 60, 1) . ' hrs';
    }

    private function statusProgress(string $status): int
    {
        return match ($status) {
            'Pending' => 10,
            'Planning' => 20,
            'UI Design' => 35,
            'Frontend' => 50,
            'Backend' => 68,
            'Testing' => 82,
            'Deployment' => 94,
            'Completed' => 100,
            'Cancelled' => 0,
            default => 0,
        };
    }
}
