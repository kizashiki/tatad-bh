<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenancy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $view = $request->query('view', 'active') === 'past' ? 'past' : 'active';
        $payment = $request->query('payment', 'all');

        $tenancies = Tenancy::with(['user', 'room'])->withSum('payments', 'amount')
            ->where('status', $view === 'past' ? 'ended' : 'active')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('tenant_code', 'like', "%{$search}%"))
                ->orWhereHas('room', fn ($r) => $r->where('number', 'like', "%{$search}%"))))
            ->get()
            ->when($view === 'active' && $payment !== 'all', fn ($c) => $c->filter(fn ($t) => Str::slug($t->paymentStatus()) === $payment))
            ->sortBy(fn ($t) => $t->user->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $counts = [
            'active' => Tenancy::where('status', 'active')->count(),
            'past' => Tenancy::where('status', 'ended')->count(),
        ];

        return view('owner.tenants.index', compact('tenancies', 'search', 'view', 'payment', 'counts'));
    }

    public function create()
    {
        return view('owner.tenants.create', ['rooms' => $this->roomsWithSpace()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'room_id' => ['required', Rule::exists('rooms', 'id')],
            'monthly_rent' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'due_day' => ['required', 'integer', 'min:1', 'max:31'],
        ], ['email.unique' => 'An account with this email already exists.']);

        $result = DB::transaction(function () use ($data) {
            $room = Room::whereKey($data['room_id'])->lockForUpdate()->first();
            if ($room->activeTenancies()->count() >= $room->capacity) {
                return ['error' => $room->display_name.' is already full.'];
            }

            $password = Str::password(10, symbols: false);
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => User::ROLE_TENANT,
                'tenant_code' => User::nextTenantCode(),
                'password' => $password,
                'must_change_password' => true,
            ]);

            $tenancy = Tenancy::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'monthly_rent' => $data['monthly_rent'] ?? $room->monthly_rent,
                'start_date' => $data['start_date'],
                'due_day' => $data['due_day'],
                'status' => 'active',
            ]);

            return compact('user', 'password', 'tenancy');
        });

        if (isset($result['error'])) {
            return back()->withInput()->withErrors(['room_id' => $result['error']]);
        }

        return redirect()->route('owner.tenants.show', $result['tenancy'])
            ->with('success', $result['user']->name.' was added as a tenant.')
            ->with('credentials', [
                'name' => $result['user']->name,
                'code' => $result['user']->tenant_code,
                'email' => $result['user']->email,
                'password' => $result['password'],
            ]);
    }

    public function show(Tenancy $tenancy)
    {
        $tenancy->load(['user', 'room', 'application'])->loadSum('payments', 'amount');

        return view('owner.tenants.show', [
            'tenancy' => $tenancy,
            'payments' => $tenancy->paymentHistory(),
            'rooms' => $this->roomsWithSpace($tenancy->room_id),
            'nextReceipt' => Payment::nextReceiptNo(),
        ]);
    }

    public function update(Request $request, Tenancy $tenancy)
    {
        abort_unless($tenancy->isActive(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($tenancy->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'room_id' => ['required', Rule::exists('rooms', 'id')],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'due_day' => ['required', 'integer', 'min:1', 'max:31'],
        ]);

        if ((int) $data['room_id'] !== $tenancy->room_id) {
            $room = Room::withOccupancy()->findOrFail($data['room_id']);
            if ($room->isFull()) {
                return back()->withInput()->withErrors(['room_id' => $room->display_name.' is already full.']);
            }
        }

        $tenancy->user->update(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null]);
        $tenancy->update([
            'room_id' => $data['room_id'],
            'monthly_rent' => $data['monthly_rent'],
            'due_day' => $data['due_day'],
        ]);

        return back()->with('success', 'Tenant details updated.');
    }

    public function end(Request $request, Tenancy $tenancy)
    {
        abort_unless($tenancy->isActive(), 403);

        $data = $request->validate(['end_date' => ['required', 'date', 'after_or_equal:'.$tenancy->start_date->toDateString()]]);
        $tenancy->update(['status' => 'ended', 'end_date' => $data['end_date']]);

        $balance = $tenancy->balance();
        $msg = $tenancy->user->name.' has moved out. The room slot is now free.';
        if ($balance > 0) {
            $msg .= ' Remaining balance: '.peso($balance).'.';
        }

        return redirect()->route('owner.tenants.show', $tenancy)->with('success', $msg);
    }

    public function resetPassword(Tenancy $tenancy)
    {
        $password = Str::password(10, symbols: false);
        $tenancy->user->forceFill(['password' => $password, 'must_change_password' => true])->save();

        return back()->with('success', 'A new temporary password was created.')->with('credentials', [
            'name' => $tenancy->user->name,
            'code' => $tenancy->user->tenant_code,
            'email' => $tenancy->user->email,
            'password' => $password,
        ]);
    }

    public function storePayment(Request $request, Tenancy $tenancy)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'paid_on' => ['required', 'date', 'before_or_equal:today'],
            'method' => ['required', Rule::in(['Walk-in cash', 'GCash', 'Bank transfer', 'Other'])],
            'receipt_no' => ['nullable', 'string', 'max:30', Rule::unique('payments', 'receipt_no')],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $tenancy->payments()->create([
            'amount' => $data['amount'],
            'paid_on' => $data['paid_on'],
            'method' => $data['method'],
            'receipt_no' => ($data['receipt_no'] ?? null) ?: Payment::nextReceiptNo(),
            'notes' => $data['notes'] ?? null,
            'recorded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Payment of '.peso($payment->amount).' recorded (receipt '.$payment->receipt_no.').');
    }

    public function destroyPayment(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'Payment '.$payment->receipt_no.' was removed.');
    }

    private function roomsWithSpace(?int $includeRoomId = null)
    {
        return Room::withOccupancy()->orderBy('floor')->orderByRaw('LENGTH(number)')->orderBy('number')->get()
            ->filter(fn (Room $r) => $r->id === $includeRoomId || (! $r->isFull() && $r->status !== 'unavailable'));
    }
}
