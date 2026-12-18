<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Salon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $salon = Salon::withCount(['users'])->firstOrFail();
        $today = now($salon->timezone)->startOfDay();
        $appointments = Appointment::with(['client', 'staff', 'service', 'station'])
            ->where('salon_id', $salon->id)
            ->whereBetween('start_at', [$today->copy()->utc(), $today->copy()->endOfDay()->utc()])
            ->orderBy('start_at')
            ->get();

        return view('dashboard', [
            'salon' => $salon,
            'appointments' => $appointments,
            'kpis' => [
                'booked' => $appointments->where('status', 'booked')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'revenue' => $appointments->whereIn('status', ['booked', 'completed'])->sum('price_cents_snapshot'),
            ],
        ]);
    }
}
