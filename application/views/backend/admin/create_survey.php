<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Creator with Preview</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #4285f4;
            --primary-light: #e8f0fe;
            --text-dark: #202124;
            --text-medium: #5f6368;
            --text-light: #70757a;
            --border-color: #dadce0;
            --bg-light: #f8f9fa;
            --success-color: #34a853;
            --danger-color: #ea4335;
            --warning-color: #fbbc04;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
            padding: 20px;
        }

        /* Side Panel Styling */
        .side-panel {
            width: 280px;
            background: white;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 20px;
            position: relative;
            z-index: 100;
            transition: all 0.3s ease;
            height: 100%;
        }

        .panel-section {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border-color);
        }

        .panel-section h3 {
            font-size: 16px;
            font-weight: 500;
            color: var(--text-medium);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .panel-section h3 i {
            margin-right: 10px;
            color: var(--primary-color);
        }

        .style-control {
            margin-bottom: 15px;
        }

        .style-control label {
            display: block;
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        select, input[type="color"] {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-family: inherit;
            background: white;
            color: var(--text-dark);
        }

        .color-palette {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-top: 10px;
        }

        .color-option {
            width: 100%;
            height: 30px;
            border-radius: 4px;
            cursor: pointer;
            transition: transform 0.2s;
            border: 2px solid transparent;
        }

        .color-option:hover {
            transform: scale(1.1);
        }

        .color-option.active {
            border-color: var(--text-dark);
        }

        /* Main Content */
        .main-content, .preview-modal-content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: var(--bg-light);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .preview-modal-content {
            margin: 60px auto;
            width: 90%;
            max-width: 600px;
            position: relative;
            min-height: 120px;
            background: white;
        }

        @media (max-width: 576px) {
            .main-content, .preview-modal-content {
                padding: 15px;
            }
        }

        .form-header {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
        }

        .form-title {
            font-family: 'Google Sans', sans-serif;
            font-weight: 400;
            font-size: 32px;
            color: var(--text-dark);
            border: none;
            width: 100%;
            padding: 10px 0;
            margin-bottom: 10px;
            border-bottom: 1px solid transparent;
        }

        .form-title:focus {
            border-bottom: 1px solid var(--primary-color);
            outline: none;
        }

        .form-description {
            font-size: 14px;
            color: var(--text-medium);
            border: none;
            width: 100%;
            padding: 10px 0;
            border-bottom: 1px solid transparent;
        }

        .form-description:focus {
            border-bottom: 1px solid var(--primary-color);
            outline: none;
        }

        /* Question Block */
        .question-block {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 25px;
            position: relative;
            transition: all 0.3s ease;
        }

        .question-block:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .question-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .question-input {
            flex: 1;
            font-size: 16px;
            padding: 10px 0;
            border: none;
            border-bottom: 1px solid var(--border-color);
            margin-right: 15px;
            font-weight: 500;
        }

        .question-input:focus {
            border-bottom: 2px solid var(--primary-color);
            outline: none;
        }

        .question-type {
            width: 180px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            background: white;
            font-size: 14px;
        }

        /* Question Options */
        .question-options {
            margin: 20px 0;
        }

        .option-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .option-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 14px;
        }

        .option-remove {
            margin-left: 10px;
            color: var(--danger-color);
            cursor: pointer;
            background: none;
            border: none;
            font-size: 18px;
        }

        .add-option {
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 14px;
            background: none;
            border: none;
        }

        .add-option i {
            margin-right: 5px;
        }

        .rating-container {
            display: flex;
            margin: 15px 0;
        }

        .rating-star {
            font-size: 28px;
            color: #ccc;
            margin-right: 5px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .rating-star.active {
            color: var(--warning-color);
        }

        .short-answer {
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-color);
            color: var(--text-light);
            font-style: italic;
        }

        .question-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
        }

        .required-toggle {
            display: flex;
            align-items: center;
            margin-right: auto;
        }

        .toggle-label {
            margin-left: 10px;
            font-size: 14px;
            color: var(--text-medium);
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 20px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: var(--primary-color);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(20px);
        }

        .delete-question {
            background: none;
            border: none;
            color: var(--danger-color);
            cursor: pointer;
            font-size: 16px;
            padding: 5px;
        }

        /* Add Question Button */
        .add-question {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 15px;
            background: white;
            border: 1px dashed var(--border-color);
            border-radius: 8px;
            color: var(--text-medium);
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-question:hover {
            background: var(--primary-light);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .add-question i {
            margin-right: 10px;
        }

        /* Footer */
        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .submit-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 12px 28px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: #3367d6;
        }

        .preview-btn {
            background: var(--primary-light);
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 4px;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            margin-right: 10px;
            transition: background 0.3s, color 0.3s;
        }
        .preview-btn:hover {
            background: var(--primary-color);
            color: #fff;
        }
        .preview-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            overflow: auto;
            background-color: rgba(0,0,0,0.35);
            transition: background 0.2s;
        }
        .preview-modal-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            background-color: var(--bg-light);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin: 60px auto;
            width: 90%;
            max-width: 600px;
            position: relative;
            min-height: 120px;
        }
        .close-preview {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 32px;
            color: #888;
            cursor: pointer;
            font-weight: bold;
            transition: color 0.2s;
        }
        .close-preview:hover {
            color: var(--danger-color);
        }
        #previewContent h2 {
            font-family: 'Google Sans', sans-serif;
            font-size: 28px;
            color: var(--primary-color);
            margin-bottom: 8px;
        }
        #previewContent p {
            font-size: 15px;
            color: #666;
            margin-bottom: 18px;
        }
        #previewContent input[type="text"], #previewContent select {
            font-size: 15px;
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #dadce0;
            margin-top: 4px;
            margin-bottom: 8px;
            width: auto;
            min-width: 120px;
        }
        #previewContent label {
            font-size: 15px;
            margin-bottom: 4px;
            cursor: pointer;
        }
        #previewContent .preview-rating {
            display: inline-block;
            margin-top: 6px;
        }
        #previewContent .preview-star {
            font-size: 22px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
            margin-right: 2px;
        }
        #previewContent .preview-star.selected {
            color: #fbbc04;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
            }
            
            .side-panel {
                width: 100%;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
        }

        @media (max-width: 576px) {
            .main-content, .preview-modal-content {
                padding: 15px;
            }
        }

        .drag-handle {
            cursor: grab;
            margin-right: 12px;
            color: #bbb;
            font-size: 18px;
            user-select: none;
        }
        .question-block.dragging {
            opacity: 0.5;
        }
        .question-block.drag-over {
            border: 2px dashed var(--primary-color);
            background-color: var(--primary-light);
        }
        
        /* Preview-specific styles */
        .preview-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .preview-question {
            margin-bottom: 25px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .preview-question label {
            display: block;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .preview-options {
            margin: 15px 0;
        }
        .preview-option {
            margin-bottom: 10px;
        }
        .preview-required {
            color: #ea4335;
            margin-left: 5px;
        }

         .preview-form {
        font-family: 'Segoe UI', sans-serif;
    }

    .preview-form .form-header {
        padding: 1rem 0;
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 1.5rem;
    }

    .preview-form .form-title {
        font-size: 1.75rem;
        font-weight: 600;
        color: #333;
    }

    .preview-form .form-description {
        font-size: 1rem;
        color: #666;
    }

    .preview-question {
        background: #fff;
        border: 1px solid #e3e3e3;
        border-radius: 0.5rem;
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .preview-question label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
        color: #222;
    }

    .preview-required {
        color: red;
        font-size: 1rem;
        margin-left: 4px;
    }

    .preview-options {
        padding-top: 0.5rem;
    }

    .preview-option {
        margin-bottom: 0.5rem;
    }

    .rating-container {
        display: flex;
        gap: 8px;
    }

    .rating-star {
        font-size: 1.5rem;
        cursor: pointer;
        color: #ccc;
        transition: color 0.2s;
    }

    .rating-star.active {
        color: #ffc107;
    }

    .form-control[readonly] {
        background-color: #e9ecef;
        opacity: 1;
    }

    .bg-primary{
        background: var(--primary-color)
    }
    
    /* Hidden rating input */
    .rating-input {
        /* display: none; */
    }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> Survey Create Form
                </h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>


<div class="container">
   <form action="insert_form" method="post" id="myForm" name="form_data">
        <div class="row">
            <!-- Main Content Area -->
            <div class="main-content">
                <div class="form-header">
                    <input type="text" class="form-title" required placeholder="Training Feedback Form" pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed" name="form_name" >
                    <input type="text" class="form-description" required pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed" placeholder="Please provide your feedback on the training session"  name="form_des" >
                </div>
                
                <!-- Question Blocks -->
                <div class="question-blocks">
                    <!-- Trainer Name -->
                    <div class="mb-3">
                        <label for="trainerName" class="form-label">Trainer Name</label>    
                        <input type="text" required pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed" class="form-control" id="trainerName" name="trainer_name" placeholder="Enter trainer name">
                    </div>

              
                

            

                </div>
                
                <!-- Add Question Button -->
                <button type="button" class="add-question">
                    <i class="fas fa-plus"></i> Add Question
                </button>
                
                <!-- Form Footer -->
                <div class="form-footer">
                    <button type="button" class="preview-btn" id="previewBtn">Preview</button>
                    <button type="submit" class="submit-btn">Create Form</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Side Panel for Styling -->
    <div class="side-panel">
        <div class="panel-section">
            <h3><i class="fas fa-heading"></i> Header Styling</h3>
            <div class="style-control">
                <label>Font Family</label>
                <select id="header-font">
                    <option value="'Google Sans', sans-serif">Google Sans</option>
                    <option value="'Roboto', sans-serif">Roboto</option>
                    <option value="Arial, sans-serif">Arial</option>
                    <option value="'Times New Roman', serif">Times New Roman</option>
                </select>
            </div>
            <div class="style-control">
                <label>Font Size</label>
                <select id="header-size">
                    <option value="32px">Large</option>
                    <option value="28px">Medium</option>
                    <option value="24px">Small</option>
                </select>
            </div>
        </div>
        
        <div class="panel-section">
            <h3><i class="fas fa-font"></i> Body Styling</h3>
            <div class="style-control">
                <label>Font Family</label>
                <select id="body-font">
                    <option value="'Roboto', sans-serif">Roboto</option>
                    <option value="'Google Sans', sans-serif">Google Sans</option>
                    <option value="Arial, sans-serif">Arial</option>
                    <option value="'Times New Roman', serif">Times New Roman</option>
                </select>
            </div>
            <div class="style-control">
                <label>Font Size</label>
                <select id="body-size">
                    <option value="16px">Normal</option>
                    <option value="18px">Large</option>
                    <option value="14px">Small</option>
                </select>
            </div>
        </div>
        
        <div class="panel-section">
            <h3><i class="fas fa-palette"></i> Theme Color</h3>
            <div class="color-palette">
                <div class="color-option active" style="background-color: #4285f4;" data-color="#4285f4"></div>
                <div class="color-option" style="background-color: #ea4335;" data-color="#ea4335"></div>
                <div class="color-option" style="background-color: #34a853;" data-color="#34a853"></div>
                <div class="color-option" style="background-color: #fbbc04;" data-color="#fbbc04"></div>
                <div class="color-option" style="background-color: #673ab7;" data-color="#673ab7"></div>
                <div class="color-option" style="background-color: #ff5722;" data-color="#ff5722"></div>
                <div class="color-option" style="background-color: #009688;" data-color="#009688"></div>
                <div class="color-option" style="background-color: #e91e63;" data-color="#e91e63"></div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-semibold" id="previewModalLabel">📄 Form Preview</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="previewContent" style="background-color: #f9f9f9;">
        <!-- Form preview will be injected here -->
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

        // Add new question
    document.querySelector('.add-question').addEventListener('click', function () {
        const container = document.getElementById('questionBlocks');

        const questionDiv = document.createElement('div');
        questionDiv.classList.add('question-block');
        questionDiv.innerHTML = `
            <input type="text" class="form-control mb-2 question-input" name="questions[]" placeholder="Enter question">
        `;
        container.appendChild(questionDiv);
    });

    // Form validation with SweetAlert
    document.getElementById('myForm').addEventListener('submit', function (e) {
        const questionInputs = document.querySelectorAll('.question-input');

        const hasValidQuestion = Array.from(questionInputs).some(input => input.value.trim() !== '');

        if (!hasValidQuestion) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'No Valid Question',
                text: 'Please add at least one non-blank question before submitting.',
                confirmButtonText: 'OK'
            });
        }
    });

