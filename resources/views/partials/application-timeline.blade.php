{{--
  Application status as three steps. Expects: $application.
--}}
@php
    $pending = $application->isPending();
    $approved = $application->status === 'approved';
    $steps = [
        ['Received', $application->created_at->format('M j, Y'), 'done'],
        ['Owner review', $pending ? 'In progress' : 'Done', $pending ? 'now' : 'done'],
        [$pending ? 'Decision' : $application->statusLabel(), $pending ? 'Usually 1–3 business days' : ($approved ? 'Welcome to Tatad' : 'See the owner\'s message'), $pending ? 'next' : ($approved ? 'done' : 'bad')],
    ];
@endphp
<ol class="relative space-y-6">
    <span class="absolute bottom-4 left-[15px] top-4 w-0.5 bg-[#e4e9e5]" aria-hidden="true"></span>
    @foreach ($steps as [$label, $sub, $state])
        <li class="relative flex items-center gap-4">
            <span class="tl-dot tl-{{ $state }}">
                @if ($state === 'done')<x-icon name="check" :size="16" />
                @elseif ($state === 'now')<span class="live-dot"></span>
                @elseif ($state === 'bad')<x-icon name="close" :size="15" />
                @else<span class="h-2 w-2 rounded-full bg-current"></span>@endif
            </span>
            <span>
                <span @class(['block text-sm font-bold', 'text-forest' => $state !== 'next', 'text-[#9aa29d]' => $state === 'next'])>{{ $label }}</span>
                <span class="block text-xs text-[#7d8781]">{{ $sub }}</span>
            </span>
        </li>
    @endforeach
</ol>
