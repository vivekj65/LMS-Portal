<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz User Enrolment</title>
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

        /* Modal Styles */
        #errorModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            width: 40%;
            border-radius: 4px;
        }

        .close1 {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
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

<div id="errorModal" class="modal_data">
    <div class="modal-content">
        <span class="close1">&times;</span>
        <p style="margin-top:30px;" id="errorMessage"></p>
    </div>
</div>

<script>
function showErrorModal(message) {
    if (message && message.trim() !== '') {
        document.getElementById('errorMessage').innerText = message;
        var modal = document.getElementById('errorModal');
        modal.style.display = "block"; 
    }
}

document.getElementsByClassName('close1')[0].onclick = function() {
    document.getElementById('errorModal').style.display = "none";
}

window.onclick = function(event) {
    var modal = document.getElementById('errorModal');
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
});
</script>

<div class="row justify-content-center">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body">
                <div class="col-lg-12">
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
            </div>
        </div>
    </div>
</div>

</body>
</html>

