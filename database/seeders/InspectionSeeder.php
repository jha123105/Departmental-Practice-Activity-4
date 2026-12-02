<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\MuralInspection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InspectionSeeder extends Seeder {
    public function run(): void {
        $admin = User::updateOrCreate(
            ['email' => 'admin@mural.com'],
            ['name' => 'Arts Officer', 'password' => Hash::make('admin123')]
        );

        // Helper function to calculate priority based on rules
        $getPriority = function($cond, $area) {
            if ($cond === 'Damaged' || $area >= 50) return 'Urgent';
            if ($cond === 'Peeling' || $area >= 20) return 'Scheduled';
            return 'Routine';
        };

        $data = [
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-02', 'Good', 0, 'Routine inspection, looks fine.'],
            ['MUR-001', 'Rivers of Home', 'Park', '2026-11-16', 'Peeling', 55, 'Major peeling near the edges.'],
            ['MUR-002', 'The Reading Tree', 'School', '2026-11-03', 'Faded', 19, 'Slight fading noticed.'],
            ['MUR-003', 'Market Morning', 'Public Market', '2026-11-04', 'Faded', 20, 'Fading needs touch-up soon.'],
            ['MUR-004', 'Hands of the Community', 'Community Center', '2026-11-05', 'Damaged', 8, 'Vandalized, needs immediate repair.'],
            ['MUR-005', 'Birds Over Davao', 'Park', '2026-11-06', 'Faded', 50, 'Half the mural is faded.'],
            ['MUR-006', 'Our Shared Garden', 'School', '2026-11-09', 'Peeling', 12, 'Small peeling section.'],
            ['MUR-007', 'Colors of the Coast', 'Public Market', '2026-11-10', 'Good', 0, 'Perfect condition.'],
        ];

        foreach ($data as $row) {
            $admin->muralInspections()->create([
                'mural_code' => $row[0], 'mural_name' => $row[1], 'site_type' => $row[2], 
                'inspection_date' => $row[3], 'condition' => $row[4], 'affected_area_percent' => $row[5], 
                'inspection_notes' => $row[6], 'follow_up_priority' => $getPriority($row[4], $row[5])
            ]);
        }
    }
}
