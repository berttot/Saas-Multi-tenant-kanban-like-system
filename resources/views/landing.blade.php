<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Team Task Boards</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<div class="mx-auto max-w-6xl px-6 py-10">
    <div class="flex items-center justify-between">
        <div class="text-xl font-semibold tracking-tight">{{ config('app.name') }}</div>
        <div class="flex items-center gap-4 text-sm">
            <a class="text-slate-300 hover:text-white" href="{{ route('pricing') }}">Pricing</a>
            <a class="rounded-lg bg-white/10 px-3 py-2 text-slate-100 hover:bg-white/15" href="{{ route('admin.organizations.index') }}">Admin</a>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-12 grid gap-10 lg:grid-cols-2 lg:items-start">
        <div>
            <h1 class="text-4xl font-semibold leading-tight tracking-tight">
                Kanban task boards for teams that move fast.
            </h1>
            <p class="mt-4 text-slate-300">
                Create a workspace for your organization, invite your team, and collaborate in real-time — each tenant isolated in its own database.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('pricing') }}" class="rounded-xl bg-white px-4 py-2 text-sm font-medium text-slate-900 hover:bg-slate-100">
                    See pricing
                </a>
                <a href="#signup" class="rounded-xl bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/15">
                    Create workspace
                </a>
            </div>
        </div>

        <div id="signup" class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-lg font-semibold">Create your organization</h2>
            <p class="mt-1 text-sm text-slate-300">We’ll email the tenant admin after approval.</p>

            <form class="mt-6 space-y-4" method="POST" action="{{ route('organizations.signup') }}">
                @csrf

                <div>
                    <label class="text-sm text-slate-200">Organization name</label>
                    <input name="organization_name" value="{{ old('organization_name') }}"
                        class="mt-1 w-full rounded-xl border border-white/10 bg-slate-950/40 px-3 py-2 text-sm outline-none ring-0 focus:border-white/20"
                        placeholder="Company A" required />
                    @error('organization_name') <div class="mt-1 text-xs text-rose-300">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm text-slate-200">Address (optional)</label>
                    <input name="address" value="{{ old('address') }}"
                           class="mt-1 w-full rounded-xl border border-white/10 bg-slate-950/40 px-3 py-2 text-sm outline-none focus:border-white/20"
                           placeholder="City, Country" />
                    @error('address') <div class="mt-1 text-xs text-rose-300">{{ $message }}</div> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="text-sm text-slate-200">Admin name</label>
                        <input name="tenant_admin_name" value="{{ old('tenant_admin_name') }}"
                               class="mt-1 w-full rounded-xl border border-white/10 bg-slate-950/40 px-3 py-2 text-sm outline-none focus:border-white/20"
                               placeholder="Jane Doe" required />
                        @error('tenant_admin_name') <div class="mt-1 text-xs text-rose-300">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-sm text-slate-200">Admin email</label>
                        <input type="email" name="tenant_admin_email" value="{{ old('tenant_admin_email') }}"
                               class="mt-1 w-full rounded-xl border border-white/10 bg-slate-950/40 px-3 py-2 text-sm outline-none focus:border-white/20"
                               placeholder="admin@company.com" required />
                        @error('tenant_admin_email') <div class="mt-1 text-xs text-rose-300">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div>
                    <label class="text-sm text-slate-200">Plan</label>
                    <select name="plan"
                            class="mt-1 w-full rounded-xl border border-white/10 bg-slate-950/40 px-3 py-2 text-sm outline-none focus:border-white/20">
                        <option value="free" @selected(old('plan') === 'free')>Free</option>
                        <option value="standard" @selected(old('plan') === 'standard')>Standard</option>
                        <option value="pro" @selected(old('plan') === 'pro')>Pro</option>
                    </select>
                    @error('plan') <div class="mt-1 text-xs text-rose-300">{{ $message }}</div> @enderror
                </div>

                <button class="w-full rounded-xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100">
                    Request approval
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

