<x-layouts.public title="Track my application">
    <main class="bg-[#f6f3eb] px-5 py-16">
        <div class="mx-auto max-w-xl" data-enter>
            <div class="text-center">
                <p class="eyebrow justify-center" data-e style="--d:0">Application status</p>
                <h1 class="mt-4 font-serif text-5xl leading-[1.05] text-forest" data-e style="--d:1">Track your <span class="italic text-accent">application</span></h1>
                <p class="mt-4 text-[#68746d]" data-e style="--d:2">Enter the reference number you received and the email address you used.</p>
            </div>

            <form method="POST" action="{{ route('applications.track') }}" class="mt-9 space-y-5 rounded-[28px] border border-[#e1e5df] bg-white p-6 shadow-[0_20px_60px_rgba(24,55,45,.07)] sm:p-8" data-e style="--d:3"
                  x-data="{ sending: false }" @submit="sending = true">
                @csrf
                <x-field name="reference" label="Reference number" placeholder="TBH-{{ now()->year }}-0000" style="text-transform: uppercase" maxlength="20" pattern="[A-Za-z0-9\-\s]+" title="Reference numbers look like TBH-{{ now()->year }}-0001" />
                <x-field name="email" label="Email address" type="email" placeholder="you@email.com" maxlength="150" />
                <button type="submit" class="btn btn-primary w-full py-3.5" :disabled="sending">
                    <span x-show="!sending" class="inline-flex items-center gap-2">Check status <x-icon name="search" :size="17" /></span>
                    <span x-show="sending" x-cloak>Checking…</span>
                </button>
            </form>

            @if ($searched && ! $application)
                <div class="preview-in mt-6 flex gap-3 rounded-2xl border border-[#efc8c0] bg-[#fdf1ee] p-5 text-sm text-[#93402f]"><x-icon name="alert" class="shrink-0" :size="18" /> We couldn't find an application with those details. Please check your reference number and email.</div>
            @elseif ($application)
                <div class="preview-in mt-6 rounded-[28px] border border-[#e0e5df] bg-white p-6 sm:p-8">
                    <div class="flex items-start justify-between gap-4 border-b border-[#eceee9] pb-5">
                        <div>
                            <p class="text-xs text-[#748078]">{{ $application->full_name }}</p>
                            <p class="mt-1 font-serif text-3xl text-forest">{{ $application->room->display_name }}</p>
                        </div>
                        <x-status :style="$application->statusStyle()">{{ $application->isPending() ? 'Pending review' : $application->statusLabel() }}</x-status>
                    </div>
                    <div class="pt-6">
                        @include('partials.application-timeline', ['application' => $application])
                    </div>
                    @if ($application->owner_note)
                        <div class="mt-6 rounded-2xl bg-[#f3f6f2] p-5 text-sm"><p class="text-xs font-bold uppercase tracking-[.12em] text-[#748078]">Message from the owner</p><p class="mt-2 text-forest">{{ $application->owner_note }}</p></div>
                    @endif
                    @if ($application->status === 'approved')
                        <div class="mt-6 rounded-2xl bg-[#eef7f2] p-5 text-sm leading-6 text-[#22604d]">Congratulations! Your application was approved. The owner will give you your tenant ID and temporary password when you move in. <a href="{{ route('login') }}" class="font-bold underline">Go to tenant login</a></div>
                    @endif
                </div>
            @endif
        </div>
    </main>
</x-layouts.public>
