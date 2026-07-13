<?php

namespace Database\Seeders;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Enums\BloodBagStatus;
use App\Enums\UserRole;
use App\Models\Alert;
use App\Models\BloodBag;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Models\TemperatureLog;
use App\Models\User;
use App\Services\AlertDetectionService;
use App\Services\CacheInvalidationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->resetDemoData();

        $admin = User::updateOrCreate(
            ['email' => 'admin@bloodbank.test'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@bloodbank.test'],
            [
                'name' => 'Blood Bank Staff',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
            ]
        );

        $staffEast = User::updateOrCreate(
            ['email' => 'staff.east@bloodbank.test'],
            [
                'name' => 'East Wing Staff',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
            ]
        );

        $monitoring = User::updateOrCreate(
            ['email' => 'monitor@bloodbank.test'],
            [
                'name' => 'Monitoring User',
                'password' => Hash::make('password'),
                'role' => UserRole::Monitoring,
            ]
        );

        $central = BloodBank::updateOrCreate(
            ['code' => 'CCBB'],
            [
                'name' => 'Central City Blood Bank',
                'address' => '100 Health Avenue',
                'phone' => '+1-555-0100',
                'is_active' => true,
            ]
        );

        $north = BloodBank::updateOrCreate(
            ['code' => 'NVBC'],
            [
                'name' => 'North Valley Blood Center',
                'address' => '88 Valley Road',
                'phone' => '+1-555-0200',
                'is_active' => true,
            ]
        );

        $east = BloodBank::updateOrCreate(
            ['code' => 'EHTH'],
            [
                'name' => 'East Harbor Transfusion Hub',
                'address' => '12 Harbor Pier',
                'phone' => '+1-555-0300',
                'is_active' => true,
            ]
        );

        $central->users()->sync([$staff->id, $monitoring->id, $admin->id]);
        $north->users()->sync([$monitoring->id, $admin->id]);
        $east->users()->sync([$staffEast->id, $monitoring->id, $admin->id]);

        $fridgeA = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $central->id, 'code' => 'FR-A1'],
            ['name' => 'Fridge A - Main', 'location' => 'Storage Room 1', 'is_active' => true]
        );

        $fridgeB = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $central->id, 'code' => 'FR-B1'],
            ['name' => 'Fridge B - Platelets', 'location' => 'Storage Room 2', 'is_active' => true]
        );

        $fridgeE = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $central->id, 'code' => 'FR-E1'],
            ['name' => 'Fridge E - Plasma', 'location' => 'Plasma Bay', 'is_active' => true]
        );

        $fridgeC = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $north->id, 'code' => 'FR-C1'],
            ['name' => 'Fridge C - North', 'location' => 'Cold Room', 'is_active' => true]
        );

        $fridgeD = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $north->id, 'code' => 'FR-D1'],
            ['name' => 'Fridge D - Backup', 'location' => 'Backup Room', 'is_active' => false]
        );

        $fridgeF = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $east->id, 'code' => 'FR-F1'],
            ['name' => 'Fridge F - Harbor', 'location' => 'Dock Cold Chain', 'is_active' => true]
        );

        $fridgeG = Refrigerator::updateOrCreate(
            ['blood_bank_id' => $east->id, 'code' => 'FR-G1'],
            ['name' => 'Fridge G - Trauma', 'location' => 'ER Staging', 'is_active' => true]
        );
        $bags = [
            // Central A - healthy stock + near expiry
            [$fridgeA->id, 'BAG-1001', 'A+', 'John Donor', now()->subDays(10), now()->addDays(25), 450, BloodBagStatus::Available],
            [$fridgeA->id, 'BAG-1002', 'O+', 'Jane Donor', now()->subDays(20), now()->addHours(12), 450, BloodBagStatus::Available],
            [$fridgeA->id, 'BAG-1003', 'B+', 'Alex Donor', now()->subDays(30), now()->subDays(1), 350, BloodBagStatus::Expired],
            [$fridgeA->id, 'BAG-1004', 'A-', 'Riley Donor', now()->subDays(6), now()->addDays(18), 450, BloodBagStatus::Available],
            [$fridgeA->id, 'BAG-1005', 'O+', 'Casey Donor', now()->subDays(2), now()->addDays(35), 450, BloodBagStatus::Available],
            [$fridgeA->id, 'BAG-1006', 'B-', 'Quinn Donor', now()->subDays(14), now()->addHours(8), 300, BloodBagStatus::Available],
            [$fridgeA->id, 'BAG-1007', 'AB+', 'Drew Donor', now()->subDays(9), now()->addDays(22), 450, BloodBagStatus::Reserved],
            // Central B - critical fridge
            [$fridgeB->id, 'BAG-2001', 'AB+', 'Sam Donor', now()->subDays(5), now()->addDays(30), 450, BloodBagStatus::Reserved],
            [$fridgeB->id, 'BAG-2002', 'O-', 'Chris Donor', now()->subDays(8), now()->addDays(20), 450, BloodBagStatus::Available],
            [$fridgeB->id, 'BAG-2003', 'A-', 'Pat Donor', now()->subDays(15), now()->addDays(5), 300, BloodBagStatus::Dispatched],
            [$fridgeB->id, 'BAG-2004', 'B+', 'Jamie Donor', now()->subDays(4), now()->addDays(28), 450, BloodBagStatus::Available],
            [$fridgeB->id, 'BAG-2005', 'O+', 'Avery Donor', now()->subDays(18), now()->addHours(18), 450, BloodBagStatus::Available],
            [$fridgeB->id, 'BAG-2006', 'AB-', 'Skyler Donor', now()->subDays(22), now()->subDays(2), 350, BloodBagStatus::Expired],
            // Central E - plasma
            [$fridgeE->id, 'BAG-5001', 'A+', 'Cameron Donor', now()->subDays(7), now()->addDays(26), 450, BloodBagStatus::Available],
            [$fridgeE->id, 'BAG-5002', 'O+', 'Harper Donor', now()->subDays(11), now()->addDays(16), 450, BloodBagStatus::Available],
            [$fridgeE->id, 'BAG-5003', 'B+', 'Logan Donor', now()->subDays(3), now()->addDays(40), 450, BloodBagStatus::Available],
            [$fridgeE->id, 'BAG-5004', 'O-', 'Parker Donor', now()->subDays(16), now()->addDays(9), 300, BloodBagStatus::Reserved],
            [$fridgeE->id, 'BAG-5005', 'A-', 'Reese Donor', now()->subDays(25), now()->subDays(4), 450, BloodBagStatus::Expired],
            // North C
            [$fridgeC->id, 'BAG-3001', 'B-', 'Taylor Donor', now()->subDays(12), now()->addHours(20), 450, BloodBagStatus::Available],
            [$fridgeC->id, 'BAG-3002', 'AB-', 'Jordan Donor', now()->subDays(40), now()->subDays(3), 450, BloodBagStatus::Expired],
            [$fridgeC->id, 'BAG-3003', 'O+', 'Morgan Donor', now()->subDays(3), now()->addDays(40), 450, BloodBagStatus::Available],
            [$fridgeC->id, 'BAG-3004', 'A+', 'Finley Donor', now()->subDays(8), now()->addDays(21), 450, BloodBagStatus::Available],
            [$fridgeC->id, 'BAG-3005', 'O-', 'Hayden Donor', now()->subDays(19), now()->addHours(6), 450, BloodBagStatus::Available],
            [$fridgeC->id, 'BAG-3006', 'B+', 'Emerson Donor', now()->subDays(1), now()->addDays(42), 450, BloodBagStatus::Dispatched],
            // North backup (inactive fridge, still has historical bag)
            [$fridgeD->id, 'BAG-4001', 'A+', 'Legacy Donor', now()->subDays(50), now()->subDays(10), 450, BloodBagStatus::Expired],
            // East harbor
            [$fridgeF->id, 'BAG-6001', 'O+', 'River Donor', now()->subDays(5), now()->addDays(32), 450, BloodBagStatus::Available],
            [$fridgeF->id, 'BAG-6002', 'A+', 'Sage Donor', now()->subDays(9), now()->addDays(24), 450, BloodBagStatus::Available],
            [$fridgeF->id, 'BAG-6003', 'B-', 'Blake Donor', now()->subDays(13), now()->addHours(15), 300, BloodBagStatus::Available],
            [$fridgeF->id, 'BAG-6004', 'AB+', 'Kai Donor', now()->subDays(6), now()->addDays(29), 450, BloodBagStatus::Reserved],
            [$fridgeF->id, 'BAG-6005', 'O-', 'Nova Donor', now()->subDays(21), now()->addDays(4), 450, BloodBagStatus::Available],
            [$fridgeF->id, 'BAG-6006', 'A-', 'Phoenix Donor', now()->subDays(28), now()->subDays(1), 350, BloodBagStatus::Expired],
            // East trauma
            [$fridgeG->id, 'BAG-7001', 'O-', 'Trauma Pack 1', now()->subDays(2), now()->addDays(38), 450, BloodBagStatus::Available],
            [$fridgeG->id, 'BAG-7002', 'O+', 'Trauma Pack 2', now()->subDays(2), now()->addDays(38), 450, BloodBagStatus::Available],
            [$fridgeG->id, 'BAG-7003', 'A+', 'Trauma Pack 3', now()->subDays(4), now()->addDays(33), 450, BloodBagStatus::Available],
            [$fridgeG->id, 'BAG-7004', 'B+', 'Trauma Pack 4', now()->subDays(4), now()->addDays(33), 450, BloodBagStatus::Reserved],
            [$fridgeG->id, 'BAG-7005', 'AB-', 'Trauma Pack 5', now()->subDays(17), now()->addHours(10), 450, BloodBagStatus::Available],
        ];

        foreach ($bags as [$fridgeId, $number, $group, $donor, $collected, $expiry, $qty, $status]) {
            BloodBag::updateOrCreate(
                ['bag_number' => $number],
                [
                    'refrigerator_id' => $fridgeId,
                    'blood_group' => $group,
                    'donor_name' => $donor,
                    'collection_date' => $collected,
                    'expiry_date' => $expiry,
                    'quantity_ml' => $qty,
                    'status' => $status,
                ]
            );
        }

        // Fridge A: stable safe readings over the last hour
        $baseA = now()->startOfMinute()->subMinutes(60);
        for ($i = 0; $i < 48; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeA->id,
                'temperature' => round(3.8 + (($i % 6) * 0.25), 2),
                'recorded_at' => $baseA->copy()->addMinutes($i),
            ]);
        }

        // Fridge B: older safe, then sustained critical streak (triggers open alert)
        $safeB = now()->startOfMinute()->subMinutes(40);
        for ($i = 0; $i < 20; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeB->id,
                'temperature' => round(4.2 + (($i % 4) * 0.15), 2),
                'recorded_at' => $safeB->copy()->addMinutes($i),
            ]);
        }

        $criticalBase = now()->startOfMinute()->subMinutes(14);
        for ($i = 0; $i < 15; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeB->id,
                'temperature' => round(8.6 + ($i * 0.08), 2),
                'recorded_at' => $criticalBase->copy()->addMinutes($i),
            ]);
        }

        // Fridge E: mixed warning band
        $baseE = now()->startOfMinute()->subMinutes(35);
        for ($i = 0; $i < 30; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeE->id,
                'temperature' => $i % 5 === 0 ? 6.8 : round(4.5 + (($i % 3) * 0.3), 2),
                'recorded_at' => $baseE->copy()->addMinutes($i),
            ]);
        }

        // Fridge C: warning then recovery
        $baseC = now()->startOfMinute()->subMinutes(45);
        for ($i = 0; $i < 36; $i++) {
            $temp = $i < 12 ? 7.4 : ($i < 20 ? 6.2 : round(4.0 + (($i % 4) * 0.2), 2));
            TemperatureLog::create([
                'refrigerator_id' => $fridgeC->id,
                'temperature' => $temp,
                'recorded_at' => $baseC->copy()->addMinutes($i),
            ]);
        }

        // Fridge D: sparse historical logs while inactive
        $baseD = now()->startOfMinute()->subDays(2);
        for ($i = 0; $i < 8; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeD->id,
                'temperature' => 5.1,
                'recorded_at' => $baseD->copy()->addHours($i * 3),
            ]);
        }

        // Fridge F: mostly safe with a few spikes
        $baseF = now()->startOfMinute()->subMinutes(50);
        for ($i = 0; $i < 40; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeF->id,
                'temperature' => $i === 22 || $i === 23 ? 7.1 : round(3.9 + (($i % 5) * 0.2), 2),
                'recorded_at' => $baseF->copy()->addMinutes($i),
            ]);
        }

        // Fridge G: recent live-looking readings (last few minutes)
        $baseG = now()->startOfMinute()->subMinutes(25);
        for ($i = 0; $i < 26; $i++) {
            TemperatureLog::create([
                'refrigerator_id' => $fridgeG->id,
                'temperature' => round(4.1 + (sin($i / 3) * 0.6), 2),
                'recorded_at' => $baseG->copy()->addMinutes($i),
            ]);
        }

        // Historical resolved warning alert (North)
        Alert::create([
            'refrigerator_id' => $fridgeC->id,
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Warning,
            'message' => 'Temperature entered warning band (6-8 C) for Fridge C - North.',
            'trigger_temperature' => 7.4,
            'duration_minutes' => 12,
            'started_at' => now()->subHours(6),
            'ended_at' => now()->subHours(5)->subMinutes(48),
            'resolved_at' => now()->subHours(5)->subMinutes(30),
        ]);

        // Historical resolved critical (Harbor)
        Alert::create([
            'refrigerator_id' => $fridgeF->id,
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Critical,
            'message' => 'Critical temperature streak resolved after cooling cycle on FR-F1.',
            'trigger_temperature' => 9.1,
            'duration_minutes' => 14,
            'started_at' => now()->subDay(),
            'ended_at' => now()->subDay()->addMinutes(14),
            'resolved_at' => now()->subDay()->addMinutes(40),
        ]);

        // Expiry warning alert still open
        Alert::create([
            'refrigerator_id' => $fridgeA->id,
            'type' => AlertType::Expiry,
            'severity' => AlertSeverity::Warning,
            'message' => 'Multiple bags approaching expiry within 24 hours in Fridge A - Main.',
            'trigger_temperature' => null,
            'duration_minutes' => null,
            'started_at' => now()->subHours(2),
            'ended_at' => null,
            'resolved_at' => null,
        ]);

        if (! Alert::query()
            ->where('refrigerator_id', $fridgeB->id)
            ->where('severity', AlertSeverity::Critical)
            ->unresolved()
            ->exists()) {
            app(AlertDetectionService::class)->evaluate($fridgeB);
            Artisan::call('queue:work', [
                '--stop-when-empty' => true,
                '--max-jobs' => 10,
            ]);
        }

        app(CacheInvalidationService::class)->bumpRevision(null, 'seed');

        $this->command?->info('Demo data seeded successfully.');
        $this->command?->table(
            ['Metric', 'Count'],
            [
                ['Users', User::count()],
                ['Blood banks', BloodBank::count()],
                ['Refrigerators', Refrigerator::count()],
                ['Blood bags', BloodBag::count()],
                ['Temperature logs', TemperatureLog::count()],
                ['Alerts (all)', Alert::count()],
                ['Alerts (open)', Alert::query()->unresolved()->count()],
            ]
        );
    }

    /**
     * Clear mutable demo rows so re-running `db:seed` refreshes dashboard data.
     */
    private function resetDemoData(): void
    {
        TemperatureLog::query()->delete();
        Alert::query()->delete();
        BloodBag::query()->delete();

        if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
            \Illuminate\Support\Facades\DB::table('notifications')->delete();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('jobs')) {
            \Illuminate\Support\Facades\DB::table('jobs')->delete();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('failed_jobs')) {
            \Illuminate\Support\Facades\DB::table('failed_jobs')->delete();
        }

        $this->command?->info('Cleared previous temperature logs, alerts, blood bags, and queued jobs.');
    }
}
