<article @class(['room-card flex flex-col', 'opacity-65' => ! $room->isBookable()])>
    <div class="relative">
        <a href="{{ route('rooms.show', $room) }}" class="zoom-frame block" tabindex="-1" aria-hidden="true"><img src="{{ $room->photoUrl() }}" alt="" class="h-56 w-full object-cover" loading="lazy"></a>
        <x-status :style="$room->availabilityStyle()" class="absolute left-4 top-4">{{ $room->availabilityLabel() }}</x-status>
    </div>
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#89918c]">{{ $room->type_label }}</p>
                <h3 class="mt-1 text-xl font-bold text-forest">{{ $room->display_name }}</h3>
            </div>
            <div class="text-right">
                <p class="text-xl font-bold text-forest">{{ peso($room->monthly_rent) }}</p>
                <p class="text-xs text-[#7b857f]">per month</p>
            </div>
        </div>
        <div class="mt-4 flex items-center gap-2 text-sm text-[#68736d]"><x-icon name="home" :size="17" class="text-[#39715e]" /> {{ $room->location }}</div>
        <div class="mt-4 flex items-center gap-2 border-t border-[#eceeea] pt-4 text-sm text-[#68736d]"><x-icon name="users" :size="17" /> Occupancy: {{ $room->occupants() }} of {{ $room->capacity }}</div>
        @if ($room->amenities)
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($room->amenities as $amenity)
                    <span class="rounded-full bg-[#f1f4f1] px-3 py-1.5 text-[11px] font-semibold text-[#647168]">{{ $amenity }}</span>
                @endforeach
            </div>
        @endif
        <div class="mt-auto pt-5">
            <a href="{{ route('rooms.show', $room) }}" class="btn btn-secondary w-full">View details <x-icon name="arrow" :size="17" /></a>
        </div>
    </div>
</article>
