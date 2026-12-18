<?php

namespace App\Actions\Appointments;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\Station;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateAppointment
{
    public function execute(array $data, int $salonId): Appointment
    {
        return DB::transaction(function () use ($data, $salonId) {
            $service = Service::where('salon_id', $salonId)->findOrFail($data['service_id']);
            $staff = StaffProfile::where('salon_id', $salonId)->findOrFail($data['staff_profile_id']);
            $station = Station::where('salon_id', $salonId)->findOrFail($data['station_id']);
            $client = Client::where('salon_id', $salonId)->findOrFail($data['client_id']);
            $start = Carbon::parse($data['start_at']);
            $end = $start->copy()->addMinutes($service->duration_minutes);

            if ($station->type !== $service->required_station_type) {
                throw ValidationException::withMessages(['station_id' => 'This station is not mapped to the selected service.']);
            }

            if (! $staff->services()->whereKey($service->id)->exists()) {
                throw ValidationException::withMessages(['staff_profile_id' => 'This staff member is not assigned to the selected service.']);
            }

            $conflict = Appointment::where('salon_id', $salonId)
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($staff, $station) {
                    $query->where('staff_profile_id', $staff->id)->orWhere('station_id', $station->id);
                })
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages(['start_at' => 'The selected staff member or station is already booked during this time.']);
            }

            return Appointment::create([
                'salon_id' => $salonId,
                'client_id' => $client->id,
                'staff_profile_id' => $staff->id,
                'service_id' => $service->id,
                'station_id' => $station->id,
                'service_name_snapshot' => $service->name,
                'service_category_snapshot' => $service->category,
                'duration_minutes_snapshot' => $service->duration_minutes,
                'price_cents_snapshot' => $service->price_cents,
                'start_at' => $start,
                'end_at' => $end,
                'status' => 'booked',
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }
}
