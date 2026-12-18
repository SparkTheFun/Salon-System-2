<?php

namespace Tests\Feature;

use App\Actions\Appointments\CreateAppointment;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Salon;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\Station;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AppointmentConflictTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_staff_or_station_overlap_is_rejected(): void
    {
        $salon = Salon::create(['name' => 'Test Salon']);
        $client = Client::create(['salon_id' => $salon->id, 'name' => 'Client']);
        $staff = StaffProfile::create(['salon_id' => $salon->id, 'name' => 'Stylist']);
        $service = Service::create(['salon_id' => $salon->id, 'category' => 'Hair', 'name' => 'Cut', 'duration_minutes' => 60, 'price_cents' => 5000, 'required_station_type' => 'haircut']);
        $staff->services()->attach($service);
        $station = Station::create(['salon_id' => $salon->id, 'type' => 'haircut', 'label' => 'Hair 01']);
        $action = app(CreateAppointment::class);
        $payload = ['client_id' => $client->id, 'service_id' => $service->id, 'staff_profile_id' => $staff->id, 'station_id' => $station->id, 'start_at' => '2026-12-16 10:00:00'];
        $action->execute($payload, $salon->id);

        $this->expectException(ValidationException::class);
        $action->execute($payload, $salon->id);
        $this->assertSame(1, Appointment::count());
    }

    public function test_cancelled_appointment_does_not_block_a_new_booking(): void
    {
        $salon = Salon::create(['name' => 'Test Salon']);
        $client = Client::create(['salon_id' => $salon->id, 'name' => 'Client']);
        $staff = StaffProfile::create(['salon_id' => $salon->id, 'name' => 'Stylist']);
        $service = Service::create(['salon_id' => $salon->id, 'category' => 'Nail', 'name' => 'Manicure', 'duration_minutes' => 45, 'price_cents' => 3000, 'required_station_type' => 'manicure']);
        $staff->services()->attach($service);
        $station = Station::create(['salon_id' => $salon->id, 'type' => 'manicure', 'label' => 'Nail 01']);
        $action = app(CreateAppointment::class);
        $payload = ['client_id' => $client->id, 'service_id' => $service->id, 'staff_profile_id' => $staff->id, 'station_id' => $station->id, 'start_at' => '2026-12-16 10:00:00'];
        $appointment = $action->execute($payload, $salon->id);
        $appointment->update(['status' => 'cancelled']);
        $action->execute($payload, $salon->id);

        $this->assertSame(2, Appointment::count());
    }
}
