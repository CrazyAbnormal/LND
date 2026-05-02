<?php

use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserSettingsController;
use App\Models\Division;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\SalaryGrade;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

$userBaseViewData = static function (?User $user): array {
    if ($user) {
        $user->loadMissing([
            'employee.division:id,division_name,short_name',
            'employee.salaryGrade:id,salary_grade',
            'employee.employmentStatus:id,employment_status,short_name',
        ]);
    }

    return [
        'employee' => $user?->employee,
        'user' => $user,
    ];
};

$employeeListViewData = static function (): array {
    return [
        'activePanel' => 'employee-list',
        'employees' => Employee::query()
            ->with([
                'division:id,division_name,short_name',
                'salaryGrade:id,salary_grade',
                'employmentStatus:id,employment_status',
                'user:id,name,email,account_type',
            ])
            ->orderBy('name')
            ->get(),
        'divisionOptions' => Division::query()
            ->orderBy('division_name')
            ->get(['id', 'division_name', 'short_name']),
        'salaryGradeOptions' => SalaryGrade::query()
            ->get(['id', 'salary_grade'])
            ->sortBy(static fn ($salaryGrade) => (int) $salaryGrade->salary_grade)
            ->values(),
        'employmentStatusOptions' => EmploymentStatus::query()
            ->orderBy('employment_status')
            ->get(['id', 'employment_status', 'short_name']),
    ];
};

$employeeValidationRules = static function (): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'id_number' => ['required', 'string', 'max:255'],
        'division_id' => ['required', 'exists:divisions,id'],
        'plantilla_position' => ['required', 'string', 'max:255'],
        'designation' => ['required', 'string', 'max:255'],
        'salary_grade_id' => ['required', 'exists:salary_grade,id'],
        'number_of_lnd_attended' => ['required', 'integer', 'min:0'],
        'employee_status_id' => ['required', 'exists:employment_status,id'],
    ];
};

$accountsViewData = static function (): array {
    return [
        'activePanel' => 'accounts',
        'adminAccounts' => User::query()
            ->with('employee:id,user_id,name,id_number')
            ->where('account_type', 'admin')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'password', 'account_type']),
        'userAccounts' => User::query()
            ->with('employee:id,user_id,name,id_number')
            ->where('account_type', 'user')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'password', 'account_type']),
        'employeeLinkOptions' => Employee::query()
            ->orderBy('name')
            ->get(['id', 'name', 'id_number', 'user_id']),
    ];
};

$trainingsViewData = static function (): array {
    return [
        'activePanel' => 'trainings',
        'trainings' => Training::query()
            ->whereHas('user', static function ($query) {
                $query->where('account_type', 'user');
            })
            ->with([
                'user:id,name,email',
                'user.employee:id,user_id,name',
            ])
            ->orderByDesc('start_date')
            ->orderByDesc('created_at')
            ->get(),
    ];
};

$accountStoreValidationRules = static function (): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
        'account_type' => ['required', Rule::in(['admin', 'user'])],
        'password' => ['required', 'string', 'max:255'],
        'linked_employee_id' => [
            'required',
            'exists:employee,id',
            static function (string $attribute, mixed $value, Closure $fail): void {
                $employee = Employee::query()->find($value, ['id', 'user_id']);

                if (! $employee) {
                    return;
                }

                if ($employee->user_id !== null) {
                    $fail('The selected employee is already linked to another account.');
                }
            },
        ],
    ];
};

$accountUpdateValidationRules = static function (User $account): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account->id)],
        'account_type' => ['required', Rule::in(['admin', 'user'])],
        'password' => ['nullable', 'string', 'max:255'],
        'linked_employee_id' => [
            'required',
            'exists:employee,id',
            static function (string $attribute, mixed $value, Closure $fail) use ($account): void {
                $employee = Employee::query()->find($value, ['id', 'user_id']);

                if (! $employee) {
                    return;
                }

                if ($employee->user_id !== null && (int) $employee->user_id !== (int) $account->id) {
                    $fail('The selected employee is already linked to another account.');
                }
            },
        ],
    ];
};

