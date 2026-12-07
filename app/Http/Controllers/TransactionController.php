<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Models\Student;
use App\Models\Transaction;
use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /** Roles that may see every transaction. */
    private const FINANCE_ROLES = ['admin', 'accountant'];

    /** Roles that may open the page. */
    private const ALLOWED_ROLES = ['admin', 'accountant', 'parent'];

    public function index(Request $request): View
    {
        $role = $this->currentRole();

        abort_unless(in_array($role, self::ALLOWED_ROLES, true), 403, 'You are not allowed to do this.');

        $isFinance = in_array($role, self::FINANCE_ROLES, true);

        // Admin and accountant see every student; a parent only their own children.
        $students = $isFinance
            ? Student::orderBy('first_name')->get()
            : $this->childrenOfParent();

        $query = Transaction::with(['student', 'payment.student'])->latest('id');

        // Parents are limited to transactions of their own children.
        if (! $isFinance) {
            $ids = $students->pluck('id');

            $query->where(function ($q) use ($ids) {
                $q->whereIn('student_id', $ids)
                    ->orWhereHas('payment', fn ($p) => $p->whereIn('student_id', $ids));
            });
        }

        $search = trim($request->string('search')->toString());

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('student', fn ($s) => $s
                        ->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_no', 'like', "%{$search}%"));
            });
        }

        // The student filter only accepts students this user is allowed to see.
        if ($request->filled('student_id')) {
            $studentId = $request->integer('student_id');

            if ($students->contains('id', $studentId)) {
                $query->where('student_id', $studentId);
            }
        }

        if ($type = TransactionType::tryFrom($request->string('type')->toString())) {
            $query->where('type', $type);
        }

        if ($status = TransactionStatus::tryFrom($request->string('status')->toString())) {
            $query->where('status', $status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $totals = [
            'credits' => (clone $query)->where('type', TransactionType::Credit)->sum('amount'),
            'debits' => (clone $query)->where('type', TransactionType::Debit)->sum('amount'),
        ];

        return view('accountant.transaction.index', [
            'transactions' => $query->paginateForIndex(15),
            'students' => $students,
            'types' => TransactionType::cases(),
            'statuses' => TransactionStatus::cases(),
            'totals' => $totals,
            'layout' => $this->layoutFor($role),
        ]);
    }

    private function currentRole(): string
    {
        $role = auth()->user()?->role;

        return $role instanceof BackedEnum ? (string) $role->value : (string) $role;
    }

    private function layoutFor(string $role): string
    {
        $layout = match ($role) {
            'parent' => 'layouts.parent',
            'accountant' => 'layouts.accountants',
            default => 'layouts.admin',
        };

        return view()->exists($layout) ? $layout : 'layouts.admin';
    }

    /**
     * Students whose parent/guardian is the signed-in user.
     * Same relationship as PaymentController.
     *
     * @return Collection<int, Student>
     */
    private function childrenOfParent(): Collection
    {
        $user = auth()->user();

        if ($user === null || ! method_exists(Student::class, 'parentGuardian')) {
            return new Collection;
        }

        return Student::query()
            ->whereHas('parentGuardian', function ($q) use ($user) {
                $q->where('user_id', $user->getAuthIdentifier())
                    ->orWhere('email', $user->email);
            })
            ->orderBy('first_name')
            ->get();
    }
}
