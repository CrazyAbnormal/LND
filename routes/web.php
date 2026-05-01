<?php

use App\Http\Controllers\TrainingController;
use App\Models\Division;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\SalaryGrade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

$userDashboardViewData = static function (?User $user): array {
    return [
        'user' => $user,
        'trainings' => $user ? $user->trainings()->latest()->get() : collect(),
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
        'employeeUserOptions' => User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'account_type']),
        'divisionOptions' => Division::query()
            ->orderBy('division_name')
            ->get(['id', 'division_name', 'short_name']),
        'salaryGradeOptions' => SalaryGrade::query()
            ->orderByRaw('salary_grade + 0')
            ->get(['id', 'salary_grade']),
        'employmentStatusOptions' => EmploymentStatus::query()
            ->orderBy('employment_status')
            ->get(['id', 'employment_status', 'short_name']),
    ];
};

$employeeValidationRules = static function (): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'user_id' => ['required', 'exists:users,id'],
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
            ->where('account_type', 'admin')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'password', 'account_type']),
        'userAccounts' => User::query()
            ->where('account_type', 'user')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'password', 'account_type']),
    ];
};

$accountStoreValidationRules = static function (): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
        'account_type' => ['required', Rule::in(['admin', 'user'])],
        'password' => ['required', 'string', 'max:255'],
    ];
};

$accountUpdateValidationRules = static function (User $account): array {
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account->id)],
        'account_type' => ['required', Rule::in(['admin', 'user'])],
        'password' => ['nullable', 'string', 'max:255'],
    ];
};

Route::view('/', 'auth.login')
    ->middleware('guest');

Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::middleware('auth')->group(function () use ($accountStoreValidationRules, $accountUpdateValidationRules, $accountsViewData, $employeeListViewData, $employeeValidationRules, $userDashboardViewData) {
    Route::get('/dashboard', function (Request $request) use ($userDashboardViewData) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return view('admin.dashboard', [
                'activePanel' => 'dashboard',
            ]);
        }

        return view('user.dashboard', [
            ...$userDashboardViewData($user),
        ]);
    })->name('dashboard');

    Route::get('/user', function (Request $request) use ($userDashboardViewData) {
        $user = $request->user();

        if ($user?->account_type === 'admin') {
            return redirect()->route('dashboard');
        }

        return view('user.dashboard', $userDashboardViewData($user));
    })->name('user.dashboard');

    Route::post('/trainings', [TrainingController::class, 'store'])->name('trainings.store');

    Route::get('/employee-list', function (Request $request) use ($employeeListViewData) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        return view('admin.dashboard', $employeeListViewData());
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

        return view('admin.dashboard', $accountsViewData());
    })->name('accounts');

    Route::post('/accounts', function (Request $request) use ($accountStoreValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($accountStoreValidationRules());

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'account_type' => $validated['account_type'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('accounts')
            ->with('status', 'Account added successfully.');
    })->name('accounts.store');

    Route::put('/accounts/{account}', function (Request $request, User $account) use ($accountUpdateValidationRules) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        $validated = $request->validate($accountUpdateValidationRules($account));

        $accountData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'account_type' => $validated['account_type'],
        ];

        if (! empty($validated['password'])) {
            $accountData['password'] = Hash::make($validated['password']);
        }

        $account->update($accountData);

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

    Route::get('/trainings', function (Request $request) {
        abort_unless($request->user()?->account_type === 'admin', 403);

        return view('admin.dashboard', [
            'activePanel' => 'trainings',
        ]);
    })->name('trainings');
});
