<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function create(Room $room)
    {
        $room->loadCount(['activeTenancies as occupants_count']);

        if (! $room->isBookable()) {
            return redirect()->route('rooms.show', $room)
                ->with('error', $room->display_name.' is not accepting applications right now. Please choose another room.');
        }

        return view('public.applications.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $room->loadCount(['activeTenancies as occupants_count']);

        if (! $room->isBookable()) {
            return redirect()->route('rooms.index')
                ->with('error', $room->display_name.' was just taken or closed. Please choose another room.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'age' => ['required', 'integer', 'min:15', 'max:99'],
            'contact_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,}$/'],
            'email' => ['required', 'email', 'max:150'],
            'current_status' => ['required', Rule::in(Application::CURRENT_STATUSES)],
            'school_or_work' => ['required', 'string', 'max:150'],
            'home_address' => ['required', 'string', 'max:255'],
            'move_in_date' => ['required', 'date', 'after_or_equal:today'],
            'emergency_name' => ['required', 'string', 'max:120'],
            'emergency_contact' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,}$/'],
            'confirm' => ['accepted'],
        ], [
            'contact_number.regex' => 'Please enter a valid contact number.',
            'emergency_contact.regex' => 'Please enter a valid contact number.',
            'move_in_date.after_or_equal' => 'The move-in date cannot be in the past.',
            'confirm.accepted' => 'Please confirm that your information is correct.',
        ]);

        $duplicate = Application::where('room_id', $room->id)
            ->where('email', $data['email'])
            ->where('status', 'pending')
            ->first();

        if ($duplicate) {
            return back()->withInput()->with('error', 'You already have a pending application for this room. Use "Track my application" with your reference number to check its status.');
        }

        unset($data['confirm']);
        $application = Application::create($data + [
            'room_id' => $room->id,
            'reference' => Application::newReference(),
            'status' => 'pending',
        ]);

        $request->session()->push('submitted_references', $application->reference);

        return redirect()->route('applications.submitted', $application->reference);
    }

    public function submitted(Request $request, string $reference)
    {
        // The receipt is only shown in the browser that submitted it; others use the tracker.
        if (! in_array($reference, $request->session()->get('submitted_references', []), true)) {
            return redirect()->route('applications.track');
        }

        $application = Application::with('room')->where('reference', $reference)->firstOrFail();

        return view('public.applications.submitted', compact('application'));
    }

    public function track(Request $request)
    {
        $application = null;
        $searched = false;

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'reference' => ['required', 'string', 'max:20'],
                'email' => ['required', 'email'],
            ]);
            $searched = true;
            $application = Application::with('room')
                ->where('reference', strtoupper(trim($data['reference'])))
                ->where('email', $data['email'])
                ->first();
        }

        return view('public.applications.track', compact('application', 'searched'));
    }
}