Route::view('/', 'auth.login')
    ->middleware('guest');

Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::middleware('auth')->group(function () use ($accountStoreValidationRules, $accountUpdateValidationRules, $accountsViewData, $employeeListViewData, $employeeValidationRules, $trainingsViewData, $userBaseViewData) {
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return view('admin.dashboard', [
                'activePage' => 'dashboard',
            ]);
        }

        return redirect()->route('user.trainings');
    })->name('dashboard');

    Route::get('/user', function (Request $request) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return redirect()->route('dashboard');
        }

        return redirect()->route('user.trainings');
    })->name('user.dashboard');

    Route::get('/user/trainings', function (Request $request) use ($userBaseViewData) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return redirect()->route('dashboard');
        }

        return view('user.trainings', [
            ...$userBaseViewData($user),
            'activePage' => 'trainings',
            'shellWidthClass' => 'max-w-7xl',
            'trainings' => $user ? $user->trainings()->latest()->get() : collect(),
        ]);
    })->name('user.trainings');

    Route::get('/user/information', function (Request $request) use ($userBaseViewData) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return redirect()->route('dashboard');
        }

        return view('user.information', [
            ...$userBaseViewData($user),
            'activePage' => 'user-information',
            'shellWidthClass' => 'max-w-[96rem]',
        ]);
    })->name('user.information');

    Route::get('/user/settings', function (Request $request) use ($userBaseViewData) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return redirect()->route('dashboard');
        }

        return view('user.settings', [
            ...$userBaseViewData($user),
            'activePage' => 'settings',
            'shellWidthClass' => 'max-w-7xl',
        ]);
    })->name('user.settings');

    Route::post('/user/settings/profile-photo', [UserSettingsController::class, 'updateProfilePhoto'])
        ->name('user.settings.profile-photo');

    Route::patch('/user/settings/username', [UserSettingsController::class, 'updateUsername'])
        ->name('user.settings.username');

    Route::post('/trainings', [TrainingController::class, 'store'])->name('trainings.store');
    Route::put('/user/trainings/{training}', [TrainingController::class, 'update'])->name('user.trainings.update');
    Route::delete('/user/trainings/{training}', [TrainingController::class, 'destroy'])->name('user.trainings.destroy');
    Route::put('/trainings/{training}', [TrainingController::class, 'update'])->name('trainings.update');

    Route::get('/employee-list', function (Request $request) use ($employeeListViewData) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        return view('admin.employee-list', [
            ...$employeeListViewData(),
            'activePage' => 'employee-list',
        ]);
    })->name('employee-list');

    Route::post('/employee-list', function (Request $request) use ($employeeValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($employeeValidationRules());

        Employee::create($validated);

        return redirect()
            ->route('employee-list')
            ->with('status', 'Employee added successfully.');
    })->name('employee-list.store');

    Route::put('/employee-list/{employee}', function (Request $request, Employee $employee) use ($employeeValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($employeeValidationRules());

        $employee->update($validated);

        return redirect()
            ->route('employee-list')
            ->with('status', 'Employee updated successfully.');
    })->name('employee-list.update');

    Route::delete('/employee-list', function (Request $request) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'exists:employee,id'],
        ]);

        Employee::query()
            ->whereIn('id', $validated['ids'])
            ->delete();

        return redirect()
            ->route('employee-list')
            ->with('status', 'Selected employee records deleted.');
    })->name('employee-list.destroy-selected');

    Route::get('/accounts', function (Request $request) use ($accountsViewData) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        return view('admin.accounts', [
            ...$accountsViewData(),
            'activePage' => 'accounts',
        ]);
    })->name('accounts');

    Route::post('/accounts', function (Request $request) use ($accountStoreValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($accountStoreValidationRules());

        DB::transaction(function () use ($validated): void {
            $account = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'account_type' => $validated['account_type'],
                'password' => Hash::make($validated['password']),
            ]);

            Employee::query()
                ->whereKey($validated['linked_employee_id'])
                ->update([
                    'user_id' => $account->id,
                ]);
        });

        return redirect()
            ->route('accounts')
            ->with('status', 'Account added successfully.');
    })->name('accounts.store');

    Route::put('/accounts/{account}', function (Request $request, User $account) use ($accountUpdateValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($accountUpdateValidationRules($account));

        DB::transaction(function () use ($account, $validated): void {
            $accountData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'account_type' => $validated['account_type'],
            ];

            if (! empty($validated['password'])) {
                $accountData['password'] = Hash::make($validated['password']);
            }

            $account->update($accountData);

            Employee::query()
                ->where('user_id', $account->id)
                ->where('id', '!=', $validated['linked_employee_id'])
                ->update([
                    'user_id' => null,
                ]);

            Employee::query()
                ->whereKey($validated['linked_employee_id'])
                ->update([
                    'user_id' => $account->id,
                ]);
        });

        return redirect()
            ->route('accounts')
            ->with('status', 'Account updated successfully.');
    })->name('accounts.update');

    Route::delete('/accounts', function (Request $request) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'exists:users,id'],
        ]);

        $selectedIds = collect($validated['ids'])->map(fn ($id) => (int) $id);
        $currentUserId = (int) $request->user()->id;
        $idsToDelete = $selectedIds->reject(fn (int $id) => $id === $currentUserId)->values();

        if ($idsToDelete->isEmpty()) {
            return redirect()
                ->route('accounts')
                ->with('status', 'You cannot delete the account currently signed in.');
        }

        Employee::query()
            ->whereIn('user_id', $idsToDelete)
            ->update([
                'user_id' => null,
            ]);

        User::query()
            ->whereIn('id', $idsToDelete)
            ->delete();

        $statusMessage = $idsToDelete->count() === $selectedIds->count()
            ? 'Selected accounts deleted.'
            : 'Selected accounts deleted. Your current signed-in account was kept.';

        return redirect()
            ->route('accounts')
            ->with('status', $statusMessage);
    })->name('accounts.destroy-selected');

    Route::get('/trainings', function (Request $request) use ($trainingsViewData) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        return view('admin.trainings', [
            ...$trainingsViewData(),
            'activePage' => 'trainings',
        ]);
    })->name('trainings');
});
