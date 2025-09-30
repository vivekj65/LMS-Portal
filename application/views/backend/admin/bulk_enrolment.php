<?php
$this->load->database();

$user_id = $this->session->userdata('user_id');
$department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
$department = $department_query->row();
$department_id = $department->department_id;

$this->db->select('id, title');
$this->db->from('course');
$this->db->where('department', $department_id);
$query = $this->db->get();
$courses = $query->result_array();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Management</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
    /* Your custom styles */
    .selected-user {
        display: inline-block;
        background-color: #313A46;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
        margin: 2px;
        position: relative;
        color: white;
    }

    .selected-user .remove-user {
        position: absolute;
        top: 0;
        right: 0;
        border: none;
        background: transparent;
        color: red;
        cursor: pointer;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__rendered .select2-selection__choice {
        background-color: #313A46;
        color: white;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__rendered .select2-selection__choice__remove {
        color: red;
    }

    .select2-container--default .select2-selection--multiple {
        max-height: 150px;
        overflow-y: auto;
    }

    #errorModal1 {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
    }

    .modal-content1 {
        background-color: white;
        margin: 10% auto;
        padding: 20px;
        width: 40%;
        border-radius: 4px;
        position: relative;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 30px;
        color: #dc3545;
        cursor: pointer;
        background-color: transparent;
        border: none;
        z-index: 1050;
    }

    .close:hover {
        color: #dc3545;
    }

    #errorMessage {
        margin-top: 30px;
        font-size: 16px;
    }

    .bulk-enrol-form {
        display: none;
    }

    .user-enrol-form {
        display: block;
    }
    </style>
</head>

<body>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="page-title"><i class="mdi mdi-apple-keyboard-command title_icon"></i> Course Enrollment
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Modal -->
    <div id="errorModal1" class="modal">
        <div class="modal-content1">
            <span class="close">&times;</span>
            <p id="errorMessage"></p>
        </div>
    </div>

    <?php if ($this->session->flashdata('errors')): ?>
    <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">Error</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->session->flashdata('errors'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('errors')): ?>
    <script type="text/javascript">
    $(document).ready(function() {
        $('#errorModal').modal('show');
        $('#errorModal').on('hidden.bs.modal', function() {
            <?php $this->session->unset_userdata('errors'); ?>
            location.reload();
        });
    });
    </script>
    <?php endif; ?>


    <!-- Toggle for Bulk Enrollment -->
    <div class="text-center">
        <input type="checkbox" id="bulkEnrol" name="bulkEnrol" />
        <label for="bulkEnrol" style="font-weight: bold;">Bulk Enroll Users</label>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-7">
            <div class="card">
                <div class="card-body">
                    <!-- User Enrollment Form -->
                    <div class="col-lg-12 user-enrol-form">
                        <form action="enrol_student/enrol" method="post">
                            <div class="form-group">
                                <label for="course_id">Select Course <span class="required">*</span></label><br />
                                <select name="course_id" id="course" class="form-control" required>
                                    <option value="">-- Select Course --</option>
                                    <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>"
                                        <?php echo set_select('course_id', $course['id']); ?>>
                                        <?php echo $course['title']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Add Start Date and End Date Fields -->
                            <div class="form-group">
                                <label for="start_date">Start Date <span class="required">*</span></label><br />
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">End Date <span class="required">*</span></label><br />
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>

                            <!-- <div class="form-group">
                                <label for="goal">Goal <span class="required">*</span></label><br />
                                <textarea name="goal" id="goal" class="form-control" rows="1" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="description">Description <span class="required">*</span></label><br />
                                <textarea name="description" id="description" class="form-control" rows="3"
                                    required></textarea>
                            </div> -->

                            <div class="form-group">
                                <label for="users">Select Users <span class="required">*</span></label><br />
                                <select name="user_ids[]" id="users" class="form-control" multiple="multiple" required>
                                    <!-- Users will be dynamically populated -->
                                </select>
                            </div>
                            <br />
                            <button type="submit" class="btn btn-primary">Enroll</button>
                        </form>

                    </div>

                    <!-- Bulk Enrollment Form -->
                    <div class="col-lg-12 bulk-enrol-form">
                        <div class="wrapper" style="text-align:center;">
                            <a href="<?php echo site_url('admin/download_csv'); ?>" class="btn btn-secondary">Download
                                Enrollment CSV</a>

                            <a href="<?php echo site_url('admin/download_excel'); ?>" class="btn btn-secondary">Download
                                Enrollment Excel</a>
                        </div>
                        <br/>
                        <form action="bulk_enrolment/enrol" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="course"><?php echo 'Select Course'; ?><span
                                        class="required">*</span></label><br />
                                <select name="course_id" id="course" class="form-control" required>
                                    <option value="">-- Select Course --</option>
                                    <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>"><?php echo $course['title']; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Add Start Date and End Date Fields -->
                            <div class="form-group">
                                <label for="start_date">Start Date <span class="required">*</span></label><br />
                                <input type="date" name="start_date" id="start_date" min="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">End Date <span class="required">*</span></label><br />
                                <input type="date" name="end_date" id="bulk_end_date" min="<?php echo date('Y-m-d'); ?>" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="upload"><?php echo 'Bulk Enroll (Only CSV file is Allowed)'; ?><span
                                        class="required">*</span></label><br />
                                <input type="file" name="csv_file" /><br /><br />
                                <button type="submit"
                                    class="btn btn-primary"><?php echo get_phrase('Upload'); ?></button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
            // Set today's date as the minimum selectable date
      const today = new Date().toISOString().split('T')[0];
    const startDateInput = document.getElementById("start_date");
    const endDateInput = document.getElementById("end_date");

    startDateInput.setAttribute("min", today);
    endDateInput.setAttribute("min", today);

    // When start date changes, update end date's min accordingly
    startDateInput.addEventListener("change", function () {
        const startDate = startDateInput.value;
        endDateInput.setAttribute("min", startDate);

        // If end date is earlier than start date, reset end date
        if (endDateInput.value < startDate) {
            endDateInput.value = "";
        }
    })
    

    const bulkStartDateInput = document.querySelector('.bulk-enrol-form #start_date');
