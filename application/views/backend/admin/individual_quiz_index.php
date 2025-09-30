<?php $this->load->model('Quiz_model'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Quizzes</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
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

        .pagination-info {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

        .search-form {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .search-form input, .search-form select {
            padding: 8px;
            font-size: 14px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .search-form button,
        .search-form .clear-btn {
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
            transition: 0.3s ease;
        }

        .search-form button {
            background-color: #007bff;
            color: white;
        }

        .search-form button:hover {
            background-color: #0056b3;
        }

        .search-form .clear-btn {
            background-color: #f44336;
            color: white;
        }

        .search-form .clear-btn:hover {
            background-color: #d32f2f;
            transform: scale(1.05);
        }

        .btn-create {
            background-color: #0056b3;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn-create:hover {
            background-color: #218838;
            color: white;
        }

        .modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            width: 60%;
            border-radius: 8px;
            position: relative;
        }

        .modal-content h4, .modal-content textarea {
            text-align: center;
        }

        .close {
            color: red;
            font-size: 30px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
            cursor: pointer;
        }

        .close:hover {
            color: darkred;
        }

        #updateQuizForm {
            text-align: center;
        }

        #quizDescription {
            width: 80%;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background-color: #313A46;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #212932;
        }
    </style>
</head>
<body>
<div class="container">
    <h4>Quizzes</h4>

    <div style="text-align: right; margin-bottom: 20px;">
        <a href="<?php echo site_url('admin/individual_quiz_create'); ?>" class="btn-create">
            <i class="fas fa-plus"></i> Create New Quiz
        </a>
    </div>

    <form method="get" action="<?php echo site_url('admin/individual_quiz_index'); ?>" class="search-form mt-3" id="filterForm">
        <select name="quiz_id" id="quizSelect" onchange="handleSelectChange();">
            <?php
            $quiz_id = isset($_GET['quiz_id']) ? $_GET['quiz_id'] : null;
            if (!$quiz_id) echo '<option value="">Select a Quiz</option>';
            foreach ($quizzes_filter as $quiz) {
                $selected = ($quiz['id'] == $quiz_id) ? 'selected' : '';
                echo '<option value="' . $quiz['id'] . '" ' . $selected . '>' . htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8') . '</option>';
            }
            ?>
        </select>
        <button type="submit" id="applyFilterButton">Apply Filter</button>
        <a href="<?php echo site_url('admin/individual_quiz_index'); ?>" id="clearFilterButton" class="clear-btn" style="display: none;">Clear</a>
    </form>

    <table id="quizzesTable" class="display">
        <thead>
        <tr>
            <th>Sr. No.</th>
            <th>Quiz Name</th>
            <th>Description</th>
            <th>Total Questions</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php $counter = $counter_start; ?>
        <?php foreach ($quizzes as $quiz): ?>
            <?php $has_questions = $this->Quiz_model->has_questions($quiz['id']); ?>
            <?php $question_count = $this->Quiz_model->get_question_count($quiz['id']); ?>
            <tr>
                <td><?php echo $counter++; ?></td>
                <td>
                    <a href="<?php echo site_url('admin/individual_quiz_view/' . $quiz['id']); ?>">
                        <?php echo htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </td>
                <td><?php echo htmlspecialchars($quiz['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($question_count, ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="actions">
                    <?php if ($has_questions): ?>
                        <a href="#" class="copy-url" data-quiz-id="<?php echo $quiz['id']; ?>" onclick="copyToClipboard(event, this)">
                            <i class="fas fa-link" style="color:green;" title="Copy URL"></i>
                        </a>
                    <?php else: ?>
                        <a href="#" class="copy-url" data-quiz-id="<?php echo $quiz['id']; ?>">
                            <i class="fas fa-link" style="color:gray;" title="No questions available"></i>
                        </a>
                    <?php endif; ?>
                    <a href="javascript:void(0);" onclick="openQuizPopup(<?php echo $quiz['id']; ?>)">
                        <i class="fas fa-info-circle" style="color:#6c757d;" title="Quiz Instructions"></i>
                    </a>
                    <a href="<?php echo site_url('admin/individual_quiz_update/' . $quiz['id']); ?>">
                        <i class="fas fa-edit" style="color:blue;" title="Edit"></i>
                    </a>
                    <a href="<?php echo site_url('admin/individual_quiz_delete/' . $quiz['id']); ?>"
                       onclick="return confirm('Are you sure you want to delete this quiz?');">
                        <i class="fas fa-trash-alt" style="color:red;" title="Delete"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div id="quizModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeQuizPopup()">&times;</span>
            <h4>Quiz Instructions</h4>
            <form id="updateQuizForm">
                <textarea id="quizDescription" name="instruction" rows="10" cols="100"></textarea><br>
                <input type="hidden" id="quizId" name="quiz_id" value="">
                <button type="button" onclick="updateQuizDescription()">Submit</button>
            </form>
        </div>
    </div>

    <div class="pagination-info"><?php echo $pagination_info; ?></div>
    <div class="pagination"><?php echo $pagination; ?></div>
</div> <!-- end container -->

<script>
    $(document).ready(function () {
        $('#quizzesTable').DataTable({
            "paging": false,
            "searching": false,
            "info": false,
            "lengthChange": false,
            "columnDefs": [{ "targets": 3, "orderable": false }]
        });
    });

    function copyToClipboard(event, element) {
        const quizId = $(element).data('quiz-id');
        const url = 'http://192.168.12.113/academy-lms/index.php/home/external_quiz_question/' + quizId;

        const el = document.createElement('textarea');
        el.value = url;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);

        $(element).html('<i class="fas fa-check" style="color:green;" title="Copied"></i>');
        setTimeout(() => {
            $(element).html('<i class="fas fa-link" style="color:green;" title="Copy URL"></i>');
        }, 5000);
    }

    function handleSelectChange() {
        let quizSelect = document.getElementById('quizSelect');
        let applyButton = document.getElementById('applyFilterButton');
        let clearButton = document.getElementById('clearFilterButton');
        if (quizSelect.value) {
            applyButton.style.display = 'inline-block';
            clearButton.style.display = 'none';
        } else {
            applyButton.style.display = 'inline-block';
            clearButton.style.display = 'none';
        }
    }

    function checkQuizIdInURL() {
        const urlParams = new URLSearchParams(window.location.search);
        const quizId = urlParams.get('quiz_id');
        if (quizId) {
            document.getElementById('applyFilterButton').style.display = 'none';
            document.getElementById('clearFilterButton').style.display = 'inline-block';
        }
    }

    document.getElementById('filterForm').onsubmit = function (event) {
        const quizSelect = document.getElementById('quizSelect');
        if (!quizSelect.value) {
            event.preventDefault();
            alert("Please select a quiz.");
        }
    };

    window.onload = function () {
        handleSelectChange();
        checkQuizIdInURL();
    };

    function openQuizPopup(quizId) {
        document.getElementById('quizDescription').value = '';
        document.getElementById('quizId').value = quizId;
        fetch('<?= site_url('admin/get_quiz_instruction'); ?>/' + quizId)
            .then(response => response.json())
            .then(data => {
                if (data.instruction) {
                    document.getElementById('quizDescription').value = data.instruction;
                }
            });
        document.getElementById('quizModal').style.display = "block";
    }

    function closeQuizPopup() {
        document.getElementById('quizModal').style.display = "none";
    }

    function updateQuizDescription() {
        const formData = new FormData(document.getElementById('updateQuizForm'));
        fetch('<?= site_url('admin/update_quiz_instruction'); ?>', {
            method: 'POST',
            body: formData
        }).then(response => response.json()).then(data => {
            if (data.success) {
                alert('Quiz Instruction Updated Successfully!');
                closeQuizPopup();
            } else {
                alert('Error Updating Quiz Instruction.');
            }
        }).catch(error => {
            console.error("Error Updating Quiz Instruction", error);
        });
    }
</script>
</body>
</html>