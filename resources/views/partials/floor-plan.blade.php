{{--
  2D floor plan for one floor (based on the owner's sketch, see App\Support\FloorPlan).
  Expects: $floor (int), $roomsBySlot (Collection slot => Room).
  Runs inside the roomBrowser() Alpine component (preview).
--}}
@php
    use App\Support\FloorPlan;

    $plan = FloorPlan::plan($floor);
    $palette = [
        'available' => ['fill' => '#dff0e8', 'stroke' => '#3e8b71', 'text' => '#173f35'],
        'unavailable' => ['fill' => '#e9ece9', 'stroke' => '#9ca49f', 'text' => '#667069'],
        'renovation' => ['fill' => 'url(#hatch-renovation-'.$floor.')', 'stroke' => '#c9634f', 'text' => '#93402f'],
    ];
    $wall = '#173f35';
    $walk = '#f3f5f2';
    $arrow = '#9aa29d';

    // Door marker [x, y, w, h] on one side of a box, near its start or end.
    $door = function ($x, $y, $w, $h, $side, $at = 'start') {
        $along = in_array($side, ['top', 'bottom']) ? $w : $h;
        $off = $at === 'end' ? $along - 44 : 14;
        return match ($side) {
            'top' => [$x + $off, $y - 4, 30, 8],
            'bottom' => [$x + $off, $y + $h - 4, 30, 8],
            'right' => [$x + $w - 4, $y + $off, 8, 30],
            default => [$x - 4, $y + $off, 8, 30],
        };
    };
@endphp
<svg viewBox="0 0 1000 360" class="h-auto w-full min-w-[620px] select-none" role="img" aria-label="{{ \App\Models\Room::floorLabel($floor) }} floor plan" font-family="DM Sans, sans-serif">
    <defs>
        <pattern id="hatch-renovation-{{ $floor }}" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <rect width="10" height="10" fill="#fbe7e2" />
            <line x1="0" y1="0" x2="0" y2="10" stroke="#eab3a6" stroke-width="4" />
        </pattern>
        <pattern id="stairs-{{ $floor }}" width="12" height="12" patternUnits="userSpaceOnUse">
            <rect width="12" height="12" fill="#eef1ee" />
            <line x1="0" y1="0" x2="12" y2="0" stroke="#8d988f" stroke-width="1.5" />
        </pattern>
        <marker id="arrowhead-{{ $floor }}" markerWidth="8" markerHeight="8" refX="6" refY="4" orient="auto">
            <path d="M0,0 L8,4 L0,8 Z" fill="{{ $arrow }}" />
        </marker>
    </defs>

    {{-- ============ Walkways ============ --}}
    @foreach ($plan['walk'] as [$x, $y, $w, $h])
        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" fill="{{ $walk }}" />
    @endforeach
    @foreach ($plan['arrows'] as [$x1, $y1, $x2, $y2])
        <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" stroke="{{ $arrow }}" stroke-width="1.5" stroke-dasharray="6 6" marker-end="url(#arrowhead-{{ $floor }})" />
    @endforeach

    {{-- ============ Stairs ============ --}}
    @foreach ($plan['stairs'] as [$x, $y, $w, $h, $label])
        @php
            $sx = $x + $w / 2;
            $sy = $y + $h / 2;
            $turn = $h > $w * 1.5 && $w < 50 ? 'rotate(-90 '.$sx.' '.$sy.')' : null;
        @endphp
        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" fill="url(#stairs-{{ $floor }})" stroke="#6f7c73" stroke-width="2" />
        <g @if ($turn) transform="{{ $turn }}" @endif>
            <rect x="{{ $sx - 22 }}" y="{{ $sy - ($label ? 12 : 7) }}" width="44" height="{{ $label ? 24 : 14 }}" rx="2" fill="#eef1ee" opacity=".9" />
            <text x="{{ $sx }}" y="{{ $sy + ($label ? -2 : 3) }}" text-anchor="middle" font-size="9" font-weight="800" fill="#4f5d55">STAIRS</text>
            @if ($label)<text x="{{ $sx }}" y="{{ $sy + 9 }}" text-anchor="middle" font-size="8" font-weight="700" fill="#4f5d55">{{ $label }}</text>@endif
        </g>
    @endforeach

    {{-- ============ Fixed areas (lobby, owner's room) ============ --}}
    @foreach ($plan['spaces'] as $space)
        @php [$x, $y, $w, $h, $label] = $space; @endphp
        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" fill="#eef1ee" stroke="{{ $wall }}" stroke-width="2" />
        <text x="{{ $x + $w / 2 }}" y="{{ $y + $h / 2 + 4 }}" text-anchor="middle" font-size="11" font-weight="800" letter-spacing="2" fill="#7b857f">{{ $label }}</text>
        @if (! empty($space[5]))
            @php [$dx, $dy, $dw, $dh] = $door($x, $y, $w, $h, $space[5], $space[6] ?? 'start'); @endphp
            <rect x="{{ $dx }}" y="{{ $dy }}" width="{{ $dw }}" height="{{ $dh }}" rx="2" fill="#8a5a36" />
        @endif
    @endforeach

    {{-- ============ Rooms ============ --}}
    @foreach (array_values(array_keys($plan['rooms'])) as $i => $slot)
        @php $box = $plan['rooms'][$slot]; @endphp
        @php
            [$x, $y, $w, $h, $side] = $box;
            $room = $roomsBySlot->get($slot);
            $small = $w < 110 || $h < 70;
            [$dx, $dy, $dw, $dh] = $door($x, $y, $w, $h, $side, $box[5] ?? 'start');
            $cx = $x + $w / 2;
            $cy = $y + $h / 2;
        @endphp
        @if ($room)
            @php $c = $palette[$room->planState()]; @endphp
            <g role="button" tabindex="0" class="plan-room cursor-pointer outline-none" style="--i: {{ $i }}"
               aria-label="{{ $room->display_name }}, {{ $room->type_label }}, {{ $room->availabilityLabel() }}"
               @click="preview = {{ $room->id }}" @keydown.enter="preview = {{ $room->id }}">
                <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" fill="{{ $c['fill'] }}" stroke="{{ $c['stroke'] }}" stroke-width="2.5" />
                <rect x="{{ $x + 3 }}" y="{{ $y + 3 }}" width="{{ $w - 6 }}" height="{{ $h - 6 }}" fill="none" stroke="#e86f3b" stroke-width="4" x-show="preview === {{ $room->id }}" />
                @if ($small)
                    <text x="{{ $cx }}" y="{{ $cy + 6 }}" text-anchor="middle" font-size="16" font-weight="800" fill="{{ $c['text'] }}">{{ $room->number }}</text>
                @else
                    <text x="{{ $cx }}" y="{{ $cy - 2 }}" text-anchor="middle" font-size="19" font-weight="800" fill="{{ $c['text'] }}">{{ $room->number }}</text>
                    <text x="{{ $cx }}" y="{{ $cy + 17 }}" text-anchor="middle" font-size="11" font-weight="600" fill="{{ $c['text'] }}" opacity=".8">{{ $room->type_label }} · {{ $room->occupants() }}/{{ $room->capacity }}</text>
                @endif
            </g>
        @else
            <g class="plan-empty" style="--i: {{ $i }}">
            <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" fill="#fafbfa" stroke="#cfd5d0" stroke-width="2" stroke-dasharray="5 5" />
            <text x="{{ $cx }}" y="{{ $cy + 4 }}" text-anchor="middle" font-size="11" font-weight="600" fill="#b3bab5">{{ $small ? '—' : 'Not listed' }}</text>
            </g>
        @endif
        <rect x="{{ $dx }}" y="{{ $dy }}" width="{{ $dw }}" height="{{ $dh }}" rx="2" fill="#8a5a36" />
    @endforeach

    {{-- ============ Outer walls ============ --}}
    <path d="{{ $plan['outline'] }}" fill="none" stroke="{{ $wall }}" stroke-width="4" stroke-linejoin="round" />

    {{-- ============ Gate (ground floor) ============ --}}
    @if (! empty($plan['gate']))
        @php [$gx, $gy, $gw, $gh] = $plan['gate']; @endphp
        <rect x="{{ $gx }}" y="{{ $gy }}" width="{{ $gw }}" height="{{ $gh }}" rx="2" fill="#e86f3b" />
        <text x="{{ $gx + 14 }}" y="{{ $gy - 14 }}" font-size="12" font-weight="800" fill="#e86f3b">GATE</text>
        <line x1="{{ $gx - 30 }}" y1="{{ $gy + $gh / 2 }}" x2="{{ $gx + 30 }}" y2="{{ $gy + $gh / 2 }}" stroke="#e86f3b" stroke-width="2" marker-end="url(#arrowhead-{{ $floor }})" />
    @endif
</svg>
