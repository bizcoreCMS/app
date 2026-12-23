@extends ('layouts.app')

@section ('title', 'Administrator roles | BIZCORE')

@section ('content')
    <main class="mx-auto flex min-h-screen max-w-6xl flex-col gap-8 px-6 py-10">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a
                    class="text-sm text-cyan-300 hover:text-cyan-200"
                    href="{{ route('admin.dashboard') }}"
                    >BIZCORE Admin</a
                >
                <h1 class="mt-2 text-3xl font-bold">Roles and permissions</h1>
                <p class="mt-2 max-w-3xl text-slate-300">Permissions are checked on the server for every protected request. Super Admin always has full access.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="rounded-lg border border-slate-600 px-4 py-2 hover:bg-slate-800"
                    type="submit"
                >
                    Sign out
                </button>
            </form>
        </header>

        @if (session('status'))
            <p class="rounded-lg border border-emerald-700 bg-emerald-950 p-4 text-emerald-200" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div
                class="rounded-lg border border-rose-700 bg-rose-950 p-4 text-rose-200"
                role="alert"
            >
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-5 lg:grid-cols-2">
            @foreach ($roles as $role)
                <article
                    class="rounded-2xl border border-slate-700 bg-slate-900 p-6"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold">
                                {{ $role->name }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-400">{{ $role->description }}</p>
                        </div>
                        <span
                            class="rounded-full border border-slate-600 px-3 py-1 text-xs text-slate-300"
                            >{{ $role->is_system ? 'System role' : 'Custom role' }}</span
                        >
                    </div>

                    @if ($role->slug === 'super_admin')
                        <p class="mt-5 rounded-lg border border-cyan-900 bg-slate-950 p-3 text-sm text-cyan-200">Full access is built in and cannot be restricted.</p>
                    @else
                        <form
                            class="mt-5"
                            method="POST"
                            action="{{ route('admin.roles.update', $role) }}"
                        >
                            @csrf
                            @method ('PUT')
                            <fieldset @disabled (! $canManage)>
                                <legend
                                    class="mb-3 text-sm font-medium text-slate-200"
                                >
                                    Granted permissions
                                </legend>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($permissions as $permission)
                                        <label
                                            class="flex items-start gap-3 text-sm text-slate-300"
                                        >
                                            <input
                                                class="mt-1 rounded border-slate-600 bg-slate-950 text-cyan-300"
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permission->id }}"
                                                @checked ($role->permissions->contains('id', $permission->id))
                                            />
                                            <span>{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            @if ($canManage)
                                <button
                                    class="mt-5 rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                                    type="submit"
                                >
                                    Save permissions
                                </button>
                            @else
                                <p class="mt-4 text-xs text-slate-400">Read-only role view.</p>
                            @endif
                        </form>
                    @endif
                </article>
            @endforeach
        </section>

        @if ($canManage)
            <section
                class="rounded-2xl border border-slate-700 bg-slate-900 p-6"
            >
                <h2 class="text-xl font-semibold">Administrator accounts</h2>
                <p class="mt-2 text-sm text-slate-400">Only existing accounts are listed. Assigning a role does not create or invite a user.</p>

                <div class="mt-5 space-y-5">
                    @forelse ($adminUsers as $adminUser)
                        <article class="rounded-xl border border-slate-700 p-4">
                            <div
                                class="flex flex-wrap items-start justify-between gap-3"
                            >
                                <div>
                                    <h3 class="font-semibold">
                                        {{ $adminUser->name }}
                                    </h3>
                                    <p class="text-sm text-slate-400">{{ $adminUser->email }}</p>
                                    <p
                                        class="mt-1 text-xs {{ $adminUser->admin_suspended_at ? 'text-rose-300' : 'text-emerald-300' }}"
                                    >
                                        {{ $adminUser->admin_suspended_at ? 'Administrator access suspended' : 'Administrator access active' }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @if ($adminUser->admin_suspended_at)
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.reinstate', $adminUser) }}"
                                        >
                                            @csrf
                                            @method ('PATCH')
                                            <button
                                                class="rounded-lg border border-emerald-700 px-3 py-2 text-sm text-emerald-200 hover:bg-emerald-950"
                                                type="submit"
                                            >
                                                Reinstate
                                            </button>
                                        </form>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.suspend', $adminUser) }}"
                                        >
                                            @csrf
                                            @method ('PATCH')
                                            <button
                                                class="rounded-lg border border-rose-700 px-3 py-2 text-sm text-rose-200 hover:bg-rose-950"
                                                type="submit"
                                            >
                                                Suspend access
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <form
                                class="mt-4 border-t border-slate-700 pt-4"
                                method="POST"
                                action="{{ route('admin.users.roles.sync') }}"
                            >
                                @csrf
                                <input
                                    type="hidden"
                                    name="email"
                                    value="{{ $adminUser->email }}"
                                />
                                <fieldset>
                                    <legend
                                        class="mb-3 text-sm font-medium text-slate-200"
                                    >
                                        Assigned roles
                                    </legend>
                                    <div
                                        class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4"
                                    >
                                        @foreach ($roles as $role)
                                            @if ($role->slug !== 'super_admin' || $canAssignSuperAdmin)
                                                <label
                                                    class="flex items-start gap-3 text-sm text-slate-300"
                                                >
                                                    <input
                                                        class="mt-1 rounded border-slate-600 bg-slate-950 text-cyan-300"
                                                        type="checkbox"
                                                        name="roles[]"
                                                        value="{{ $role->id }}"
                                                        @checked ($adminUser->adminRoles->contains('id', $role->id))
                                                    />
                                                    <span
                                                        >{{ $role->name }}</span
                                                    >
                                                </label>
                                            @endif
                                        @endforeach
                                    </div>
                                </fieldset>
                                <button
                                    class="mt-4 rounded-lg border border-slate-600 px-4 py-2 text-sm hover:bg-slate-800"
                                    type="submit"
                                >
                                    Save assigned roles
                                </button>
                            </form>
                        </article>
                    @empty
                        <p class="text-sm text-slate-400">No administrator accounts have been assigned yet.</p>
                    @endforelse
                </div>

                <form
                    class="mt-8 border-t border-slate-700 pt-6"
                    method="POST"
                    action="{{ route('admin.users.roles.sync') }}"
                >
                    @csrf
                    <h3 class="font-semibold">
                        Assign a role to an existing account
                    </h3>
                    <p class="mt-1 text-sm text-slate-400">The account must already exist. New accounts are provisioned separately.</p>
                    <label
                        class="mt-4 block text-sm text-slate-300"
                        for="admin-email"
                        >Account email</label
                    >
                    <input
                        class="mt-1 w-full rounded-lg border border-slate-600 bg-slate-950 px-3 py-2 text-slate-100 sm:max-w-md"
                        id="admin-email"
                        name="email"
                        type="email"
                        autocomplete="off"
                        required
                    />
                    <fieldset class="mt-4">
                        <legend class="mb-3 text-sm font-medium text-slate-200">
                            Roles to assign
                        </legend>
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($roles as $role)
                                @if ($role->slug !== 'super_admin' || $canAssignSuperAdmin)
                                    <label
                                        class="flex items-start gap-3 text-sm text-slate-300"
                                    >
                                        <input
                                            class="mt-1 rounded border-slate-600 bg-slate-950 text-cyan-300"
                                            type="checkbox"
                                            name="roles[]"
                                            value="{{ $role->id }}"
                                        />
                                        <span>{{ $role->name }}</span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </fieldset>
                    <button
                        class="mt-5 rounded-lg bg-cyan-300 px-4 py-2 font-semibold text-slate-950 hover:bg-cyan-200"
                        type="submit"
                    >
                        Assign roles
                    </button>
                </form>
            </section>
        @endif
    </main>
@endsection
