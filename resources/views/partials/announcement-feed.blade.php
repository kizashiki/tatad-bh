<div class="max-w-4xl space-y-4">
    @forelse ($announcements as $a)
        <article class="panel p-6 sm:p-7">
            <div class="flex items-start gap-4">
                <div @class(['icon-tile', '!bg-[#fce8df] !text-[#db6432]' => $a->is_pinned || $a->isNew()])><x-icon :name="$a->is_pinned ? 'pin' : 'bell'" /></div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="font-bold text-forest">{{ $a->title }}</h2>
                        @if ($a->is_pinned)<x-status style="status-red">Pinned</x-status>@endif
                        @if ($a->isNew())<x-status style="status-amber">New</x-status>@endif
                    </div>
                    <p class="mt-1 text-xs text-[#969d98]">{{ $a->created_at->format('F j, Y · g:i A') }}@if($a->updated_at->gt($a->created_at->addMinute())) · edited @endif</p>
                    <p class="mt-4 whitespace-pre-line text-sm leading-6 text-[#6f7a73]">{{ $a->body }}</p>
                </div>
                @if ($manage)
                    <div class="flex shrink-0 gap-1">
                        <a href="{{ route('owner.announcements.edit', $a) }}" class="btn btn-ghost btn-sm" title="Edit"><x-icon name="edit" :size="16" /></a>
                        <form method="POST" action="{{ route('owner.announcements.destroy', $a) }}" data-confirm="Delete this announcement?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm text-[#a84638]" title="Delete"><x-icon name="trash" :size="16" /></button>
                        </form>
                    </div>
                @endif
            </div>
        </article>
    @empty
        <div class="panel p-8 text-center text-sm text-[#78827c]">No announcements yet.</div>
    @endforelse
    <div>{{ $announcements->links() }}</div>
</div>
