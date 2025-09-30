<?php
    $departments = $this->crud_model->get_department()->result_array();
    $forms = $this->form_model->get_all_surveys(); 
    $users = $this->form_model->get_all_users();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Assign Survey</title>
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0px;
        }

        .container {
            background: #fff;
            max-width: 980px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin: 0 0 30px;
            font-size: 22px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .form-group {
            flex: 1 1 300px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group label span {
            font-weight: normal;
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: #555;
        }

        select,
        input[type="date"] {
            padding: 10px;
            font-size: 14px;
            margin-bottom: 15px;
        }

    

        .date-group {
            display: flex;
            gap: 20px;
        }

        .date-group .date-field {
            display: flex;
            flex-direction: column;
        }

        .recipient-group select {
            margin-bottom: 15px;
        }

        .recipient-group p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        /* Target selection */
        .target-selection {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .target-option {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .target-option input {
            margin: 0;
        }
        
        .target-option label {
            margin: 0;
            font-weight: normal;
        }

        /* Hidden sections */
        .recipient-section {
            display: none;
        }
        
        .recipient-section.active {
            display: block;
        }

        /* Modal styles */
        #surveyPreviewModal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.35);
        }

        #surveyPreviewModal > div {
            background: #fff;
            max-width: 700px;
            margin: 60px auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            padding: 30px;
            min-height: 120px;
        }

        #closePreviewModal {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 32px;
            color: #888;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Assign Survey</h1>
        
        <form id="assignSurveyForm" method="post" action="<?= site_url('form/assign_survey_enrolment') ?>" enctype="multipart/form-data">
        <!-- Target Selection -->
        <div class="target-selection">
            <label style="font-weight: bold; margin-bottom: 10px; display: block;">Survey For:</label>
            <div class="target-option">
                <input type="radio" id="targetUsers" name="surveyTarget" value="users" checked>
                <label for="targetUsers">Individual Users</label>
            </div>
            <div class="target-option">
                <input type="radio" id="targetDepartments" name="surveyTarget" value="departments">
                <label for="targetDepartments">Departments</label>
            </div>
        </div>
        <div class="form-row">
            <!-- Survey Selection -->
            <div class="form-group">
                <label for="survey">Survey Selection<span>Choose from existing surveys *</span></label>
                <select id="survey" class="form-control" name="form_id" required>
                    <option value="">Select Survey </option>
                    <?php foreach ($forms as $form): ?>
                        <option value="<?= $form['id'] ?>"><?= htmlspecialchars($form['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button id="previewBtn" class="btn btn-primary" type="button">Preview Survey</button>
            </div>
            <!-- Time Schedule -->
            <div class="form-group">
                <label>Time Schedule</label>
                <div class="date-group">
                    <div class="date-field">
                        <label for="startDate">Start Date*</label>
                        <input type="date" name="start_date" required class="form-control" id="startDate">
                    </div>
                    <div class="date-field">
                        <label for="endDate">End Date*</label>
                        <input type="date" name="end_date" required class="form-control" id="endDate">
                    </div>
                </div>
            </div>
        </div>
        <!-- Users Section -->
        <div class="form-row recipient-section active" id="users-section">
            <div class="form-group">
                <label style=""> Select User(s)* </label>
                <!-- Bulk Enroll Toggle -->
                <div style="margin-bottom:10px;">
                    <input type="checkbox" id="bulkEnrol" name="bulkEnrol" />
                    <label for="bulkEnrol" style="font-weight: bold;">Bulk Enroll Users</label>
                </div>
                <div id="individual-select-group">
                    <select id="individual" class="form-control" name="user_ids[]"  multiple>
                        <option value="">Select Individual(s)</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['email']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Bulk Enroll CSV Upload -->
                <div id="bulk-enrol-group" style="display:none;">
                    <a href="<?= site_url('admin/survey_download_csv'); ?>" class="btn btn-secondary btn-sm" style="margin-bottom:10px;">Download Survey Enrollment CSV</a>
                    <input type="file" name="csv_file" accept=".csv" class="form-control" />
                    <small class="text-muted">Upload CSV file for bulk enrollment</small>
                </div>
            </div>
        </div>
        <!-- Departments Section -->
        <div class="form-row recipient-section" id="departments-section">
            <div class="form-group recipient-group">
                <label>Select Department(s)</label>
                <select class="form-control" name="dep[]" id="departmentSelect" multiple>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['deptName'] ?>">
                            <?= $dept['deptName'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="button-group">
            <button class="btn btn-secondary" type="button">Cancel</button>
            <!-- <button class="btn btn-secondary" type="button">Save as Draft</button> -->
            <button class="btn btn-primary" type="submit">Assign Now</button>
        </div>
    </form>
    </div>

    <!-- Survey Preview Modal (Bootstrap) -->
    <div class="modal fade" id="surveyPreviewModal" tabindex="-1" aria-labelledby="surveyPreviewModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title fw-semibold" id="surveyPreviewModalLabel">📄 Survey Preview</h5>
            <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button> -->
          </div>
          <div class="modal-body p-4" id="surveyPreviewContent" style="background-color: #f9f9f9;">
       
          </div>
        </div>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
               // Set today's date as the minimum selectable date
      const today = new Date().toISOString().split('T')[0];
const startDateInput = document.getElementById("startDate");
const endDateInput = document.getElementById("endDate");

startDateInput.setAttribute("min", today);
endDateInput.setAttribute("min", today);

// When start date changes, update end date's min accordingly
startDateInput.addEventListener('change', function() {
    endDateInput.setAttribute('min', this.value);
    if (endDateInput.value < this.value) {
        endDateInput.value = this.value;
    }
});


    


        document.getElementById('previewBtn').addEventListener('click', function() {
            const selectedSurvey = document.getElementById('survey').value;
            if (!selectedSurvey) {
                alert('Please select a survey to preview.');
                return;
            }
            // Show loading
            document.getElementById('surveyPreviewContent').innerHTML = '<p>Loading preview...</p>';
            // Fetch survey preview via AJAX
            fetch('<?= base_url('form/preview_survey') ?>/' + selectedSurvey)
                .then(res => res.text())
                .then(html => {
                    document.getElementById('surveyPreviewContent').innerHTML = html;
                })
                .catch(() => {
                    document.getElementById('surveyPreviewContent').innerHTML = '<p style="color:red">Failed to load preview.</p>';
                });
            // Show Bootstrap modal
            const previewModal = new bootstrap.Modal(document.getElementById('surveyPreviewModal'));
            previewModal.show();
        });

        // Initialize Select2 for user multi-select and department select
        $(document).ready(function() {
            $('#individual').select2({
                placeholder: 'Select Individual(s)',
                allowClear: true,
                width: '100%'
            });
            
            $('#departmentSelect').select2({
                placeholder: 'Select Department(s)',
                allowClear: true,
                width: '100%'
            });
            
            // Toggle bulk enroll UI
            $('#bulkEnrol').change(function() {
                if ($(this).is(":checked")) {
                    $('#individual-select-group').hide();
                    $('#bulk-enrol-group').show();
                    // Change form action to bulk enrol endpoint
                    $('#assignSurveyForm').attr('action', '<?= site_url('form/bulk_enrol_students') ?>');
                } else {
                    $('#individual-select-group').show();
                    $('#bulk-enrol-group').hide();
                    // Change form action back to single enrol endpoint
                    $('#assignSurveyForm').attr('action', '<?= site_url('form/assign_survey_enrolment') ?>');
                }
            });
            
            // Toggle between users and departments sections
            $('input[name="surveyTarget"]').change(function() {
                const target = $(this).val();
                $('.recipient-section').removeClass('active');
                $(`#${target}-section`).addClass('active');
                // Change form action based on selection
                if (target === 'departments') {
                    $('#assignSurveyForm').attr('action', '<?= site_url('form/assign_survey_to_departments') ?>');
                } else {
                    // Default to single user assign endpoint
                    $('#assignSurveyForm').attr('action', '<?= site_url('form/assign_survey_enrolment') ?>');
                }
            });
        });
    </script>
</body>
</html>