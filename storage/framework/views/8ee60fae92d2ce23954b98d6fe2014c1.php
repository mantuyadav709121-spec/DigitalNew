<?php
    function countTotalSubordinates($subordinates) {
        $total = $subordinates->count();
        foreach ($subordinates as $subordinateData) {
            $nestedSubs = $subordinateData['nested_subordinates'];
            if ($nestedSubs->count() > 0) {
                $total += countTotalSubordinates($nestedSubs);
            }
        }
        return $total;
    }

    function renderNestedSubordinates($nestedSubordinates, $level = 1) {
        $html = '';
        $colors = ['bg-warning', 'bg-info', 'bg-success', 'bg-primary', 'bg-secondary', 'bg-dark'];
        $currentColor = $colors[($level - 1) % count($colors)];
        
        foreach ($nestedSubordinates as $subordinateData) {
            $subordinateAssignment = $subordinateData['assignment'];
            $nestedSubs = $subordinateData['nested_subordinates'];
            $hasNestedSubs = $nestedSubs->count() > 0;
            
            $html .= '<div class="nested-subordinate-level-' . $level . ' mb-2">';
            $html .= '<div class="node-subordinate ' . $currentColor . ' text-white rounded-2 p-2 shadow-sm ms-' . ($level * 2) . '" data-employee-id="' . $subordinateAssignment->employee->id . '">';
            $html .= '<div class="d-flex justify-content-between align-items-start">';
            $html .= '<div class="d-flex align-items-center flex-grow-1">';
            
            if ($hasNestedSubs) {
                $html .= '<button class="btn btn-sm btn-light me-2 toggle-btn" onclick="toggleEmployee(' . $subordinateAssignment->employee->id . ', event)">';
                $html .= '<i class="fas fa-chevron-down"></i>';
                $html .= '</button>';
            } else {
                $html .= '<div class="me-2" style="width: 32px;"></div>';
            }
            
            $html .= '<div class="subordinate-avatar me-2">';
            $html .= '<i class="fas fa-user text-white"></i>';
            $html .= '</div>';
            $html .= '<div class="flex-grow-1">';
            $html .= '<h6 class="mb-1 fw-bold text-white">' . ($subordinateAssignment->employee->name ?? 'N/A') . '</h6>';
            $html .= '<p class="mb-1 small opacity-75">';
            $html .= 'ID: ' . ($subordinateAssignment->employee->employee->employee_id ?? 'N/A');
            $html .= '</p>';
            $html .= '<p class="mb-0 small opacity-75">';
            $html .= '<i class="fas fa-briefcase me-1"></i>';
            $html .= ($subordinateAssignment->post->user ?? 'N/A');
            $html .= '</p>';
            $html .= '</div>';
            $html .= '</div>';
            
            $html .= '<div class="text-end">';
            if ($hasNestedSubs) {
                $html .= '<span class="badge bg-light text-dark">';
                $html .= $nestedSubs->count() . ' More';
                $html .= '</span>';
            }
            $html .= '<small class="opacity-75 d-block">';
            $html .= ($subordinateAssignment->group->name ?? 'N/A');
            $html .= '</small>';
            $html .= '</div>';
            $html .= '</div>';
            
            if ($hasNestedSubs) {
                $html .= '<div class="node-children mt-2" id="employee-' . $subordinateAssignment->employee->id . '" style="display: none;">';
                $html .= renderNestedSubordinates($nestedSubs, $level + 1);
                $html .= '</div>';
            }
            
            $html .= '</div>';
            $html .= '</div>';
        }
        
        return $html;
    }

    function renderCardNestedSubordinates($nestedSubordinates, $level = 1) {
        $html = '';
        $colors = ['bg-warning', 'bg-info', 'bg-success', 'bg-primary', 'bg-secondary', 'bg-dark'];
        $currentColor = $colors[($level - 1) % count($colors)];
        
        foreach ($nestedSubordinates as $subordinateData) {
            $subordinateAssignment = $subordinateData['assignment'];
            $nestedSubs = $subordinateData['nested_subordinates'];
            $hasNestedSubs = $nestedSubs->count() > 0;
            
            $html .= '<div class="nested-subordinate-item p-2 mb-1 ' . $currentColor . ' text-white rounded-2 ms-' . ($level * 2) . '" data-employee-id="' . $subordinateAssignment->employee->id . '">';
            $html .= '<div class="d-flex justify-content-between align-items-start">';
            $html .= '<div class="flex-grow-1">';
            $html .= '<div class="fw-bold" style="font-size: 0.8rem;">' . ($subordinateAssignment->employee->name ?? 'N/A') . '</div>';
            $html .= '<div class="text-muted" style="font-size: 0.7rem;">';
            $html .= '<i class="fas fa-briefcase me-1"></i>';
            $html .= ($subordinateAssignment->post->user ?? 'N/A');
            $html .= '</div>';
            if ($hasNestedSubs) {
                $html .= '<div class="text-info" style="font-size: 0.65rem;">';
                $html .= '<i class="fas fa-users me-1"></i>';
                $html .= countTotalSubordinates($nestedSubs) . ' more subordinates';
                $html .= '</div>';
            }
            $html .= '</div>';
            
            if ($hasNestedSubs) {
                $html .= '<button class="btn btn-sm btn-outline-light ms-1" onclick="toggleEmployeeCard(' . $subordinateAssignment->employee->id . ', event)">';
                $html .= '<i class="fas fa-chevron-down"></i>';
                $html .= '</button>';
            }
            $html .= '</div>';
            
            if ($hasNestedSubs) {
                $html .= '<div class="nested-subordinates mt-1" id="card-employee-' . $subordinateAssignment->employee->id . '" style="display: none;">';
                $html .= renderCardNestedSubordinates($nestedSubs, $level + 1);
                $html .= '</div>';
            }
            
            $html .= '</div>';
        }
        
        return $html;
    }
