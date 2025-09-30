<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap CSS -->
   <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
   <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
    <!-- Font Awesome for icons -->
   <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script> -->

    <!-- Custom CSS -->
    <style>
        .page-title {
            font-size: 1.5rem;
            font-weight: 500;
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card {
            margin-bottom: 1.5rem;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .title_icon {
            font-size: 1.25rem;
        }

        /* Custom Styling for the feedback table */
        .feedback-cell {
            max-width: 100px;
            word-wrap: break-word;
        }

        .feedback-cell:hover {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            position: relative;
            z-index: 10;
            background-color: #ffffff;
            color: #000000;
            padding: 5px;
            border-radius: 3px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            word-wrap: break-word;
        }

        .pagination {
            display: flex;
            justify-content: flex-end; 
            margin-top: 20px; 
        }

        .pagination span, .pagination a {
            margin: 0 5px; 
        }

        .pagination span.current {
            font-weight: bold; 
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #000;
        }

        .actions a:hover {
            color: #007bff; 
        }

        .actions i {
            font-size: 1.2em; 
        }

        /* Table responsive styling */
        .table-responsive-sm {
            overflow-x: auto;
        }

    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Page Title -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="page-title"><i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo get_phrase('feedback_summary'); ?></h4>
                    </div> <!-- end card body -->
                </div> <!-- end card -->
            </div><!-- end col -->
        </div>

        <!-- Feedback Data Table -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-3 header-title"><?php echo get_phrase('feedback_data'); ?></h4>
                        <div class="table-responsive-sm mt-4">
                            <table id="feedback-datatable" class="table table-striped table-centered mb-0" style="width: max-content;">
                                <thead>
                                    <tr>
                                        <th><?php echo 'S.No'; ?></th>
                                        <th><?php echo get_phrase('first_name'); ?></th>
                                        <th><?php echo get_phrase('last_name'); ?></th>
                                        <th style="width:30%;"> <?php echo get_phrase('feedback'); ?></th>
                                        <th><?php echo get_phrase('instructor'); ?></th>
                                        <th><?php echo get_phrase('category'); ?></th>
                                        <th><?php echo get_phrase('course'); ?></th>
                                        <th style="width: 15%;"> <?php echo get_phrase('rating'); ?></th>
                                        <th><?php echo get_phrase('training_start_date'); ?></th>
                                        <th><?php echo get_phrase('training_end_date'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($feedbacks as $feedback): ?>
                                        
                                         <tr>
                                            <td><?php echo $feedback['id']; ?></td>
                                            <td><?php echo $feedback['first_name']; ?></td>
                                            <td><?php echo $feedback['last_name']; ?></td>
                                            <td class="feedback-cell" title="<?php echo htmlspecialchars($feedback['feedback']); ?>">
                                                <?php echo htmlspecialchars(substr($feedback['feedback'], 0, 60)) . (strlen($feedback['feedback']) > 60 ? '...' : ''); ?>
                                            </td>
                                            <td><?php echo $feedback['instructor']; ?></td>
                                            <td><?php echo $feedback['category']; ?></td>
                                            <td><?php echo $feedback['course']; ?></td>
                                            <td>
                                                <?php
                                                $rating = intval($feedback['rating']);
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $rating ? '<i class="fas fa-star text-warning"></i>' : '<i class="fas fa-star text-muted"></i>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo date('d-M-Y', strtotime($feedback['training_start_date'])); ?></td>
                                            <td><?php echo date('d-M-Y', strtotime($feedback['training_end_date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div> <!-- end table responsive -->
                    </div> <!-- end card-body -->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row -->

        <!-- Pagination Section -->
        <div class="pagination">
            <?php echo $pagination; ?>
        </div>

    </div> <!-- end container -->
</body>
</html>


