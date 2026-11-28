<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Support\FloorPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status', 'all');

        $rooms = Room::withOccupancy()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%{$search}%")
                ->orWhere('plan_slot', 'like', "%{$search}%")
                ->orWhere('location_note', 'like', "%{$search}%")))
            ->orderBy('floor')->orderByRaw('LENGTH(number)')->orderBy('number')
            ->get()
            ->when($status !== 'all', fn ($c) => $c->filter(fn (Room $r) => strtolower($r->availabilityLabel()) === $status
                || ($status === 'available' && $r->isBookable())));

        return view('owner.rooms.index', compact('rooms', 'search', 'status'));
    }

    public function create()
    {
        return view('owner.rooms.form', [
            'room' => new Room(['capacity' => 1, 'floor' => 1, 'type' => 'single', 'status' => 'available', 'amenities' => ['Wi-Fi']]),
            'takenSlots' => $this->takenSlots(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storePhoto($request);

        $room = Room::create($data);

        return redirect()->route('owner.rooms.index')->with('success', $room->display_name.' was added.');
    }

    public function edit(Room $room)
    {
        $room->loadCount(['activeTenancies as occupants_count']);

        return view('owner.rooms.form', ['room' => $room, 'takenSlots' => $this->takenSlots($room)]);
    }

    /** @return array<int, array<string, string>> floor => [slot => room number] used by other rooms */
    private function takenSlots(?Room $except = null): array
    {
        return Room::whereNotNull('plan_slot')
            ->when($except?->exists, fn ($q) => $q->where('id', '!=', $except->id))
            ->get(['floor', 'plan_slot', 'number'])
            ->groupBy('floor')
            ->map(fn ($rooms) => $rooms->pluck('number', 'plan_slot'))
            ->toArray();
    }

    public function update(Request $request, Room $room)
    {
        // Quick status change from the rooms table.
        if ($request->boolean('quick')) {
            $data = $request->validate([
                'status' => ['required', Rule::in(array_keys(Room::STATUSES))],
                'status_note' => ['nullable', 'required_if:status,unavailable', 'string', 'max:255'],
            ], ['status_note.required_if' => 'Please describe the renovation or repair.']);

            $room->update([
                'status' => $data['status'],
                'status_note' => $data['status'] === 'available' ? null : ($data['status_note'] ?? null),
            ]);

            return back()->with('success', $room->display_name.' status updated.');
        }

        $data = $this->validated($request, $room);
        $occupants = $room->activeTenancies()->count();
        if ($data['capacity'] < $occupants) {
            return back()->withInput()->withErrors(['capacity' => "This room has {$occupants} current tenant(s). Capacity can't be lower than that."]);
        }

        if ($newPhoto = $this->storePhoto($request)) {
            $this->deletePhoto($room->photo_path);
            $data['photo_path'] = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($room->photo_path);
            $data['photo_path'] = null;
        }

        $room->update($data);

        return redirect()->route('owner.rooms.index')->with('success', $room->display_name.' was updated.');
    }

    public function destroy(Room $room)
    {
        if ($room->tenancies()->exists()) {
            return back()->with('error', $room->display_name.' has tenant records, so it can\'t be deleted. Mark it Unavailable instead.');
        }

        $this->deletePhoto($room->photo_path);
        $room->delete();

        return redirect()->route('owner.rooms.index')->with('success', $room->display_name.' was deleted.');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('rooms', 'number')->ignore($room?->id)],
            'floor' => ['required', 'integer', 'min:1', 'max:20'],
            'plan_slot' => [
                'nullable',
                Rule::in(array_keys(FloorPlan::slots((int) $request->input('floor')))),
                Rule::unique('rooms', 'plan_slot')->where(fn ($q) => $q->where('floor', (int) $request->input('floor')))->ignore($room?->id),
            ],
            'type' => ['required', Rule::in(array_keys(Room::TYPES))],
            'capacity' => ['required', 'integer', 'min:1', 'max:12'],
            'monthly_rent' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'location_note' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amenities' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(array_keys(Room::STATUSES))],
            'status_note' => ['nullable', 'required_if:status,unavailable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'number.regex' => 'Use letters, numbers and dashes only (e.g. 1 or 27).',
            'plan_slot.unique' => 'Another room already uses this spot on the floor plan.',
            'plan_slot.in' => 'That spot does not exist on this floor\'s plan.',
            'status_note.required_if' => 'Please describe the renovation or repair.',
        ]);

        $data['plan_slot'] = $data['plan_slot'] ?? null;
        $data['number'] = strtoupper($data['number']);
        $data['amenities'] = collect(explode(',', (string) ($data['amenities'] ?? '')))
            ->map(fn ($a) => trim($a))->filter()->unique()->values()->all();
        if ($data['status'] === 'available') {
            $data['status_note'] = null;
        }
        unset($data['photo']);

        return $data;
    }

    /** Photos go to public/uploads/rooms so they work on shared hosting without `storage:link`. */
    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $dir = public_path('uploads/rooms');
        File::ensureDirectoryExists($dir);
        $file = $request->file('photo');
        $name = Str::random(20).'.'.$file->extension();
        $file->move($dir, $name);

        return 'uploads/rooms/'.$name;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/rooms/')) {
            File::delete(public_path($path));
        }
    }
}
