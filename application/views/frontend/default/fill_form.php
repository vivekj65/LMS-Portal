<?php
$data = $this->Form_model->get_form_by_id($form_id);
// Check if any question is completed
$is_completed = false;
foreach ($data as $q) {
    if (isset($q['is_completed']) && $q['is_completed'] == 1) {
        $is_completed = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form | Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4285F4;
            --primary-light: #E8F0FE;
            --danger: #EA4335;
            --warning: #FBBC05;
            --success: #34A853;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F4;
            --gray-200: #E8EAED;
            --gray-300: #DADCE0;
            --gray-500: #9AA0A6;
            --gray-700: #5F6368;
            --gray-900: #202124;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.08);
            --shadow-md: 0 2px 8px rgba(0,0,0,0.1);
            --shadow-lg: 0 4px 12px rgba(0,0,0,0.12);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            font-family: 'Google Sans', 'Roboto', Arial, sans-serif;
            background-color: #f8f9fa;
            color: var(--gray-900);
            line-height: 1.6;
        }
        
        .form-wrapper {
            max-width: 760px;
            margin: 2rem auto;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, var(--primary), #3367D6);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .form-header::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .form-header::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        
        .form-title {
            font-size: 2rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        
        .form-description {
            font-size: 1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        
        .form-body {
            padding: 2rem;
        }
        
        .question-container {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            position: relative;
        }
        
        .question-container:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-sm);
        }
        
        .question-container:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
        }
        
        .question-number {
            display: inline-block;
            width: 24px;
            height: 24px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 24px;
            font-size: 12px;
            margin-right: 8px;
            font-weight: 500;
        }
        
        .question-text {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            color: var(--gray-900);
            display: flex;
            align-items: center;
        }
        
        .required-star {
            color: var(--danger);
            margin-left: 4px;
            font-size: 1.2rem;
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid var(--gray-300);
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
        }
        
        .form-control::placeholder {
            color: var(--gray-500);
        }
        
        .form-check {
            margin-bottom: 0.75rem;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 0.15rem;
            border: 2px solid var(--gray-500);
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(66, 133, 244, 0.25);
        }
        
        .form-check-label {
            margin-left: 0.5rem;
            font-size: 0.95rem;
            color: var(--gray-700);
        }
        
        .rating-container {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .rating-option {
            position: relative;
        }
        
        .rating-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .rating-label {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--gray-100);
            color: var(--gray-500);
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .rating-input:checked + .rating-label,
        .rating-input:hover + .rating-label {
            background: var(--primary-light);
            color: var(--primary);
            font-weight: 600;
        }
        
        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-200);
        }
        
        .submit-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 6px;
            letter-spacing: 0.5px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .submit-btn:hover {
            background: #3367D6;
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .character-counter {
            font-size: 0.75rem;
            color: var(--gray-500);
            text-align: right;
            margin-top: 0.25rem;
        }
        
        @media (max-width: 768px) {
            .form-wrapper {
                margin: 0;
                border-radius: 0;
            }
            
            .form-header {
                padding: 1.5rem;
            }
            
            .form-body {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <div class="form-header">
            <h1 class="form-title"><?php echo htmlspecialchars($data[0]['form_title']); ?></h1>
            <p class="form-description"><?php echo htmlspecialchars($data[0]['form_description']); ?></p>
        </div>
        <div class="form-body">
            <?php if ($is_completed): ?>
                <div class="alert alert-success" style="color: green; font-weight: bold; font-size: 1.2em;">Your Response already has been submitted.</div>
            <?php else: ?>
                <form method="post" action="<?php echo site_url('form/submit/'.$form_id); ?>">
                    <input type="hidden" name="form_id" value="<?php echo htmlspecialchars($form_id); ?>">
                    <?php foreach ($data as $index => $question): ?>
                        <div class="question-container">
                            <div class="question-text">
                                <span class="question-number"><?php echo $index + 1; ?></span>
                                <?php echo htmlspecialchars($question['question_text']); ?>
                                <?php if ($question['is_required']): ?>
                                    <span class="required-star">*</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php
                            $options = $question['options'] ? json_decode($question['options'], true) : [];
                            $required = $question['is_required'] ? 'required' : '';
                            ?>
                            
                            <?php if ($question['question_type'] === 'multiple'): ?>
                                <div class="form-group">
                                    <?php foreach ($options as $i => $option): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" 
                                                   name="question_<?php echo $question['id']; ?>" 
                                                   value="<?php echo htmlspecialchars($option); ?>" 
                                                   id="q<?php echo $question['id']; ?>_<?php echo htmlspecialchars($option); ?>" 
                                                   <?php if ($required && $i === 0) echo 'required'; ?>>
                                            <label class="form-check-label" for="q<?php echo $question['id']; ?>_<?php echo htmlspecialchars($option); ?>">
                                                <?php echo htmlspecialchars($option); ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                            <?php elseif ($question['question_type'] === 'checkbox'): ?>
                                <div class="form-group">
                                    <?php foreach ($options as $i => $option): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="question_<?php echo $question['id']; ?>[]" 
                                                   value="<?php echo htmlspecialchars($option); ?>" 
                                                   id="q<?php echo $question['id']; ?>_<?php echo htmlspecialchars($option); ?>" 
                                                >
                                            <label class="form-check-label" for="q<?php echo $question['id']; ?>_<?php echo htmlspecialchars($option); ?>">
                                                <?php echo htmlspecialchars($option); ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            
                            <?php elseif ($question['question_type'] === 'dropdown'): ?>
                                <select class="form-select" name="question_<?php echo $question['id']; ?>" <?php echo $required; ?>>
                                    <option value="" selected disabled>Select an option</option>
                                    <?php foreach ($options as $option): ?>
                                        <option value="<?php echo htmlspecialchars($option); ?>">
                                            <?php echo htmlspecialchars($option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            
                            <?php elseif ($question['question_type'] === 'rating'): ?>
                                <div class="rating-container">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <div class="rating-option">
                                            <input type="radio" 
                                                   class="rating-input" 
                                                   name="question_<?php echo $question['id']; ?>" 
                                                   value="<?php echo $i; ?>" 
                                                   id="q<?php echo $question['id']; ?>_star<?php echo $i; ?>" 
                                                   <?php echo $required; ?>>
                                            <label for="q<?php echo $question['id']; ?>_star<?php echo $i; ?>" class="rating-label">
                                                <?php echo $i; ?>
                                            </label>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            
                            <?php elseif ($question['question_type'] === 'short'): ?>
                                <input type="text" class="form-control" 
                                       name="question_<?php echo $question['id']; ?>" 
                                       placeholder="Your answer" <?php echo $required; ?>>
                            
                            <?php else: ?>
                                <textarea class="form-control" 
                                          name="question_<?php echo $question['id']; ?>" 
                                          rows="3" 
                                          placeholder="Your answer" 
                                          <?php echo $required; ?>></textarea>
                                <div class="character-counter">0/200</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="form-footer">
                        <button type="submit" class="btn submit-btn">
                            <i class="fas fa-paper-plane"></i> Submit
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Character counter for textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            const counter = textarea.nextElementSibling;
            if (counter && counter.classList.contains('character-counter')) {
                textarea.addEventListener('input', function() {
                    const maxLength = 200;
                    const currentLength = this.value.length;
                    counter.textContent = `${currentLength}/${maxLength}`;
                    
                    if (currentLength > maxLength * 0.9) {
                        counter.style.color = 'var(--danger)';
                    } else {
                        counter.style.color = 'var(--gray-500)';
                    }
                });
            }
        });
        // Prevent form submission if required fields are not filled
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            let isValid = true;
            form.querySelectorAll('[required]').forEach(input => {
                if (!input.value) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            if (!isValid) {
                event.preventDefault();
            }
        });
        // Rating hover effect
        document.querySelectorAll('.rating-label').forEach(label => {
            label.addEventListener('mouseover', function() {
                const ratingValue = parseInt(this.getAttribute('for').split('_star')[1]);
                const container = this.closest('.rating-container');
                
                container.querySelectorAll('.rating-label').forEach((l, index) => {
                    if (index < ratingValue) {
                        l.style.background = 'var(--primary-light)';
                        l.style.color = 'var(--primary)';
                    }
                });
            });
            
            label.addEventListener('mouseout', function() {
                const container = this.closest('.rating-container');
                const checkedInput = container.querySelector('.rating-input:checked');
                
                container.querySelectorAll('.rating-label').forEach(l => {
                    l.style.background = '';
                    l.style.color = '';
                });
                
                if (checkedInput) {
                    const checkedLabel = container.querySelector(`label[for="${checkedInput.id}"]`);
                    if (checkedLabel) {
                        checkedLabel.style.background = 'var(--primary-light)';
                        checkedLabel.style.color = 'var(--primary)';
                    }
                }
            });
        });
    </script>
</body>
</html>