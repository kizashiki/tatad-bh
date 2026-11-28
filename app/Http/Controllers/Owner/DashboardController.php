<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Concern;
use App\Models\Room;
use App\Models\Tenancy;

class DashboardController extends Controller
{
    public function index()
    {
        $rooms = Room::withOccupancy()->get();
        $tenancies = Tenancy::with(['user', 'room'])->withSum('payments', 'amount')->where('status', 'active')->get();

        $capacity = max(1, $rooms->where('status', '!=', 'unavailable')->sum('capacity'));
        $withBalance = $tenancies->filter(fn ($t) => $t->balance() > 0);

        // Tenants who owe money first (overdue → soonest), then everyone else by next due date.
        $upcoming = $tenancies
            ->sortBy(fn ($t) => [$t->balance() > 0 ? 0 : 1, $t->nextDueDate()?->timestamp ?? PHP_INT_MAX])
            ->take(6);

        return view('owner.dashboard', [
            'totalRooms' => $rooms->count(),
            'availableRooms' => $rooms->filter->isBookable()->count(),
            'activeTenants' => $tenancies->count(),
            'occupancyRate' => (int) round($tenancies->count() / $capacity * 100),
            'pendingCount' => Application::where('status', 'pending')->count(),
            'outstanding' => $withBalance->sum(fn ($t) => $t->balance()),
            'owingCount' => $withBalance->count(),
            'overdueCount' => $tenancies->filter(fn ($t) => $t->paymentStatus() === 'Overdue')->count(),
            'openConcerns' => Concern::where('status', 'open')->count(),
            'recentApplications' => Application::with('room')->latest()->take(5)->get(),
            'upcoming' => $upcoming,
        ]);
    }
}
