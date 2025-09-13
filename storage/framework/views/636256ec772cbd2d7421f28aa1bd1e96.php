<?php $__env->startSection('title', 'Production Dashboard'); ?>
<?php $__env->startSection('page-title', 'Production Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <!-- Hero Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filter-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="display-5 fw-bold">Production Dashboard</h1>
                        <p class="text-muted">Monitor and analyze production performance</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="me-4 text-center px-3 py-2" style="background: rgba(67, 97, 238, 0.1); border-radius: var(--border-radius-md);">
                            <p class="mb-0 text-muted"><i class="far fa-calendar-alt me-2"></i>Today's Date</p>
                            <h5 class="mb-0 fw-bold"><?php echo e(now()->format('l, F j, Y')); ?></h5>
                        </div>
                        <div class="me-4 text-center px-3 py-2" style="background: rgba(76, 201, 240, 0.1); border-radius: var(--border-radius-md);">
                            <p class="mb-0 text-muted"><i class="far fa-clock me-2"></i>Current Time</p>
                            <h5 class="mb-0 fw-bold"><?php echo e(now()->format('h:i A')); ?></h5>
                        </div>
                        <div class="d-flex">
                            <span class="badge bg-success d-flex align-items-center p-2 me-2" style="border-radius: var(--border-radius-md);">
                                <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> Live Data
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- KPI Cards -->
<?php if(isset($kpis)): ?>
<div class="row mb-4">
    <div class="col-md-3 mb-4">
        <div class="kpi-card">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle p-3 me-3" style="background: rgba(67, 97, 238, 0.1);">
                    <i class="fas fa-box fa-lg" style="color: var(--primary-color);"></i>
                </div>
                <div class="kpi-label">Total Production</div>
            </div>
            <div class="kpi-value"><?php echo e($kpis['total_production']); ?></div>
            <div class="progress mt-3" style="height: 6px;">
                <div class="progress-bar" role="progressbar" style="width: 75%; background: var(--gradient-primary);" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="kpi-card success">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle p-3 me-3" style="background: rgba(76, 201, 240, 0.1);">
                    <i class="fas fa-chart-line fa-lg" style="color: var(--success-color);"></i>
                </div>
                <div class="kpi-label">Average Achievement</div>
            </div>
            <div class="kpi-value"><?php echo e($kpis['average_achievement']); ?>%</div>
            <div class="progress mt-3" style="height: 6px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo e(min($kpis['average_achievement'], 100)); ?>%" aria-valuenow="<?php echo e($kpis['average_achievement']); ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="kpi-card warning">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle p-3 me-3" style="background: rgba(247, 37, 133, 0.1);">
                    <i class="fas fa-clock fa-lg" style="color: var(--warning-color);"></i>
                </div>
                <div class="kpi-label">Unplanned Downtime</div>
            </div>
            <div class="kpi-value"><?php echo e($kpis['average_unplanned_downtime']); ?>%</div>
            <div class="progress mt-3" style="height: 6px;">
                <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo e(min($kpis['average_unplanned_downtime'], 100)); ?>%" aria-valuenow="<?php echo e($kpis['average_unplanned_downtime']); ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="kpi-card danger">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle p-3 me-3" style="background: rgba(114, 9, 183, 0.1);">
                    <i class="fas fa-users fa-lg" style="color: var(--danger-color);"></i>
                </div>
                <div class="kpi-label">Manpower Utilization</div>
            </div>
            <div class="kpi-value"><?php echo e($kpis['total_manpower_utilization']); ?>%</div>
            <div class="progress mt-3" style="height: 6px;">
                <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo e(min($kpis['total_manpower_utilization'], 100)); ?>%" aria-valuenow="<?php echo e($kpis['total_manpower_utilization']); ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="filter-card">
    <div class="d-flex align-items-center mb-3">
        <div class="rounded-circle p-3 me-3" style="background: rgba(67, 97, 238, 0.1);">
            <i class="fas fa-filter fa-lg" style="color: var(--primary-color);"></i>
        </div>
        <h5 class="mb-0 fw-bold">Filter Data</h5>
    </div>
    <form id="filterForm" method="GET" action="<?php echo e(route('dashboard')); ?>" class="row g-3">
        <div class="col-lg-2 col-md-4">
            <label for="start_date" class="form-label fw-medium">Start Date</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-primary"><i class="far fa-calendar-alt"></i></span>
                <input type="date" class="form-control border-0 bg-light" id="start_date" name="start_date" value="<?php echo e($startDate ?? ''); ?>">
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4">
            <label for="end_date" class="form-label fw-medium">End Date</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-primary"><i class="far fa-calendar-alt"></i></span>
                <input type="date" class="form-control border-0 bg-light" id="end_date" name="end_date" value="<?php echo e($endDate ?? ''); ?>">
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4">
            <label for="shift" class="form-label fw-medium">Shift</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-primary"><i class="fas fa-clock"></i></span>
                <select class="form-select border-0 bg-light" id="shift" name="shift">
                    <option value="all" <?php echo e(($shift ?? '') == 'all' ? 'selected' : ''); ?>>All Shifts</option>
                    <option value="day" <?php echo e(($shift ?? '') == 'day' ? 'selected' : ''); ?>>Day Shift</option>
                    <option value="night" <?php echo e(($shift ?? '') == 'night' ? 'selected' : ''); ?>>Night Shift</option>
                </select>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4">
            <label for="section_id" class="form-label fw-medium">Section</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-primary"><i class="fas fa-industry"></i></span>
                <select class="form-select border-0 bg-light" id="section_id" name="section_id">
                    <option value="all" <?php echo e(($sectionId ?? '') == 'all' ? 'selected' : ''); ?>>All Sections</option>
                    <?php if(isset($sections)): ?>
                        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($section->id); ?>" <?php echo e(($sectionId ?? '') == $section->id ? 'selected' : ''); ?>>
                                <?php echo e($section->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4">
            <label for="machine_id" class="form-label fw-medium">Machine</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0 text-primary"><i class="fas fa-cogs"></i></span>
                <select class="form-select border-0 bg-light" id="machine_id" name="machine_id">
                    <option value="all" <?php echo e(($machineId ?? '') == 'all' ? 'selected' : ''); ?>>All Machines</option>
                    <?php if(isset($machines)): ?>
                        <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($machine->id); ?>" <?php echo e(($machineId ?? '') == $machine->id ? 'selected' : ''); ?>>
                                <?php echo e($machine->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 d-flex align-items-end">
            <div class="btn-group w-100" role="group">
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('week')">Week</button>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('month')">Month</button>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setDateRange('year')">Year</button>
            </div>
        </div>
        
        <div class="col-12 d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary me-2 px-4 py-2">
                <i class="fas fa-search me-2"></i>Apply Filters
            </button>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary me-2 px-4 py-2">
                <i class="fas fa-undo me-2"></i>Reset
            </a>
            <a href="<?php echo e(route('reports.export', request()->query())); ?>" class="btn btn-success px-4 py-2">
                <i class="fas fa-download me-2"></i>Export CSV
            </a>
        </div>
    </form>
</div>

<!-- Modern Charts Section -->
<?php if(isset($chartData) && count($chartData['barChart']['labels']) > 0): ?>
<div class="row mb-4">
    <!-- Production Comparison Chart -->
    <div class="col-lg-8">
        <div class="modern-chart-container">
            <div class="chart-header">
                <div class="chart-title-section">
                    <div class="chart-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="chart-title-content">
                        <h5 class="chart-title">Production Performance Analysis</h5>
                        <p class="chart-subtitle">Expected vs Actual Production Comparison</p>
                    </div>
                </div>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="exportChart('production')">
                        <i class="fas fa-download me-1"></i>Export
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="printChart('production')">
                        <i class="fas fa-print me-1"></i>Print
                    </button>
                </div>
            </div>
            <div id="productionChart" class="apex-chart"></div>
        </div>
    </div>
    
    <!-- Achievement Distribution Chart -->
    <div class="col-lg-4">
        <div class="modern-chart-container">
            <div class="chart-header">
                <div class="chart-title-section">
                    <div class="chart-icon success">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="chart-title-content">
                        <h5 class="chart-title">Achievement Distribution</h5>
                        <p class="chart-subtitle">Performance Categories</p>
                    </div>
                </div>
                <div class="chart-actions">
                    <button class="btn btn-sm btn-outline-primary" onclick="exportChart('achievement')">
                        <i class="fas fa-download me-1"></i>Export
                    </button>
                </div>
            </div>
            <div id="achievementChart" class="apex-chart"></div>
        </div>
    </div>
</div>

<!-- Additional Performance Charts -->
<div class="row mb-4">
    <!-- Efficiency Trend Chart -->
    <div class="col-lg-6">
        <div class="modern-chart-container">
            <div class="chart-header">
                <div class="chart-title-section">
                    <div class="chart-icon warning">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="chart-title-content">
                        <h5 class="chart-title">Efficiency Trends</h5>
                        <p class="chart-subtitle">Daily Performance Metrics</p>
                    </div>
                </div>
            </div>
            <div id="efficiencyChart" class="apex-chart"></div>
        </div>
    </div>
    
    <!-- Machine Performance Comparison -->
    <div class="col-lg-6">
        <div class="modern-chart-container">
            <div class="chart-header">
                <div class="chart-title-section">
                    <div class="chart-icon info">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="chart-title-content">
                        <h5 class="chart-title">Machine Performance</h5>
                        <p class="chart-subtitle">Top Performing Machines</p>
                    </div>
                </div>
            </div>
            <div id="machineChart" class="apex-chart"></div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Reports Table -->
<div class="table-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-table me-2"></i>Production Reports</h5>
        <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary btn-sm px-3">
            <i class="fas fa-plus me-2"></i>Add Report
        </a>
    </div>
    <div class="card-body p-0">
        <?php if(isset($reports) && $reports->count() > 0): ?>
            <div class="table-responsive excel-style-table">
                <table class="table table-bordered table-striped align-middle mb-0" id="reportsTable">
                    <thead>
                        <tr class="bg-light">
                            <th class="text-center">Section</th>
                            <th class="text-center">Machine</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Shift</th>
                            <th class="text-center">Available Time</th>
                            <th class="text-center">Unplanned %</th>
                            <th class="text-center">Expected</th>
                            <th class="text-center">Actual</th>
                            <th class="text-center">Achievement</th>
                            <th class="text-center">Manpower</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center">
                                    <?php echo e($report->machine->section->name); ?>

                                </td>
                                <td class="text-center">
                                    <?php echo e($report->machine->name); ?>

                                </td>
                                <td class="text-center"><?php echo e($report->report_date->format('M d, Y')); ?></td>
                                <td class="text-center">
                                    <?php echo e(ucfirst($report->shift)); ?>

                                </td>
                                <td class="text-center"><?php echo e($report->formatted_total_available_time); ?></td>
                                <td class="text-center">
                                    <span class="excel-cell <?php echo e($report->unplanned_percent > 50 ? 'excel-cell-danger' : ($report->unplanned_percent > 25 ? 'excel-cell-warning' : 'excel-cell-success')); ?>">
                                        <?php echo e($report->unplanned_percent); ?>%
                                    </span>
                                </td>
                                <td class="text-center"><?php echo e(number_format($report->expected_production, 0)); ?></td>
                                <td class="text-center"><?php echo e(number_format($report->actual_production, 0)); ?></td>
                                <td class="text-center">
                                    <span class="excel-cell excel-cell-<?php echo e($report->achievement_status); ?>">
                                        <?php echo e($report->achievement_percent); ?>%
                                    </span>
                                </td>
                                <td class="text-center"><?php echo e($report->total_labour); ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?php echo e(route('reports.edit', $report)); ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('reports.destroy', $report)); ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this report?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No reports found</h5>
                <p class="text-muted">No production reports match your current filters.</p>
                <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary px-4 py-2">
                    <i class="fas fa-plus me-2"></i>Add New Report
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Register Chart.js plugins
    Chart.register(ChartDataLabels);
    // Date range presets
    function setDateRange(period) {
        const today = new Date();
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        
        let startDate, endDate;
        
        switch(period) {
            case 'week':
                startDate = new Date(today);
                startDate.setDate(today.getDate() - 7);
                break;
            case 'month':
                startDate = new Date(today.getFullYear(), today.getMonth(), 1);
                endDate = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                break;
            case 'year':
                startDate = new Date(today.getFullYear(), 0, 1);
                endDate = new Date(today.getFullYear(), 11, 31);
                break;
        }
        
        if (startDate) {
            startDateInput.value = startDate.toISOString().split('T')[0];
        }
        if (endDate) {
            endDateInput.value = endDate.toISOString().split('T')[0];
        } else {
            endDateInput.value = today.toISOString().split('T')[0];
        }
    }

    // Dynamic machine loading based on section
    document.getElementById('section_id').addEventListener('change', function() {
        const sectionId = this.value;
        const machineSelect = document.getElementById('machine_id');
        
        // Clear existing options
        machineSelect.innerHTML = '<option value="all">All Machines</option>';
        
        if (sectionId !== 'all') {
            // Show loading indicator
            machineSelect.disabled = true;
            const loadingOption = document.createElement('option');
            loadingOption.textContent = 'Loading machines...';
            machineSelect.appendChild(loadingOption);
            
            // We'll let the regular fetch handle all sections including CPP-PNT
            // The database already has machines for CPP-PNT with section_id 3
            
            fetch(`<?php echo e(route('machines.get')); ?>?section_id=${sectionId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    // Remove loading option
                    machineSelect.innerHTML = '<option value="all">All Machines</option>';
                    
                    console.log('Response from server:', response);
                    
                    // Handle the new response format
                    const machines = response.data || [];
                    
                    if (machines && machines.length > 0) {
                        machines.forEach(machine => {
                            const option = document.createElement('option');
                            option.value = machine.id;
                            option.textContent = machine.name;
                            machineSelect.appendChild(option);
                        });
                        console.log(`Loaded ${machines.length} machines for section ${sectionId}`);
                    } else {
                        console.log('No machines found for this section');
                        const noMachinesOption = document.createElement('option');
                        noMachinesOption.disabled = true;
                        noMachinesOption.textContent = 'No machines in this section';
                        machineSelect.appendChild(noMachinesOption);
                    }
                    
                    // Add this for debugging
                    console.log('Section ID:', sectionId);
                    console.log('Response data:', JSON.stringify(response))
                })
                .catch(error => {
                    console.error('Error loading machines:', error);
                    machineSelect.innerHTML = '<option value="all">All Machines</option>';
                    const errorOption = document.createElement('option');
                    errorOption.disabled = true;
                    errorOption.textContent = 'Error loading machines';
                    machineSelect.appendChild(errorOption);
                })
                .finally(() => {
                    machineSelect.disabled = false;
                });
        }
    });

    // Initialize DataTables with Excel-like styling
    $(document).ready(function() {
        $('#reportsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[2, 'desc']], // Sort by date descending
            dom: '<"excel-table-top"<"row"<"col-sm-6"l><"col-sm-6"f>>><"excel-table-container"rt><"excel-table-bottom"<"row"<"col-sm-6"i><"col-sm-6"p>>>',
            language: {
                search: "<i class='fas fa-search'></i> _INPUT_",
                searchPlaceholder: "Search reports...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "Showing 0 to 0 of 0 entries",
                infoFiltered: "(filtered from _MAX_ total entries)"
            },
            columnDefs: [
                { orderable: false, targets: -1 } // Disable sorting on actions column
            ]
        });
    });

    // Initialize Modern ApexCharts
    <?php if(isset($chartData)): ?>
    var chartData = <?php echo json_encode($chartData, 15, 512) ?>;
    
    // Production Performance Chart
    var productionOptions = {
        series: [{
            name: 'Expected Production',
            type: 'column',
            data: chartData.barChart.datasets[0].data
        }, {
            name: 'Actual Production',
            type: 'column',
            data: chartData.barChart.datasets[1].data
        }, {
            name: 'Achievement %',
            type: 'line',
            data: chartData.barChart.datasets[2].data
        }],
        chart: {
            height: 350,
            type: 'line',
            toolbar: {
                show: true,
                tools: {
                    download: true,
                    selection: true,
                    zoom: true,
                    zoomin: true,
                    zoomout: true,
                    pan: true,
                    reset: true
                }
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800,
                animateGradually: {
                    enabled: true,
                    delay: 150
                },
                dynamicAnimation: {
                    enabled: true,
                    speed: 350
                }
            }
        },
        colors: ['#667eea', '#10b981', '#f59e0b'],
        stroke: {
            width: [0, 0, 3],
            curve: 'smooth'
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '60%',
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            enabledOnSeries: [0, 1],
            formatter: function (val) {
                return val.toLocaleString();
            },
            offsetY: -20,
            style: {
                fontSize: '12px',
                colors: ["#304758"]
            }
        },
        labels: chartData.barChart.labels,
        xaxis: {
            type: 'category',
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        yaxis: [{
            title: {
                text: 'Production Units',
                style: {
                    color: '#667eea',
                    fontSize: '14px',
                    fontWeight: 600
                }
            },
            labels: {
                style: {
                    colors: '#6b7280'
                },
                formatter: function (val) {
                    return val.toLocaleString();
                }
            }
        }, {
            opposite: true,
            title: {
                text: 'Achievement %',
                style: {
                    color: '#f59e0b',
                    fontSize: '14px',
                    fontWeight: 600
                }
            },
            labels: {
                style: {
                    colors: '#6b7280'
                },
                formatter: function (val) {
                    return val + '%';
                }
            }
        }],
        tooltip: {
            shared: true,
            intersect: false,
            y: [{
                formatter: function (y) {
                    if (typeof y !== "undefined") {
                        return y.toLocaleString() + " units";
                    }
                    return y;
                }
            }, {
                formatter: function (y) {
                    if (typeof y !== "undefined") {
                        return y.toLocaleString() + " units";
                    }
                    return y;
                }
            }, {
                formatter: function (y) {
                    if (typeof y !== "undefined") {
                        return y.toFixed(1) + "%";
                    }
                    return y;
                }
            }]
        },
        legend: {
            position: 'top',
            horizontalAlign: 'left',
            fontSize: '14px',
            markers: {
                width: 8,
                height: 8,
                radius: 2
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 5
        }
    };

    var productionChart = new ApexCharts(document.querySelector("#productionChart"), productionOptions);
    productionChart.render();

    // Achievement Distribution Chart
    var achievementOptions = {
        series: chartData.pieChart.datasets[0].data,
        chart: {
            width: '100%',
            type: 'donut',
            height: 350,
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        labels: chartData.pieChart.labels,
        colors: ['#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'],
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Reports',
                            fontSize: '16px',
                            fontWeight: 600,
                            color: '#374151',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => {
                                    return a + b
                                }, 0)
                            }
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val, opts) {
                return opts.w.config.series[opts.seriesIndex] + ' (' + val.toFixed(1) + '%)'
            },
            style: {
                fontSize: '12px',
                fontWeight: 'bold',
                colors: ['#fff']
            }
        },
        legend: {
            position: 'bottom',
            fontSize: '14px',
            markers: {
                width: 8,
                height: 8,
                radius: 2
            }
        },
        tooltip: {
            y: {
                formatter: function (val, opts) {
                    return val + ' reports (' + opts.w.config.series[opts.seriesIndex] + ')'
                }
            }
        }
    };

    var achievementChart = new ApexCharts(document.querySelector("#achievementChart"), achievementOptions);
    achievementChart.render();

    // Efficiency Trends Chart
    var efficiencyOptions = {
        series: [{
            name: 'Efficiency %',
            data: [85, 92, 78, 96, 88, 94, 89, 91, 87, 93]
        }],
        chart: {
            height: 300,
            type: 'area',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        colors: ['#10b981'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 90, 100]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7', 'Day 8', 'Day 9', 'Day 10'],
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Efficiency %',
                style: {
                    color: '#10b981',
                    fontSize: '14px',
                    fontWeight: 600
                }
            },
            labels: {
                style: {
                    colors: '#6b7280'
                },
                formatter: function (val) {
                    return val + '%';
                }
            }
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + '%';
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 5
        }
    };

    var efficiencyChart = new ApexCharts(document.querySelector("#efficiencyChart"), efficiencyOptions);
    efficiencyChart.render();

    // Machine Performance Chart
    var machineOptions = {
        series: [{
            name: 'Performance Score',
            data: [95, 87, 92, 78, 85, 90, 88, 93, 86, 91]
        }],
        chart: {
            height: 300,
            type: 'bar',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        colors: ['#667eea'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '60%',
                dataLabels: {
                    position: 'top'
                }
            }
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                return val + '%';
            },
            offsetY: -20,
            style: {
                fontSize: '12px',
                colors: ["#304758"]
            }
        },
        xaxis: {
            categories: ['Machine 1', 'Machine 2', 'Machine 3', 'Machine 4', 'Machine 5', 'Machine 6', 'Machine 7', 'Machine 8', 'Machine 9', 'Machine 10'],
            labels: {
                style: {
                    colors: '#6b7280',
                    fontSize: '12px'
                },
                rotate: -45
            }
        },
        yaxis: {
            title: {
                text: 'Performance Score',
                style: {
                    color: '#667eea',
                    fontSize: '14px',
                    fontWeight: 600
                }
            },
            labels: {
                style: {
                    colors: '#6b7280'
                },
                formatter: function (val) {
                    return val + '%';
                }
            }
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + '%';
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 5
        }
    };

    var machineChart = new ApexCharts(document.querySelector("#machineChart"), machineOptions);
    machineChart.render();

    // Chart export functions
    window.exportChart = function(chartType) {
        if (chartType === 'production') {
            productionChart.dataURI().then((uri) => {
                const link = document.createElement('a');
                link.download = 'production-chart.png';
                link.href = uri;
                link.click();
            });
        } else if (chartType === 'achievement') {
            achievementChart.dataURI().then((uri) => {
                const link = document.createElement('a');
                link.download = 'achievement-chart.png';
                link.href = uri;
                link.click();
            });
        }
    };

    window.printChart = function(chartType) {
        if (chartType === 'production') {
            productionChart.dataURI().then((uri) => {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head><title>Production Chart</title></head>
                        <body style="margin:0; padding:20px; text-align:center;">
                            <h2>Production Performance Analysis</h2>
                            <img src="${uri}" style="max-width:100%; height:auto;">
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            });
        }
    };
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/daily/resources/views/dashboard.blade.php ENDPATH**/ ?>