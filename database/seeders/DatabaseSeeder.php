<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Machine;
use App\Models\ProductionReport;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sections
        $sections = [
            'CASHROLL',
            'ENVELOPE', 
            'CPP-PNT',
            'CPP-COLL.',
            'PACKAGING',
            'PRINT SHOP'
        ];

        $sectionModels = [];
        foreach ($sections as $sectionName) {
            $sectionModels[$sectionName] = Section::create(['name' => $sectionName]);
        }

        // Create machines with their data
        $machinesData = [
            'CASHROLL' => [
                ['name' => 'CONVERTEX', 'speed' => 86, 'uom' => 'Rolls'],
                ['name' => 'JOTA', 'speed' => 115, 'uom' => 'Rolls'],
            ],
            'ENVELOPE' => [
                ['name' => 'WD DIE-CUT', 'speed' => 5000, 'uom' => 'PCS'],
                ['name' => 'B2S NEW', 'speed' => 2300, 'uom' => 'PCS'],
                ['name' => 'B2S OLD', 'speed' => 2300, 'uom' => 'PCS'],
                ['name' => 'B2S CLASSIC', 'speed' => 3000, 'uom' => 'PCS'],
            ],
            'CPP-PNT' => [
                ['name' => 'GAZALLE 6', 'speed' => 200, 'uom' => 'Boxes'],
                ['name' => 'GAZALLE 7', 'speed' => 100, 'uom' => 'Boxes'],
                ['name' => 'GAZALLE 9', 'speed' => 250, 'uom' => 'Boxes'],
                ['name' => 'GAZALLE 10', 'speed' => 250, 'uom' => 'Boxes'],
                ['name' => 'QUANTUM 1250', 'speed' => 300, 'uom' => 'Boxes'],
            ],
            'CPP-COLL.' => [
                ['name' => 'SANDEN 711', 'speed' => 125, 'uom' => 'Boxes'],
                ['name' => 'SANDEN 712', 'speed' => 125, 'uom' => 'Boxes'],
                ['name' => 'SANDEN 713', 'speed' => 125, 'uom' => 'Boxes'],
                ['name' => 'SANDEN 714', 'speed' => 100, 'uom' => 'Boxes'],
                ['name' => 'BAMA', 'speed' => 80, 'uom' => 'Boxes'],
            ],
            'PACKAGING' => [
                ['name' => 'CHM-1700', 'speed' => 4000, 'uom' => 'Sheets'],
                ['name' => 'HB-SM 102', 'speed' => 7500, 'uom' => 'Sheets'],
                ['name' => 'HB-CD-102', 'speed' => 7000, 'uom' => 'Sheets'],
                ['name' => 'AUTOMINI 76', 'speed' => 3250, 'uom' => 'Sheets'],
                ['name' => 'TUKNKER', 'speed' => 0, 'uom' => 'Sheets'],
                ['name' => 'JIGUO STAMPING', 'speed' => 200, 'uom' => 'Sheets'],
                ['name' => 'JIGUO DIE CUT', 'speed' => 5250, 'uom' => 'Sheets'],
                ['name' => 'BOBST DIE CUT', 'speed' => 6500, 'uom' => 'Sheets'],
                ['name' => 'OMEGA ALL PRO', 'speed' => 6500, 'uom' => 'PCS'],
                ['name' => 'ZIHONG FOLDER GLUER', 'speed' => 5250, 'uom' => 'PCS'],
                ['name' => 'HBJ 800 ERECTING', 'speed' => 6500, 'uom' => 'PCS'],
                ['name' => 'HBJ 1200 ERECTING', 'speed' => 8500, 'uom' => 'PCS'],
            ],
            'PRINT SHOP' => [
                ['name' => 'HB GTO-1', 'speed' => 7500, 'uom' => 'Sheets'],
                ['name' => 'HB GTO-2', 'speed' => 7500, 'uom' => 'Sheets'],
                ['name' => 'HB GTO-3', 'speed' => 7500, 'uom' => 'Sheets'],
                ['name' => 'ZAKURAI (1 COLOR)', 'speed' => 5000, 'uom' => 'Sheets'],
                ['name' => 'ZAKURAI (2 COLOR) OLD', 'speed' => 5000, 'uom' => 'Sheets'],
                ['name' => 'ZAKURAI (2 COLOR) NEW', 'speed' => 5000, 'uom' => 'Sheets'],
                ['name' => 'HORIZON-CROSS', 'speed' => 4500, 'uom' => 'Sheets'],
                ['name' => 'STAHL FOLDER', 'speed' => 5500, 'uom' => 'Sheets'],
                ['name' => 'HORIZON-SHEET COLLATOR 1', 'speed' => 30, 'uom' => 'Books'],
                ['name' => 'HORIZON-SHEET COLLATOR 2', 'speed' => 30, 'uom' => 'Books'],
            ],
        ];

        $machineModels = [];
        foreach ($machinesData as $sectionName => $machines) {
            foreach ($machines as $machineData) {
                $machine = Machine::create([
                    'section_id' => $sectionModels[$sectionName]->id,
                    'name' => $machineData['name'],
                    'standard_hourly_speed' => $machineData['speed'],
                    'uom' => $machineData['uom'],
                ]);
                $machineModels[$machineData['name']] = $machine;
            }
        }

        // Create sample production reports based on Excel data
        $reportsData = [
            'CONVERTEX' => [
                'total_available_time_minutes' => 182, // 3:02
                'total_unplanned_time_minutes' => 66, // 1:06
                'unplanned_percent' => 57,
                'total_planned_time_minutes' => 63, // 1:03
                'total_mr_num' => 8,
                'std_mr_time_minutes' => 30,
                'total_mr_time_minutes' => 30,
                'available_production_time_minutes' => 80, // 1:20
                'production_time_percent' => 43,
                'uom_production' => 'PCS',
                'expected_production' => 20296,
                'actual_production' => 22570,
                'actual_hourly_speed' => 96,
                'achievement_percent' => 111,
                'required_manpower' => 4,
                'availe_manpower' => 2,
                'availe_jpp_cpp' => 2,
                'availe_contract_labour' => 2,
                'total_labour' => 4,
                'remarks' => '',
            ],
            'JOTA' => [
                'total_available_time_minutes' => 182,
                'total_unplanned_time_minutes' => 66,
                'unplanned_percent' => 57,
                'total_planned_time_minutes' => 63,
                'total_mr_num' => 18,
                'std_mr_time_minutes' => 30,
                'total_mr_time_minutes' => 30,
                'available_production_time_minutes' => 75, // 1:15
                'production_time_percent' => 42,
                'uom_production' => 'PCS',
                'expected_production' => 20296,
                'actual_production' => 19020,
                'actual_hourly_speed' => 81,
                'achievement_percent' => 94,
                'required_manpower' => 4,
                'availe_manpower' => 2,
                'availe_jpp_cpp' => 2,
                'availe_contract_labour' => 2,
                'total_labour' => 4,
                'remarks' => '',
            ],
            'WD DIE-CUT' => [
                'total_available_time_minutes' => 182,
                'total_unplanned_time_minutes' => 139, // 2:19
                'unplanned_percent' => 76,
                'total_planned_time_minutes' => 310, // 5:10
                'total_mr_num' => 3,
                'std_mr_time_minutes' => 30,
                'total_mr_time_minutes' => 90, // 1:30
                'available_production_time_minutes' => 375, // 6:15
                'production_time_percent' => 24,
                'uom_production' => 'Sheets',
                'expected_production' => 650000,
                'actual_production' => 350216,
                'actual_hourly_speed' => 1484,
                'achievement_percent' => 54,
                'required_manpower' => 4,
                'availe_manpower' => 2,
                'availe_jpp_cpp' => 2,
                'availe_contract_labour' => 2,
                'total_labour' => 4,
                'remarks' => '',
            ],
            // Add more sample data for other machines...
        ];

        // Create sample reports for the last 30 days
        $startDate = Carbon::now()->subDays(30);
        
        foreach ($reportsData as $machineName => $reportData) {
            if (isset($machineModels[$machineName])) {
                for ($i = 0; $i < 30; $i++) {
                    $reportDate = $startDate->copy()->addDays($i);
                    
                    // Add some variation to the data
                    $variation = rand(-10, 10) / 100; // ±10% variation
                    
                    ProductionReport::create([
                        'machine_id' => $machineModels[$machineName]->id,
                        'report_date' => $reportDate,
                        'shift' => rand(0, 1) ? 'day' : 'night',
                        'total_available_days' => 1,
                        'total_available_time_minutes' => $reportData['total_available_time_minutes'],
                        'total_unplanned_time_minutes' => $reportData['total_unplanned_time_minutes'],
                        'unplanned_percent' => $reportData['unplanned_percent'],
                        'total_planned_time_minutes' => $reportData['total_planned_time_minutes'],
                        'total_mr_num' => $reportData['total_mr_num'],
                        'std_mr_time_minutes' => $reportData['std_mr_time_minutes'],
                        'total_mr_time_minutes' => $reportData['total_mr_time_minutes'],
                        'available_production_time_minutes' => $reportData['available_production_time_minutes'],
                        'production_time_percent' => $reportData['production_time_percent'],
                        'uom_production' => $reportData['uom_production'],
                        'expected_production' => $reportData['expected_production'],
                        'actual_production' => $reportData['actual_production'] * (1 + $variation),
                        'actual_hourly_speed' => $reportData['actual_hourly_speed'] * (1 + $variation),
                        'achievement_percent' => $reportData['achievement_percent'] * (1 + $variation),
                        'required_manpower' => $reportData['required_manpower'],
                        'availe_manpower' => $reportData['availe_manpower'],
                        'availe_jpp_cpp' => $reportData['availe_jpp_cpp'],
                        'availe_contract_labour' => $reportData['availe_contract_labour'],
                        'total_labour' => $reportData['total_labour'],
                        'remarks' => $reportData['remarks'],
                    ]);
                }
            }
        }
    }
}



