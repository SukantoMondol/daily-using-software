<?php

namespace App\Http\Controllers;

use App\Models\ProductionReport;
use App\Models\Section;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class ReportsController extends Controller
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

        // Get filtered reports with pagination
        $reports = ProductionReport::with(['machine.section'])
            ->dateRange($startDate, $endDate)
            ->shift($shift)
            ->bySection($sectionId)
            ->byMachine($machineId)
            ->orderBy('report_date', 'desc')
            ->orderBy('machine_id')
            ->paginate(50);

        return view('reports.index', compact(
            'reports',
            'sections',
            'machines',
            'startDate',
            'endDate',
            'shift',
            'sectionId',
            'machineId'
        ));
    }

    public function create()
    {
        $sections = Section::with('machines')->get();
        return view('reports.create', compact('sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'report_date' => 'required|date',
            'shift' => 'required|in:day,night',
            'total_available_days' => 'required|integer|min:1',
            'total_available_time_minutes' => 'required|integer|min:0',
            'total_unplanned_time_minutes' => 'required|integer|min:0',
            'unplanned_percent' => 'required|numeric|min:0|max:100',
            'total_planned_time_minutes' => 'required|integer|min:0',
            'total_mr_num' => 'required|integer|min:0',
            'std_mr_time_minutes' => 'required|integer|min:0',
            'total_mr_time_minutes' => 'required|integer|min:0',
            'available_production_time_minutes' => 'required|integer|min:0',
            'production_time_percent' => 'required|numeric|min:0|max:100',
            'uom_production' => 'nullable|string|max:50',
            'expected_production' => 'required|numeric|min:0',
            'actual_production' => 'required|numeric|min:0',
            'actual_hourly_speed' => 'required|numeric|min:0',
            'achievement_percent' => 'required|numeric|min:0',
            'required_manpower' => 'required|integer|min:0',
            'availe_manpower' => 'required|integer|min:0',
            'availe_jpp_cpp' => 'required|integer|min:0',
            'availe_contract_labour' => 'required|integer|min:0',
            'total_labour' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        // Check for duplicate report (same machine, date, shift)
        $existingReport = ProductionReport::where('machine_id', $validated['machine_id'])
            ->where('report_date', $validated['report_date'])
            ->where('shift', $validated['shift'])
            ->first();

        if ($existingReport) {
            return back()->withErrors([
                'duplicate' => 'A report for this machine, date, and shift already exists.'
            ])->withInput();
        }

        ProductionReport::create($validated);

        return redirect()->route('dashboard')->with('success', 'Production report created successfully!');
    }

    public function edit(ProductionReport $report)
    {
        $sections = Section::with('machines')->get();
        return view('reports.edit', compact('report', 'sections'));
    }

    public function update(Request $request, ProductionReport $report)
    {
        $validated = $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'report_date' => 'required|date',
            'shift' => 'required|in:day,night',
            'total_available_days' => 'required|integer|min:1',
            'total_available_time_minutes' => 'required|integer|min:0',
            'total_unplanned_time_minutes' => 'required|integer|min:0',
            'unplanned_percent' => 'required|numeric|min:0|max:100',
            'total_planned_time_minutes' => 'required|integer|min:0',
            'total_mr_num' => 'required|integer|min:0',
            'std_mr_time_minutes' => 'required|integer|min:0',
            'total_mr_time_minutes' => 'required|integer|min:0',
            'available_production_time_minutes' => 'required|integer|min:0',
            'production_time_percent' => 'required|numeric|min:0|max:100',
            'uom_production' => 'nullable|string|max:50',
            'expected_production' => 'required|numeric|min:0',
            'actual_production' => 'required|numeric|min:0',
            'actual_hourly_speed' => 'required|numeric|min:0',
            'achievement_percent' => 'required|numeric|min:0',
            'required_manpower' => 'required|integer|min:0',
            'availe_manpower' => 'required|integer|min:0',
            'availe_jpp_cpp' => 'required|integer|min:0',
            'availe_contract_labour' => 'required|integer|min:0',
            'total_labour' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
        ]);

        // Check for duplicate report (excluding current report)
        $existingReport = ProductionReport::where('machine_id', $validated['machine_id'])
            ->where('report_date', $validated['report_date'])
            ->where('shift', $validated['shift'])
            ->where('id', '!=', $report->id)
            ->first();

        if ($existingReport) {
            return back()->withErrors([
                'duplicate' => 'A report for this machine, date, and shift already exists.'
            ])->withInput();
        }

        $report->update($validated);

        return redirect()->route('dashboard')->with('success', 'Production report updated successfully!');
    }

    public function destroy(ProductionReport $report)
    {
        $report->delete();
        return redirect()->route('dashboard')->with('success', 'Production report deleted successfully!');
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $shift = $request->get('shift', 'all');
        $sectionId = $request->get('section_id', 'all');
        $machineId = $request->get('machine_id', 'all');

        // Get filtered reports
        $reports = ProductionReport::with(['machine.section'])
            ->dateRange($startDate, $endDate)
            ->shift($shift)
            ->bySection($sectionId)
            ->byMachine($machineId)
            ->orderBy('report_date', 'desc')
            ->orderBy('machine_id')
            ->get();

        // Prepare CSV data
        $csvData = [];
        $csvData[] = [
            'Section',
            'Machine',
            'Report Date',
            'Shift',
            'Available Days',
            'Available Time',
            'Unplanned Time',
            'Unplanned %',
            'Planned Time',
            'MR Count',
            'Std MR Time',
            'Total MR Time',
            'Production Time',
            'Production Time %',
            'UoM',
            'Expected Production',
            'Actual Production',
            'Actual Speed',
            'Achievement %',
            'Required Manpower',
            'Available Manpower',
            'JPP-CPP',
            'Contract Labour',
            'Total Labour',
            'Remarks'
        ];

        foreach ($reports as $report) {
            $csvData[] = [
                $report->machine->section->name,
                $report->machine->name,
                $report->report_date->format('Y-m-d'),
                ucfirst($report->shift),
                $report->total_available_days,
                $report->formatted_total_available_time,
                $report->formatted_total_unplanned_time,
                $report->unplanned_percent . '%',
                $report->formatted_total_planned_time,
                $report->total_mr_num,
                $report->formatted_std_mr_time,
                $report->formatted_total_mr_time,
                $report->formatted_available_production_time,
                $report->production_time_percent . '%',
                $report->uom_production,
                number_format($report->expected_production, 0),
                number_format($report->actual_production, 0),
                number_format($report->actual_hourly_speed, 0),
                $report->achievement_percent . '%',
                $report->required_manpower,
                $report->availe_manpower,
                $report->availe_jpp_cpp,
                $report->availe_contract_labour,
                $report->total_labour,
                $report->remarks
            ];
        }

        // Generate CSV
        $filename = 'production_reports_' . $startDate . '_to_' . $endDate . '.csv';
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}



