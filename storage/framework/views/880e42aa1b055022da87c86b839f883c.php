<?php $__env->startSection('title', 'Production Reports'); ?>
<?php $__env->startSection('page-title', 'Production Reports'); ?>

<?php $__env->startSection('content'); ?>
<!-- Filters -->
<div class="filter-card mb-4">
    <div class="d-flex align-items-center mb-3">
        <div class="rounded-circle p-2 me-3" style="background: rgba(67, 97, 238, 0.1);">
            <i class="fas fa-filter" style="color: var(--primary-color);"></i>
        </div>
        <h5 class="mb-0">Filter Reports</h5>
    </div>
    <form method="GET" action="<?php echo e(route('reports.index')); ?>">
        <div class="row g-3">
            <div class="col-lg-2 col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo e($startDate ?? ''); ?>">
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo e($endDate ?? ''); ?>">
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4">
                <label for="shift" class="form-label">Shift</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                    <select class="form-select" id="shift" name="shift">
                        <option value="all" <?php echo e(($shift ?? '') == 'all' ? 'selected' : ''); ?>>All Shifts</option>
                        <option value="day" <?php echo e(($shift ?? '') == 'day' ? 'selected' : ''); ?>>Day Shift</option>
                        <option value="night" <?php echo e(($shift ?? '') == 'night' ? 'selected' : ''); ?>>Night Shift</option>
                    </select>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4">
                <label for="section_id" class="form-label">Section</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-industry"></i></span>
                    <select class="form-select" id="section_id" name="section_id">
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
                <label for="machine_id" class="form-label">Machine</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-cogs"></i></span>
                    <select class="form-select" id="machine_id" name="machine_id">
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
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Apply Filters
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Reports Table -->
<div class="table-card mt-4">
    <div class="d-flex align-items-center mb-3">
        <div class="rounded-circle p-2 me-3" style="background: rgba(67, 97, 238, 0.1);">
            <i class="fas fa-table" style="color: var(--primary-color);"></i>
        </div>
        <h5 class="mb-0">Production Reports</h5>
        <div class="ms-auto">
            <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Report
            </a>
            <a href="<?php echo e(route('reports.export', request()->query())); ?>" class="btn btn-success ms-2">
                <i class="fas fa-download me-2"></i>Export CSV
            </a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover" id="reports-table">
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Machine</th>
                    <th>Date</th>
                    <th>Shift</th>
                    <th>Available Time</th>
                    <th>Unplanned %</th>
                    <th>Expected Production</th>
                    <th>Actual Production</th>
                    <th>Achievement</th>
                    <th>Manpower</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span class="badge bg-secondary"><?php echo e($report->machine->section->name); ?></span>
                    </td>
                    <td>
                        <strong><?php echo e($report->machine->name); ?></strong>
                    </td>
                    <td><?php echo e($report->report_date->format('d M Y')); ?></td>
                    <td>
                        <span class="badge <?php echo e($report->shift == 'day' ? 'bg-warning' : 'bg-dark'); ?>">
                            <?php echo e(ucfirst($report->shift)); ?>

                        </span>
                    </td>
                    <td><?php echo e($report->formatted_total_available_time); ?></td>
                    <td>
                        <span class="badge <?php echo e($report->unplanned_percent > 50 ? 'bg-danger' : ($report->unplanned_percent > 25 ? 'bg-warning' : 'bg-success')); ?>">
                            <?php echo e($report->unplanned_percent); ?>%
                        </span>
                    </td>
                    <td><?php echo e(number_format($report->expected_production, 0)); ?></td>
                    <td><?php echo e(number_format($report->actual_production, 0)); ?></td>
                    <td>
                        <span class="badge achievement-<?php echo e($report->achievement_status); ?>">
                            <?php echo e($report->achievement_percent); ?>%
                        </span>
                    </td>
                    <td><?php echo e($report->total_labour); ?></td>
                    <td>
                        <div class="d-flex">
                            <a href="<?php echo e(route('reports.edit', $report)); ?>" class="btn btn-sm btn-warning me-2" data-bs-toggle="tooltip" title="Edit Report">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('reports.destroy', $report)); ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this report?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Delete Report">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="11" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-3">No reports found</p>
                            <a href="<?php echo e(route('reports.create')); ?>" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Report
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-end align-items-center mt-3">
        <?php echo e($reports->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Dynamic machine loading based on section
    document.getElementById('section_id').addEventListener('change', function() {
        const sectionId = this.value;
        const machineSelect = document.getElementById('machine_id');
        
        // Clear existing options
        machineSelect.innerHTML = '<option value="all">All Machines</option>';
        
        if (sectionId !== 'all') {
            fetch(`/machines?section_id=${sectionId}`)
                .then(response => response.json())
                .then(machines => {
                    machines.forEach(machine => {
                        const option = document.createElement('option');
                        option.value = machine.id;
                        option.textContent = machine.name;
                        machineSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading machines:', error));
        }
    });

    // Initialize DataTables
    $(document).ready(function() {
        $('#reportsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[2, 'desc']], // Sort by date descending
            columnDefs: [
                { orderable: false, targets: -1 } // Disable sorting on actions column
            ]
        });
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/daily/resources/views/reports/index.blade.php ENDPATH**/ ?>