<?php

namespace Database\Seeders;

use App\Models\HouseRule;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Clean starting data: the owner account, the building's rooms (all empty and
 * available), the house rules, and one test tenant account.
 *
 *   php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------- Owner
        User::create([
            'name' => 'Mr. Tatad',
            'email' => 'owner@tatad.com',
            'password' => 'Tatad@2026',
            'role' => User::ROLE_OWNER,
            'phone' => config('tatad.phone'),
        ]);

        // ---------------------------------------------------------------- Rooms
        // Matches the owner's floor plan sketch: rooms 1–8 (ground), 9–17 (2nd),
        // 18–26 (3rd). The plan slot is the room number. See App\Support\FloorPlan.
        // [number, floor, plan slot, type, capacity, rent, location note, amenities]
        // Pictures come from the room type (Room::graphicPath).
        $single = ['Single bed', 'Study table', 'Wi-Fi'];
        $shared = ['2 single beds', 'Storage cabinet', 'Wi-Fi'];
        $large = ['4 single beds', 'Lockers', 'Wi-Fi'];
        $roomData = [
            ['1', 1, '1', 'single', 1, 3500, 'Back row, beside the stairs', $single],
            ['2', 1, '2', 'single', 1, 3500, 'Back row', $single],
            ['3', 1, '3', 'shared', 2, 2400, 'Back row', $shared],
            ['4', 1, '4', 'shared', 2, 2400, 'Back row, near the lobby', $shared],
            ['5', 1, '5', 'shared', 2, 2400, 'Front row, near the gate', $shared],
            ['6', 1, '6', 'single', 1, 3400, 'Front row', $single],
            ['7', 1, '7', 'single', 1, 3400, 'Front row', $single],
            ['8', 1, '8', 'shared', 2, 2400, 'Front row, near the lobby', $shared],
            ['9', 2, '9', 'single', 1, 3500, 'Back row', $single],
            ['10', 2, '10', 'single', 1, 3500, 'Back row', $single],
            ['11', 2, '11', 'shared', 2, 2500, 'Back row, beside the stairs', $shared],
            ['12', 2, '12', 'single', 1, 3500, 'Front row', $single],
            ['13', 2, '13', 'shared', 2, 2500, 'Front row', $shared],
            ['14', 2, '14', 'shared', 2, 2500, 'Front row, beside the stairs', $shared],
            ['15', 2, '15', 'single', 1, 3600, 'Past the stairs, back', $single],
            ['16', 2, '16', 'single', 1, 3600, 'Past the stairs, front', $single],
            ['17', 2, '17', 'shared', 2, 2600, 'Separate room above the walkway', $shared],
            ['18', 3, '18', 'shared', 4, 2200, 'Large room, back row', $large],
            ['19', 3, '19', 'shared', 4, 2200, 'Large room, back row', $large],
            ['20', 3, '20', 'shared', 4, 2200, 'Large room, back row', $large],
            ['21', 3, '21', 'shared', 4, 2200, 'Large room, front row', $large],
            ['22', 3, '22', 'shared', 4, 2200, 'Large room, front row', $large],
            ['23', 3, '23', 'shared', 4, 2200, 'Large room, beside the stairs', $large],
            ['24', 3, '24', 'shared', 2, 2800, 'Right wing', $shared],
            ['25', 3, '25', 'single', 1, 3200, 'Small room, right wing', $single],
            ['26', 3, '26', 'single', 1, 3600, 'Corner room, right wing', $single],
        ];
        $rooms = [];
        foreach ($roomData as [$number, $floor, $slot, $type, $capacity, $rent, $note, $amenities]) {
            $rooms[$number] = Room::create([
                'number' => $number,
                'floor' => $floor,
                'plan_slot' => $slot,
                'type' => $type,
                'capacity' => $capacity,
                'monthly_rent' => $rent,
                'location_note' => $note,
                'amenities' => $amenities,
                'description' => $type === 'single'
                    ? 'A bright, well-ventilated private room that offers a quiet and comfortable space for studying, working, and resting.'
                    : ($capacity >= 3
                        ? "A large shared room for {$capacity} with bunk beds and personal lockers — the most budget-friendly option."
                        : 'A spacious shared room for two with separate beds and storage — a practical, budget-friendly choice for students.'),
                'status' => 'available',
            ]);
        }

        // ---------------------------------------------------------- House rules
        $rules = [
            ['Quiet hours', 'Observe quiet hours from 10:00 PM to 6:00 AM. Keep music and conversations at a considerate volume.'],
            ['Visitors', 'Visitors are allowed from 8:00 AM to 8:00 PM and must sign in. Overnight guests are not permitted.'],
            ['Cleanliness', 'Keep your room and shared areas clean. Dispose of waste properly using the designated bins.'],
            ['Safety & security', 'Lock doors and windows when leaving. Report suspicious activity or safety concerns to the owner immediately.'],
            ['Utilities', 'Conserve water and electricity. Turn off lights, fans, and appliances when not in use.'],
            ['Respect', 'Treat other tenants, the owner, and boarding house property with care and respect.'],
        ];
        foreach ($rules as $i => [$title, $body]) {
            HouseRule::create(['title' => $title, 'body' => $body, 'sort_order' => $i + 1]);
        }

        // ---------------------------------------------------------- Test tenant
        // One account for trying the tenant portal. To remove it later:
        // Owner → Tenants → Test Tenant → End stay.
        $tenant = User::create([
            'name' => 'Test Tenant',
            'email' => 'tenant@tatad.com',
            'password' => 'tenant123',
            'role' => User::ROLE_TENANT,
            'tenant_code' => 'TBH-0001',
        ]);
        Tenancy::create([
            'user_id' => $tenant->id,
            'room_id' => $rooms['1']->id,
            'monthly_rent' => $rooms['1']->monthly_rent,
            'start_date' => now()->startOfMonth(),
            'due_day' => 30,
            'status' => 'active',
        ]);
    }
}
