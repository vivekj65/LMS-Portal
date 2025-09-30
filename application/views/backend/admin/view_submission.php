<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submissions Dashboard</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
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
            /* padding: 20px; */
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
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--gray-900);
            margin: 0;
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
        
        /* Modal table styles */
        .modal-body table {
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .modal-body th, .modal-body td {
            padding: 0.75rem;
            border: 1px solid #dee2e6;
        }
        
        .modal-body th {
            background-color: #f8f9fa;
        }

        
        div.dt-button-info {

  color: #000000;    
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);

}

/* Make the popup title (h2) black as well */
div.dt-button-info h2 {
  color: #000000 !important;
  font-size: 25px;
  margin-bottom: 10px;
}




    </style>
</head>
<body>
    <div class="dashboard-header">
        <h1 class="page-title">Form Submissions Dashboard</h1>
    </div>
    <div class="stats-grid">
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
        <div class="stat-card">
        <div class="stat-title">
            <i class="fas fa-star"></i>
            Avg. Rating
        </div>
        <div class="stat-value">
            <?php echo !empty($avg_rating) ? $avg_rating : '0'; ?>
        </div>
</div>
    </div>   
    <div class="submission-table">
        <div class="table-header">
            <h2 class="table-title">Recent Submissions</h2>
        </div>
        <table id="dataTable" class="display nowrap">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($form_enrols)): ?>
                    <?php foreach ($form_enrols as $submission): ?>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-info">
                                        <span class="user-name">
                                            <?= htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']); ?>
                                        </span>
                                        <span class="user-email"><?= htmlspecialchars($submission['email']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php
                                if (!empty($submission['completed_at']) && $submission['completed_at'] !== '0000-00-00 00:00:00') {
                                    echo date('d M Y H:i', strtotime($submission['completed_at']));
                                } else {
                                    echo 'Not Submitted';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($submission['is_completed']): ?>
                                    <span class="status-badge completed">Completed</span>
                                <?php else: ?>
                                    <span class="status-badge pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                               <a href="#" class="action-btn btn-view-response"
                                     data-response='<?= htmlspecialchars($submission['res'], ENT_QUOTES, 'UTF-8'); ?>'
                                     title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <!-- <?php else: ?> -->
                    <!-- <tr>
                        <td colspan="4">No submissions found.</td>
                    </tr> -->
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Response Modal -->
        <div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="responseModalLabel">User Response</h5>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="responseModal" aria-label="Close"></button> -->
                    </div>
                    <div class="modal-body">
                        <div id="responseContent"></div>
                    </div>
                    <!-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div> -->
                </div>
            </div>
        </div>


        <!-- Bootstrap Modal -->
<div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="responseModalLabel">Submission Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="responseContent">
        <!-- The dynamic table will be injected here -->
      </div>
    </div>
  </div>
</div>

    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
                
            <?php
    // print_r($form_questions)
?>
    <script>

        

          // Initialize DataTable
            $('#dataTable').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print', 'colvis'
                ],
                responsive: true
            });
            
        const formQuestions = <?php echo json_encode($form_questions); ?>;
        // console.log("formQuestions:", formQuestions);
        const questionMap = {};

        $(document).ready(function() {
        
            // Create question map for easy lookup
            formQuestions.forEach(q => {
                questionMap[q.id] = q.question_text;
            });

        });


          

        
            // Handle view response button clicks
            $('.btn-view-response').on('click', function(e) {
                e.preventDefault();
                const rawJSON = $(this).data('response');
                let htmlOutput = '<table class="table table-bordered"><thead><tr><th>Question</th><th>Answer</th></tr></thead><tbody>';
                // console.log('Raw htmlOutput:', htmlOutput);
                try {
                    if (rawJSON || rawJSON.trim() !== '') {
                    // console.log('Raw JSON:', rawJSON);

                        const parsed = typeof rawJSON === 'string' ? JSON.parse(rawJSON) : rawJSON;
                        // console.log('Parsed JSON:', parsed);

                        for (const key in parsed) {
                            // console.log('Key:', key);
                            if (key.startsWith('question_')) {
                                const qid = key.split('_')[1];
                                // console.log('Question ID:', qid);
                                const questionText = questionMap[qid] || 'Unknown Question #' + qid;
                                // console.log('Question Text:', questionText);
                                const answer = parsed[key];
                                htmlOutput += `<tr><td>${questionText}</td><td>${answer}</td></tr>`;
                            }
                        }
                    } else {
                        htmlOutput = '<p class="text-danger text-center">Form Not Submitted</p>';
                    }
                } catch (err) {
                    console.error('Error parsing JSON:', err);
                    htmlOutput = '<p class="text-danger text-center">Error displaying form data</p>';
                }

                htmlOutput += '</tbody></table>';

                $('#responseContent').html(htmlOutput);
                // Open the Bootstrap modal
                const responseModal = new bootstrap.Modal(document.getElementById('responseModal'));
                responseModal.show();
            });
    </script>
</body>
</html>