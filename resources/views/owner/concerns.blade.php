<x-layouts.portal title="Tenant concerns">
    <x-page-heading eyebrow="Tenant support" title="Tenant concerns" copy="Review and respond to tenant messages." />

    <div class="grid overflow-hidden rounded-2xl border border-[#dfe3de] bg-white lg:grid-cols-[330px_1fr]">
        <div class="border-b border-[#e5e8e4] lg:border-b-0 lg:border-r">
            <div class="space-y-3 p-4">
                <form method="GET" action="{{ route('owner.concerns.index') }}" class="search-box">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <x-icon name="search" :size="17" />
                    <input name="q" value="{{ $search }}" placeholder="Search messages" aria-label="Search messages">
                </form>
                <div class="flex gap-1">
                    @foreach (['open' => 'Open', 'resolved' => 'Resolved', 'all' => 'All'] as $k => $label)
                        <a href="{{ route('owner.concerns.index', ['status' => $k]) }}" @class(['pill-tab', 'is-active' => $status === $k])>{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="max-h-[620px] overflow-y-auto">
                @forelse ($threads as $t)
                    <a href="{{ route('owner.concerns.show', [$t, 'status' => $status]) }}" @class(['block w-full border-t border-[#edf0ec] p-4 text-left transition hover:bg-[#f6f9f7]', 'bg-[#edf4f0]' => $active?->id === $t->id])>
                        <div class="flex items-start gap-3">
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#dbe9e2] text-xs font-bold text-[#28614f]">{{ $t->user->initials() }}</div>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between gap-2">
                                    <p class="truncate text-sm font-bold text-forest">{{ $t->user->name }}</p>
                                    <span class="shrink-0 text-[10px] text-[#99a09b]">{{ $t->last_message_at?->isToday() ? $t->last_message_at->format('g:i A') : $t->last_message_at?->format('M j') }}</span>
                                </div>
                                <p class="truncate text-xs font-semibold text-[#4f6359]">{{ $t->subject }}</p>
                                <p class="mt-0.5 truncate text-xs text-[#79847d]">{{ $t->latestMessage?->body }}</p>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="text-[10px] font-semibold text-[#8a938d]">{{ $t->category }}{{ $t->user->activeTenancy ? ' · '.$t->user->activeTenancy->room->display_name : '' }}</span>
                                    @if ($t->unread_count)<span class="ml-auto rounded-full bg-accent px-2 py-0.5 text-[10px] font-bold text-white">{{ $t->unread_count }} new</span>@endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="border-t border-[#edf0ec] p-5 text-sm text-[#78827c]">No {{ $status === 'all' ? '' : $status }} concerns.</p>
                @endforelse
            </div>
        </div>

        @if ($active)
            @include('partials.concern-thread', [
                'active' => $active,
                'replyRoute' => route('owner.concerns.reply', [$active, 'status' => $status]),
                'headerName' => $active->user->name,
                'headerSub' => $active->category.($active->user->activeTenancy ? ' · '.$active->user->activeTenancy->room->display_name : ''),
                'headerInitials' => $active->user->initials(),
                'ownerMode' => true,
            ])
        @else
            <div class="grid min-h-[480px] place-items-center p-8 text-center">
                <div>
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-[#e7efe9] text-[#34705c]"><x-icon name="message" /></div>
                    <p class="mt-4 font-bold text-forest">Select a conversation</p>
                    <p class="mt-2 text-xs text-[#7c8780]">Choose a tenant concern on the left to read and reply.</p>
                </div>
            </div>
        @endif
    </div>
</x-layouts.portal>
