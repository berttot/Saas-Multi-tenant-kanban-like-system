<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Organizations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<div class="mx-auto max-w-6xl px-6 py-10">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xl font-semibold tracking-tight">Admin</div>
            <div class="text-sm text-slate-300">Organizations pending approval and provisioning.</div>
        </div>
        <a class="text-sm text-slate-300 hover:text-white" href="{{ route('landing') }}">Back to landing</a>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mt-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
            {{ session('error') }}
        </div>
    @endif

    <div class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-slate-300">
            <tr>
                <th class="px-4 py-3">Org</th>
                <th class="px-4 py-3">Admin Email</th>
                <th class="px-4 py-3">Plan</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Domain</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse($organizations as $org)
                <tr class="border-t border-white/10">
                    <td class="px-4 py-3 font-medium">{{ $org->organization_name }}</td>
                    <td class="px-4 py-3 text-slate-200">{{ $org->tenant_admin_email }}</td>
                    <td class="px-4 py-3 text-slate-200">{{ $org->plan }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs {{ $org->status === 'approved' ? 'bg-emerald-500/20 text-emerald-200' : 'bg-amber-500/20 text-amber-200' }}">
                            {{ $org->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-200">{{ $org->domain ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        @if($org->status === 'pending')
                            <form method="POST" action="{{ route('admin.organizations.approve', $org) }}">
                                @csrf
                                <button class="rounded-xl bg-emerald-400 px-3 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-300">
                                    Approve & Provision
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">No action</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-300">No organizations yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