document.addEventListener('DOMContentLoaded', function() {
    // Theme color selection
    const colorOptions = document.querySelectorAll('.color-option');
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            colorOptions.forEach(opt => opt.classList.remove('active'));
            this.classList.add('active');
            
            const color = this.getAttribute('data-color');
            document.documentElement.style.setProperty('--primary-color', color);
            document.documentElement.style.setProperty('--primary-light', color + '20');
        });
    });
    
    // Font customization
    const headerFont = document.getElementById('header-font');
    const headerSize = document.getElementById('header-size');
    const bodyFont = document.getElementById('body-font');
    const bodySize = document.getElementById('body-size');
    
    headerFont.addEventListener('change', function() {
        document.querySelector('.form-title').style.fontFamily = this.value;
    });
    
    headerSize.addEventListener('change', function() {
        document.querySelector('.form-title').style.fontSize = this.value;
    });
    
    bodyFont.addEventListener('change', function() {
        document.body.style.fontFamily = this.value;
    });
    
    bodySize.addEventListener('change', function() {
        document.body.style.fontSize = this.value;
    });
    
    // Rating stars functionality
    function setupRatingStars(container) {
        const stars = container.querySelectorAll('.rating-star');
        const ratingInput = container.querySelector('.rating-input');
        
        stars.forEach((star, index) => {
            star.addEventListener('click', function() {
                const rating = index + 1;
                
                // Update hidden input value
                if (ratingInput) {
                    ratingInput.value = rating;
                }
                
                // Highlight stars up to the clicked one
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
        });
    }
    
    // Initialize rating stars for existing questions
    document.querySelectorAll('.question-block').forEach(block => {
        if (block.querySelector('.question-type').value === 'rating') {
            setupRatingStars(block);
        }
    });
    
    // Add new option
    function setupAddOptionButtons(container) {
        const addOptionButtons = container.querySelectorAll('.add-option');
        addOptionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const optionsContainer = this.parentElement;
                const questionIndex = this.closest('.question-block').dataset.questionIndex;
                const newOption = document.createElement('div');
                newOption.className = 'option-item';
                newOption.innerHTML = `
                    <input type="text" class="option-input" name="option[${questionIndex}][]" placeholder="Option">
                    <button type="button" class="option-remove"><i class="fas fa-times"></i></button>
                `;
                optionsContainer.insertBefore(newOption, this);
                
                // Add event to new remove button
                newOption.querySelector('.option-remove').addEventListener('click', function() {
                    newOption.remove();
                });
            });
        });
    }
    
    // Remove option
    function setupRemoveOptionButtons(container) {
        const removeButtons = container.querySelectorAll('.option-remove');
        removeButtons.forEach(button => {
            button.addEventListener('click', function() {
                this.parentElement.remove();
            });
        });
    }
    
    // Delete question
    function setupDeleteButtons(container) {
        const deleteButtons = container.querySelectorAll('.delete-question');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const questionBlock = this.closest('.question-block');
                questionBlock.style.opacity = '0';
                setTimeout(() => {
                    questionBlock.remove();
                    // Reindex all questions after deletion
                    reindexQuestions();
                }, 300);
            });
        });
    }
    
    // Reindex all questions after adding/deleting
    function reindexQuestions() {
        document.querySelectorAll('.question-block').forEach((block, index) => {
            block.dataset.questionIndex = index;
            // Update question name attribute
            const questionInput = block.querySelector('.question-input');
            if (questionInput) {
                questionInput.name = `question[${index}]`;
            }
            // Update question type name attribute
            const questionType = block.querySelector('.question-type');
            if (questionType) {
                questionType.name = `question_type[${index}]`;
            }
            // Update required field name attribute
            const requiredField = block.querySelector('.toggle-switch input');
            if (requiredField) {
                requiredField.name = `required[${index}]`;
            }
            // Update all option inputs
            block.querySelectorAll('.option-input').forEach(opt => {
                opt.name = `option[${index}][]`;
            });
            // Update rating input if exists
            const ratingInput = block.querySelector('.rating-input');
            if (ratingInput) {
                ratingInput.name = `rating[${index}]`;
            }
        });
    }
    
    // Drag and drop for question order
    function setupDragAndDrop() {
        const questionBlocksContainer = document.querySelector('.question-blocks');
        let draggedItem = null;
        
        // Make all question blocks draggable
        document.querySelectorAll('.question-block').forEach(block => {
            block.setAttribute('draggable', 'true');
            
            block.addEventListener('dragstart', function(e) {
                draggedItem = this;
                setTimeout(() => {
                    this.style.opacity = '0.4';
                }, 0);
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', this.innerHTML);
            });
            
            block.addEventListener('dragend', function() {
                this.style.opacity = '1';
                this.classList.remove('drag-over');
                draggedItem = null;
                // Reindex after drag and drop
                reindexQuestions();
            });
            
            block.addEventListener('dragover', function(e) {
                if (e.preventDefault) {
                    e.preventDefault();
                }
                e.dataTransfer.dropEffect = 'move';
                return false;
            });
            
            block.addEventListener('dragenter', function(e) {
                this.classList.add('drag-over');
            });
            
            block.addEventListener('dragleave', function() {
                this.classList.remove('drag-over');
            });
            
            block.addEventListener('drop', function(e) {
                if (e.stopPropagation) {
                    e.stopPropagation();
                }
                
                if (draggedItem !== this) {
                    // Get all question blocks
                    const items = document.querySelectorAll('.question-block');
                    let thisIndex = Array.from(items).indexOf(this);
                    let draggedIndex = Array.from(items).indexOf(draggedItem);
                    
                    // Remove the dragged item
                    draggedItem.remove();
                    
                    // Insert it before or after the current item based on position
                    if (draggedIndex < thisIndex) {
                        this.parentNode.insertBefore(draggedItem, this.nextSibling);
                    } else {
                        this.parentNode.insertBefore(draggedItem, this);
                    }
                }
                
                this.classList.remove('drag-over');
                return false;
            });
        });
        
        // Handle drop on the container itself (for when dropping after last item)
        questionBlocksContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
        });
        
        questionBlocksContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            if (draggedItem) {
                // Check if we're dropping near the end
                const rect = this.getBoundingClientRect();
                const dropY = e.clientY - rect.top;
                const containerHeight = rect.height;
                
                if (dropY > containerHeight - 50) { // Near bottom
                    this.appendChild(draggedItem);
                }
            }
        });
    }
    
    // Add new question
    const addQuestionButton = document.querySelector('.add-question');
    addQuestionButton.addEventListener('click', function(e) {
        e.preventDefault();
        const questionBlocks = document.querySelector('.question-blocks');
        const newQuestion = document.createElement('div');
        newQuestion.className = 'question-block';
        
        // Set question index based on current count
        const questionIndex = document.querySelectorAll('.question-block').length;
        newQuestion.dataset.questionIndex = questionIndex;
        
        newQuestion.innerHTML = `
            <div class="question-header">
                <span class="drag-handle" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></span>
                <input type="text" class="question-input" name="question[${questionIndex}]" placeholder="Question">
                <select class="question-type" name="question_type[${questionIndex}]">
                    <option value="multiple">Multiple Choice</option>
                    <option value="checkbox">Check Box</option>
                    <option value="rating">Rating</option>
                    <option value="short">Short Answer</option>
                    <option value="dropdown">Dropdown</option>
                </select>
            </div>
            <div class="question-options">
                <div class="option-item">
                    <input type="text" class="option-input" name="option[${questionIndex}][]" placeholder="Option">
                    <button type="button" class="option-remove"><i class="fas fa-times"></i></button>
                </div>
                <button type="button" class="add-option">
                    <i class="fas fa-plus"></i> Add Option
                </button>
            </div>
            <div class="question-footer">
                <div class="required-toggle">
                    <label class="toggle-switch">
                        <input type="checkbox" name="required[${questionIndex}]" checked>
                        <span class="toggle-slider"></span>
                    </label>
                    <span class="toggle-label">Required</span>
                </div>
                <button type="button" class="delete-question">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        questionBlocks.appendChild(newQuestion);
        
        // Setup all event listeners for the new question
        setupAddOptionButtons(newQuestion);
        setupRemoveOptionButtons(newQuestion);
        setupDeleteButtons(newQuestion);
        setupDragAndDrop();
        
        // Question type change handler
        newQuestion.querySelector('.question-type').addEventListener('change', function() {
            const type = this.value;
            const optionsContainer = this.closest('.question-block').querySelector('.question-options');
            const questionIndex = this.closest('.question-block').dataset.questionIndex;
            
            if (type === 'rating') {
                optionsContainer.innerHTML = `
                    <div class="rating-container">
                        <div class="rating-star"><i class="fas fa-star"></i></div>
                        <div class="rating-star"><i class="fas fa-star"></i></div>
                        <div class="rating-star"><i class="fas fa-star"></i></div>
                        <div class="rating-star"><i class="fas fa-star"></i></div>
                        <div class="rating-star"><i class="fas fa-star"></i></div>
                    </div>
                    <input type="hidden" class="rating-input" name="rating[${questionIndex}]" value="0">
                `;
                
                // Add event listeners to stars
                setupRatingStars(optionsContainer);
            } else if (type === 'short') {
                optionsContainer.innerHTML = `
                    <input type="text" class="form-control" name="short_answer[${questionIndex}]" placeholder="Your answer here">
                `;
            } else {
                optionsContainer.innerHTML = `
                    <div class="option-item">
                        <input type="text" class="option-input" name="option[${questionIndex}][]" placeholder="Option">
                        <button type="button" class="option-remove"><i class="fas fa-times"></i></button>
                    </div>
                    <button type="button" class="add-option">
                        <i class="fas fa-plus"></i> Add Option
                    </button>
                `;
                
                // Setup event listeners for the new elements
                setupAddOptionButtons(optionsContainer);
                setupRemoveOptionButtons(optionsContainer);
            }
        });
    });
    
    // Initialize existing elements
    document.querySelectorAll('.question-block').forEach((block, index) => {
        block.dataset.questionIndex = index;
        // Update all inputs with proper index
        block.querySelector('.question-input').name = `question[${index}]`;
        block.querySelector('.question-type').name = `question_type[${index}]`;
        block.querySelector('.toggle-switch input').name = `required[${index}]`;
        block.querySelectorAll('.option-input').forEach(opt => {
            opt.name = `option[${index}][]`;
        });
    });
    
    setupAddOptionButtons(document);
    setupRemoveOptionButtons(document);
    setupDeleteButtons(document);
    setupDragAndDrop();

    // Preview functionality
    document.getElementById('previewBtn').addEventListener('click', function() {
        const previewContent = document.getElementById('previewContent');
        const title = document.querySelector('.form-title').value;
        const desc = document.querySelector('.form-description').value;
        const trainerName = document.getElementById('trainerName').value;

        let html = `
            <div class="preview-form">
                <div class="form-header mb-4">
                    <h2 class="form-title">${title}</h2>
                    <p class="form-description">${desc}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Trainer Name</label>
                    <input type="text" class="form-control" value="${trainerName}" readonly>
                </div>
        `;

        document.querySelectorAll('.question-block').forEach((q, idx) => {
            const qText = q.querySelector('.question-input').value;
            const qType = q.querySelector('.question-type').value;
            const isRequired = q.querySelector('.toggle-switch input').checked;

            html += `
                <div class="preview-question">
                    <label>
                        ${qText}
                        ${isRequired ? '<span class="preview-required">*</span>' : ''}
                    </label>
                    <div class="preview-options">
            `;

            if (qType === 'multiple') {
                const opts = q.querySelectorAll('.option-input');
                opts.forEach((opt, i) => {
                    if (opt.value) {
                        html += `
                            <div class="preview-option">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="preview_q${idx}" id="preview_q${idx}_opt${i}">
                                    <label class="form-check-label" for="preview_q${idx}_opt${i}">${opt.value}</label>
                                </div>
                            </div>
                        `;
                    }
                });
            } else if (qType === 'checkbox') {
                const opts = q.querySelectorAll('.option-input');
                opts.forEach((opt, i) => {
                    if (opt.value) {
                        html += `
                            <div class="preview-option">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="preview_q${idx}[]" id="preview_q${idx}_opt${i}">
                                    <label class="form-check-label" for="preview_q${idx}_opt${i}">${opt.value}</label>
                                </div>
                            </div>
                        `;
                    }
                });
            } else if (qType === 'dropdown') {
                const opts = q.querySelectorAll('.option-input');
                html += `<select class="form-select">`;
                opts.forEach(opt => {
                    if (opt.value) {
                        html += `<option>${opt.value}</option>`;
                    }
                });
                html += `</select>`;
            } else if (qType === 'rating') {
                html += `<div class="rating-container">`;
                for (let i = 1; i <= 5; i++) {
                    html += `<div class="rating-star" data-value="${i}"><i class="fas fa-star"></i></div>`;
                }
                html += `</div>`;
            } else if (qType === 'short') {
                html += `<input type="text" class="form-control" placeholder="Your answer">`;
            }

            html += `</div></div>`;
        });

        html += `</div>`; // Close preview-form
        previewContent.innerHTML = html;

        // Show Bootstrap modal
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        previewModal.show();

        // Add click event for rating stars in preview
        document.querySelectorAll('#previewContent .rating-star').forEach(star => {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                const container = this.parentElement;
                container.querySelectorAll('.rating-star').forEach((s, i) => {
                    if (i < value) {
                        s.classList.add('active');
                    } else {
                        s.classList.remove('active');
                    }
                });
            });
        });
    });
});
</script>
</body>
</html>