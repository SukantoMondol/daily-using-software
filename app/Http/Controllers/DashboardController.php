<?php

namespace App\Http\Controllers;

use App\Models\ProductionReport;
use App\Models\Section;
use App\Models\Machine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $shift = $request->get('shift', 'all');
        $sectionId = $request->get('section_id', 'all');
        $machineId = $request->get('machine_id', 'all');

        // Get sections and machines for dropdowns
        $sections = Section::with('machines')->get();
        $machines = collect();
        
        if ($sectionId !== 'all') {
            $machines = Machine::where('section_id', $sectionId)->get();
        }

        // Get filtered reports with relationships
        $reports = ProductionReport::with(['machine.section'])
            ->dateRange($startDate, $endDate)
            ->shift($shift)
            ->bySection($sectionId)
            ->byMachine($machineId)
            ->orderBy('report_date', 'desc')
            ->orderBy('machine_id')
            ->get();

        // Calculate KPIs
        $kpis = $this->calculateKPIs($reports);

        // Prepare chart data
        $chartData = $this->prepareChartData($reports);

        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'reports' => $reports,
                'kpis' => $kpis,
                'chartData' => $chartData,
            ]);
        }

        return view('dashboard', compact(
            'reports',
            'sections',
            'machines',
            'kpis',
            'chartData',
            'startDate',
            'endDate',
            'shift',
            'sectionId',
            'machineId'
        ));
    }

    public function getMachines(Request $request): JsonResponse
    {
        $sectionId = $request->get('section_id');
        
        // Log the request for debugging
        \Illuminate\Support\Facades\Log::info('Machine request received', [
            'section_id' => $sectionId,
            'all_sections' => \App\Models\Section::pluck('name', 'id')
        ]);
        
        if ($sectionId === 'all') {
            $machines = Machine::with('section')->get();
        } else {
            // Check if section exists
            $section = \App\Models\Section::find($sectionId);
            
            if (!$section) {
                \Illuminate\Support\Facades\Log::error('Section not found', ['section_id' => $sectionId]);
                return response()->json([
                    'success' => false,
                    'section_id' => $sectionId,
                    'message' => 'Section not found',
                    'data' => []
                ]);
            }
            
            $machines = Machine::where('section_id', $sectionId)->get();
            
            // Log for debugging
            \Illuminate\Support\Facades\Log::info('Machines fetched for section: ' . $sectionId, [
                'section_name' => $section->name,
                'count' => $machines->count(),
                'machines' => $machines->pluck('name', 'id')
            ]);
        }

        // Return a more detailed response for debugging
        return response()->json([
            'success' => true,
            'section_id' => $sectionId,
            'count' => $machines->count(),
            'data' => $machines
        ]);
    }

    private function calculateKPIs($reports)
    {
        if ($reports->isEmpty()) {
            return [
                'total_production' => 0,
                'average_achievement' => 0,
                'average_unplanned_downtime' => 0,
                'total_manpower_utilization' => 0,
            ];
        }

        $totalProduction = $reports->sum('actual_production');
        $averageAchievement = $reports->avg('achievement_percent');
        $averageUnplannedDowntime = $reports->avg('unplanned_percent');
        
        $totalRequiredManpower = $reports->sum('required_manpower');
        $totalAvailableManpower = $reports->sum('availe_manpower');
        $manpowerUtilization = $totalRequiredManpower > 0 ? 
            ($totalAvailableManpower / $totalRequiredManpower) * 100 : 0;

        return [
            'total_production' => number_format($totalProduction, 0),
            'average_achievement' => number_format($averageAchievement, 1),
            'average_unplanned_downtime' => number_format($averageUnplannedDowntime, 1),
            'total_manpower_utilization' => number_format($manpowerUtilization, 1),
        ];
    }

    private function prepareChartData($reports)
    {
        // Group by machine for bar chart
        $machineData = $reports->groupBy('machine.name')->map(function ($machineReports) {
            $totalExpected = $machineReports->sum('expected_production');
            $totalActual = $machineReports->sum('actual_production');
            $achievementPercent = $totalExpected > 0 ? ($totalActual / $totalExpected) * 100 : 0;
            
            return [
                'expected' => $totalExpected,
                'actual' => $totalActual,
                'achievement' => $achievementPercent,
                'achievement_formatted' => number_format($achievementPercent, 1) . '%',
            ];
        });

        // Prepare data for Chart.js
        $labels = $machineData->keys()->toArray();
        $expectedData = $machineData->pluck('expected')->toArray();
        $actualData = $machineData->pluck('actual')->toArray();
        $achievementData = $machineData->pluck('achievement')->toArray();
        $achievementLabels = $machineData->pluck('achievement_formatted')->toArray();

        // Achievement categories for pie chart
        $achievementCategories = [
            'Excellent (≥100%)' => $reports->where('achievement_percent', '>=', 100)->count(),
            'Good (80-99%)' => $reports->whereBetween('achievement_percent', [80, 99.99])->count(),
            'Average (50-79%)' => $reports->whereBetween('achievement_percent', [50, 79.99])->count(),
            'Poor (<50%)' => $reports->where('achievement_percent', '<', 50)->count(),
        ];

        return [
            'barChart' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Expected Production',
                        'data' => $expectedData,
                        'backgroundColor' => 'rgba(0, 123, 255, 0.7)',
                        'borderColor' => 'rgba(0, 123, 255, 1)',
                        'borderWidth' => 1,
                        'order' => 2,
                    ],
                    [
                        'label' => 'Actual Production',
                        'data' => $actualData,
                        'backgroundColor' => 'rgba(40, 167, 69, 0.7)',
                        'borderColor' => 'rgba(40, 167, 69, 1)',
                        'borderWidth' => 1,
                        'order' => 1,
                    ],
                    [
                        'label' => 'Achievement %',
                        'data' => $achievementData,
                        'backgroundColor' => 'rgba(220, 53, 69, 0)',
                        'borderColor' => 'rgba(220, 53, 69, 1)',
                        'borderWidth' => 2,
                        'type' => 'line',
                        'yAxisID' => 'percentage',
                        'order' => 0,
                        'pointBackgroundColor' => 'rgba(220, 53, 69, 1)',
                        'pointRadius' => 4,
                        'tension' => 0.1,
                    ],
                ],
                'achievementLabels' => $achievementLabels,
            ],
            'pieChart' => [
                'labels' => array_keys($achievementCategories),
                'datasets' => [[
                    'data' => array_values($achievementCategories),
                    'backgroundColor' => [
                        'rgba(40, 167, 69, 0.8)', // Green for excellent
                        'rgba(23, 162, 184, 0.8)', // Teal for good
                        'rgba(255, 193, 7, 0.8)', // Yellow for average
                        'rgba(220, 53, 69, 0.8)', // Red for poor
                    ],
                    'borderColor' => [
                        'rgba(40, 167, 69, 1)',
                        'rgba(23, 162, 184, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)',
                    ],
                    'borderWidth' => 1,
                ]],
            ],
        ];
    }
}



