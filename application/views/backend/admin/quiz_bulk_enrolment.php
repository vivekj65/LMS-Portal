<?php
$this->load->database();

 $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

$this->db->select('quizzes.id, quizzes.title');
$this->db->from('quizzes');
$this->db->join('questions', 'questions.quiz_id = quizzes.id', 'left');
$this->db->where('quizzes.department', $department_id);
$this->db->group_by('quizzes.id');
$this->db->having('COUNT(questions.id) >', 0);
$query = $this->db->get();
$quizzes = $query->result_array();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Enrolment</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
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

        .modal_data {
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

        .close1 {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 30px;
            color:  #dc3545;
            cursor: pointer;
            background-color: transparent;  
            border: none;
            z-index: 1050;  
        }

        .close1:hover {
            color: #dc3545;  
        }

        #errorMessage {
            margin-top: 30px;
            font-size: 16px;
        }

        .bulk-enrol-form {
            display: none;
        }
    </style>
</head>
<body>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title">
                    <i class="mdi mdi-apple-keyboard-command title_icon"></i>Quiz User Enrollment
                </h4>
            </div>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('errors')): ?>
    <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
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
            $('#errorModal').on('hidden.bs.modal', function () {
                <?php $this->session->unset_userdata('errors'); ?>
                location.reload(); 
            });
        });
    </script>
<?php endif; ?>

<div class="text-center">
   <input type="checkbox" id="bulkEnrol" name="bulkEnrol" />
   <label for="bulkEnrol" style="font-weight: bold;">Bulk Enroll Users</label>
</div>

<!-- Modal for errors -->
<div id="errorModal1" class="modal_data">
    <div class="modal-content1">
        <span class="close1">&times;</span>
        <p style="margin-top:30px;" id="errorMessage"></p>
    </div>
</div>

<script>
function showErrorModal(message) {
    if (message && message.trim() !== '') {
        document.getElementById('errorMessage').innerText = message;
        var modal = document.getElementById('errorModal1');
        modal.style.display = "block"; 
    }
}

document.getElementsByClassName('close1')[0].onclick = function() {
    document.getElementById('errorModal1').style.display = "none";
}

window.onclick = function(event) {
    var modal = document.getElementById('errorModal1');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

$(document).ready(function() {
    $('#users').select2({
        placeholder: "Select Users",
        width: '100%',
        tags: true
    });

    $('#quiz').on('change', function() {
        var quiz_id = $(this).val();
        console.log('Selected Quiz ID:', quiz_id);  
        loadNonEnrolledUsers(quiz_id);
    });

    function loadNonEnrolledUsers(quiz_id) {
        if (!quiz_id) {
            $('#users').empty().trigger('change');
            return;
        }

        $.ajax({
            url: '<?php echo site_url("admin/get_non_enrolled_users_quiz"); ?>',
            method: 'GET',
            data: { quiz_id: quiz_id },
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
                console.error('AJAX error:', textStatus, errorThrown);  
                showErrorModal('Failed to fetch non-enrolled users. Please try again.');
            }
        });
    }

    if ($('#quiz').val()) {
        loadNonEnrolledUsers($('#quiz').val());
    }

    
    $('#users').on('change', function() {
        var selectedUsers = $(this).val();
        if (selectedUsers && selectedUsers.length > 5) {
            showErrorModal('You can Select Maximum of 5 users only. To Enroll More than 5 users, Please Enroll By Checking Bulk Enroll Users');
           
            $(this).val(selectedUsers.slice(0, 5)).trigger('change');  
        }
    });

    
    $('form').on('submit', function(event) {
        var selectedUsers = $('#users').val();
        if (selectedUsers && selectedUsers.length > 5) {
            showErrorModal('You can Select Maximum of 5 users only. To Enroll More than 5 users, Please Enroll By Checking Bulk Enroll Users');
            event.preventDefault();   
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
});
</script>
 

<div class="row justify-content-center">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body">
              <div class="col-lg-12 user-enrol-form">
                    <form action="quiz_user_enrolment/enrol" method="post">
                        <div class="form-group">
                            <label for="quiz">Select Quiz <span class="required">*</span></label><br />
                            <select name="quiz_id" id="quiz" class="form-control" required>
                                <option value="">-- Select Quiz --</option>
                                <?php foreach ($quizzes as $quiz): ?>
                                    <option value="<?php echo $quiz['id']; ?>"
                                        <?php echo set_select('quiz_id', $quiz['id']); ?>>
                                        <?php echo $quiz['title']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <br />
                            <label for="users">Select Users <span class="required">*</span></label><br />
                            <select name="user_ids[]" id="users" class="form-control" multiple="multiple" required>
                            </select>
                            <br /><br />
                            <button type="submit" class="btn btn-primary">Enroll</button>
			     <button type="button" class="btn btn-secondary" onclick="window.location.reload();"><?php echo get_phrase('Clear'); ?></button>

                        </div> 
                    </form>
                </div>

                <div class="col-lg-12 bulk-enrol-form">
<div class="wrapper text-center">
    <a href="<?php echo site_url('admin/quiz_download_csv'); ?>" class="btn btn-secondary mr-2">
        Download Quiz Enrollment CSV
    </a>
    <a href="<?php echo site_url('admin/quiz_download_excel'); ?>" class="btn btn-secondary">
        Download Quiz Enrollment Excel
    </a>
</div>

                   <br />
                   
                   <form action="quiz_bulk_enrolment/enrol" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="quiz"><?php echo 'Select Quiz'; ?><span class="required">*</span></label><br />
                            <select name="quiz_id" id="quiz" class="form-control" required>
                                <option value="">-- Select Quiz --</option>
                                <?php foreach ($quizzes as $quiz): ?>
                                    <option value="<?php echo $quiz['id']; ?>"><?php echo $quiz['title']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <br />
<label for="upload"><?php echo 'Bulk Enroll (CSV, XLS, XLSX files are allowed)'; ?><span class="required">*</span></label><br />
<input type="file" name="bulk_file" accept=".csv, .xls, .xlsx" required /><br /><br />
                            <button type="submit" class="btn btn-primary"><?php echo get_phrase('Enroll'); ?></button>
			    <button type="button" class="btn btn-secondary" onclick="window.location.reload();"><?php echo get_phrase('Clear'); ?></button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>