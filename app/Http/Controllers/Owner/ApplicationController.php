<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status', 'pending');
        if (! in_array($status, ['all', 'pending', 'approved', 'declined'], true)) {
            $status = 'pending';
        }

        $applications = Application::with('room')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('full_name', 'like', "%{$search}%")
                ->orWhere('reference', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhereHas('room', fn ($r) => $r->where('number', 'like', "%{$search}%"))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Application::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('owner.applications.index', compact('applications', 'search', 'status', 'counts'));
    }

    public function show(Application $application)
    {
        $application->load(['room' => fn ($q) => $q->withCount(['activeTenancies as occupants_count'])]);

        $existingUser = User::where('email', $application->email)->first();

        return view('owner.applications.show', compact('application', 'existingUser'));
    }

    public function approve(Request $request, Application $application)
    {
        if (! $application->isPending()) {
            return back()->with('error', 'This application has already been '.$application->status.'.');
        }

        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'due_day' => ['required', 'integer', 'min:1', 'max:31'],
            'owner_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = DB::transaction(function () use ($application, $data) {
            /** @var Room $room */
            $room = Room::whereKey($application->room_id)->lockForUpdate()->first();
            $occupants = $room->activeTenancies()->count();

            if ($occupants >= $room->capacity) {
                return ['error' => $room->display_name.' is already full. Decline this application or free up a slot first.'];
            }

            $user = User::where('email', $application->email)->first();
            if ($user && $user->isOwner()) {
                return ['error' => 'This email belongs to the owner account and cannot be used for a tenant.'];
            }
            if ($user && $user->activeTenancy) {
                return ['error' => $user->name.' already has an active stay in '.$user->activeTenancy->room->display_name.'.'];
            }

            $password = null;
            if (! $user) {
                $password = Str::password(10, symbols: false);
                $user = User::create([
                    'name' => $application->full_name,
                    'email' => $application->email,
                    'phone' => $application->contact_number,
                    'role' => User::ROLE_TENANT,
                    'tenant_code' => User::nextTenantCode(),
                    'password' => $password,
                    'must_change_password' => true,
                ]);
            }

            Tenancy::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'application_id' => $application->id,
                'monthly_rent' => $room->monthly_rent,
                'start_date' => $data['start_date'],
                'due_day' => $data['due_day'],
                'status' => 'active',
            ]);

            $application->update([
                'status' => 'approved',
                'decided_at' => now(),
                'owner_note' => $data['owner_note'] ?? null,
                'user_id' => $user->id,
            ]);

            return ['user' => $user, 'password' => $password];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        $redirect = redirect()->route('owner.applications.show', $application)
            ->with('success', $application->full_name.' was approved and added as a tenant.');

        if ($result['password']) {
            $redirect->with('credentials', [
                'name' => $result['user']->name,
                'code' => $result['user']->tenant_code,
                'email' => $result['user']->email,
                'password' => $result['password'],
            ]);
        }

        return $redirect;
    }

    public function decline(Request $request, Application $application)
    {
        if (! $application->isPending()) {
            return back()->with('error', 'This application has already been '.$application->status.'.');
        }

        $data = $request->validate(['owner_note' => ['nullable', 'string', 'max:1000']]);

        $application->update([
            'status' => 'declined',
            'decided_at' => now(),
            'owner_note' => $data['owner_note'] ?? null,
        ]);

        return redirect()->route('owner.applications.index')->with('success', 'The application from '.$application->full_name.' was declined.');
    }
}
