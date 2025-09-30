<!DOCTYPE html>
<html>

<head>
    <title>Trainings</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Modern Filter UI Styles */
        .filter-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .filter-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        .filter-toggle {
            background: none;
            border: none;
            color: #007bff;
            cursor: pointer;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1.25rem;
            background-color: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            min-width: 200px;
        }

        .filter-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: #64748b;
        }

        .filter-input {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            background-color: #fff;
            transition: all 0.15s;
            height: 2.5rem;
        }

        .filter-input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            margin-left: auto;
        }

        .search-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .search-input {
            flex: 1;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            background-color: #fff;
            transition: all 0.15s;
        }

        .search-input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 0.75rem;
            color: #64748b;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            display: flex;
            align-items: center;
        }

        .search-wrapper i {
            position: absolute;
            left: 0.75rem;
            color: #64748b;
        }

        .search-wrapper input {
            padding-left: 2rem;
            width: 100%;
        }

        .select-wrapper {
            position: relative;
            min-width: 250px;
        }

        .select-wrapper::after {
            content: "⌄";
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #64748b;
        }

        .search-select {
            width: 100%;
            padding: 0.5rem 2rem 0.5rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            background-color: #fff;
            appearance: none;
            transition: all 0.15s;
        }

        .search-select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.1);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.15s;
            height: 2.5rem;
        }

        .button-primary {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
        }

        .button-primary:hover {
            background-color: white;
            color: #007bff;
        }

        .button-outline {
            background-color: transparent;
            color: #007bff;
            border: 1px solid #e2e8f0;
        }

        .button-outline:hover {
            background-color: #f8f9fa;
        }

        .button-ghost {
            background-color: transparent;
            color: #007bff;
            border: none;
        }

        .button-ghost:hover {
            background-color: #f8f9fa;
        }

        .export-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
            border-radius: 0.375rem;
            color: #007bff;
            transition: all 0.15s;
        }

        .export-btn:hover {
            background-color: #f8f9fa;
        }

        /* Modern Table Styles */
        #trainingsTable {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 1.5rem;
            background-color: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        #trainingsTable thead {
            background-color: #f8fafc;
        }

        #trainingsTable th {
            padding: 0.75rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        #trainingsTable td {
            padding: 1rem;
            font-size: 0.875rem;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }

        #trainingsTable tr:last-child td {
            border-bottom: none;
        }

        #trainingsTable tr:hover td {
            background-color: #f8fafc;
        }

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .badge-info {
            color: #fff;
            background-color: #0ea5e9;
        }

        .badge-secondary {
            color: #fff;
            background-color: #64748b;
        }

        /* Pagination Styling */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding: 0.75rem 1rem;
            background-color: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #334155;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            border-radius: 0.25rem;
            transition: all 0.15s;
        }

        .pagination a:hover {
            background-color: #f1f5f9;
        }

        .pagination .active {
            background-color: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        .pagination-current-page {
            font-size: 0.875rem;
            color: #64748b;
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 10px 25px 0 rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
        }

        /* Action Icons */
        .actions a {
            color: #64748b;
            transition: color 0.15s;
        }

        .actions a:hover {
            color: #007bff;
        }
    </style>
</head>

<body>
    <h4>Trainings</h4>
    <!-- Container to hold the analytics cards -->
    <div class="container mt-4">
        <div class="row" id="analyticsCardsContainer"></div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-md-6">
                <h5>Upcoming Trainings</h5>
                <ul class="list-group " id="upcomingTrainingsList"></ul>
            </div>
           
        </div>
    </div>
    <script>
        const upcoming_sessions = <?php echo json_encode($upcoming_sessions); ?>;
        const trainingsList = document.getElementById("upcomingTrainingsList");
        const coursesList = document.getElementById("upcomingCoursesList");

        const trainings = upcoming_sessions.upcoming_trainings_session || [];
        const courses = upcoming_sessions.upcoming_courses_session || [];

        trainings.forEach(training => {
            const item = document.createElement("li");
            item.className = "list-group-item d-flex justify-content-between align-items-center mb-2 ";
            item.innerHTML = `
                <div >
                <strong>${training.training_name}</strong><br>
                <small class="text-muted">Trainer: ${training.trainer_name}</small>
                </div>
                <span class="badge bg-info " style="color:white">${training.start_date}</span>
            `;
            trainingsList.appendChild(item);
        });

        courses.forEach(course => {
            const item = document.createElement("li");
            item.className = "list-group-item d-flex justify-content-between align-items-center ";
            item.innerHTML = `
                <div>
                <strong>${course.title || "Untitled Course"}</strong>
                </div>
                <span class="badge bg-success">${course.start_date || ""}</span>
            `;
            coursesList.appendChild(item);
        });
    </script>


    <script>
        const analyticsLearning = <?php echo json_encode($training_tracker_learning_items_analytics ?? []); ?>;
        const container = document.getElementById("analyticsCardsContainer");

        Object.entries(analyticsLearning).forEach(([key, value]) => {
            const card = document.createElement("div");
            card.className = "col-md-4  mb-4 ";
            if (key == 'completion_rate') {
                value = value + ' %'
            }
            const title = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()); // Pretty key formatting

            card.innerHTML = `
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <h6 class="card-title text-muted">${title}</h6>
          <h2 class="card-text text-primary fw-bold">${value}</h2>
        </div>
      </div>
    `;

            container.appendChild(card);
        });
    </script>

    <?php if ($this->session->flashdata('success_enrol')): ?>
        <div
            id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success_enrol'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            <?php if ($this->session->flashdata('success_enrol')): ?>
                setTimeout(function() {
                    $('#successAlert').alert('close');
                    <?php $this->session->unset_userdata('success_enrol'); ?>
                }, 3000);
            <?php endif; ?>
        });
    </script>

    <?php if ($this->session->flashdata('success_training')): ?>
        <div class="modal fade" id="successAlert" tabindex="-1" role="dialog" aria-labelledby="successAlertLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="successAlertLabel">Success!</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php echo $this->session->flashdata('success_training'); ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" style="background-color:#5CB85C;" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success_training')): ?>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#successAlert').modal('show');
                $('#successAlert').on('hidden.bs.modal', function() {
                    <?php $this->session->unset_userdata('success_training'); ?>
                    location.reload();
                });
            });
        </script>
    <?php endif; ?>

    <?php
    function truncateString_empname($string, $length = 15)
    {
        if (strlen($string) > $length) {
            return substr($string, 0, $length) . '...';
        }
        return $string;
    }

    function truncateString_empid($string, $length = 7)
    {
        if (strlen($string) > $length) {
            return substr($string, 0, $length) . '...';
        }
        return $string;
    }
    ?>

    <a href="<?php echo site_url('admin/training_create'); ?>" class="button button-primary mb-3">Create New Training</a>

    <div class="filter-container">
        <form method="get" action="<?php echo site_url('admin/training_index'); ?>" id="combinedFilterForm">
            <div class="search-container">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input" placeholder="Search courses, instructors..."
                        value="<?php echo htmlspecialchars($this->input->get('search'), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <button type="submit" class="button button-primary ml-2">Search</button>
                <?php if ($this->input->get('search') || $this->input->get('start_date') || $this->input->get('end_date')): ?>
                    <a href="<?php echo site_url('admin/training_index'); ?>" class="button button-outline ml-2">Clear All</a>
                <?php endif; ?>
            </div>

            <div>
                <div class="filter-header">
                    <h3 class="filter-title">Filters</h3>
                    <button type="button" class="filter-toggle">
                        <span>Date Range</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>

                <div class="filter-form" id="dateFilterSection">
                    <div class="filter-group">
                        <label for="start_date" class="filter-label">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="filter-input"
                            value="<?php echo htmlspecialchars($this->input->get('start_date'), ENT_QUOTES, 'UTF-8'); ?>"
                            onchange="updateEndDate()">
                    </div>

                    <div class="filter-group">
                        <label for="end_date" class="filter-label">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="filter-input"
                            value="<?php echo htmlspecialchars($this->input->get('end_date'), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="button button-primary">Apply Filters</button>
                        <a href="<?php echo site_url('admin/training_export/csv?' . http_build_query([
                                        'start_date' => $this->input->get('start_date'),
                                        'end_date' => $this->input->get('end_date'),
                                        'search' => $this->input->get('search')
                                    ])); ?>" class="export-btn" title="Export Training Data">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <table id="trainingsTable" class="display">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Training Name</th>
                <th>Instructor</th>
                <th>Enrolled Count</th>
                <th>Status</th>
                <!--<th>Start Date</th>
                <th>End Date</th>
            -->
                <th>Mode</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($learning_items as $index => $training): ?>
                <?php
                $current_page = $this->uri->segment(3) ? $this->uri->segment(3) : 0;
                $limit = 10;
                ?>


                <tr>
                    <td><?php echo $index + 1 + $learning_items_offset; ?></td>
                    <td><?php echo htmlspecialchars($training['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($training['instructor'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($training['enrolled_count'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="badge badge-info"><?php echo htmlspecialchars($training['status'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <!--    <td><?= $startDate ? date('d-m-Y', strtotime($startDate)) : 'N/A' ?></td>
                    <td><?= $endDate ? date('d-m-Y', strtotime($endDate)) : 'N/A' ?></td>
            -->
                    <td><span class="badge badge-secondary"><?php echo htmlspecialchars($training['mode'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td class="actions" style="font-size
                    :16px;">
                        <a href="javascript:void(0);" style="color:green" onclick='showTrainingModal(<?php echo json_encode($training); ?>)'>
                            <i class="fa fa-eye  " title="View Details"></i>
                        </a>
                        <a href="javascript:void(0);" style="color:blue"
                            onclick="handleTrainingClick('<?php echo $training['mode']; ?>', '<?php echo $training['id']; ?>')">
                            <i class="far fa-edit " title="View Details"></i>
                        </a>


                        <a href="javascript:void(0);" style="color:Tomato"
                            onclick="deleteTraining('<?php echo $training['mode']; ?>', '<?php echo $training['uid']; ?>')">
                            <i class="fa fa-trash " title="Delete Training"></i>
                        </a>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination-container">
        <?= $learning_items_pagination_links ?>
        <div class="pagination-current-page">
            Page <?= $learning_items_page ?> of <?= $learning_items_pages ?>
        </div>
    </div>

    <div class="modal fade" id="trainingModal" tabindex="-1" role="dialog" aria-labelledby="trainingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content shadow-lg border-0 rounded-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold" id="trainingModalLabel">📘 Training Details</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                        onclick="$('#trainingModal').modal('hide')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Name:</strong> <span id="modalName" class="text-muted d-block"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Instructor:</strong> <span id="modalInstructor" class="text-muted d-block"></span>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Enrolled Count:</strong> <span id="modalEnrolled" class="text-muted d-block"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong> <span id="modalStatus" class="badge badge-info ml-1"></span>
                        </div>
                    </div>

                    <!-- <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Start Date:</strong> <span id="modalStartDate" class="text-muted d-block"></span>
                        </div>
                        <div class="col-md-6">
                            <strong>End Date:</strong> <span id="modalEndDate" class="text-muted d-block"></span>
                        </div>
                    </div> -->

                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Mode:</strong> <span id="modalMode" class="badge badge-secondary ml-1"></span>
                        </div>
                    </div>

                    <hr>
                    <h5 class="font-weight-bold mb-3">📋 Enrolled Users</h5>
                    <div id="modalUserList" class="table-responsive">
                        <table class="table table-striped mt-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody id="modalUsersTableBody">
                            </tbody>
                        </table>

                    </div>

                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-primary"
                        onclick="$('#trainingModal').modal('hide')">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteTrainingModal" tabindex="-1" role="dialog" aria-labelledby="deleteTrainingModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTrainingModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this training?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button id="confirmDeleteBtn" type="button" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="deleteSuccessModal" tabindex="-1" role="dialog" aria-labelledby="deleteSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteSuccessModalLabel">Deletion Successful</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="deleteSuccessCloseBtn">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Training has been deleted successfully.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="deleteSuccessOkBtn">OK</button>
                </div>
            </div>
        </div>
    </div>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.querySelector('.filter-toggle');
            const filterForm = document.querySelector('#dateFilterSection');
            const learningItems = <?php echo json_encode($learning_items); ?>;
            const analyticsLearning = <?php echo json_encode($training_tracker_learning_items_analytics); ?>;
            console.log(analyticsLearning)
            const upcoming_sessions = <?php echo json_encode($upcoming_sessions); ?>;
            console.log(upcoming_sessions);

            // console.log(learningItems);
            if (filterForm) {
                filterForm.style.display = 'none';
            }

            if (toggleButton) {
                toggleButton.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (filterForm.style.display === 'none') {
                        filterForm.style.display = 'flex';
                        icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
                    } else {
                        filterForm.style.display = 'none';
                        icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
                    }
                });
            }

            function updateEndDate() {
                const startDateInput = document.getElementById('start_date');
                const endDateInput = document.getElementById('end_date');

                if (startDateInput.value && (!endDateInput.value || endDateInput.value < startDateInput.value)) {
                    endDateInput.value = startDateInput.value;
                    endDateInput.min = startDateInput.value;
                }
            }


            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');

            if (startDateInput && startDateInput.value) {
                endDateInput.min = startDateInput.value;
            }

            if (startDateInput) {
                startDateInput.addEventListener('change', updateEndDate);
            }
        });

        function handleSelectChange() {
            var trainingSelect = document.getElementById('trainingSelect');
            var applyButton = document.getElementById('applyFilterButton');
            var clearButton = document.getElementById('clearFilterButton');
            isFilterApplied = false;

            if (trainingSelect.value) {
                applyButton.style.display = 'inline-block';
                clearButton.style.display = 'none';
            } else {
                applyButton.style.display = 'inline-block';
                clearButton.style.display = 'none';
            }
        }

        let deleteParams = {
            mode: null,
            id: null
        };

        function deleteTraining(mode, id) {

            deleteParams.mode = mode;
            deleteParams.id = id;


            $('#deleteTrainingModal').modal('show');
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            const {
                mode,
                id
            } = deleteParams;

            console.log("Deleting training with:");
            console.log("Mode:", mode);
            console.log("ID:", id);

            fetch(`<?php echo site_url('admin/delete_learning_item/'); ?>${mode}/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Show deletion success modal
                        $('#deleteSuccessModal').modal('show');
                        // When user clicks OK or closes modal, then redirect.
                        document.getElementById('deleteSuccessOkBtn').addEventListener('click', function() {
                            window.location.href = data.data.redirect;
                        });
                        document.getElementById('deleteSuccessCloseBtn').addEventListener('click', function() {
                            window.location.href = data.data.redirect;
                        });
                        $('#deleteSuccessModal').on('hidden.bs.modal', function() {
                            window.location.href = data.data.redirect;
                        });
                    } else {
                        console.error('Error:', data.message);
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                });

            $('#deleteTrainingModal').modal('hide');
        });

        document.getElementById('filterForm').onsubmit = function(event) {
            var applyButton = document.getElementById('applyFilterButton');
            var clearButton = document.getElementById('clearFilterButton');
            var trainingSelect = document.getElementById('trainingSelect');

            if (trainingSelect.value) {
                applyButton.style.display = 'none';
                clearButton.style.display = 'inline-block';
                isFilterApplied = true;
            }

            if (!trainingSelect.value) {
                event.preventDefault();
                alert("Please Select a Training.");
            }
        };

        function checkTrainingIdInURL() {
            const urlParams = new URLSearchParams(window.location.search);
            const trainingId = urlParams.get('training_id');

            if (trainingId) {
                document.getElementById('applyFilterButton').style.display = 'none';
                document.getElementById('clearFilterButton').style.display = 'inline-block';
            }
        }

        function showTrainingModal(data) {
            $('#modalName').text(data.name);
            $('#modalInstructor').text(data.instructor);
            $('#modalEnrolled').text(data.enrolled_count);
            $('#modalStatus').text(data.status);
            $('#modalStartDate').text(formatDate(data.start_date || data.users?.[0]?.start_date));
            $('#modalEndDate').text(formatDate(data.end_date || data.users?.[0]?.end_date));
            $('#modalMode').text(data.mode);

            const tableBody = $('#modalUsersTableBody');
            tableBody.empty();

            if (data.users && data.users.length > 0) {
                data.users.forEach((user, index) => {
                    const name = user.name || `${user.first_name || ''} ${user.last_name || ''}`.trim();
                    const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${name}</td>
                        <td>${formatDate(user.start_date)}</td>
                        <td>${formatDate(user.end_date)}</td>
                    </tr>
                `;
                    tableBody.append(row);
                });
            } else {
                tableBody.append(`
                <tr>
                    <td colspan="4" class="text-muted text-center">No enrolled users</td>
                </tr>
            `);
            }

            $('#trainingModal').modal('show');
        }

        function formatDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            return isNaN(d.getTime()) ? '' : d.toLocaleDateString('en-GB'); // DD/MM/YYYY
        }

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-GB'); // DD/MM/YYYY
        }


        function handleTrainingClick(mode, id) {
            if (mode === 'Virtual') {
                window.location.href = '<?php echo site_url("admin/course_form/course_edit/"); ?>' + id;
            } else {
                window.location.href = '<?php echo site_url("admin/training_update/"); ?>' + id;
            }
        }


        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-GB');
        }

        window.onload = function() {
            handleSelectChange();
            checkTrainingIdInURL();
        };
    </script>
</body>

</html>