<x-layouts.public title="Application received">
    <main class="bg-[#f6f3eb] px-5 py-16">
        <div class="mx-auto max-w-4xl" data-enter>
            <div class="text-center">
                <div class="check-draw mx-auto grid h-24 w-24 place-items-center rounded-full bg-[#2f9a77] text-white shadow-[0_18px_40px_rgba(47,154,119,.35)]">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                </div>
                <p class="eyebrow mt-8 justify-center" data-e style="--d:3">Application received</p>
                <h1 class="mt-4 font-serif text-5xl leading-[1.05] text-forest sm:text-6xl" data-e style="--d:4">Thank you for <span class="italic text-accent">applying!</span></h1>
                <p class="mx-auto mt-5 max-w-xl leading-7 text-[#68746d]" data-e style="--d:5">Your application is with the owner. We'll contact you at <strong class="text-forest">{{ $application->contact_number }}</strong> or <strong class="text-forest">{{ $application->email }}</strong> once there's a decision.</p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-[1.1fr_.9fr]" data-e style="--d:6">
                <div class="rounded-[24px] border border-[#e0e5df] bg-white p-6">
                    <p class="text-xs font-bold uppercase tracking-[.14em] text-[#8a938d]">Your reference number</p>
                    <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl bg-[#f3f6f2] p-4" x-data="{ copied: false }">
                        <strong class="font-mono text-2xl tracking-wider text-forest">{{ $application->reference }}</strong>
                        <button type="button" class="btn btn-secondary btn-sm" @click="navigator.clipboard.writeText(@js($application->reference)); copied = true; setTimeout(() => copied = false, 1800)">
                            <span x-show="!copied">Copy</span><span x-show="copied" x-cloak class="text-[#2f9a77]">Copied ✓</span>
                        </button>
                    </div>
                    <dl class="mt-5 divide-y divide-[#eceee9] text-sm">
                        <div class="flex justify-between py-3"><dt class="text-[#748078]">Room</dt><dd class="font-bold text-forest">{{ $application->room->display_name }} · {{ peso($application->room->monthly_rent) }}</dd></div>
                        <div class="flex justify-between py-3"><dt class="text-[#748078]">Preferred move-in</dt><dd class="font-bold text-forest">{{ $application->move_in_date->format('M j, Y') }}</dd></div>
                    </dl>
                    <p class="mt-4 text-xs leading-5 text-[#8a938e]">Save this number to check your status on the <a href="{{ route('applications.track') }}" class="font-semibold text-forest underline">Track my application</a> page. Applying does not guarantee the room.</p>
                </div>
                <div class="rounded-[24px] border border-[#e0e5df] bg-white p-6">
                    <p class="mb-6 text-xs font-bold uppercase tracking-[.14em] text-[#8a938d]">Status</p>
                    @include('partials.application-timeline', ['application' => $application])
                </div>
            </div>

            <div class="mt-9 flex flex-wrap justify-center gap-3" data-e style="--d:7">
                <button type="button" onclick="window.print()" class="btn btn-secondary">Print or save</button>
                <a href="{{ route('home') }}" class="btn btn-primary">Back to home <x-icon name="arrow" :size="17" /></a>
            </div>
        </div>
    </main>
</x-layouts.public>
