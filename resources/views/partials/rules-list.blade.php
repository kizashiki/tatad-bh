@if ($rules->isEmpty())
    <p class="rounded-2xl border border-dashed border-[#cdd5cf] bg-[#f8faf8] p-8 text-center text-sm text-[#6b756f]">No house rules have been posted yet.</p>
@else
    <div class="grid max-w-5xl gap-4 md:grid-cols-2">
        @foreach ($rules as $i => $rule)
            <div class="panel flex gap-4 p-6">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-forest text-xs font-bold text-white">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <h2 class="font-bold text-forest">{{ $rule->title }}</h2>
                    <p class="mt-2 text-sm leading-6 text-[#717d75]">{{ $rule->body }}</p>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6 max-w-5xl rounded-2xl border border-[#e8ddca] bg-[#fffbf3] p-5 text-sm leading-6 text-[#75654b]"><strong>Reminder:</strong> Repeated violations may result in a warning or termination of the rental arrangement. If you have any questions, please speak with the owner.</div>
@endif
