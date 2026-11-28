<x-layouts.portal title="Messages & concerns">
    <x-page-heading eyebrow="Communication" title="Messages & concerns" copy="Send an inquiry or concern directly to the owner.">
        @if ($active)
            <x-slot:action><a href="{{ route('tenant.concerns.index') }}" class="btn btn-primary"><x-icon name="plus" :size="17" /> New message</a></x-slot:action>
        @endif
    </x-page-heading>

    <div class="grid overflow-hidden rounded-2xl border border-[#dfe3de] bg-white lg:grid-cols-[310px_1fr]">
        <div class="border-b border-[#e5e8e4] lg:border-b-0 lg:border-r">
            <div class="p-4 text-xs font-bold uppercase tracking-[.14em] text-[#8a938d]">Your conversations</div>
            @forelse ($threads as $t)
                <a href="{{ route('tenant.concerns.show', $t) }}" @class(['block w-full border-t border-[#edf0ec] p-4 text-left transition hover:bg-[#f6f9f7]', 'bg-[#edf4f0]' => $active?->id === $t->id])>
                    <div class="flex items-start gap-3">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dbe9e2] text-xs font-bold text-[#28614f]"><x-icon name="message" :size="17" /></div>
                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between gap-2">
                                <p class="truncate text-sm font-bold text-forest">{{ $t->subject }}</p>
                                <span class="shrink-0 text-[10px] text-[#99a09b]">{{ $t->last_message_at?->isToday() ? $t->last_message_at->format('g:i A') : $t->last_message_at?->format('M j') }}</span>
                            </div>
                            <p class="mt-1 truncate text-xs text-[#79847d]">{{ $t->latestMessage?->body }}</p>
                            <div class="mt-2 flex items-center gap-2">
                                <span class="text-[10px] font-semibold text-[#8a938d]">{{ $t->category }}</span>
                                @if (! $t->isOpen())<x-status style="status-green">Resolved</x-status>@endif
                                @if ($t->unread_count)<span class="ml-auto rounded-full bg-accent px-2 py-0.5 text-[10px] font-bold text-white">{{ $t->unread_count }} new</span>@endif
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="border-t border-[#edf0ec] p-5 text-sm text-[#78827c]">No messages yet. Start one on the right.</p>
            @endforelse
        </div>

        @if ($active)
            @include('partials.concern-thread', [
                'active' => $active,
                'replyRoute' => route('tenant.concerns.reply', $active),
                'headerName' => 'Owner · '.config('tatad.owner_name'),
                'headerSub' => $active->category,
                'headerInitials' => 'OT',
            ])
        @else
            <form method="POST" action="{{ route('tenant.concerns.store') }}" class="space-y-5 p-6 sm:p-8">
                @csrf
                <div>
                    <p class="font-bold text-forest">New message to the owner</p>
                    <p class="mt-1 text-sm text-[#78827c]">The owner usually replies within the day.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-[1fr_200px]">
                    <x-field name="subject" label="Subject" placeholder="e.g. Leaking kitchen faucet" minlength="3" maxlength="150" />
                    <x-field name="category" label="Category" type="select" :options="\App\Models\Concern::CATEGORIES" value="General" />
                </div>
                <x-field name="body" label="Message" type="textarea" placeholder="Describe your inquiry or concern..." rows="6" minlength="5" maxlength="3000" />
                <button type="submit" class="btn btn-primary">Send message <x-icon name="send" :size="17" /></button>
            </form>
        @endif
    </div>
</x-layouts.portal>
