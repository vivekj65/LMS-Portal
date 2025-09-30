<!DOCTYPE html>
    <html>

    <head>
        <title>Add Questions</title>
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
        <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script> -->
        <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 950px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        button {
            background-color: #727CF5;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        label {
            display: block;
            margin: 8px 0 4px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            margin-top:10px;
        }

        select {
            width: 00%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .option-group {
            margin-bottom: 10px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
        }

.modal-content {
    background-color: #fff;
    padding: 20px;
    border: none;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    border-radius: 8px;

    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.input-with-radio {
    position: relative;
    width: 100%;
}

.input-with-radio input[type="text"]:focus {
    border-color: #727CF5;
    outline: none;
    box-shadow: 0 0 4px rgba(114, 124, 245, 0.3);
}



.input-with-radio input[type="text"] {
    border: 2px solid #A5B4FC; /* Soft blue */
    box-shadow: 0 0 6px rgba(165, 180, 252, 0.4); /* Softer glow */
    width: 100%;
    padding: 10px 40px 10px 10px;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
}




.input-with-radio input[type="radio"]:checked::after {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #727CF5;
    font-weight: bold;
    font-size: 14px;
}

.input-with-radio input[type="radio"] {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    cursor: pointer;
}

@media (max-width: 600px) {
    .option-group {
        padding: 12px;
    }
    .input-with-radio input[type="text"] {
        font-size: 13px;
    }
}



.question-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.question-row label {
    font-weight: bold;
    font-size: 16px;
}

/* Existing styles */
.question-type-button {
    display: flex;
    align-items: center;
    background-color: #727CF5;
    color: white;
    padding: 5px 12px;
    border-radius: 4px;
    width: 150px; 
    gap: 10px;
}

.question-type-button .label-text {
    font-weight: bold;
    white-space: nowrap;
}

.question-type-button select {
    background-color: white;
    color: #333;
    border: none;
    padding: 1px 8px;
    border-radius: 4px;
    font-size: 14px;
}

        .close-button {
            color: #aaa;
            font-size: 40px;
            font-weight: bold;
            position: absolute;
            top: 10px;
            right: 20px;
        }

        .close-button:hover,
        .close-button:focus {
            color: #333;
            text-decoration: none;
            cursor: pointer;
        }

        h4 {
            margin-top: 0;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            height: 60%;
            justify-content: center;
        }

        input[type="submit"] {
            margin-top: 20px;
            background-color: #727CF5;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            display: none;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
            color: #333;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:nth-child(odd) {
            background-color: #fff;
        }

        tr:hover {
            background-color: #f1f1f1;
        }


        .table-container {
            overflow-x: auto;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .pagination span,
        .pagination a {
            margin: 0 5px;
        }

        .pagination span.current {
            font-weight: bold;
        }
           
        .error-popup {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-bottom: 15px;
            font-weight: bold;
            display: block;
            position: relative;
            width: 100%;
            margin-top: 10px;
        }

        /* Optional: Adding an icon to the error message */
        .error-message:before {
            content: "⚠️ ";
            font-size: 20px;
            padding-right: 10px;
        }

.options-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 20px;
}



.option-group {
background: linear-gradient(135deg, #dfe9f3, #e2dffb);
border: 1px solid #b6c8f9;

    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s;
        max-width: 500px;   
    width: 90%;       
    margin: 0 auto;   

}

.option-group:hover {
    transform: scale(1.02);
    box-shadow: 0 4px 10px rgba(114, 124, 245, 0.2);
}


.option-group label {
    font-weight: bold;
    color: #3a3a3a;
    margin-bottom: 8px;
}



.option-group input[type="text"] {
    margin-bottom: 10px;
}

        </style>
    </head>

    <body>
        <?php if ($this->session->flashdata('success_questions')): ?>
        <div id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success_questions'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error_message')): ?>
        <div id="failedAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('error_message'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>


        <script>
        $(document).ready(function() {

            <?php if ($this->session->flashdata('success_questions')): ?>
            setTimeout(function() {
                $('#successAlert').alert('close');
                <?php $this->session->unset_userdata('success_questions'); ?>
            }, 3000);
            <?php endif; ?>
        });
        </script>

        <script>
        $(document).ready(function() {

            <?php if ($this->session->flashdata('error_message')): ?>
            setTimeout(function() {
                $('#failedAlert').alert('close');
                <?php $this->session->unset_userdata('error_message'); ?>
            }, 3000);
            <?php endif; ?>
        });
        </script>

        <div class="container">
            <h4><?php echo htmlspecialchars($quiz['title'], ENT_QUOTES, 'UTF-8'); ?> Questions</h4>

            <a href="javascript:window.history.back();" class="back-button">
                <button style="background-color:#313A46">
                    <i class="fa fa-arrow-left"></i> Back
                </button>
            </a>

            <button id="openFormButton">Add New Question</button>
            <br /><br />
            <table id="questionsTable" class="display">
                <thead>
                    <tr>
                        <th>Question Number</th>
                        <th>Question Text</th>
                        <th>Option A</th>
                        <th>Option B</th>
                        <th>Option C</th>
                        <th>Option D</th>
                        <th>Correct Answer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $index => $question): ?>
                    <?php 
                            $current_page = $this->uri->segment(4) ? $this->uri->segment(4) : 0;
                            $limit = 10;
                ?>
                    <tr>
                        <td><?php echo $index + 1 + $current_page ?></td>
                        <td><?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($question['optiona'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($question['optionb'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($question['optionc'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($question['optiond'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($question['correct_ans'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="actions">
                            <a href="#" class="edit-question"
                                data-id="<?php echo htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-question="<?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-question_type="<?php echo htmlspecialchars($question['question_type'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-optiona="<?php echo htmlspecialchars($question['optiona'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-optionb="<?php echo htmlspecialchars($question['optionb'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-optionc="<?php echo htmlspecialchars($question['optionc'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-optiond="<?php echo htmlspecialchars($question['optiond'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-correct_ans="<?php echo htmlspecialchars($question['correct_ans'], ENT_QUOTES, 'UTF-8'); ?>"
                                title="Edit">
                                <i class="fas fa-edit" style="color:blue;"></i></a> &nbsp;
                            <a href="<?php echo site_url('admin/individual_question_delete/' . htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8')); ?>"
                                onclick="return confirm('Are you sure you want to delete this <?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?> question?');">
                                <i class="fas fa-trash-alt" style="color:red;" title="Delete"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="pagination">
                <?php echo $pagination; ?>
            </div>
        </div>


        <div id="questionModal" class="modal">
            <div class="modal-content">
                <!-- <span class="close-button">&times;</span> -->
                <?php if (isset($error_message)): ?>
                <div class="error"><?= $error_message ?></div>
                <?php endif; ?>
                <span class="close-button" onclick="redirectToHistory()">&times;</span>
                <script>
                function redirectToHistory() {
                    window.location.href = "<?php echo site_url('admin/individual_quiz_view/'.$quiz['id']); ?>";
                }
                </script>
                <h4>Quiz Questions <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24" height="24" viewBox="0 0 24 24">
                    <image xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAAAXNSR0IArs4c6QAAAdhJREFUSEu1VetNw0AMPjuLpFtAhNR2C4iQaCZpM0mLhAJbNEgosAVhkJyRm17Oce5S9Uf7s+f4e/gF5sY/uHF+cxXA3SOlPx/QXkNqFoATItoNESwBzEokbo2h2hj8bCo4zAFGAbK82xkDW/Uxs0/1f9bCOqZsAsCsAWjvGVOJiPXXG9Quca+MFRETYEBW9NpUyU6rmQDcP9njOXmLCIVOLJk6C71SKLRlIwBnC5Gpv99x7dhkOW2I6MUBs//WYunA+N0Y2rMSbdcA8PBMK2vpyEkRYe2Y9yzptwejUhS8bSpceBLd3hjYaHIDQJb3AZxEesnAXUfbJIHSgTobY0SshYVTJwAss0zlY6z9HICODQFLAOKETYWzs+Hblw5NlRSShHgbXDglc/5r/7SCS3Gh9xOAKOSocBogy+2sSt9NXt2kBjGLPImpNbqTjPHzMACECnTNUuPYLJ82ilDQD8tcHfoiYhtacHKOpAsDwNkCHrRUz0LPblh+wTo59tIe/m7UkoJFcA8h2m1oRTt7Q+onPT9e0+OpjrQt76DTCg8NaXCo1C0YjgsiLzNOZlN5hJg5ERShmxCd2uldiPXUvMqLN9kfF7skAj5GfNX+9BGKwV8EuHYWdPw/181oKJ4BG40AAAAASUVORK5CYII=" x="0" y="0" width="24" height="24"/>
                  </svg> <hr></h4>
                  

                <form action="<?php echo site_url('admin/individual_quiz_view/'.$quiz['id']); ?>" id="editQuestionForm"
                    method="post">
                    <input type="hidden" name="question_id" id="question_id" value="">

    <!-- Flex container row with label and dropdown -->
    <div class="question-row">
        <label for="question_text">Question:</label>

        <div class="question-type-button">
            <span class="label-text">Question Type:</span>
            <select name="question_type" id="question_type" required onchange="updateOptions()">
                <option value="true_false">True/False</option>
                <option value="3_option">3 Options</option>
                <option value="4_option">4 Options</option>
            </select>
        </div>
    </div>

<!-- Input field on a new line -->
<input type="text" name="question_text" id="question_text" required
       oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s.,?!]/g, '')">


<div class="options-container">
    <div class="option-group" id="optiona-group">
        <label for="optiona">Option A:</label>
        <div class="input-with-radio">
            <input type="text" name="optiona" id="optiona" required>
            <input type="radio" name="correct_option" value="A" class="correct-radio" title="Mark as correct">
        </div>
    </div>

    <div class="option-group" id="optionb-group">
        <label for="optionb">Option B:</label>
        <div class="input-with-radio">
            <input type="text" name="optionb" id="optionb" required>
            <input type="radio" name="correct_option" value="B" class="correct-radio" title="Mark as correct">
        </div>
    </div>

    <div class="option-group" id="optionc-group">
        <label for="optionc">Option C:</label>
        <div class="input-with-radio">
            <input type="text" name="optionc" id="optionc">
            <input type="radio" name="correct_option" value="C" class="correct-radio" title="Mark as correct">
        </div>
    </div>

    <div class="option-group" id="optiond-group" style="display:none;">
        <label for="optiond">Option D:</label>
        <div class="input-with-radio">
            <input type="text" name="optiond" id="optiond">
            <input type="radio" name="correct_option" value="D" class="correct-radio" title="Mark as correct">
        </div>
    </div>
</div>
<div class="option-group" style="display: none;">
    <input type="hidden" name="correct_ans" id="correct_ans" readonly required>
    <span id="error-message" style="color: red; display: none;">
        The correct answer must match one of the options.
    </span>
</div>

                    <br>
                    <input type="submit" value="Submit Question" id="submitBtn">
                </form>
            </div>
        </div>

        <script>
        function updateOptions() {
            const questionType = document.getElementById('question_type').value;
            const optionCGroup = document.getElementById('optionc-group');
            const optionDGroup = document.getElementById('optiond-group');
            const optionC = document.getElementById('optionc');
            const optionD = document.getElementById('optiond');

            if (questionType === 'true_false') {
                optionCGroup.style.display = 'none';
                optionDGroup.style.display = 'none';
                document.getElementById('optiona').value = '';
                document.getElementById('optionb').value = '';
                optionC.value = '';
                optionD.value = '';
                optionC.disabled = true;
                optionD.disabled = true;
                optionC.required = false;
                optionD.required = false;
            } else if (questionType === '3_option') {
                optionCGroup.style.display = 'block';
                optionDGroup.style.display = 'none';
                optionC.disabled = false;
                optionD.disabled = true;
                optionC.required = true;
                optionD.required = false;
                optionD.value = '';
            } else if (questionType === '4_option') {
                optionCGroup.style.display = 'block';
                optionDGroup.style.display = 'block';
                optionC.disabled = false;
                optionD.disabled = false;
                optionC.required = true;
                optionD.required = true;
            }
        }

        // Ensure updateOptions is called on page load and on change
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('question_type').addEventListener('change', updateOptions);
            updateOptions();

            // Modal logic
            const modal = document.getElementById("questionModal");
            const openFormButton = document.getElementById("openFormButton");
            const closeButton = document.getElementsByClassName("close-button")[0];
            const editButtons = document.querySelectorAll('.edit-question');

            // Open modal for new question
            openFormButton.onclick = function(event) {
                event.preventDefault();
                clearForm();
                modal.style.display = "block";
                updateOptions();
            };

            // Open modal for editing
            editButtons.forEach(button => {
                button.onclick = function() {
                    const id = this.getAttribute('data-id');
                    const question_text = this.getAttribute('data-question');
                    const optiona = this.getAttribute('data-optiona');
                    const optionb = this.getAttribute('data-optionb');
                    const optionc = this.getAttribute('data-optionc') || '';
                    const optiond = this.getAttribute('data-optiond') || '';
                    const correct_ans = this.getAttribute('data-correct_ans');
                    const question_type = this.getAttribute('data-question_type') || '';

                    document.getElementById('question_id').value = id;
                    document.getElementById('question_text').value = question_text;
                    document.getElementById('optiona').value = optiona;
                    document.getElementById('optionb').value = optionb;
                    document.getElementById('optionc').value = optionc;
                    document.getElementById('optiond').value = optiond;
                    document.getElementById('correct_ans').value = correct_ans;
                    document.getElementById('question_type').value = question_type;

                    updateOptions();

                    modal.style.display = "block";
                };
            });

            // Close modal on outside click
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            };

            // Close modal on close button
            closeButton.onclick = function() {
                modal.style.display = "none";
            };

            // Form reset
            function clearForm() {
                document.getElementById('editQuestionForm').reset();
                document.getElementById('question_id').value = '';
                document.getElementById('correct_ans').value = '';
                // Reset radio buttons
                const radios = document.querySelectorAll('input[name="correct_option"]');
                radios.forEach(radio => radio.checked = false);
                updateOptions();
            }

            // Correct answer radio logic
            const radios = document.querySelectorAll('input[name="correct_option"]');
            radios.forEach(radio => {
                radio.addEventListener('change', function() {
                    const optionId = 'option' + this.value.toLowerCase();
                    const optionValue = document.getElementById(optionId).value;
                    document.getElementById('correct_ans').value = optionValue;
                    validateCorrectAnswer();
                });
            });

            // Update correct answer if option value changes
            ['a', 'b', 'c', 'd'].forEach(letter => {
                const input = document.getElementById('option' + letter);
                if (input) {
                    input.addEventListener('input', function() {
                        const selectedRadio = document.querySelector(
                            'input[name="correct_option"]:checked');
                        if (selectedRadio && selectedRadio.value.toLowerCase() === letter) {
                            document.getElementById('correct_ans').value = this.value;
                        }
                        validateCorrectAnswer();
                    });
                }
            });

            document.getElementById('correct_ans').addEventListener('input', validateCorrectAnswer);

            function validateCorrectAnswer() {
                const optionA = document.getElementById('optiona').value;
                const optionB = document.getElementById('optionb').value;
                const optionC = document.getElementById('optionc').value;
                const optionD = document.getElementById('optiond').value;
                const correctAns = document.getElementById('correct_ans').value;
                const submitBtn = document.getElementById('submitBtn');
                const errorMessage = document.getElementById('error-message');
                submitBtn.style.display = 'none';
                errorMessage.style.display = 'none';

                let valid = false;
                if (correctAns === optionA || correctAns === optionB) valid = true;
                if (!document.getElementById('optionc').disabled && correctAns === optionC) valid = true;
                if (!document.getElementById('optiond').disabled && correctAns === optionD) valid = true;

                if (valid) {
                    errorMessage.style.display = 'none';
                    submitBtn.disabled = false;
                    submitBtn.style.display = 'inline';
                } else {
                    errorMessage.style.display = 'inline';
                    submitBtn.disabled = true;
                    submitBtn.style.display = 'none';
                }
            }
        });
        </script>

    </body>

    </html> 