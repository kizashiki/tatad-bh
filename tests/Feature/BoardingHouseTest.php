<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardingHouseTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::create(['name' => 'Owner', 'email' => 'owner@test.com', 'password' => 'secret123', 'role' => 'owner']);
    }

    private function room(array $attrs = []): Room
    {
        return Room::create($attrs + ['number' => '101', 'floor' => 1, 'type' => 'single', 'capacity' => 1, 'monthly_rent' => 3000, 'status' => 'available']);
    }

    private function applicationData(array $overrides = []): array
    {
        return $overrides + [
            'full_name' => 'Juan Dela Cruz', 'age' => 20, 'contact_number' => '0917 123 4567', 'email' => 'juan@test.com',
            'current_status' => 'Student', 'school_or_work' => 'School', 'home_address' => 'Lipa City',
            'move_in_date' => now()->addDays(3)->toDateString(), 'emergency_name' => 'Parent', 'emergency_contact' => '0917 000 0000',
            'confirm' => '1',
        ];
    }

    public function test_billing_balance_and_status(): void
    {
        CarbonImmutable::setTestNow('2026-11-20');
        $tenant = User::create(['name' => 'T', 'email' => 't@test.com', 'password' => 'x', 'role' => 'tenant']);
        $t = Tenancy::create(['user_id' => $tenant->id, 'room_id' => $this->room()->id, 'monthly_rent' => 3000, 'start_date' => '2026-09-05', 'due_day' => 10, 'status' => 'active']);

        // Sep, Oct, Nov billed; nothing paid → oldest unpaid is Sep 10 → overdue.
        $this->assertSame(3, $t->monthsBilled());
        $this->assertSame(9000.0, $t->balance());
        $this->assertSame('2026-09-10', $t->nextDueDate()->toDateString());
        $this->assertSame('Overdue', $t->paymentStatus());

        // Pay two months → only November left, due Nov 10 (already past) → still overdue.
        $t->payments()->create(['amount' => 6000, 'paid_on' => '2026-11-01', 'receipt_no' => 'R1']);
        $this->assertSame(3000.0, $t->fresh()->balance());
        $this->assertSame('2026-11-10', $t->fresh()->nextDueDate()->toDateString());

        // Fully paid → next due is December.
        $t->payments()->create(['amount' => 3000, 'paid_on' => '2026-11-15', 'receipt_no' => 'R2']);
        $this->assertSame('Paid', $t->fresh()->paymentStatus());
        $this->assertSame('2026-12-10', $t->fresh()->nextDueDate()->toDateString());

        CarbonImmutable::setTestNow();
    }

    public function test_due_day_31_uses_last_day_of_short_months(): void
    {
        $tenant = User::create(['name' => 'T', 'email' => 't@test.com', 'password' => 'x', 'role' => 'tenant']);
        $t = Tenancy::create(['user_id' => $tenant->id, 'room_id' => $this->room()->id, 'monthly_rent' => 1, 'start_date' => '2026-01-01', 'due_day' => 31, 'status' => 'active']);

        $this->assertSame('2026-02-28', $t->dueDateFor(CarbonImmutable::parse('2026-02-01'))->toDateString());
    }

    public function test_public_can_apply_and_owner_can_approve_creating_a_tenant_account(): void
    {
        $owner = $this->owner();
        $room = $this->room();

        $this->post(route('applications.store', $room), $this->applicationData())->assertRedirect();
        $application = Application::firstOrFail();
        $this->assertSame('pending', $application->status);

        $this->actingAs($owner)
            ->post(route('owner.applications.approve', $application), ['start_date' => now()->toDateString(), 'due_day' => 15])
            ->assertSessionHas('credentials');

        $tenant = User::where('email', 'juan@test.com')->firstOrFail();
        $this->assertTrue($tenant->isTenant());
        $this->assertTrue($tenant->must_change_password);
        $this->assertNotNull($tenant->tenant_code);
        $this->assertSame('approved', $application->fresh()->status);
        $this->assertTrue($room->fresh()->loadCount(['activeTenancies as occupants_count'])->isFull());

        // A full room no longer accepts applications.
        $this->get(route('applications.create', $room))->assertRedirect(route('rooms.show', $room));
    }

    public function test_cannot_approve_into_a_full_room(): void
    {
        $owner = $this->owner();
        $room = $this->room();
        $first = Application::create($this->applicationData(['email' => 'a@test.com', 'room_id' => $room->id, 'reference' => 'A1']) + ['status' => 'pending']);
        $second = Application::create($this->applicationData(['email' => 'b@test.com', 'room_id' => $room->id, 'reference' => 'A2']) + ['status' => 'pending']);

        $this->actingAs($owner)->post(route('owner.applications.approve', $first), ['start_date' => now()->toDateString(), 'due_day' => 1]);
        $this->actingAs($owner)->post(route('owner.applications.approve', $second), ['start_date' => now()->toDateString(), 'due_day' => 1])
            ->assertSessionHas('error');

        $this->assertSame('pending', $second->fresh()->status);
        $this->assertSame(1, Tenancy::count());
    }

    public function test_tenant_can_log_in_with_tenant_id_and_portals_are_separated(): void
    {
        $this->owner();
        $tenant = User::create(['name' => 'Tina', 'email' => 'tina@test.com', 'password' => 'secret123', 'role' => 'tenant', 'tenant_code' => 'TBH-0001']);

        $this->post('/login', ['login' => 'tbh-0001', 'password' => 'secret123'])->assertRedirect(route('tenant.dashboard'));
        $this->assertAuthenticatedAs($tenant);

        $this->get(route('owner.dashboard'))->assertRedirect(route('tenant.dashboard'));
        $this->get(route('tenant.dashboard'))->assertOk();
    }

    public function test_owner_cannot_use_tenant_login(): void
    {
        $this->owner();

        $this->post('/login', ['login' => 'owner@test.com', 'password' => 'secret123'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_tenant_cannot_read_another_tenants_concern(): void
    {
        $a = User::create(['name' => 'A', 'email' => 'a@test.com', 'password' => 'x', 'role' => 'tenant']);
        $b = User::create(['name' => 'B', 'email' => 'b@test.com', 'password' => 'x', 'role' => 'tenant']);
        $concern = $a->concerns()->create(['subject' => 'Private', 'category' => 'General', 'status' => 'open', 'last_message_at' => now()]);

        $this->actingAs($b)->get(route('tenant.concerns.show', $concern))->assertNotFound();
        $this->actingAs($a)->get(route('tenant.concerns.show', $concern))->assertOk();
    }

    public function test_application_receipt_is_private_to_the_submitting_browser(): void
    {
        $room = $this->room();
        $app = Application::create($this->applicationData(['room_id' => $room->id, 'reference' => 'TBH-2026-0001']) + ['status' => 'pending']);

        $this->get(route('applications.submitted', $app->reference))->assertRedirect(route('applications.track'));

        $this->post(route('applications.track'), ['reference' => 'tbh-2026-0001', 'email' => 'juan@test.com'])
            ->assertOk()->assertSee('Juan Dela Cruz');
        $this->post(route('applications.track'), ['reference' => 'TBH-2026-0001', 'email' => 'wrong@test.com'])
            ->assertOk()->assertDontSee('Juan Dela Cruz');
    }

    public function test_owner_records_payment_with_auto_receipt_number(): void
    {
        $owner = $this->owner();
        $tenant = User::create(['name' => 'T', 'email' => 't@test.com', 'password' => 'x', 'role' => 'tenant']);
        $t = Tenancy::create(['user_id' => $tenant->id, 'room_id' => $this->room()->id, 'monthly_rent' => 3000, 'start_date' => now()->startOfMonth(), 'due_day' => 28, 'status' => 'active']);

        $this->actingAs($owner)->post(route('owner.tenants.payments.store', $t), [
            'amount' => 3000, 'paid_on' => now()->toDateString(), 'method' => 'Walk-in cash',
        ])->assertSessionHas('success');

        $this->assertStringStartsWith('OR-'.now()->format('Ym').'-', $t->payments()->first()->receipt_no);
        $this->assertSame(0.0, $t->fresh()->balance());
    }
}
