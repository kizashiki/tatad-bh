{{-- Expects: $active (Concern with messages.user), $replyRoute, $headerName, $headerSub, $headerInitials, optional $ownerMode --}}
<div class="flex min-h-[560px] flex-col">
    <div class="flex flex-wrap items-center gap-3 border-b p-5">
        <div class="grid h-10 w-10 place-items-center rounded-full bg-forest text-xs font-bold text-white">{{ $headerInitials }}</div>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-bold text-forest">{{ $active->subject }}</p>
            <p class="text-xs text-[#5f967f]">{{ $headerName }} · {{ $headerSub }}</p>
        </div>
        <x-status :style="$active->isOpen() ? 'status-amber' : 'status-green'">{{ $active->isOpen() ? 'Open' : 'Resolved' }}</x-status>
        @if ($ownerMode ?? false)
            <form method="POST" action="{{ route('owner.concerns.status', $active) }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">{{ $active->isOpen() ? 'Mark resolved' : 'Re-open' }}</button>
            </form>
        @endif
    </div>
    <div class="max-h-[520px] flex-1 space-y-5 overflow-y-auto bg-[#fafbf9] p-5 sm:p-7" data-scroll-bottom>
        @foreach ($active->messages as $m)
            @php $mine = $m->user_id === auth()->id(); @endphp
            <div @class(['max-w-[80%] rounded-2xl p-4 text-sm leading-6', 'ml-auto rounded-tr-sm bg-[#1c5948] text-white' => $mine, 'rounded-tl-sm bg-white text-[#617068] shadow-sm' => ! $mine])>
                @unless ($mine)<p class="mb-1 text-[11px] font-bold text-forest">{{ $m->user->name }}</p>@endunless
                <p class="whitespace-pre-line">{{ $m->body }}</p>
                <p @class(['mt-2 text-[10px]', 'text-white/50' => $mine, 'text-[#9da39f]' => ! $mine])>
                    {{ $m->created_at->isToday() ? $m->created_at->format('g:i A') : $m->created_at->format('M j, g:i A') }}
                    @if ($mine && $m->read_at) · Seen @endif
                </p>
            </div>
        @endforeach
    </div>
    <form method="POST" action="{{ $replyRoute }}" class="border-t bg-white p-4">
        @csrf
        <div class="flex gap-3">
            <textarea name="body" rows="1" required maxlength="3000" class="input min-h-[44px] flex-1 resize-y py-2.5" placeholder="Type your message..."
                      @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); $el.form.requestSubmit(); }" x-data></textarea>
            <button type="submit" class="btn btn-primary px-4" aria-label="Send"><x-icon name="send" :size="18" /></button>
        </div>
        @error('body')<p class="error-text">{{ $message }}</p>@enderror
        @if (($ownerMode ?? false) && $active->isOpen())
            <label class="mt-2 flex items-center gap-2 text-xs font-semibold text-[#55645c]"><input type="checkbox" name="resolve" value="1" class="h-4 w-4 accent-accent"> Mark as resolved after sending</label>
        @endif
        <p class="mt-2 text-[10px] text-[#9aa29d]">Press Enter to send · Shift+Enter for a new line</p>
    </form>
</div>
