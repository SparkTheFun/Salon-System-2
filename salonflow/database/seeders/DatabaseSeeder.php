<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Salon;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $salon = Salon::create(['name' => 'SalonFlow Demo Salon', 'timezone' => 'Asia/Shanghai', 'currency' => 'USD']);
        $owner = User::factory()->create([
            'name' => 'Salon Owner',
            'email' => 'owner@salonflow.test',
            'password' => 'password',
            'role' => 'owner',
        ]);
        $salon->users()->attach($owner->id, ['role' => 'owner']);

        $staff = StaffProfile::create(['salon_id' => $salon->id, 'user_id' => $owner->id, 'name' => 'Maya Chen']);
        $nail = Service::create(['salon_id' => $salon->id, 'category' => 'Nail', 'name' => 'Classic Manicure', 'duration_minutes' => 45, 'price_cents' => 3500, 'required_station_type' => 'manicure']);
        $hair = Service::create(['salon_id' => $salon->id, 'category' => 'Hair', 'name' => 'Signature Haircut', 'duration_minutes' => 60, 'price_cents' => 6500, 'required_station_type' => 'haircut']);
        $staff->services()->attach([$nail->id, $hair->id]);

        $manicureStation = Station::create(['salon_id' => $salon->id, 'type' => 'manicure', 'label' => 'Nail 01', 'zone' => 'Nail studio']);
        Station::create(['salon_id' => $salon->id, 'type' => 'haircut', 'label' => 'Hair 01', 'zone' => 'Hair studio']);
        Station::create(['salon_id' => $salon->id, 'type' => 'backwash', 'label' => 'Backwash 01', 'zone' => 'Hair studio']);
        Station::create(['salon_id' => $salon->id, 'type' => 'massage', 'label' => 'Massage 01', 'zone' => 'Wellness room']);
        Station::create(['salon_id' => $salon->id, 'type' => 'shelving', 'label' => 'Shelving A', 'zone' => 'Retail']);
        Station::create(['salon_id' => $salon->id, 'type' => 'waiting_chair', 'label' => 'Waiting 01', 'zone' => 'Reception']);

        $client = Client::create(['salon_id' => $salon->id, 'name' => 'Ava Wong', 'email' => 'ava@example.test', 'phone' => '+86 138 0000 0000']);
        $start = Carbon::now($salon->timezone)->startOfDay()->addHours(10);
        Appointment::create([
            'salon_id' => $salon->id, 'client_id' => $client->id, 'staff_profile_id' => $staff->id,
            'service_id' => $nail->id, 'station_id' => $manicureStation->id,
            'service_name_snapshot' => $nail->name, 'service_category_snapshot' => $nail->category,
            'duration_minutes_snapshot' => $nail->duration_minutes, 'price_cents_snapshot' => $nail->price_cents,
            'start_at' => $start, 'end_at' => $start->copy()->addMinutes($nail->duration_minutes), 'status' => 'booked',
        ]);
    }
}
