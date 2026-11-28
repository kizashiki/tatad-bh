<?php

namespace App\Http\Controllers;

use App\Models\HouseRule;
use App\Models\Room;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $rooms = Room::withOccupancy()->orderBy('floor')->orderByRaw('LENGTH(number)')->orderBy('number')->get();
        $featured = $rooms->filter->isBookable()->sortBy('monthly_rent')->take(3);

        return view('public.home', [
            'startingRent' => $rooms->where('status', '!=', 'unavailable')->min('monthly_rent'),
            'availableCount' => $rooms->filter->isBookable()->count(),
            'featured' => $featured,
            'roomCount' => $rooms->count(),
            'floorCount' => $rooms->pluck('floor')->unique()->count(),
            'planRooms' => $rooms->where('floor', 1)->whereNotNull('plan_slot')->keyBy('plan_slot'),
        ]);
    }

    public function rooms(Request $request)
    {
        $rooms = Room::withOccupancy()->orderBy('floor')->orderByRaw('LENGTH(number)')->orderBy('number')->get();
        $floors = $rooms->pluck('floor')->unique()->sort()->values();

        $floor = (int) $request->query('floor', $floors->first() ?? 1);
        if (! $floors->contains($floor)) {
            $floor = $floors->first() ?? 1;
        }
        $type = in_array($request->query('type'), array_keys(Room::TYPES), true) ? $request->query('type') : 'all';

        return view('public.rooms.index', compact('rooms', 'floors', 'floor', 'type'));
    }

    public function room(Room $room)
    {
        $room->loadCount(['activeTenancies as occupants_count']);

        $similar = Room::withOccupancy()
            ->where('id', '!=', $room->id)
            ->where('type', $room->type)
            ->get()
            ->filter->isBookable()
            ->take(3);

        // The room's own floor, so the page can show where it sits on the plan.
        $planRooms = Room::withOccupancy()->where('floor', $room->floor)->whereNotNull('plan_slot')->get()->keyBy('plan_slot');

        return view('public.rooms.show', compact('room', 'similar', 'planRooms'));
    }

    public function rules()
    {
        return view('public.rules', ['rules' => HouseRule::orderBy('sort_order')->orderBy('id')->get()]);
    }
}
