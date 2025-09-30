<!DOCTYPE html>
<html>
<head>
    <title>Progression</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: transparent;
            padding: 10px;
        }
        .card {
            border-radius: 12px;
        }
        .page-title {
            font-size: 20px;
        }
    </style>
</head>
<body>

<?php
$progression_data = [
    [
        'goal_title' => 'Improve Python Skills',
        'goal_description' => 'Complete Python intermediate course',
        'performance_metric' => 'Course Completion',
        'target_value' => 100,
        'current_value' => 65,
        'status' => 'in_progress',
        'start_date' => '2025-05-01',
        'end_date' => '2025-06-01'
    ],
    [
        'goal_title' => 'Enhance Communication',
        'goal_description' => 'Attend 4 workshops and give 2 presentations',
        'performance_metric' => 'Workshop Attendance',
        'target_value' => 6,
        'current_value' => 6,
        'status' => 'completed',
        'start_date' => '2025-04-01',
        'end_date' => '2025-05-10'
    ]
];
?>

<!-- Your progression UI as-is -->
<div class="row">
    <div class="col-xl-12">
        <div class="card shadow-lg border-0">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <div class="icon-circle bg-success text-white" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="bi bi-bar-chart-line" style="font-size: 24px;"></i>
                    </div>
                </div>
                <div>
                    <h4 class="page-title mb-0">Progression</h4>
                    <small class="text-muted">Personalized growth plans and performance insights</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Growth Plan Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-4">
                    <h4>
                        <i class="bi bi-graph-up text-success me-2"></i>
                        Personalized Growth Plans
                    </h4>
                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addGoalModal">
                        <i class="bi bi-plus-circle me-1"></i> Add Goal
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Goal</th>
                                <th>Description</th>
                                <th>Metric</th>
                                <th>Target</th>
                                <th>Current</th>
                                <th>Status</th>
                                <th>Start</th>
                                <th>End</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($progression_data as $plan): ?>
                            <tr>
                                <td><strong><?php echo $plan['goal_title']; ?></strong></td>
                                <td><?php echo $plan['goal_description']; ?></td>
                                <td><?php echo $plan['performance_metric']; ?></td>
                                <td><?php echo $plan['target_value']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php
                                            $current = (int) $plan['current_value'];
                                            $target = (int) $plan['target_value'];
                                            $progress = ($target > 0) ? min(100, round(($current / $target) * 100)) : 0;
                                        ?>
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: <?php echo $progress; ?>%;"></div>
                                        </div>
                                        <small><?php echo $progress; ?>%</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge 
                                        <?php 
                                            echo ($plan['status'] == 'completed') ? 'bg-success' :
                                                 (($plan['status'] == 'in_progress') ? 'bg-warning' : 'bg-secondary');
                                        ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $plan['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo $plan['start_date']; ?></td>
                                <td><?php echo $plan['end_date']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Goal Modal -->
<div class="modal fade" id="addGoalModal" tabindex="-1" aria-labelledby="addGoalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <form method="post" action="<?php echo site_url('admin/add_growth_plan'); ?>">
            <div class="modal-header">
                <h5 class="modal-title">Add New Goal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row g-3 px-3">
                <div class="col-md-6">
                    <label class="form-label">Goal Title</label>
                    <input type="text" name="goal_title" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Performance Metric</label>
                    <input type="text" name="performance_metric" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Goal Description</label>
                    <textarea name="goal_description" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Target Value</label>
                    <input type="number" name="target_value" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Current Value</label>
                    <input type="number" name="current_value" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="not_started">Not Started</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer px-3">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Add Goal</button>
            </div>
        </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
