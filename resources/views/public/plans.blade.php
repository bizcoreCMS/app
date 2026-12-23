@extends ('layouts.public')

@section ('title', $metaTitle)

@section ('pageContent')
    <header class="mx-auto max-w-4xl text-center">
        <x-ui.badge tone="accent">Membership plans</x-ui.badge>
        <h1 class="mt-5 text-4xl font-bold tracking-tight sm:text-5xl">{{ $page->published_title }}</h1>
        <p class="ui-muted mt-4 text-lg leading-8">{{ $page->published_content }}</p>
        <div class="mx-auto mt-6 max-w-xs text-left">
            <x-ui.field name="billing_frequency" id="billing-frequency" label="Billing frequency">
                <select class="ui-input px-3 py-2" id="billing-frequency" data-billing-frequency>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </x-ui.field>
        </div>
        <p class="ui-subtle mt-3 text-sm">Annual savings compare twelve monthly payments with one annual payment.</p>
    </header>

    <section class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3" aria-label="Available membership plans">
        @forelse ($plans as $plan)
            <x-ui.card
                class="flex h-full flex-col p-6"
                data-plan-card
                data-monthly-price="{{ $plan->monthly_price_cents }}"
                data-yearly-price="{{ $plan->yearly_price_cents ?? '' }}"
            >
                <div class="flex items-start justify-between gap-3">
                    <h2 class="text-2xl font-bold">{{ $plan->name }}</h2>
                    @if ($plan->code === 'free-trial')
                        <x-ui.badge tone="success">30-day trial</x-ui.badge>
                    @endif
                </div>
                <div class="mt-5">
                    <p class="text-4xl font-bold" data-plan-price>${{ number_format($plan->monthly_price_cents / 100, 2) }}</p>
                    <p class="ui-muted mt-1" data-plan-term>per month</p>
                    <p class="ui-muted mt-1 text-sm" data-plan-equivalent></p>
                    <p class="ui-accent-text mt-2 min-h-5 text-sm font-semibold" data-plan-savings></p>
                </div>

                <dl class="mt-6 grid gap-3 border-t border-slate-700 pt-5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">Assistant allowance</dt>
                        <dd class="text-right font-semibold">{{ number_format($plan->assistant_allowance_mb) }} MB/month</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">Storage</dt>
                        <dd class="text-right font-semibold">{{ number_format($plan->storage_gb) }} GB</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">Team seats</dt>
                        <dd class="text-right font-semibold">{{ number_format($plan->team_seats) }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">White label</dt>
                        <dd class="text-right font-semibold">{{ $plan->white_label ? 'Included' : 'Not included' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">Support</dt>
                        <dd class="text-right font-semibold">{{ $plan->support_level }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="ui-muted">Paid app downloads</dt>
                        <dd class="text-right font-semibold">{{ $plan->paid_app_downloads ? 'Available separately' : 'Not included' }}</dd>
                    </div>
                </dl>

                <div class="mt-auto pt-6">
                    @if ($plan->code === 'free-trial')
                        @if ($registrationEnabled)
                            <a class="ui-button ui-button--primary w-full" href="{{ route('public.register') }}">Start Free Trial</a>
                            <p class="ui-muted mt-3 text-xs">30 days at $0. No payment method or automatic paid renewal is set up.</p>
                        @else
                            <x-ui.button class="w-full" disabled type="button">Registration paused</x-ui.button>
                            <p class="ui-muted mt-3 text-xs">Registration opens after owner review and publication of the Terms and Privacy Policy.</p>
                        @endif
                    @else
                        <x-ui.button class="w-full" disabled type="button" variant="secondary">Upgrade</x-ui.button>
                        <p class="ui-muted mt-3 text-xs">Test checkout is not enabled yet. No subscription or renewal is created here. Renewal and cancellation terms will be shown before checkout is enabled.</p>
                    @endif
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty-state
                class="md:col-span-2 xl:col-span-3"
                title="Membership plans are not configured"
                description="Plan information is unavailable because no plans have been configured in the database."
            />
        @endforelse
    </section>

    <section class="mt-16" aria-labelledby="plan-definitions">
        <h2 class="text-2xl font-bold" id="plan-definitions">What the plan features mean</h2>
        <dl class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="ui-card p-5"><dt class="font-semibold">Assistant allowance</dt><dd class="ui-muted mt-2 text-sm">The monthly Assistant allowance is measured in megabytes. Usage accounting details will be shown when the Assistant is available.</dd></div>
            <div class="ui-card p-5"><dt class="font-semibold">Team seats</dt><dd class="ui-muted mt-2 text-sm">Seats are the member places included with a plan. Team management is not yet available in this preview.</dd></div>
            <div class="ui-card p-5"><dt class="font-semibold">White label</dt><dd class="ui-muted mt-2 text-sm">White label represents planned workspace branding options. Those options are not available in this preview.</dd></div>
            <div class="ui-card p-5"><dt class="font-semibold">Paid app downloads</dt><dd class="ui-muted mt-2 text-sm">Paid app downloads are separate from the plan price. App downloads and payment are not enabled here.</dd></div>
            <div class="ui-card p-5"><dt class="font-semibold">24-hour support</dt><dd class="ui-muted mt-2 text-sm">The catalog's 24-hour support level describes a first-reply target, not a resolution-time guarantee. Support ticketing is not active in this preview.</dd></div>
        </dl>
    </section>

    <section class="mt-16" aria-labelledby="proposed-add-ons">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold" id="proposed-add-ons">Upgrade add-ons</h2>
                <p class="ui-muted mt-2">These prices are proposals, not approved offers. Nothing in this section can be purchased.</p>
            </div>
            <x-ui.badge tone="warning">Proposal only</x-ui.badge>
        </div>
        <div class="mt-5 grid gap-5 lg:grid-cols-3">
            @foreach ([
                'seats' => 'Team seats (Standard and up)',
                'assistant' => 'Assistant (AI)',
                'storage' => 'Storage',
            ] as $category => $heading)
                <x-ui.card class="p-5">
                    <h3 class="text-lg font-semibold">{{ $heading }}</h3>
                    <ul class="mt-4 grid gap-3">
                        @forelse ($addOns->get($category, collect()) as $addOn)
                            <li class="flex flex-wrap justify-between gap-x-3 gap-y-1 border-t border-slate-700 pt-3 text-sm">
                                <span>{{ $addOn->name }}</span>
                                <span class="font-semibold">${{ number_format($addOn->monthly_price_cents / 100, 2) }}/mo · ${{ number_format($addOn->yearly_price_cents / 100, 2) }}/yr</span>
                            </li>
                        @empty
                            <li class="ui-muted border-t border-slate-700 pt-3 text-sm">No proposals are configured for this category.</li>
                        @endforelse
                    </ul>
                </x-ui.card>
            @endforeach
        </div>
    </section>
@endsection
