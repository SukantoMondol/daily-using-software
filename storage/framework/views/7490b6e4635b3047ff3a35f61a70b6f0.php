<?php $__env->startSection('title', 'Add Production Report'); ?>
<?php $__env->startSection('page-title', 'Add Production Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <!-- Modern Hero Section -->
    <div class="hero-section mb-5">
        <div class="hero-background"></div>
        <div class="hero-content text-center position-relative">
            <div class="hero-icon mb-4">
                <i class="fas fa-chart-line"></i>
            </div>
            <h1 class="hero-title mb-3">Create Production Report</h1>
            <p class="hero-subtitle">Track your manufacturing performance with precision and insight</p>
            <div class="hero-decoration">
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
                <div class="decoration-circle"></div>
            </div>
        </div>
    </div>

    <!-- Main Form Container -->
    <div class="form-container">
        <?php if($errors->any()): ?>
            <div class="error-alert mb-4">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="error-content">
                    <h6>Please fix the following errors:</h6>
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('reports.store')); ?>" id="productionForm" class="modern-form">
            <?php echo csrf_field(); ?>
            
            <!-- Basic Information Card -->
            <div class="form-card mb-4">
                <div class="card-header">
                    <div class="header-icon" style="background: rgba(67, 97, 238, 0.1);">
                        <i class="fas fa-info-circle" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="header-content">
                        <h3>Basic Information</h3>
                        <p>Select machine and report details</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="section_id" class="form-label">
                                    <i class="fas fa-industry me-2"></i>Section
                                    <span class="required">*</span>
                                </label>
                                <select class="form-control" id="section_id" name="section_id" required>
                                    <option value="">Select Section</option>
                                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($section->id); ?>" <?php echo e(old('section_id') == $section->id ? 'selected' : ''); ?>>
                                            <?php echo e($section->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="machine_id" class="form-label">
                                    <i class="fas fa-cogs me-2"></i>Machine
                                    <span class="required">*</span>
                                </label>
                                <select class="form-control" id="machine_id" name="machine_id" required>
                                    <option value="">Select Machine</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="report_date" class="form-label">
                                    <i class="fas fa-calendar-alt me-2"></i>Report Date
                                    <span class="required">*</span>
                                </label>
                                <input type="date" class="form-control" id="report_date" name="report_date" value="<?php echo e(old('report_date', now()->format('Y-m-d'))); ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="shift" class="form-label">
                                    <i class="fas fa-clock me-2"></i>Shift
                                    <span class="required">*</span>
                                </label>
                                <select class="form-control" id="shift" name="shift" required>
                                    <option value="day" <?php echo e(old('shift') == 'day' ? 'selected' : ''); ?>>Day Shift</option>
                                    <option value="night" <?php echo e(old('shift') == 'night' ? 'selected' : ''); ?>>Night Shift</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Time Information Card -->
            <div class="form-card mb-4">
                <div class="card-header">
                    <div class="header-icon" style="background: rgba(67, 97, 238, 0.1);">
                        <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="header-content">
                        <h3>Time Information</h3>
                        <p>Enter time tracking data</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_available_days" class="form-label">
                                    <i class="fas fa-calendar-day me-2"></i>Available Days
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="total_available_days" name="total_available_days" value="<?php echo e(old('total_available_days', 1)); ?>" min="1" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_available_time" class="form-label">
                                    <i class="fas fa-hourglass-half me-2"></i>Available Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="total_available_time" placeholder="8:00" value="<?php echo e(old('total_available_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 8:30 for 8 hours 30 minutes)</div>
                                <input type="hidden" id="total_available_time_minutes" name="total_available_time_minutes" value="<?php echo e(old('total_available_time_minutes', 0)); ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_unplanned_time" class="form-label">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Unplanned Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="total_unplanned_time" placeholder="1:30" value="<?php echo e(old('total_unplanned_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 1:30 for 1 hour 30 minutes)</div>
                                <input type="hidden" id="total_unplanned_time_minutes" name="total_unplanned_time_minutes" value="<?php echo e(old('total_unplanned_time_minutes', 0)); ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="unplanned_percent" class="form-label">
                                    <i class="fas fa-percentage me-2"></i>Unplanned %
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="unplanned_percent" name="unplanned_percent" value="<?php echo e(old('unplanned_percent', 0)); ?>" min="0" max="100" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_planned_time" class="form-label">
                                    <i class="fas fa-tasks me-2"></i>Planned Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="total_planned_time" placeholder="6:30" value="<?php echo e(old('total_planned_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 6:30 for 6 hours 30 minutes)</div>
                                <input type="hidden" id="total_planned_time_minutes" name="total_planned_time_minutes" value="<?php echo e(old('total_planned_time_minutes', 0)); ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_mr_num" class="form-label">
                                    <i class="fas fa-list-ol me-2"></i>MR Count
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="total_mr_num" name="total_mr_num" value="<?php echo e(old('total_mr_num', 0)); ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="std_mr_time" class="form-label">
                                    <i class="fas fa-stopwatch me-2"></i>Std MR Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="std_mr_time" placeholder="0:30" value="<?php echo e(old('std_mr_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 0:30 for 30 minutes)</div>
                                <input type="hidden" id="std_mr_time_minutes" name="std_mr_time_minutes" value="<?php echo e(old('std_mr_time_minutes', 0)); ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="total_mr_time" class="form-label">
                                    <i class="fas fa-clock me-2"></i>Total MR Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="total_mr_time" placeholder="1:30" value="<?php echo e(old('total_mr_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 1:30 for 1 hour 30 minutes)</div>
                                <input type="hidden" id="total_mr_time_minutes" name="total_mr_time_minutes" value="<?php echo e(old('total_mr_time_minutes', 0)); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Production Information Card -->
            <div class="form-card mb-4">
                <div class="card-header">
                    <div class="header-icon" style="background: rgba(67, 97, 238, 0.1);">
                        <i class="fas fa-industry" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="header-content">
                        <h3>Production Information</h3>
                        <p>Enter production metrics and performance data</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="available_production_time" class="form-label">
                                    <i class="fas fa-play-circle me-2"></i>Production Time (HH:MM)
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="available_production_time" placeholder="6:00" value="<?php echo e(old('available_production_time')); ?>" required>
                                <div class="time-helper">Enter time in HH:MM format (e.g., 6:00 for 6 hours)</div>
                                <input type="hidden" id="available_production_time_minutes" name="available_production_time_minutes" value="<?php echo e(old('available_production_time_minutes', 0)); ?>">
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="production_time_percent" class="form-label">
                                    <i class="fas fa-chart-pie me-2"></i>Production Time %
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="production_time_percent" name="production_time_percent" value="<?php echo e(old('production_time_percent', 0)); ?>" min="0" max="100" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="uom_production" class="form-label">
                                    <i class="fas fa-tag me-2"></i>Production UOM
                                    <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="uom_production" name="uom_production" value="<?php echo e(old('uom_production', 'PCS')); ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="expected_production" class="form-label">
                                    <i class="fas fa-bullseye me-2"></i>Expected Production
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="expected_production" name="expected_production" value="<?php echo e(old('expected_production', 0)); ?>" min="0" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="production_qty" class="form-label">
                                    <i class="fas fa-boxes me-2"></i>Production Quantity
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                                    <input type="number" class="form-control" id="production_qty" name="production_qty" value="<?php echo e(old('production_qty', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="actual_production" class="form-label">
                                    <i class="fas fa-check-circle me-2"></i>Actual Production
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                    <input type="number" class="form-control" id="actual_production" name="actual_production" value="<?php echo e(old('actual_production', 0)); ?>" min="0" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="actual_hourly_speed" class="form-label">
                                    <i class="fas fa-tachometer-alt me-2"></i>Actual Hourly Speed
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-tachometer-alt"></i></span>
                                    <input type="number" class="form-control" id="actual_hourly_speed" name="actual_hourly_speed" value="<?php echo e(old('actual_hourly_speed', 0)); ?>" min="0" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="std_hourly_speed" class="form-label">
                                    <i class="fas fa-gauge-high me-2"></i>Std Hourly Speed
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-gauge-high"></i></span>
                                    <input type="number" class="form-control" id="std_hourly_speed" name="std_hourly_speed" value="<?php echo e(old('std_hourly_speed', 0)); ?>" min="0" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="achievement_percent" class="form-label">
                                    <i class="fas fa-trophy me-2"></i>Achievement %
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="achievement_percent" name="achievement_percent" value="<?php echo e(old('achievement_percent', 0)); ?>" min="0" max="1000" step="0.01" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manpower Information Card -->
            <div class="form-card mb-4">
                <div class="card-header">
                    <div class="header-icon" style="background: rgba(67, 97, 238, 0.1);">
                        <i class="fas fa-users" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="header-content">
                        <h3>Manpower Information</h3>
                        <p>Enter workforce and labor data</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="required_manpower" class="form-label">
                                    <i class="fas fa-user-check me-2"></i>Required Manpower
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="required_manpower" name="required_manpower" value="<?php echo e(old('required_manpower', 0)); ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="availe_manpower" class="form-label">
                                    <i class="fas fa-user me-2"></i>Available Manpower
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="number" class="form-control" id="availe_manpower" name="availe_manpower" value="<?php echo e(old('availe_manpower', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="direct_labor" class="form-label">
                                    <i class="fas fa-user-hard-hat me-2"></i>Direct Labor
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-hard-hat"></i></span>
                                    <input type="number" class="form-control" id="direct_labor" name="direct_labor" value="<?php echo e(old('direct_labor', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="availe_jpp_cpp" class="form-label">
                                    <i class="fas fa-user-tie me-2"></i>Available JPP/CPP
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <input type="number" class="form-control" id="availe_jpp_cpp" name="availe_jpp_cpp" value="<?php echo e(old('availe_jpp_cpp', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="availe_contract_labour" class="form-label">
                                    <i class="fas fa-handshake me-2"></i>Contract Labour
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-handshake"></i></span>
                                    <input type="number" class="form-control" id="availe_contract_labour" name="availe_contract_labour" value="<?php echo e(old('availe_contract_labour', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label for="indirect_labor" class="form-label">
                                    <i class="fas fa-user-cog me-2"></i>Indirect Labor
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-cog"></i></span>
                                    <input type="number" class="form-control" id="indirect_labor" name="indirect_labor" value="<?php echo e(old('indirect_labor', 0)); ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <label for="total_labour" class="form-label">
                                    <i class="fas fa-users-cog me-2"></i>Total Labour
                                    <span class="required">*</span>
                                </label>
                                <input type="number" class="form-control" id="total_labour" name="total_labour" value="<?php echo e(old('total_labour', 0)); ?>" min="0" required>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <label for="remarks" class="form-label">
                                    <i class="fas fa-comment-alt me-2"></i>Remarks
                                </label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter any additional notes or remarks..."><?php echo e(old('remarks')); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
                    <i class="fas fa-arrow-left me-2"></i>Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Production Report
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Modern Form Styles */
.hero-section {
    position: relative;
    padding: 4rem 0;
    margin-bottom: 3rem;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0.9;
}

.hero-background::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
}

