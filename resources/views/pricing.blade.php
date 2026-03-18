<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pricing — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<div class="mx-auto max-w-6xl px-6 py-10">
    <div class="flex items-center justify-between">
        <a class="text-xl font-semibold tracking-tight" href="{{ route('landing') }}">{{ config('app.name') }}</a>
        <a class="text-sm text-slate-300 hover:text-white" href="{{ route('landing') }}#signup">Create workspace</a>
    </div>

    <h1 class="mt-12 text-4xl font-semibold tracking-tight">Simple pricing</h1>
    <p class="mt-3 max-w-2xl text-slate-300">Choose a plan that fits your team. You can upgrade any time.</p>

    <div class="mt-10 grid gap-6 lg:grid-cols-3">
        @php
            $plans = [
                ['name' => 'Free', 'price' => '₱0', 'desc' => 'For trying the platform', 'features' => ['1 board', 'Up to 3 users', 'Basic activity log'], 'highlight' => false],
                ['name' => 'Standard', 'price' => '₱199/mo', 'desc' => 'For growing teams', 'features' => ['Unlimited boards', 'Up to 25 users', 'Attachments', 'Notifications'], 'highlight' => true],
                ['name' => 'Pro', 'price' => '₱499/mo', 'desc' => 'For serious collaboration', 'features' => ['Unlimited users', 'Advanced logs', 'Priority support'], 'highlight' => false],
            ];
        @endphp

        @foreach($plans as $plan)
            <div class="rounded-2xl border {{ $plan['highlight'] ? 'border-emerald-400/40 bg-emerald-500/10' : 'border-white/10 bg-white/5' }} p-6">
                <div class="flex items-center justify-between">
                    <div class="text-lg font-semibold">{{ $plan['name'] }}</div>
                    @if($plan['highlight'])
                        <div class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs text-emerald-200">Popular</div>
                    @endif
                </div>
                <div class="mt-4 text-3xl font-semibold">{{ $plan['price'] }}</div>
                <div class="mt-2 text-sm text-slate-300">{{ $plan['desc'] }}</div>
                <ul class="mt-6 space-y-2 text-sm text-slate-200">
                    @foreach($plan['features'] as $feat)
                        <li class="flex gap-2">
                            <span class="mt-[2px] inline-block h-2 w-2 rounded-full bg-white/40"></span>
                            <span>{{ $feat }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('landing') }}#signup"
                   class="mt-8 inline-flex w-full items-center justify-center rounded-xl {{ $plan['highlight'] ? 'bg-emerald-400 text-slate-950 hover:bg-emerald-300' : 'bg-white text-slate-900 hover:bg-slate-100' }} px-4 py-2 text-sm font-semibold">
                    Get started
                </a>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>