const bulkEndDateInput = document.getElementById('bulk_end_date');

if (bulkStartDateInput && bulkEndDateInput) {
    bulkStartDateInput.setAttribute("min", today);
    bulkEndDateInput.setAttribute("min", today);

    bulkStartDateInput.addEventListener("change", function () {
        const startDate = bulkStartDateInput.value;
        bulkEndDateInput.setAttribute("min", startDate);

        // If end date is earlier than start date, reset end date
        if (bulkEndDateInput.value < startDate) {
            bulkEndDateInput.value = "";
        }
    });
}

    $(document).ready(function() {
        $('#users').select2({
            placeholder: "Select Users",
            width: '100%',
            tags: true
        });
        

        $('#course').on('change', function() {
            var course_id = $(this).val();
            loadNonEnrolledUsers(course_id);
        });

        function loadNonEnrolledUsers(course_id) {
            if (!course_id) {
                $('#users').empty().trigger('change');
                return;
            }

            $.ajax({
                url: '<?php echo site_url("admin/get_non_enrolled_users_course"); ?>',
                method: 'GET',
                data: {
                    course_id: course_id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#users').empty();
                        response.users.forEach(function(user) {
                            $('#users').append(new Option(user.name, user.id));
                        });
                        $('#users').trigger('change');
                    } else {
                        showErrorModal(response.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    showErrorModal('Failed to fetch non-enrolled users. Please try again.');
                }
            });
        }

        if ($('#course').val()) {
            loadNonEnrolledUsers($('#course').val());
        }

        $('#users').on('change', function() {
            var selectedUsers = $(this).val();
            if (selectedUsers.length > 5) {
                showErrorModal(
                    'You can Select Maximum of 5 users only. To Enroll More than 5 users, Please Enroll By Checking Bulk Enroll Users'
                );
                $(this).val(selectedUsers.slice(0, 5)).trigger('change');
            }
        });

        $('form').on('submit', function(event) {
            var selectedUsers = $('#users').val();
            if (selectedUsers.length > 5) {
                showErrorModal(
                    'You can Select Maximum of 5 users only. To Enroll More than 5 users, Please Enroll By Checking Bulk Enroll Users'
                );
                event.preventDefault();
            }
        });


        function showErrorModal(message) {
            $('#errorMessage').text(message);
            $('#errorModal1').show();
        }

        $('.close').on('click', function() {
            $('#errorModal1').hide();
        });


        $(window).on('click', function(event) {
            if (event.target == $('#errorModal1')[0]) {
                $('#errorModal1').hide();
            }
        });

        $('#bulkEnrol').change(function() {
            if ($(this).is(":checked")) {
                $(".user-enrol-form").hide();
                $(".bulk-enrol-form").show();
            } else {
                $(".user-enrol-form").show();
                $(".bulk-enrol-form").hide();
            }
        });

        // $('#tag').on('change', function() {
        //     var selectedTags = $(this).val(); // Get the selected values as an array
        //     if (selectedTags && selectedTags.includes('add_new')) {
        //         $('#newTagContainer').show(); // Show the input for adding a new tag
        //     } else {
        //         $('#newTagContainer').hide(); // Hide the input if "Add New Tag" is not selected
        //     }
        // });
    });
    </script>

</body>

</html>