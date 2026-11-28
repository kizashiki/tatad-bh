<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\HouseRule;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private function tenancy(Request $request)
    {
        // Current stay, or the most recent one for past tenants.
        return $request->user()->tenancies()->with('room')->withSum('payments', 'amount')
            ->orderByRaw("status = 'active' desc")->latest('start_date')->first();
    }

    public function index(Request $request)
    {
        $user = $request->user();

        return view('tenant.dashboard', [
            'user' => $user,
            'tenancy' => $this->tenancy($request),
            'announcements' => Announcement::feed()->take(3)->get(),
            'openConcerns' => $user->concerns()->where('status', 'open')->count(),
        ]);
    }

    public function rental(Request $request)
    {
        $tenancy = $this->tenancy($request);

        return view('tenant.rental', [
            'tenancy' => $tenancy,
            'payments' => $tenancy ? $tenancy->paymentHistory() : collect(),
        ]);
    }

    public function announcements()
    {
        return view('tenant.announcements', ['announcements' => Announcement::feed()->paginate(10)]);
    }

    public function rules()
    {
        return view('tenant.rules', ['rules' => HouseRule::orderBy('sort_order')->orderBy('id')->get()]);
    }
}