?>



<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 mt-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1 text-primary">
                        <i class="fas fa-sitemap me-3"></i>Organizational Hierarchy
                    </h1>
                    <p class="text-muted mb-0">Interactive organizational structure with real-time insights</p>
                </div>
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary" onclick="toggleView('tree')">
                        <i class="fas fa-project-diagram me-2"></i>Tree View
                    </button>
                    <button class="btn btn-outline-success" onclick="toggleView('cards')">
                        <i class="fas fa-th-large me-2"></i>Card View
                    </button>
                    <button class="btn btn-outline-info" onclick="exportHierarchy()">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Statistics Dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-primary text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_groups']); ?></h3>
                                        <p class="mb-0 opacity-75 text-dark">Groups</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-layer-group fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-success text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_posts']); ?></h3>
                                        <p class="mb-0 opacity-75">Posts</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-briefcase fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-info text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_assignments']); ?></h3>
                                        <p class="mb-0 opacity-75">Assignments</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-check fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-warning text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_manager_assignments']); ?></h3>
                                        <p class="mb-0 opacity-75">Managers</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-tie fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-danger text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_employees']); ?></h3>
                                        <p class="mb-0 opacity-75">Employees</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <div class="stat-card bg-gradient-secondary text-white rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold"><?php echo e($stats['total_locations']); ?></h3>
                                        <p class="mb-0 opacity-75">Locations</p>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-map-marker-alt fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Hierarchy Views -->
    <div class="row">
        <!-- Tree View -->
        <div class="col-12" id="treeView">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-project-diagram me-2"></i>Organizational Tree Structure
                        </h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-light" onclick="expandAll()">
                                <i class="fas fa-expand-arrows-alt me-1"></i>Expand All
                            </button>
                            <button class="btn btn-light" onclick="collapseAll()">
                                <i class="fas fa-compress-arrows-alt me-1"></i>Collapse All
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <?php if($groups->count() > 0): ?>
                        <div class="hierarchy-tree">
                            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="tree-node mb-3">
                                <div class="node-group" data-group-id="<?php echo e($group->id); ?>">
                                    <div class="node-content bg-primary text-white rounded-3 p-3 shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <button class="btn btn-sm btn-light me-3 toggle-btn" onclick="toggleNode(<?php echo e($group->id); ?>)">
                                                    <i class="fas fa-chevron-down"></i>
                                                </button>
                                                <div class="node-icon me-3">
                                                    <i class="fas fa-layer-group fa-2x"></i>
                                                </div>
                                                <div>
                                                    <h5 class="mb-1 fw-bold text-white"><?php echo e($group->name); ?></h5>
                                                    <p class="mb-0 opacity-75">Group ID: <?php echo e($group->group_id); ?></p>
                                                </div>
                                            </div>
                                            <div class="node-stats">
                                                <span class="badge bg-light text-dark me-2">
                                                    <?php echo e($group->posts->count()); ?> Posts
                                                </span>
                                                <span class="badge bg-light text-dark">
                                                    <?php echo e($group->posts->sum(function($post) { return $post->assignments->where('unassigned_at', null)->count(); })); ?> Active
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Posts Container -->
                                    <div class="node-children mt-3" id="group-<?php echo e($group->id); ?>" style="display: none;">
                                        <?php if($group->posts->count() > 0): ?>
                                            <?php $__currentLoopData = $group->posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="tree-node ms-4 mb-3">
                                                <div class="node-post text-white" data-post-id="<?php echo e($post->id); ?>">
                                                    <div class="node-content bg-success text-white rounded-3 p-3 shadow-sm">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-sm btn-light me-3 toggle-btn" onclick="togglePost(<?php echo e($post->id); ?>)">
                                                                    <i class="fas fa-chevron-down"></i>
                                                                </button>
                                                                <div class="node-icon me-3">
                                                                    <i class="fas fa-briefcase fa-2x"></i>
                                                                </div>
                                                                <div>
                                                                    <h6 class="mb-1 fw-bold text-white"><?php echo e($post->user); ?></h6>
                                                                    <?php if($post->description): ?>
                                                                        <p class="mb-0 opacity-75"><?php echo e($post->description); ?></p>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                            <div class="node-stats">
                                                                <span class="badge bg-light text-dark">
                                                                    <?php echo e($post->assignments->where('unassigned_at', null)->count()); ?> Employees
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Employees Container -->
                                                    <div class="node-children mt-3" id="post-<?php echo e($post->id); ?>" style="display: none;">
                                                        <?php
                                                            $activeAssignments = $post->assignments->where('unassigned_at', null);
                                                        ?>
                                                        
                                                        <?php if($activeAssignments->count() > 0): ?>
                                                            <div class="row g-3">
                                                                <?php $__currentLoopData = $activeAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <div class="col-md-6 col-lg-4">
                                                                    <div class="node-employee bg-info text-white rounded-3 p-3 shadow-sm" data-employee-id="<?php echo e($assignment->employee->id ?? 0); ?>">
                                                                        <div class="d-flex justify-content-between align-items-start">
                                                                            <div class="d-flex align-items-center flex-grow-1">
                                                                                <?php
                                                                                    $hasSubordinates = isset($employeesWithSubordinates[$assignment->employee->id]) && $employeesWithSubordinates[$assignment->employee->id]['subordinates']->count() > 0;
                                                                                ?>
                                                                                <?php if($hasSubordinates): ?>
                                                                                    <button class="btn btn-sm btn-light me-3 toggle-btn" onclick="toggleEmployee(<?php echo e($assignment->employee->id); ?>, event)">
                                                                                        <i class="fas fa-chevron-down"></i>
                                                                                    </button>
                                                                                <?php else: ?>
                                                                                    <div class="me-3" style="width: 32px;"></div>
                                                                                <?php endif; ?>
                                                                                <div class="employee-avatar me-3">
                                                                                    <i class="fas fa-user fa-2x"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h6 class="mb-1 fw-bold text-white"><?php echo e($assignment->employee->name ?? 'N/A'); ?></h6>
                                                                                    <p class="mb-1 small opacity-75">
                                                                                        ID: <?php echo e($assignment->employee->employee->employee_id ?? 'N/A'); ?>

                                                                                    </p>
                                                                                    <p class="mb-0 small opacity-75">
                                                                                        <i class="fas fa-map-marker-alt me-1"></i>
                                                                                        <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <?php if($hasSubordinates): ?>
                                                                                <div class="text-end">
                                                                                    <span class="badge bg-light text-dark">
                                                                                        <?php echo e(countTotalSubordinates($employeesWithSubordinates[$assignment->employee->id]['subordinates'])); ?> Total Subordinates
                                                                                    </span>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        
                                                                        <!-- Subordinates Container -->
                                                                        <?php if($hasSubordinates): ?>
                                                                            <div class="node-children mt-3" id="employee-<?php echo e($assignment->employee->id); ?>" style="display: none;">
                                                                                <div class="subordinates-section">
                                                                                    <h6 class="text-white mb-3">
                                                                                        <i class="fas fa-users me-2"></i>Managed Employees
                                                                                    </h6>
                                                                                    <div class="row g-2">
                                                                                        <?php $__currentLoopData = $employeesWithSubordinates[$assignment->employee->id]['subordinates']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subordinateData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                            <?php
                                                                                                $subordinateAssignment = $subordinateData['assignment'];
                                                                                                $nestedSubordinates = $subordinateData['nested_subordinates'];
                                                                                                $hasNestedSubordinates = $nestedSubordinates->count() > 0;
                                                                                            ?>
                                                                                            <div class="col-12">
                                                                                                <div class="node-subordinate bg-warning text-dark rounded-2 p-2 shadow-sm" data-employee-id="<?php echo e($subordinateAssignment->employee->id); ?>">
                                                                                                    <div class="d-flex justify-content-between align-items-start">
                                                                                                        <div class="d-flex align-items-center flex-grow-1">
                                                                                                            <?php if($hasNestedSubordinates): ?>
                                                                                                                <button class="btn btn-sm btn-dark me-2 toggle-btn" onclick="toggleEmployee(<?php echo e($subordinateAssignment->employee->id); ?>, event)">
                                                                                                                    <i class="fas fa-chevron-down"></i>
                                                                                                                </button>
                                                                                                            <?php else: ?>
                                                                                                                <div class="me-2" style="width: 32px;"></div>
                                                                                                            <?php endif; ?>
                                                                                                            <div class="subordinate-avatar me-2">
                                                                                                                <i class="fas fa-user text-warning"></i>
                                                                                                            </div>
                                                                                                            <div class="flex-grow-1">
                                                                                                                <h6 class="mb-1 fw-bold text-dark"><?php echo e($subordinateAssignment->employee->name ?? 'N/A'); ?></h6>
                                                                                                                <p class="mb-1 small text-muted">
                                                                                                                    ID: <?php echo e($subordinateAssignment->employee->employee->employee_id ?? 'N/A'); ?>

                                                                                                                </p>
                                                                                                                <p class="mb-0 small text-muted">
                                                                                                                    <i class="fas fa-briefcase me-1"></i>
                                                                                                                    <?php echo e($subordinateAssignment->post->user ?? 'N/A'); ?>

                                                                                                                </p>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="text-end">
                                                                                                            <?php if($hasNestedSubordinates): ?>
                                                                                                                <span class="badge bg-dark text-white">
                                                                                                                    <?php echo e($nestedSubordinates->count()); ?> More
                                                                                                                </span>
                                                                                                            <?php endif; ?>
                                                                                                            <small class="text-muted d-block">
                                                                                                                <?php echo e($subordinateAssignment->group->name ?? 'N/A'); ?>

                                                                                                            </small>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    
                                                                                                    <!-- Nested Subordinates -->
                                                                                                    <?php if($hasNestedSubordinates): ?>
                                                                                                        <div class="node-children mt-2" id="employee-<?php echo e($subordinateAssignment->employee->id); ?>" style="display: none;">
                                                                                                            <?php echo renderNestedSubordinates($nestedSubordinates, 1); ?>

                                                                                                        </div>
                                                                                                    <?php endif; ?>
                                                                                                </div>
                                                                                            </div>
                                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="text-center text-muted py-4">
                                                                <i class="fas fa-user-slash fa-3x mb-3"></i>
                                                                <h6>No Active Assignments</h6>
                                                                <p class="small">This post has no assigned employees</p>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <div class="text-center text-muted py-4 ms-4">
                                                <i class="fas fa-briefcase fa-3x mb-3"></i>
                                                <h6>No Posts Created</h6>
                                                <p class="small">This group has no posts yet</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-layer-group fa-4x text-muted mb-4"></i>
                                <h4 class="text-muted mb-3">No Organizational Structure</h4>
                                <p class="text-muted mb-4">Start building your organizational hierarchy by creating groups and posts.</p>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('groups.index')); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Group
                                    </a>
                                    <a href="<?php echo e(route('create_post.index')); ?>" class="btn btn-success">
                                        <i class="fas fa-briefcase me-2"></i>Create Post
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Card View (Hidden by default) -->
        <div class="col-12" id="cardView" style="display: none;">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-th-large me-2"></i>Card View - Organizational Structure
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php if($groups->count() > 0): ?>
                        <div class="row g-4">
                            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-6 col-xl-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-header bg-primary text-white">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1 fw-bold"><?php echo e($group->name); ?></h6>
                                                <small class="opacity-75">ID: <?php echo e($group->group_id); ?></small>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark"><?php echo e($group->posts->count()); ?> Posts</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <?php if($group->posts->count() > 0): ?>
                                            <?php $__currentLoopData = $group->posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="post-card mb-3 p-3 bg-light rounded-3">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <h6 class="mb-1 text-success fw-bold">
                                                        <i class="fas fa-briefcase me-2"></i><?php echo e($post->user); ?>

                                                    </h6>
                                                    <span class="badge bg-success">
                                                        <?php echo e($post->assignments->where('unassigned_at', null)->count()); ?> Active
                                                    </span>
                                                </div>
                                                <?php if($post->description): ?>
                                                    <p class="small text-muted mb-2"><?php echo e($post->description); ?></p>
                                                <?php endif; ?>
                                                
                                                <?php
                                                    $activeAssignments = $post->assignments->where('unassigned_at', null);
                                                ?>
                                                
                                                <?php if($activeAssignments->count() > 0): ?>
                                                    <div class="employees-list">
                                                        <?php $__currentLoopData = $activeAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="employee-item d-flex align-items-center mb-2 p-2 bg-white rounded-2" data-employee-id="<?php echo e($assignment->employee->id); ?>">
                                                            <div class="employee-avatar me-2">
                                                                <i class="fas fa-user text-info"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <div class="d-flex justify-content-between align-items-start">
                                                                    <div class="flex-grow-1">
                                                                        <div class="fw-bold small"><?php echo e($assignment->employee->name ?? 'N/A'); ?></div>
                                                                        <div class="text-muted" style="font-size: 0.75rem;">
                                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                                            <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                                                        </div>
                                                                        <?php
                                                                            $hasSubordinates = isset($employeesWithSubordinates[$assignment->employee->id]) && $employeesWithSubordinates[$assignment->employee->id]['subordinates']->count() > 0;
                                                                            $totalSubordinates = 0;
                                                                            if ($hasSubordinates) {
                                                                                $totalSubordinates = countTotalSubordinates($employeesWithSubordinates[$assignment->employee->id]['subordinates']);
                                                                            }
                                                                        ?>
                                                                        <?php if($hasSubordinates): ?>
                                                                            <div class="text-warning" style="font-size: 0.7rem;">
                                                                                <i class="fas fa-users me-1"></i>
                                                                                <?php echo e($totalSubordinates); ?> total subordinates
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <?php if($hasSubordinates): ?>
                                                                        <button class="btn btn-sm btn-outline-warning ms-2" onclick="toggleEmployeeCard(<?php echo e($assignment->employee->id); ?>, event)">
                                                                            <i class="fas fa-chevron-down"></i>
                                                                        </button>
                                                                    <?php endif; ?>
                                                                </div>
                                                                
                                                                <!-- Subordinates Container for Card View -->
                                                                <?php if($hasSubordinates): ?>
                                                                    <div class="card-subordinates mt-2" id="card-employee-<?php echo e($assignment->employee->id); ?>" style="display: none;">
                                                                        <div class="subordinates-list">
                                                                            <?php $__currentLoopData = $employeesWithSubordinates[$assignment->employee->id]['subordinates']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subordinateData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                <?php
                                                                                    $subordinateAssignment = $subordinateData['assignment'];
                                                                                    $nestedSubordinates = $subordinateData['nested_subordinates'];
                                                                                    $hasNestedSubordinates = $nestedSubordinates->count() > 0;
                                                                                ?>
                                                                                <div class="subordinate-item p-2 mb-1 bg-warning text-dark rounded-2" data-employee-id="<?php echo e($subordinateAssignment->employee->id); ?>">
                                                                                    <div class="d-flex justify-content-between align-items-start">
                                                                                        <div class="flex-grow-1">
                                                                                            <div class="fw-bold" style="font-size: 0.8rem;"><?php echo e($subordinateAssignment->employee->name ?? 'N/A'); ?></div>
                                                                                            <div class="text-muted" style="font-size: 0.7rem;">
                                                                                                <i class="fas fa-briefcase me-1"></i>
                                                                                                <?php echo e($subordinateAssignment->post->user ?? 'N/A'); ?>

                                                                                            </div>
                                                                                            <?php if($hasNestedSubordinates): ?>
                                                                                                <div class="text-info" style="font-size: 0.65rem;">
                                                                                                    <i class="fas fa-users me-1"></i>
                                                                                                    <?php echo e(countTotalSubordinates($nestedSubordinates)); ?> more subordinates
                                                                                                </div>
                                                                                            <?php endif; ?>
                                                                                        </div>
                                                                                        <?php if($hasNestedSubordinates): ?>
                                                                                            <button class="btn btn-sm btn-outline-dark ms-1" onclick="toggleEmployeeCard(<?php echo e($subordinateAssignment->employee->id); ?>, event)">
                                                                                                <i class="fas fa-chevron-down"></i>
                                                                                            </button>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                    
                                                                                    <!-- Nested Subordinates for Card View -->
                                                                                    <?php if($hasNestedSubordinates): ?>
                                                                                        <div class="nested-subordinates mt-1" id="card-employee-<?php echo e($subordinateAssignment->employee->id); ?>" style="display: none;">
                                                                                            <?php echo renderCardNestedSubordinates($nestedSubordinates, 1); ?>

                                                                                        </div>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-center text-muted py-2">
                                                        <small>No active assignments</small>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <div class="text-center text-muted py-3">
                                                <i class="fas fa-briefcase fa-2x mb-2"></i>
                                                <p class="small">No posts created</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-layer-group fa-4x text-muted mb-4"></i>
                                <h4 class="text-muted mb-3">No Organizational Structure</h4>
                                <p class="text-muted mb-4">Start building your organizational hierarchy by creating groups and posts.</p>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('groups.index')); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create Group
                                    </a>
                                    <a href="<?php echo e(route('create_post.index')); ?>" class="btn btn-success">
                                        <i class="fas fa-briefcase me-2"></i>Create Post
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Manager Assignments Sidebar -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-warning text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>Manager Assignments
                    </h6>
                </div>
                <div class="card-body">
                    <?php if($managerAssignments->count() > 0): ?>
                        <div class="row g-3">
                            <?php $__currentLoopData = $managerAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-12">
                                <div class="manager-assignment-card p-3 bg-light rounded-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="manager-avatar me-3">
                                            <i class="fas fa-user-tie fa-2x text-warning"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold"><?php echo e($assignment->manager->name ?? 'N/A'); ?></h6>
                                            <small class="text-muted">Manager</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="employee-avatar me-3">
                                            <i class="fas fa-user fa-2x text-info"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold"><?php echo e($assignment->employee->name ?? 'N/A'); ?></h6>
                                            <small class="text-muted">Employee</small>
                                        </div>
                                    </div>
                                    <div class="hierarchy-path">
                                        <small class="text-muted">
                                            <i class="fas fa-arrow-right me-1"></i>
                                            <?php echo e($assignment->group->name ?? 'N/A'); ?> → <?php echo e($assignment->managerGroup->name ?? 'N/A'); ?>

                                        </small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-tie fa-3x mb-3"></i>
                            <h6>No Manager Assignments</h6>
                            <p class="small">No manager-employee relationships defined</p>
                            <a href="<?php echo e(route('manager_assignment.index')); ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus me-2"></i>Assign Manager
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Activity
                    </h6>
                </div>
                <div class="card-body">
                    <?php if($activeAssignments->count() > 0): ?>
                        <div class="activity-timeline">
                            <?php $__currentLoopData = $activeAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="activity-item d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                                <div class="activity-icon me-3">
                                    <i class="fas fa-user-check fa-2x text-success"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold"><?php echo e($assignment->employee->name ?? 'N/A'); ?></h6>
                                    <p class="mb-1 small text-muted">
                                        <i class="fas fa-briefcase me-1"></i>
                                        <?php echo e($assignment->post->user ?? 'N/A'); ?>

                                    </p>
                                    <p class="mb-0 small text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                    </p>
                                </div>
                                <div class="activity-date text-end">
                                    <small class="text-muted">
                                        <?php echo e($assignment->created_at->format('M d')); ?>

                                    </small>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-user-check fa-3x mb-3"></i>
                            <h6>No Recent Activity</h6>
                            <p class="small">No recent assignments found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* Custom Gradient Backgrounds */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    }

    /* Interactive Elements */
    .stat-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* Tree Structure Styling */
    .hierarchy-tree {
        position: relative;
    }
    .tree-node {
        position: relative;
    }
    .node-content {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .node-content:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .node-children {
        position: relative;
        transition: all 0.3s ease;
    }
    .node-children::before {
        content: '';
        position: absolute;
        left: -20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #dee2e6, transparent);
    }

    /* Toggle Button Animation */
    .toggle-btn {
        transition: transform 0.3s ease;
    }
    .toggle-btn.collapsed {
        transform: rotate(-90deg);
    }

    /* Card View Enhancements */
    .post-card {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .post-card:hover {
        border-color: #0d6efd;
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.1);
    }
    .employee-item {
        transition: all 0.2s ease;
    }
    .employee-item:hover {
        background-color: #e3f2fd !important;
        transform: translateX(5px);
    }

    /* Manager Assignment Cards */
    .manager-assignment-card {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .manager-assignment-card:hover {
        border-color: #ffc107;
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.1);
    }

    /* Activity Timeline */
    .activity-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .activity-item:hover {
        border-color: #0dcaf0;
        box-shadow: 0 5px 15px rgba(13, 202, 240, 0.1);
        transform: translateX(5px);
    }

    /* Subordinate Section Styling */
    .subordinates-section {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
    }
    .node-subordinate {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .node-subordinate:hover {
        border-color: #ffc107;
        box-shadow: 0 3px 10px rgba(255, 193, 7, 0.2);
        transform: translateX(3px);
    }
    .subordinate-avatar i {
        font-size: 1.2rem;
    }

    /* Nested Subordinates Styling - Different Levels */
    .nested-subordinate-level-1 .node-subordinate {
        background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%) !important;
    }
    .nested-subordinate-level-2 .node-subordinate {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
    }
    .nested-subordinate-level-3 .node-subordinate {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
    }
    .nested-subordinate-level-4 .node-subordinate {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    }
    .nested-subordinate-level-5 .node-subordinate {
        background: linear-gradient(135deg, #6c757d 0%, #545b62 100%) !important;
    }
    .nested-subordinate-level-6 .node-subordinate {
        background: linear-gradient(135deg, #343a40 0%, #23272b 100%) !important;
    }

    /* Indentation for different levels */
    .ms-2 { margin-left: 0.5rem !important; }
    .ms-4 { margin-left: 1rem !important; }
    .ms-6 { margin-left: 1.5rem !important; }
    .ms-8 { margin-left: 2rem !important; }
    .ms-10 { margin-left: 2.5rem !important; }
    .ms-12 { margin-left: 3rem !important; }

    /* Card View Subordinates Styling */
    .card-subordinates {
        background: rgba(255, 193, 7, 0.1);
        border-radius: 8px;
        padding: 10px;
        margin-top: 8px;
        border-left: 3px solid #ffc107;
    }
    .subordinates-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .subordinate-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .subordinate-item:hover {
        border-color: #ffc107;
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.2);
        transform: translateX(3px);
    }
    .nested-subordinate-item {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .nested-subordinate-item:hover {
        border-color: #17a2b8;
        box-shadow: 0 2px 8px rgba(23, 162, 184, 0.2);
        transform: translateX(3px);
    }

    /* Empty State Styling */
    .empty-state {
        padding: 3rem 2rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .node-children::before {
            display: none;
        }
        .tree-node.ms-4 {
            margin-left: 1rem !important;
        }
    }

    /* Animation Classes */
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .slide-in {
        animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
        from { transform: translateX(-20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // View Toggle Functions
    function toggleView(viewType) {
        const treeView = document.getElementById('treeView');
        const cardView = document.getElementById('cardView');
        
        if (viewType === 'tree') {
            treeView.style.display = 'block';
            cardView.style.display = 'none';
            // Update button states
            document.querySelector('[onclick="toggleView(\'tree\')"]').classList.add('active');
            document.querySelector('[onclick="toggleView(\'cards\')"]').classList.remove('active');
        } else if (viewType === 'cards') {
            treeView.style.display = 'none';
            cardView.style.display = 'block';
            // Update button states
            document.querySelector('[onclick="toggleView(\'cards\')"]').classList.add('active');
            document.querySelector('[onclick="toggleView(\'tree\')"]').classList.remove('active');
        }
    }

    // Tree Node Toggle Functions
    function toggleNode(groupId) {
        const children = document.getElementById(`group-${groupId}`);
        const button = document.querySelector(`[onclick="toggleNode(${groupId})"]`);
        const icon = button.querySelector('i');
        
        if (children.style.display === 'none') {
            children.style.display = 'block';
            children.classList.add('fade-in');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            button.classList.remove('collapsed');
        } else {
            children.style.display = 'none';
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            button.classList.add('collapsed');
        }
    }

    function togglePost(postId) {
        const children = document.getElementById(`post-${postId}`);
        const button = document.querySelector(`[onclick="togglePost(${postId})"]`);
        const icon = button.querySelector('i');
        
        if (children.style.display === 'none') {
            children.style.display = 'block';
            children.classList.add('fade-in');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            button.classList.remove('collapsed');
        } else {
            children.style.display = 'none';
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            button.classList.add('collapsed');
        }
    }

    function toggleEmployee(employeeId, event) {
        // Get the button that was clicked
        const button = event ? event.target.closest('button') : document.querySelector(`[onclick*="toggleEmployee(${employeeId})"]`);
        if (!button) {
            console.log('Button not found for employee:', employeeId);
            return;
        }
        
        // Find the children container within the same parent element
        const parentElement = button.closest('.node-employee, .node-subordinate');
        if (!parentElement) {
            console.log('Parent element not found for employee:', employeeId);
            return;
        }
        
        const children = parentElement.querySelector(`#employee-${employeeId}`);
        if (!children) {
            console.log('Children container not found for employee:', employeeId);
            return;
        }
        
        const icon = button.querySelector('i');
        
        if (children.style.display === 'none' || children.style.display === '') {
            children.style.display = 'block';
            children.classList.add('fade-in');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            button.classList.remove('collapsed');
        } else {
            children.style.display = 'none';
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            button.classList.add('collapsed');
        }
    }

    function toggleEmployeeCard(employeeId, event) {
        // Get the button that was clicked
        const button = event ? event.target.closest('button') : document.querySelector(`[onclick*="toggleEmployeeCard(${employeeId})"]`);
        if (!button) {
            console.log('Button not found for employee card:', employeeId);
            return;
        }
        
        // Find the children container within the same parent element
        const parentElement = button.closest('.employee-item, .subordinate-item, .nested-subordinate-item');
        if (!parentElement) {
            console.log('Parent element not found for employee card:', employeeId);
            return;
        }
        
        const children = parentElement.querySelector(`#card-employee-${employeeId}`);
        if (!children) {
            console.log('Children container not found for employee card:', employeeId);
            return;
        }
        
        const icon = button.querySelector('i');
        
        if (children.style.display === 'none' || children.style.display === '') {
            children.style.display = 'block';
            children.classList.add('fade-in');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            button.classList.remove('collapsed');
        } else {
            children.style.display = 'none';
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            button.classList.add('collapsed');
        }
    }

    // Expand/Collapse All Functions
    function expandAll() {
        const allChildren = document.querySelectorAll('.node-children');
        const allButtons = document.querySelectorAll('.toggle-btn');
        
        allChildren.forEach(children => {
            children.style.display = 'block';
            children.classList.add('fade-in');
        });
        
        allButtons.forEach(button => {
            const icon = button.querySelector('i');
            icon.classList.remove('fa-chevron-right');
            icon.classList.add('fa-chevron-down');
            button.classList.remove('collapsed');
        });
    }

    function collapseAll() {
        const allChildren = document.querySelectorAll('.node-children');
        const allButtons = document.querySelectorAll('.toggle-btn');
        
        allChildren.forEach(children => {
            children.style.display = 'none';
        });
        
        allButtons.forEach(button => {
            const icon = button.querySelector('i');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-right');
            button.classList.add('collapsed');
        });
    }

    // Export Function
    function exportHierarchy() {
        // Create a comprehensive text representation of the hierarchy
        let hierarchyText = "Organizational Hierarchy (Complete Structure)\n";
        hierarchyText += "============================================\n\n";
        
        const groups = document.querySelectorAll('.node-group');
        groups.forEach(group => {
            const groupName = group.querySelector('h5').textContent;
            const groupId = group.querySelector('p').textContent;
            hierarchyText += `${groupName} (${groupId})\n`;
            
            const posts = group.querySelectorAll('.node-post');
            posts.forEach(post => {
                const postName = post.querySelector('h6').textContent;
                hierarchyText += `  └── ${postName}\n`;
                
                const employees = post.querySelectorAll('.node-employee');
                employees.forEach(employee => {
                    const employeeName = employee.querySelector('h6').textContent;
                    const employeeId = employee.querySelector('p').textContent;
                    hierarchyText += `      └── ${employeeName} (${employeeId})\n`;
                    
                    // Check for subordinates
                    const subordinatesContainer = employee.querySelector('.subordinates-section');
                    if (subordinatesContainer) {
                        const subordinates = subordinatesContainer.querySelectorAll('.node-subordinate');
                        subordinates.forEach(subordinate => {
                            const subordinateName = subordinate.querySelector('h6').textContent;
                            hierarchyText += `          └── ${subordinateName} (Subordinate)\n`;
                            
                            // Check for nested subordinates
                            const nestedSubordinates = subordinate.querySelectorAll('.node-subordinate');
                            nestedSubordinates.forEach(nested => {
                                const nestedName = nested.querySelector('h6').textContent;
                                hierarchyText += `              └── ${nestedName} (Nested Subordinate)\n`;
                                
                                // Check for deeper nested subordinates
                                const deeperNested = nested.querySelectorAll('.node-subordinate');
                                deeperNested.forEach(deeper => {
                                    const deeperName = deeper.querySelector('h6').textContent;
                                    hierarchyText += `                  └── ${deeperName} (Deep Nested)\n`;
                                });
                            });
                        });
                    }
                });
            });
            hierarchyText += "\n";
        });
        
        // Add summary statistics
        hierarchyText += "\n";
        hierarchyText += "SUMMARY STATISTICS\n";
        hierarchyText += "==================\n";
        hierarchyText += `Total Groups: ${groups.length}\n`;
        
        let totalPosts = 0;
        let totalEmployees = 0;
        let totalSubordinates = 0;
        
        groups.forEach(group => {
            const posts = group.querySelectorAll('.node-post');
            totalPosts += posts.length;
            
            posts.forEach(post => {
                const employees = post.querySelectorAll('.node-employee');
                totalEmployees += employees.length;
                
                employees.forEach(employee => {
                    const subordinates = employee.querySelectorAll('.node-subordinate');
                    totalSubordinates += subordinates.length;
                });
            });
        });
        
        hierarchyText += `Total Posts: ${totalPosts}\n`;
        hierarchyText += `Total Employees: ${totalEmployees}\n`;
        hierarchyText += `Total Subordinates: ${totalSubordinates}\n`;
        hierarchyText += `Total Hierarchy Levels: ${totalEmployees + totalSubordinates}\n`;
        
        // Create and download file
        const blob = new Blob([hierarchyText], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'organizational-hierarchy-complete.txt';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        // Add fade-in animation to all cards
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('fade-in');
        });

        // Add click handlers for stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('click', function() {
                // Add pulse animation
                this.style.animation = 'pulse 0.6s ease-in-out';
                setTimeout(() => {
                    this.style.animation = '';
                }, 600);
            });
        });

        // Initialize tooltips if Bootstrap is available
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });

    // Add pulse animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    `;
    document.head.appendChild(style);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/new_hierarchy.blade.php ENDPATH**/ ?>