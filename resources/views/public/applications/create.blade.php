<x-layouts.public title="Apply for {{ $room->display_name }}">
    <main class="bg-[#f6f3eb] py-12">
        <div class="mx-auto max-w-7xl px-5 lg:px-8" data-enter>
            <div data-e style="--d:0"><x-back-link :href="route('rooms.show', $room)" label="Back to {{ $room->display_name }}" /></div>
            <div class="mb-9 max-w-2xl">
                <p class="eyebrow" data-e style="--d:1">Room application</p>
                <h1 class="mt-4 font-serif text-5xl leading-[1.05] tracking-[-.02em] text-forest" data-e style="--d:2">Apply for <span class="italic text-accent">{{ $room->display_name }}</span></h1>
                <p class="mt-4 text-[#69756e]" data-e style="--d:3">One short form. The owner reviews it and contacts you.</p>
            </div>
            <x-flash />
            @if ($errors->any())
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-[#efc8c0] bg-[#fdf1ee] p-4 text-sm text-[#93402f]"><x-icon name="alert" :size="18" /> Please check the highlighted fields below.</div>
            @endif

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
                {{-- ============ Form ============ --}}
                <form method="POST" action="{{ route('applications.store', $room) }}"
                      class="rounded-[28px] border border-[#e1e5df] bg-white p-6 shadow-[0_20px_60px_rgba(24,55,45,.07)] sm:p-9" data-e style="--d:4"
                      x-data="{
                          done: 0, total: 1, sending: false,
                          count() {
                              const fields = [...$el.querySelectorAll('input[required], select[required]')].filter(f => f.type !== 'checkbox');
                              this.total = fields.length + 1;
                              this.done = fields.filter(f => f.value.trim() !== '').length + ($el.querySelector('[name=confirm]').checked ? 1 : 0);
                          },
                      }"
                      x-init="count()" @input="count()" @change="count()" @submit="sending = true">
                    @csrf
                    {{-- Progress --}}
                    <div class="mb-9">
                        <div class="mb-2 flex items-center justify-between text-xs font-semibold">
                            <span class="text-[#5f6c64]" x-text="done === total ? 'All set. Ready to send.' : 'Your progress'">Your progress</span>
                            <span class="text-forest" x-text="Math.round(done / total * 100) + '%'"></span>
                        </div>
                        <div class="progress-track"><div class="progress-fill" :style="'width:' + (done / total * 100) + '%'" style="width:0"></div></div>
                    </div>

                    @foreach ([
                        ['01', 'About you'],
                        ['02', 'School or work'],
                        ['03', 'Emergency contact'],
                    ] as $i => [$num, $heading])
                        <fieldset @class(['pb-8', 'mb-8 border-b border-[#e9ebe7]' => $i < 2])>
                            <legend class="mb-5 flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-xl bg-forest text-[11px] font-bold text-white">{{ $num }}</span><span class="text-lg font-bold text-forest">{{ $heading }}</span></legend>
                            <div class="grid gap-5 sm:grid-cols-2">
                                @if ($i === 0)
                                    <x-field name="full_name" label="Full name" placeholder="Juan Dela Cruz" autocomplete="name" minlength="2" maxlength="120" pattern="[\p{L}\s.'\-]+" title="Letters, spaces, dots, dashes and apostrophes only" />
                                    <x-field name="age" label="Age" type="number" placeholder="e.g. 21" min="15" max="99" step="1" />
                                    <x-field name="contact_number" label="Contact number" placeholder="09XX XXX XXXX" type="tel" autocomplete="tel" maxlength="30" pattern="[0-9+\-\s\(\)]{7,}" title="At least 7 digits. Numbers, spaces, +, - and ( ) only" />
                                    <x-field name="email" label="Email address" type="email" placeholder="you@email.com" autocomplete="email" maxlength="150" hint="We'll use this for your tenant account if approved." />
                                @elseif ($i === 1)
                                    <x-field name="current_status" label="Current status" type="select" :options="\App\Models\Application::CURRENT_STATUSES" />
                                    <x-field name="school_or_work" label="School / Workplace" placeholder="Name of school or company" minlength="2" maxlength="150" />
                                    <x-field name="home_address" label="Home address" placeholder="City, Province" class="sm:col-span-2" autocomplete="street-address" minlength="5" maxlength="255" />
                                    <x-field name="move_in_date" label="Preferred move-in date" type="date" :min="now()->toDateString()" :max="now()->addYear()->toDateString()" />
                                @else
                                    <x-field name="emergency_name" label="Contact person" placeholder="Full name" minlength="2" maxlength="120" pattern="[\p{L}\s.'\-]+" title="Letters, spaces, dots, dashes and apostrophes only" />
                                    <x-field name="emergency_contact" label="Contact number" placeholder="09XX XXX XXXX" type="tel" maxlength="30" pattern="[0-9+\-\s\(\)]{7,}" title="At least 7 digits. Numbers, spaces, +, - and ( ) only" />
                                @endif
                            </div>
                        </fieldset>
                    @endforeach

                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl bg-[#f5f7f4] p-4 text-sm leading-6 text-[#69746e]">
                        <input required type="checkbox" name="confirm" value="1" @checked(old('confirm')) class="mt-1 h-4 w-4 accent-accent">
                        I confirm that the information provided is correct and understand that this application is subject to owner review.
                    </label>
                    @error('confirm')<p class="error-text">{{ $message }}</p>@enderror

                    <div class="mt-8 flex flex-col-reverse justify-end gap-3 border-t pt-7 sm:flex-row">
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-ghost">Cancel</a>
                        <button type="submit" class="btn btn-primary min-w-[220px] py-3.5" :disabled="sending">
                            <span x-show="!sending" class="inline-flex items-center gap-2">Send application <x-icon name="arrow" :size="17" /></span>
                            <span x-show="sending" x-cloak class="inline-flex items-center gap-2"><svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity=".3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg> Sending…</span>
                        </button>
                    </div>
                </form>

                {{-- ============ Summary ============ --}}
                <aside class="space-y-5 lg:sticky lg:top-24" data-e style="--d:5">
                    <div class="overflow-hidden rounded-[24px] border border-[#e1e5df] bg-white">
                        <img src="{{ $room->photoUrl() }}" class="h-40 w-full bg-[#f3f5f2] object-cover" alt="">
                        <div class="p-5">
                            <p class="text-[10px] font-bold uppercase tracking-[.14em] text-[#8a938d]">{{ $room->floor_label }} · {{ $room->type_label }}</p>
                            <p class="mt-1 font-serif text-3xl text-forest">{{ $room->display_name }}</p>
                            <p class="mt-3 flex items-end gap-1.5 border-t border-[#e8ebe7] pt-3"><span class="text-xl font-bold text-forest">{{ peso($room->monthly_rent) }}</span><span class="pb-0.5 text-sm text-[#7d8781]">/ month</span></p>
                            <a href="{{ route('rooms.index', ['floor' => $room->floor]) }}" class="link mt-3 inline-block">Pick another room</a>
                        </div>
                    </div>
                    <div class="rounded-[24px] bg-forest p-6 text-white">
                        <p class="text-sm font-bold">What happens next</p>
                        <ol class="mt-4 space-y-4 text-sm text-white/75">
                            @foreach (['You get a reference number right away.', 'The owner reviews your application.', 'If approved, you get your tenant account when you move in.'] as $n => $step)
                                <li class="flex gap-3"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-white/12 text-[11px] font-bold text-white">{{ $n + 1 }}</span>{{ $step }}</li>
                            @endforeach
                        </ol>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</x-layouts.public>