.hero-icon {
    font-size: 4rem;
    color: #06b6d4;
    filter: drop-shadow(0 0 20px rgba(6, 182, 212, 0.5));
    animation: float 3s ease-in-out infinite;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
    background: linear-gradient(45deg, #ffffff, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    font-weight: 300;
}

.hero-decoration {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 200px;
    height: 200px;
    pointer-events: none;
}

.decoration-circle {
    position: absolute;
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: rotate 20s linear infinite;
}

.decoration-circle:nth-child(1) {
    width: 100px;
    height: 100px;
    top: 50px;
    left: 50px;
}

.decoration-circle:nth-child(2) {
    width: 150px;
    height: 150px;
    top: 25px;
    left: 25px;
    animation-direction: reverse;
}

.decoration-circle:nth-child(3) {
    width: 200px;
    height: 200px;
    top: 0;
    left: 0;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.form-container {
    max-width: 1200px;
    margin: 0 auto;
}

.form-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 2rem;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
    transition: all 0.3s ease;
}

.form-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    backdrop-filter: blur(10px);
}

.header-content h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
}

.header-content p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

.card-body {
    padding: 2.5rem;
}

.form-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.form-label {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.form-label i {
    color: #667eea;
    width: 16px;
}

.required {
    color: #ef4444;
    margin-left: 0.25rem;
}

.form-control {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e5e7eb;
    border-radius: 1rem;
    font-size: 1rem;
    font-weight: 500;
    background: rgba(255, 255, 255, 0.9);
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: rgba(255, 255, 255, 1);
    transform: translateY(-2px);
}

.form-control:hover {
    border-color: #9ca3af;
    transform: translateY(-1px);
}

/* Validation States */
.form-control.is-valid {
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-control.is-invalid {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

.field-feedback {
    display: flex;
    align-items: center;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.field-feedback.text-success {
    color: #10b981;
}

.field-feedback.text-danger {
    color: #ef4444;
}

/* Form Error Alert */
.form-error-alert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    backdrop-filter: blur(10px);
}

/* Input Group Focus State */
.input-group.focused {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
}

.input-group.focused .input-group-text {
    background: rgba(102, 126, 234, 0.1);
    border-color: #667eea;
    color: #667eea;
}

/* Loading State */
.btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

/* Success Message */
.success-message {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
    border-radius: 1rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    color: #10b981;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Time Input Helper */
.time-helper {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 0.25rem;
    font-style: italic;
}

.error-alert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 1rem;
    padding: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    backdrop-filter: blur(10px);
}

.error-icon {
    color: #ef4444;
    font-size: 1.5rem;
    margin-top: 0.25rem;
}

.error-content h6 {
    color: #ef4444;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.error-content ul {
    margin: 0;
    padding-left: 1.25rem;
    color: #ef4444;
}

.form-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 3rem;
    padding: 2rem;
}

.btn {
    padding: 1rem 2.5rem;
    border-radius: 1rem;
    font-weight: 600;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    box-shadow: 0 10px 25px rgba(107, 114, 128, 0.3);
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(107, 114, 128, 0.4);
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .card-header {
        padding: 1.5rem;
        flex-direction: column;
        text-align: center;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .form-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 300px;
    }
}

/* Animation for form cards */
.form-card {
    animation: slideInUp 0.6s ease-out;
}

.form-card:nth-child(1) { animation-delay: 0.1s; }
.form-card:nth-child(2) { animation-delay: 0.2s; }
.form-card:nth-child(3) { animation-delay: 0.3s; }
.form-card:nth-child(4) { animation-delay: 0.4s; }

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Section-Machine relationship
    const sectionSelect = document.getElementById('section_id');
    const machineSelect = document.getElementById('machine_id');
    
    sectionSelect.addEventListener('change', function() {
        const sectionId = this.value;
        machineSelect.innerHTML = '<option value="">Choose Machine</option>';
        
        if (sectionId) {
            fetch(`/machines?section_id=${sectionId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(response => {
                    console.log('Response from server:', response);
                    
                    // Handle the response format from DashboardController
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
                })
                .catch(error => {
                    console.error('Error fetching machines:', error);
                    machineSelect.innerHTML = '<option value="">Error loading machines</option>';
                });
        }
    });
    
    // Time conversion functions
    function timeToMinutes(timeStr) {
        if (!timeStr) return 0;
        const [hours, minutes] = timeStr.split(':').map(Number);
        return (hours || 0) * 60 + (minutes || 0);
    }
    
    function minutesToTime(minutes) {
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        return `${hours}:${mins.toString().padStart(2, '0')}`;
    }
    
    // Validate time format
    function validateTimeFormat(timeStr) {
        const timeRegex = /^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/;
        return timeRegex.test(timeStr);
    }
    
    // Auto-convert time fields with validation
    const timeFields = ['total_available_time', 'total_unplanned_time', 'total_planned_time', 'std_mr_time', 'total_mr_time', 'available_production_time'];
    
    timeFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const hiddenField = document.getElementById(fieldId + '_minutes');
        
        if (field && hiddenField) {
            field.addEventListener('input', function() {
                const timeValue = this.value.trim();
                
                // Clear previous validation
                this.classList.remove('is-invalid', 'is-valid');
                
                if (timeValue === '') {
                    hiddenField.value = 0;
                    return;
                }
                
                if (validateTimeFormat(timeValue)) {
                    const minutes = timeToMinutes(timeValue);
                    hiddenField.value = minutes;
                    this.classList.add('is-valid');
                    
                    // Show success feedback
                    showFieldFeedback(this, 'Time format is correct', 'success');
                } else {
                    this.classList.add('is-invalid');
                    hiddenField.value = 0;
                    
                    // Show error feedback
                    showFieldFeedback(this, 'Please enter time in HH:MM format (e.g., 8:30)', 'error');
                }
            });
            
            // Validate on blur
            field.addEventListener('blur', function() {
                if (this.value && !validateTimeFormat(this.value)) {
                    this.classList.add('is-invalid');
                    showFieldFeedback(this, 'Please enter time in HH:MM format (e.g., 8:30)', 'error');
                }
            });
        }
    });
    
    // Show field feedback
    function showFieldFeedback(field, message, type) {
        // Remove existing feedback
        const existingFeedback = field.parentNode.querySelector('.field-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }
        
        // Create feedback element
        const feedback = document.createElement('div');
        feedback.className = `field-feedback ${type === 'error' ? 'text-danger' : 'text-success'}`;
        feedback.style.fontSize = '0.875rem';
        feedback.style.marginTop = '0.25rem';
        feedback.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-1"></i>${message}`;
        
        field.parentNode.appendChild(feedback);
        
        // Auto-remove success feedback after 3 seconds
        if (type === 'success') {
            setTimeout(() => {
                if (feedback.parentNode) {
                    feedback.remove();
                }
            }, 3000);
        }
    }
    
    // Auto-calculate percentages
    const availableTimeField = document.getElementById('total_available_time');
    const unplannedTimeField = document.getElementById('total_unplanned_time');
    const unplannedPercentField = document.getElementById('unplanned_percent');
    
    function calculateUnplannedPercent() {
        const availableMinutes = timeToMinutes(availableTimeField.value);
        const unplannedMinutes = timeToMinutes(unplannedTimeField.value);
        
        if (availableMinutes > 0) {
            const percent = (unplannedMinutes / availableMinutes) * 100;
            unplannedPercentField.value = percent.toFixed(2);
        }
    }
    
    if (availableTimeField && unplannedTimeField && unplannedPercentField) {
        availableTimeField.addEventListener('input', calculateUnplannedPercent);
        unplannedTimeField.addEventListener('input', calculateUnplannedPercent);
    }
    
    // Form validation before submit
    const form = document.getElementById('productionForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const errors = [];
            
            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    errors.push(`${field.previousElementSibling?.textContent?.replace('*', '').trim()} is required`);
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Validate time fields
            timeFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && field.value && !validateTimeFormat(field.value)) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    errors.push(`${field.previousElementSibling?.textContent?.replace('*', '').trim()} must be in HH:MM format`);
                }
            });
            
            // Validate machine selection
            const machineSelect = document.getElementById('machine_id');
            if (machineSelect && !machineSelect.value) {
                machineSelect.classList.add('is-invalid');
                isValid = false;
                errors.push('Please select a machine');
            }
            
            if (!isValid) {
                e.preventDefault();
                showFormErrors(errors);
                return false;
            }
            
            // Show loading state
            showLoadingState();
        });
    }
    
    // Show form errors
    function showFormErrors(errors) {
        // Remove existing error alert
        const existingAlert = document.querySelector('.form-error-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Create error alert
        const errorAlert = document.createElement('div');
        errorAlert.className = 'form-error-alert alert alert-danger';
        errorAlert.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        ${errors.map(error => `<li>${error}</li>`).join('')}
                    </ul>
                </div>
            </div>
        `;
        
        // Insert at the top of the form
        const formContainer = document.querySelector('.form-container');
        formContainer.insertBefore(errorAlert, formContainer.firstChild);
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    // Show loading state
    function showLoadingState() {
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        
        // Re-enable after 10 seconds (fallback)
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    }
    
    // Add input group styling for better UX
    const inputGroups = document.querySelectorAll('.input-group');
    inputGroups.forEach(group => {
        const input = group.querySelector('.form-control');
        if (input) {
            input.addEventListener('focus', function() {
                group.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                group.classList.remove('focused');
            });
        }
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/daily/resources/views/reports/create.blade.php ENDPATH**/ ?>