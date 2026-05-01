@extends('admin.layout')

@section('title', config('app.name', 'LNDMS').' - Accounts')

@section('admin-content')
    @php
        $adminAccounts = $adminAccounts ?? collect();
        $userAccounts = $userAccounts ?? collect();
        $employeeLinkOptions = $employeeLinkOptions ?? collect();
        $accountHeaders = ['Name', 'Email', 'Password'];
        $accountTotalCount = $adminAccounts->count() + $userAccounts->count();
    @endphp

    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-sm border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <!-- <div class="rounded-sm border border-[#edf3e4] bg-white/70 p-4 text-sm text-slate-600">
            Laravel stores passwords as hashed values, so the password column shows the stored hash rather than the original plaintext password. Create the employee on Employee List first, then link the account here. When editing an account, leave the password field blank to keep the current password.
        </div> -->

        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <h2 class="text-2xl font-semibold text-slate-900">Accounts</h2>
                <span id="account-record-count" class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                    {{ $accountTotalCount }} {{ \Illuminate\Support\Str::plural('record', $accountTotalCount) }}
                </span>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    id="account-select-toggle"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                    aria-label="Select account rows"
                >
                    <img src="{{ asset('images/lnd-icons/select.png') }}" alt="" class="h-6 w-6 object-contain" />
                </button>

                <button
                    type="button"
                    id="account-delete-button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                    aria-label="Delete account"
                    disabled
                >
                    <img src="{{ asset('images/lnd-icons/trash_delete.png') }}" alt="" class="h-9 w-9 object-contain" />
                </button>
                <button
                    type="button"
                    id="account-edit-button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e] disabled:cursor-not-allowed disabled:opacity-40"
                    aria-label="Edit account"
                    disabled
                >
                    <img src="{{ asset('images/lnd-icons/edit.png') }}" alt="" class="h-9 w-9 object-contain" />
                </button>
                <button
                    type="button"
                    id="account-add-button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-md transition hover:bg-[#eef7df] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                    aria-label="Add account"
                >
                    <img src="{{ asset('images/lnd-icons/add-file.png') }}" alt="" class="h-9 w-9 object-contain" />
                </button>
            </div>
        </div>

        <!-- <div id="account-selection-status" class="rounded-sm border border-[#edf3e4] bg-white/70 px-4 py-3 text-sm text-slate-600">
            Use the add icon to create an account record for an existing employee. Select mode lets you click rows, then edit one or delete one or more.
        </div> -->

        <section class="space-y-3">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-2xl font-semibold text-slate-900">Admin Accounts</h2>
                <span class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                    {{ $adminAccounts->count() }} records
                </span>
            </div>

            <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
                <table class="min-w-full border-collapse text-sm text-slate-900">
                    <thead>
                        <tr class="bg-[#eef7df]">
                            @foreach ($accountHeaders as $header)
                                <th class="border border-slate-300 px-4 py-3 text-left font-semibold">
                                    {{ $header }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adminAccounts as $account)
                            <tr
                                data-account-row
                                data-id="{{ $account->id }}"
                                data-name="{{ $account->name }}"
                                data-email="{{ $account->email }}"
                                data-account-type="{{ $account->account_type }}"
                                data-linked-employee-id="{{ $account->employee?->id }}"
                                class="bg-white"
                            >
                                <td class="border border-slate-300 px-4 py-3">{{ $account->name }}</td>
                                <td class="border border-slate-300 px-4 py-3">{{ $account->email }}</td>
                                <td class="border border-slate-300 px-4 py-3 font-mono text-xs break-all">{{ $account->password }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border border-slate-300 px-4 py-6 text-center text-slate-500">
                                    No admin accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="space-y-3">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-2xl font-semibold text-slate-900">User Accounts</h2>
                <span class="rounded-full bg-[#e5f0cf] px-3 py-1 text-sm font-medium text-slate-800">
                    {{ $userAccounts->count() }} records
                </span>
            </div>

            <div class="overflow-x-auto rounded-sm border border-[#d9e8c5] bg-white">
                <table class="min-w-full border-collapse text-sm text-slate-900">
                    <thead>
                        <tr class="bg-[#eef7df]">
                            @foreach ($accountHeaders as $header)
                                <th class="border border-slate-300 px-4 py-3 text-left font-semibold">
                                    {{ $header }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($userAccounts as $account)
                            <tr
                                data-account-row
                                data-id="{{ $account->id }}"
                                data-name="{{ $account->name }}"
                                data-email="{{ $account->email }}"
                                data-account-type="{{ $account->account_type }}"
                                data-linked-employee-id="{{ $account->employee?->id }}"
                                class="bg-white"
                            >
                                <td class="border border-slate-300 px-4 py-3">{{ $account->name }}</td>
                                <td class="border border-slate-300 px-4 py-3">{{ $account->email }}</td>
                                <td class="border border-slate-300 px-4 py-3 font-mono text-xs break-all">{{ $account->password }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="border border-slate-300 px-4 py-6 text-center text-slate-500">
                                    No user accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <form id="account-delete-form" method="POST" action="{{ route('accounts.destroy-selected') }}" class="hidden">
            @csrf
            @method('DELETE')
            <div id="account-delete-ids"></div>
        </form>

        <div id="account-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/35 px-4 py-8">
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 id="account-modal-title" class="text-2xl font-semibold text-slate-900">Add Account</h3>
                        <p class="mt-1 text-sm text-slate-500">Fill in the account details below and choose which employee record this account should be linked to.</p>
                    </div>

                    <button
                        type="button"
                        id="account-modal-close"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        aria-label="Close account form"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-none stroke-current" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>

                <form id="account-form" method="POST" action="{{ route('accounts.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <input type="hidden" name="_method" value="POST" />
                    <input type="hidden" name="account_form_mode" value="{{ old('account_form_mode', 'create') }}" />
                    <input type="hidden" name="account_record_id" value="{{ old('account_record_id') }}" />

                    @if ($errors->any())
                        <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            <p class="font-semibold">Please fix the account details below.</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Name</span>
                            <input name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Email</span>
                            <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Password</span>
                            <input name="password" type="password" class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]" />
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700 sm:col-span-2">
                            <span>Linked Employee</span>
                            <select name="linked_employee_id" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                <option value="">Select an employee record</option>
                                @foreach ($employeeLinkOptions as $employee)
                                    <option
                                        value="{{ $employee->id }}"
                                        data-linked-user-id="{{ $employee->user_id ?? '' }}"
                                        @selected((string) old('linked_employee_id') === (string) $employee->id)
                                    >
                                        {{ $employee->name }} ({{ $employee->id_number }})
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-xs text-slate-500">An account can only be created after the employee record exists on Employee List.</span>
                        </label>

                        <label class="space-y-2 text-sm font-medium text-slate-700">
                            <span>Account Type</span>
                            <select name="account_type" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 outline-none transition focus:border-[#9fcb67] focus:ring-2 focus:ring-[#d9e8c5]">
                                <option value="user" @selected(old('account_type', 'user') === 'user')>User</option>
                                <option value="admin" @selected(old('account_type') === 'admin')>Admin</option>
                            </select>
                        </label>
                    </div>

                    <p class="text-sm text-slate-500">
                        Leave the password blank only when editing an existing account.
                    </p>

                    <div class="flex items-center justify-end gap-3">
                        <button
                            type="button"
                            id="account-form-cancel"
                            class="inline-flex items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            id="account-form-submit"
                            class="inline-flex items-center rounded-md bg-[#9fcb67] px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-[#8fbd57] focus:outline-none focus:ring-2 focus:ring-[#b8d98e]"
                        >
                            Save Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('admin-scripts')
    <script>
        (() => {
            const accountCount = document.getElementById('account-record-count');
            const accountStatus = document.getElementById('account-selection-status');
            const accountSelectButton = document.getElementById('account-select-toggle');
            const accountDeleteButton = document.getElementById('account-delete-button');
            const accountEditButton = document.getElementById('account-edit-button');
            const accountAddButton = document.getElementById('account-add-button');
            const accountModal = document.getElementById('account-modal');
            const accountModalTitle = document.getElementById('account-modal-title');
            const accountModalClose = document.getElementById('account-modal-close');
            const accountFormCancel = document.getElementById('account-form-cancel');
            const accountForm = document.getElementById('account-form');
            const accountFormSubmit = document.getElementById('account-form-submit');
            const accountDeleteForm = document.getElementById('account-delete-form');
            const accountDeleteIds = document.getElementById('account-delete-ids');

            if (!accountCount || !accountSelectButton || !accountDeleteButton || !accountEditButton || !accountAddButton || !accountModal || !accountModalTitle || !accountModalClose || !accountFormCancel || !accountForm || !accountFormSubmit || !accountDeleteForm || !accountDeleteIds) {
                return;
            }

            let accountSelectionMode = false;
            let selectedAccountIds = new Set();
            const accountRows = () => Array.from(document.querySelectorAll('[data-account-row]'));
            const syncAccountRowState = (row) => {
                const isSelected = selectedAccountIds.has(row.dataset.id);
                row.dataset.selectionEnabled = accountSelectionMode ? 'true' : 'false';
                row.dataset.selected = isSelected ? 'true' : 'false';
                row.classList.toggle('cursor-pointer', accountSelectionMode);
            };
            const accountFormMethod = accountForm.querySelector('input[name="_method"]');
            const accountBaseUrl = @json(url('/accounts'));
            const accountStoreUrl = @json(route('accounts.store'));
            const accountFormMode = accountForm.elements.account_form_mode;
            const accountRecordIdField = accountForm.elements.account_record_id;
            const linkedEmployeeField = accountForm.elements.linked_employee_id;
            const openAccountModalFromErrors = @json($errors->any());
            const oldAccountFormMode = @json(old('account_form_mode', 'create'));
            const oldAccountRecordId = @json(old('account_record_id'));

            const toggleAccountModal = (show) => {
                accountModal.classList.toggle('hidden', !show);
                accountModal.classList.toggle('flex', show);
            };

            const setAccountStatusText = (text) => {
                if (accountStatus) {
                    accountStatus.textContent = text;
                }
            };

            const syncLinkedEmployeeOptions = (currentAccountId = null) => {
                Array.from(linkedEmployeeField.options).forEach((option) => {
                    if (!option.value) {
                        option.disabled = false;
                        return;
                    }

                    const linkedUserId = option.dataset.linkedUserId ? Number(option.dataset.linkedUserId) : null;
                    option.disabled = linkedUserId !== null && linkedUserId !== Number(currentAccountId);
                });

                const selectedOption = linkedEmployeeField.selectedOptions[0];
                if (selectedOption && selectedOption.disabled) {
                    linkedEmployeeField.value = '';
                }
            };

            const resetAccountForm = () => {
                accountForm.reset();
                accountForm.action = accountStoreUrl;
                accountFormMethod.value = 'POST';
                accountFormMode.value = 'create';
                accountRecordIdField.value = '';
                accountForm.elements.name.value = '';
                accountForm.elements.email.value = '';
                accountForm.elements.password.value = '';
                linkedEmployeeField.value = '';
                accountForm.elements.account_type.value = 'user';
                syncLinkedEmployeeOptions();
            };

            const openAccountAddModal = () => {
                accountModalTitle.textContent = 'Add Account';
                accountFormSubmit.textContent = 'Save Account';
                resetAccountForm();
                toggleAccountModal(true);
                accountForm.elements.name.focus();
            };

            const openAccountEditModal = (account) => {
                accountModalTitle.textContent = 'Edit Account';
                accountFormSubmit.textContent = 'Update Account';
                accountForm.action = `${accountBaseUrl}/${account.id}`;
                accountFormMethod.value = 'PUT';
                accountFormMode.value = 'edit';
                accountRecordIdField.value = account.id ?? '';
                accountForm.elements.name.value = account.name ?? '';
                accountForm.elements.email.value = account.email ?? '';
                accountForm.elements.password.value = '';
                linkedEmployeeField.value = account.linkedEmployeeId ?? '';
                accountForm.elements.account_type.value = account.accountType ?? 'user';
                syncLinkedEmployeeOptions(account.id);
                toggleAccountModal(true);
                accountForm.elements.name.focus();
            };

            const closeAccountModal = () => {
                toggleAccountModal(false);
                resetAccountForm();
            };

            const updateAccountToolbarState = () => {
                const selectedCount = selectedAccountIds.size;
                const rowCount = accountRows().length;
                accountCount.textContent = `${rowCount} record${rowCount === 1 ? '' : 's'}`;
                accountSelectButton.classList.toggle('bg-[#e5f0cf]', accountSelectionMode);
                accountDeleteButton.disabled = selectedCount === 0;
                accountEditButton.disabled = selectedCount !== 1;

                if (!rowCount) {
                    setAccountStatusText('Create the employee on Employee List first, then add the linked account here.');
                    return;
                }

                if (!accountSelectionMode) {
                    setAccountStatusText('Click the select icon to enable row selection. Add creates a new account for an existing employee, edit needs one selected row, and delete can remove one or more selected rows.');
                    return;
                }

                setAccountStatusText(selectedCount
                    ? `${selectedCount} row${selectedCount === 1 ? '' : 's'} selected. Click another row to add or remove it from the selection.`
                    : 'Selection mode is active. Click a row in either table to select it.');
            };

            accountSelectButton.addEventListener('click', () => {
                accountSelectionMode = !accountSelectionMode;
                if (!accountSelectionMode) {
                    selectedAccountIds = new Set();
                }

                accountRows().forEach((row) => {
                    syncAccountRowState(row);
                });

                updateAccountToolbarState();
            });

            accountAddButton.addEventListener('click', openAccountAddModal);

            accountEditButton.addEventListener('click', () => {
                const [row] = accountRows().filter((accountRow) => selectedAccountIds.has(accountRow.dataset.id));
                if (!row) {
                    return;
                }

                openAccountEditModal({
                    id: row.dataset.id,
                    name: row.dataset.name,
                    email: row.dataset.email,
                    accountType: row.dataset.accountType,
                    linkedEmployeeId: row.dataset.linkedEmployeeId,
                });
            });

            accountDeleteButton.addEventListener('click', () => {
                const selectedCount = selectedAccountIds.size;
                if (!selectedCount) {
                    return;
                }

                const shouldDelete = window.confirm(`Delete ${selectedCount} account record${selectedCount === 1 ? '' : 's'}?`);
                if (!shouldDelete) {
                    return;
                }

                accountDeleteIds.innerHTML = '';

                Array.from(selectedAccountIds).forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    accountDeleteIds.appendChild(input);
                });

                accountDeleteForm.submit();
            });

            document.addEventListener('click', (event) => {
                if (!accountSelectionMode) {
                    return;
                }

                const row = event.target.closest('[data-account-row]');
                if (!row) {
                    return;
                }

                const accountId = row.dataset.id;
                if (!accountId) {
                    return;
                }

                if (selectedAccountIds.has(accountId)) {
                    selectedAccountIds.delete(accountId);
                } else {
                    selectedAccountIds.add(accountId);
                }

                syncAccountRowState(row);
                updateAccountToolbarState();
            });

            [accountModalClose, accountFormCancel].forEach((button) => {
                button.addEventListener('click', closeAccountModal);
            });

            accountModal.addEventListener('click', (event) => {
                if (event.target === accountModal) {
                    closeAccountModal();
                }
            });

            if (openAccountModalFromErrors) {
                if (oldAccountFormMode === 'edit' && oldAccountRecordId) {
                    accountModalTitle.textContent = 'Edit Account';
                    accountFormSubmit.textContent = 'Update Account';
                    accountForm.action = `${accountBaseUrl}/${oldAccountRecordId}`;
                    accountFormMethod.value = 'PUT';
                    accountFormMode.value = 'edit';
                    accountRecordIdField.value = oldAccountRecordId;
                    syncLinkedEmployeeOptions(oldAccountRecordId);
                } else {
                    accountModalTitle.textContent = 'Add Account';
                    accountFormSubmit.textContent = 'Save Account';
                    accountForm.action = accountStoreUrl;
                    accountFormMethod.value = 'POST';
                    accountFormMode.value = 'create';
                    accountRecordIdField.value = '';
                    syncLinkedEmployeeOptions();
                }

                toggleAccountModal(true);
            }

            accountRows().forEach((row) => {
                syncAccountRowState(row);
            });
            updateAccountToolbarState();
        })();
    </script>
@endsection
