<?php

namespace App\Http\Controllers;

use App\Actions\Appointments\CreateAppointment;
use App\Models\Client;
use App\Models\Salon;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function create(): View
    {
        $salon = Salon::firstOrFail();
        return view('appointments.create', [
            'salon' => $salon,
            'clients' => Client::where('salon_id', $salon->id)->orderBy('name')->get(),
            'services' => Service::where('salon_id', $salon->id)->where('active', true)->orderBy('category')->get(),
            'staff' => StaffProfile::where('salon_id', $salon->id)->where('active', true)->orderBy('name')->get(),
            'stations' => Station::where('salon_id', $salon->id)->where('active', true)->orderBy('type')->get(),
        ]);
    }

    public function store(Request $request, CreateAppointment $create): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'integer'],
            'service_id' => ['required', 'integer'],
            'staff_profile_id' => ['required', 'integer'],
            'station_id' => ['required', 'integer'],
            'start_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $salon = Salon::firstOrFail();
        $create->execute($data, $salon->id);

        return redirect()->route('dashboard')->with('success', 'Appointment created successfully.');
    }
}
