<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Form Submissions Dashboard</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root {
            --primary: #4285F4;
            --primary-light: #E8F0FE;
            --primary-dark: #3367D6;
            --danger: #EA4335;
            --warning: #FBBC05;
            --success: #34A853;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F4;
            --gray-200: #E8EAED;
            --gray-300: #DADCE0;
            --gray-400: #BDC1C6;
            --gray-500: #9AA0A6;
            --gray-600: #80868B;
            --gray-700: #5F6368;
            --gray-800: #3C4043;
            --gray-900: #202124;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 2px 8px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 4px 12px rgba(0, 0, 0, 0.12);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Google Sans', 'Roboto', Arial, sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-900);
            line-height: 1.6;
        }

        .dashboard-header {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-200);
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 500;
            color: var(--gray-900);
            margin: 0;
        }



        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
        }

        .stat-title {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 500;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

        .stat-change {
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stat-change.up {
            color: var(--success);
        }

        .stat-change.down {
            color: var(--danger);
        }

        /* Charts */
        .chart-container {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-sm);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--gray-900);
            margin: 0;
        }

        .chart-actions {
            display: flex;
            gap: 0.5rem;
        }

        .chart-btn {
            background: none;
            border: none;
            color: var(--gray-600);
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            cursor: pointer;
        }

        .chart-btn.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .chart-placeholder {
            height: 300px;
            background: var(--gray-50);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-400);
        }

        /* Submission Table */
        .submission-table {
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            margin-bottom: 2rem;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem .5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--gray-900);
            margin-right: 0px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 1rem 1.5rem;
            font-size: 0.85rem;
            color: var(--gray-600);
            font-weight: 500;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }

        td {
            padding: 1rem 1.5rem;
            font-size: 0.9rem;
            color: var(--gray-800);
            border-bottom: 1px solid var(--gray-200);

        }

        tr:last-child td {
            border-bottom: none;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 500;
            color: var(--gray-900);
        }

        .user-email {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-badge.completed {
            background: var(--primary-light);
            color: var(--primary);
        }

        .status-badge.pending {
            background: #FFF0E5;
            color: #FF6D00;
        }

        .action-btn {
            background: none;
            border: none;
            color: var(--gray-500);
            cursor: pointer;
            transition: var(--transition);
        }

        .action-btn:hover {
            color: var(--primary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            body {
                padding: 10px;
            }   
        }

.dataTables_length select {
  padding: 6px 20px 6px 10px !important;
}
    </style>
</head>

<body>
    <div class="dashboard-header">
        <h1 class="page-title">Form Submissions Dashboard</h1>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-inbox"></i>
                Total Forms
            </div>
            <div class="stat-value">
                <?= $survey_count; ?>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-inbox"></i>
                Total Allocations
            </div>
            <div class="stat-value"><?php echo $total_allocations; ?></div>
            <div class="stat-change <?= $stats['submission_change'] >= 10 ? 'up' : 'down' ?>">
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-user-clock"></i>
                Total submissions
            </div>
            <div class="stat-value"><?php echo $total_completed; ?></div>
            <div class="stat-change <?= $stats['user_change'] >= 0 ? 'up' : 'down' ?>">
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-check-circle"></i>
                Remain Users
            </div>
            <div class="stat-value"><?php echo $total_not_completed; ?></div>
            <div class="stat-change <?= $stats['completion_change'] >= 0 ? 'up' : 'down' ?>">
            </div>
        </div>

    </div>



    <!-- Recent Submissions Table -->
    <div class="submission-table">
        <div class="table-header">
            <h2 class="table-title">Recent Submissions</h2>
        </div>
        <table id="dataTable" class="display nowrap">
    <thead>
        <tr>
            <th>Form Title</th>
            <th>No. of Participants</th>
            <th>Total Assigned</th>
            <th>No. of Responses</th>
            <th>Not Submitted</th>
            <th>Total Questions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($surveys)): ?>
            <?php foreach ($surveys as $survey): ?>
                <tr>
                    <td>
                        <div class="user-cell">
                            <a href="<?= site_url('admin/submissions/' . $survey['id']) ?>">
                                <div class="user-info">
                                    <span class="user-name"><?= $survey['title']; ?></span><br>
                                </div>
                            </a>
                        </div>
                    </td>
                    <td><?= $survey['total_allocations']; ?></td>
                    <td><?= $survey['total_allocations']; ?></td>
                    <td><?= $survey['total_responses']; ?></td>
                    <td><?= $survey['total_not_submitted']; ?></td>
                    <td><?= $survey['total_questions']; ?></td>
                   
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">No surveys found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>


    </div>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>

        $(document).ready(function () {
            $('#dataTable').DataTable({
                // Optional settings:
                "pageLength": 10,
                "ordering": true,
                "searching": true,
            });
        });

        // Initialize date range picker
        flatpickr("#date-range", {
            mode: "range",
            dateFormat: "Y-m-d",
            defaultDate: [new Date(Date.now() - 7 * 24 * 60 * 60 * 1000), new Date()]
        });

        document.querySelectorAll('.chart-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.chart-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Here you would make an AJAX call to update chart data
                // Example:
                /*
                fetch(`<?= site_url('admin/submissions/chart') ?>?range = ${ this.textContent } `)
                    .then(response => response.json())
                    .then(data => updateChart(data));
                */
            });
        });
        
        // Form filter submission
        document.querySelector('.btn-primary').addEventListener('click', function() {
            const formId = document.getElementById('form-select').value;
            const dateRange = document.getElementById('date-range').value;
            const status = document.getElementById('status-select').value;
            
            // Redirect with filters
            window.location.href = `<?= site_url('admin/submissions') ?> ? form = ${ formId }& range=${ dateRange }& status=${ status }`;
        });
    </script>
</body>

</html>