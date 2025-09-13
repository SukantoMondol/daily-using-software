<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Production Dashboard'); ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Chart.js Datalabels Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a0ca3;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --danger-color: #7209b7;
            --info-color: #4895ef;
            --sidebar-width: 280px;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-success: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
            --gradient-warning: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
            --gradient-danger: linear-gradient(135deg, #7209b7 0%, #560bad 100%);
            --gradient-sidebar: linear-gradient(180deg, #3a0ca3 0%, #4361ee 100%);
            --gradient-hero: linear-gradient(135deg, #3a0ca3 0%, #4361ee 50%, #4895ef 100%);
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 16px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 12px 24px rgba(0, 0, 0, 0.15);
            --border-radius-sm: 0.5rem;
            --border-radius-md: 1rem;
            --border-radius-lg: 1.5rem;
            --border-radius-xl: 2rem;
            --transition-speed: 0.3s;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #212529;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--gradient-sidebar);
            color: white;
            z-index: 1000;
            overflow-y: auto;
            transition: all var(--transition-speed) ease;
            box-shadow: var(--shadow-xl);
            border-radius: 0 var(--border-radius-lg) var(--border-radius-lg) 0;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.25rem;
            transition: opacity var(--transition-speed) ease;
            color: white;
            text-align: center;
        }

        .sidebar.collapsed .sidebar-header h4 {
            opacity: 0;
            width: 0;
            height: 0;
            overflow: hidden;
        }

        .sidebar-nav {
            padding: 1.5rem 0;
        }

        .nav-item {
            margin: 0.75rem 1rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            padding: 1rem 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all var(--transition-speed) ease;
            border-radius: var(--border-radius-md);
            font-weight: 500;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 0 rgba(255, 255, 255, 0);
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0;
            transition: opacity var(--transition-speed) ease;
            border-radius: var(--border-radius-md);
        }

        .nav-link:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .nav-link:hover::before {
            opacity: 1;
        }

        .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .nav-link.active::before {
            opacity: 1;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link i {
            width: 24px;
            margin-right: 1rem;
            text-align: center;
            font-size: 1.1rem;
            transition: transform var(--transition-speed) ease;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        .sidebar.collapsed .nav-link span {
            opacity: 0;
            width: 0;
            height: 0;
            overflow: hidden;
        }

        .nav-dropdown {
            background-color: rgba(0, 0, 0, 0.1);
            margin-left: 1rem;
            border-radius: var(--border-radius-sm);
        }

        .nav-dropdown .nav-link {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left var(--transition-speed) ease;
            background: transparent;
            padding: 1.5rem;
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        .top-navbar {
            background: white;
            box-shadow: var(--shadow-md);
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border-radius: var(--border-radius-lg);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .content-wrapper {
            padding: 1.5rem;
        }

        .kpi-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-lg) 0 0 var(--border-radius-lg);
        }

        .kpi-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(67, 97, 238, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity var(--transition-speed) ease;
        }

        .kpi-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .kpi-card:hover::after {
            opacity: 1;
        }

        .kpi-card.success::before {
            background: var(--gradient-success);
        }

        .kpi-card.success::after {
            background: radial-gradient(circle, rgba(76, 201, 240, 0.1) 0%, transparent 70%);
        }

        .kpi-card.warning::before {
            background: var(--gradient-warning);
        }

        .kpi-card.warning::after {
            background: radial-gradient(circle, rgba(247, 37, 133, 0.1) 0%, transparent 70%);
        }

        .kpi-card.danger::before {
            background: var(--gradient-danger);
        }

        .kpi-card.danger::after {
            background: radial-gradient(circle, rgba(114, 9, 183, 0.1) 0%, transparent 70%);
        }

        .kpi-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            line-height: 1;
            margin-bottom: 0.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .kpi-label {
            color: #6c757d;
            font-size: 0.95rem;
            font-weight: 500;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .filter-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
        }

        .table-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-card .card-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .achievement-excellent {
            background-color: var(--success-color) !important;
            color: white !important;
        }

        .achievement-good {
            background-color: var(--info-color) !important;
            color: white !important;
        }

        .achievement-poor {
            background-color: var(--warning-color) !important;
            color: white !important;
        }
        
        /* Excel-style table styling */
        .excel-style-table {
            border: 1px solid #ddd;
        }
        
        .excel-style-table .table {
            margin-bottom: 0;
            border-collapse: collapse;
        }
        
        .excel-style-table th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            font-weight: 600;
            padding: 8px;
            vertical-align: middle;
            white-space: nowrap;
        }
        
        .excel-style-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            vertical-align: middle;
        }
        
        .excel-style-table tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }
        
        .excel-style-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        
        .excel-cell {
            display: inline-block;
            width: 100%;
            text-align: center;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .excel-cell-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .excel-cell-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .excel-cell-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .excel-cell-high {
            background-color: #d4edda;
            color: #155724;
        }
        
        .excel-cell-medium {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .excel-cell-low {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        /* DataTables Excel styling */
        .excel-table-top,
        .excel-table-bottom {
            padding: 0.75rem 1.25rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid #ddd;
        }
        
        .excel-table-bottom {
            border-top: 1px solid #ddd;
            border-bottom: none;
        }
        
        div.dataTables_length select {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
            background-color: white;
        }
        
        div.dataTables_filter input {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
            background-color: white;
        }
        
        div.dataTables_info {
            padding-top: 0.5rem !important;
        }
        
        div.dataTables_paginate .paginate_button {
            padding: 0.375rem 0.75rem;
            margin-left: 2px;
            border: 1px solid #ddd !important;
            border-radius: 4px;
            background-color: white !important;
        }
        
        div.dataTables_paginate .paginate_button.current {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: white !important;
        }
        
        div.dataTables_paginate .paginate_button:hover {
            background-color: #e9ecef !important;
            border-color: #ddd !important;
            color: #212529 !important;
        }

        .btn-toggle-sidebar {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.2rem;
            transition: transform var(--transition-speed) ease;
        }

        .btn-toggle-sidebar:hover {
            transform: scale(1.1);
        }

        .chart-container {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
            height: 100%;
        }

        /* Modern Chart Container Styles */
        .modern-chart-container {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
            backdrop-filter: blur(20px);
            border-radius: 2rem;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .modern-chart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #667eea 100%);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }

        .modern-chart-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .chart-title-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .chart-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .chart-icon.success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .chart-icon.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
        }

        .chart-icon.info {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            box-shadow: 0 10px 25px rgba(6, 182, 212, 0.3);
        }

        .chart-title-content h5 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: #1f2937;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .chart-subtitle {
            margin: 0;
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .chart-actions {
            display: flex;
            gap: 0.5rem;
        }

        .chart-actions .btn {
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .chart-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .apex-chart {
            position: relative;
            z-index: 1;
        }

        /* Chart Animation */
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Responsive Chart Styling */
        @media (max-width: 768px) {
            .modern-chart-container {
                padding: 1.5rem;
                border-radius: 1.5rem;
            }

            .chart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .chart-title-section {
                width: 100%;
            }

            .chart-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .chart-icon {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .chart-title-content h5 {
                font-size: 1.125rem;
            }
        }

        .btn {
            border-radius: var(--border-radius-md);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all var(--transition-speed) ease;
            border: none;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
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

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-success {
            background: var(--gradient-success);
            color: white;
        }

        .btn-warning {
            background: var(--gradient-warning);
            color: white;
        }

        .btn-danger {
            background: var(--gradient-danger);
            color: white;
        }

        .form-control, .form-select {
            border-radius: 1rem;
            border: 2px solid #e2e8f0;
            padding: 1rem 1.25rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
            background: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-wrapper {
                padding: 0 1rem 1rem;
            }
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-chart-line me-2"></i><span>Production Dashboard</span></h4>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                        <i class="fas fa-file-alt"></i>
                        <span>Reports</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('reports.create')); ?>">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Report</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="collapse" data-bs-target="#sectionsMenu">
                        <i class="fas fa-cogs"></i>
                        <span>Sections</span>
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse" id="sectionsMenu">
                        <div class="nav-dropdown">
                            <?php if(isset($sections)): ?>
                                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a class="nav-link" href="<?php echo e(route('dashboard', ['section_id' => $section->id])); ?>">
                                        <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                        <span><?php echo e($section->name); ?></span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn-toggle-sidebar me-3" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h5>
            </div>
            <div>
                <span class="text-muted"><?php echo e(now()->format('M d, Y')); ?></span>
            </div>
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Bootstrap 5.5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Sidebar toggle functionality
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile sidebar toggle
        if (window.innerWidth <= 768) {
            document.getElementById('toggleSidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('show');
            });
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/daily/resources/views/layouts/app.blade.php ENDPATH**/ ?>