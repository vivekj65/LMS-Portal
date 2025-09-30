<?php
 $this->load->database();
 $quiz_id  = (int)$quiz_id;
 $this->db->select('user_attempt');
 $this->db->from('quiz_enrol');
 $this->db->where('user_id', $user_id);
 $this->db->where('quiz_id', $quiz_id);
 $user_query = $this->db->get();
 $quiz_attempt= $user_query->row(); 
// echo '<pre>';var_dump($quiz_attempt);var_dump($user_id);var_dump($quiz_id);exit();echo '</pre>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Questions</title>
    <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f0f0f0;  
            font-family: Arial, sans-serif;
        }

        .container {
            margin: 20px;
        }

        #main-container {
            display: flex;
            flex-direction: row;  
            margin-top: 20px;
            justify-content: flex-start;
            position: relative;
            min-height: 100vh;  
        }

        #question-container {
            margin: 20px;
            padding: 20px;
            flex-grow: 1;
            /* background-color: #fff;  */
            flex: 1;
            margin-left: 260px; 
        }

        .question {
            margin-bottom: 10px;  
        }

        .question-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;  
        }

        .question-body {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .question-options {
            margin-left: 20px;
        }

        .question-options input[type="radio"] {
            margin-right: 10px;
        }

        #question-numbers {
         position: fixed;  
         top: 100px;  
         left: 10px;
         width: 240px; 
         height: calc(100vh - 120px);  
         overflow-y: auto; 
         background-color: white;
         padding: 10px;
         box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
         display: grid;
         grid-template-columns: repeat(4, 1fr);  
         grid-template-rows: repeat(auto-fill, 50px); 
         gap: 5px; 
     }

        #question-numbers div {
            height: 50px; 
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
            color: white;
            background-color: gray;
            cursor: pointer;
            transition: background-color 0.3s ease;
            padding: 10px;  
            text-align: center;
      }


        #question-numbers div:hover {
            background-color: #007bff;
        }

        #question-numbers div.not-attempted {
           background-color: #B8B8B8;
        }

        #question-numbers div.skipped {
            background-color: #6A5ACD;
        }

        #question-numbers div.answered {
            background-color: green;
        }

        #question-numbers div.visited-not-answered {
            background-color: #B8B8B8;
            color: white;
        }

        button {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px;
            margin: 5px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        button.prev, button.next, button.skip {
            font-size: 14px;
            padding: 8px 16px;
        }

        .submit-btn {
            position: absolute;
            bottom: 20px;
            right: 20px;
            display: flex;
            justify-content: flex-end;
            width: 100%;
        }

        .submit-btn button {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .submit-btn button:hover {
            background-color: #0056b3;
        }

        #timer {
            font-size: 20px;
            margin: 20px auto;
            color: #ff0000;
            text-align: center; /* Center the timer */
        }

        #fullscreen-btn {
            margin: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        #fullscreen-btn:hover {
            background-color: #0056b3;
        }

        button.prev {
            background-color: #f0ad4e;
            color: white;
        }

        button.next {
            background-color: #5bc0de;
            color: white;
        }

        button.skip {
            background-color: #d9534f;
            color: white;
        }

        button i {
            margin-right: 5px;
        }

        button.prev:hover {
            background-color: #ec971f;
        }

        button.next:hover {
            background-color: #31b0d5;
        }

        button.skip:hover {
            background-color: #c9302c;
        }

       #color-legend {
    width: 100%;
    background-color: #fff;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    padding: 15px;
    text-align: center;
}

#color-legend h4 {
    color: #007bff;
    font-size: 16px;
    margin-bottom: 10px;
    font-weight: bold;
}

.legend-row {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
}

.legend-item {
    display: flex;
    align-items: center;
}

.legend-color {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    margin-right: 10px;
}

.sidebar-header {
    color: black !important;
    font-weight: bold !important;
    grid-column: 1 / -1;
    text-align: center;
    border: none !important;
    background: none !important;
}


.legend-color.not-attempted { background-color: #B8B8B8; }
.legend-color.skipped { background-color: #6A5ACD; }
.legend-color.answered { background-color: green; }
.legend-color.visited-not-answered { background-color: #B8B8B8; }


    </style>
</head>
<body>
    <div class="container">
        <!-- Instructions section -->
        <div id="instructions">
            <h4>Instructions</h4>
            <p>Welcome to the quiz! Please read the instructions carefully before starting.</p>
            <?php if (!empty($quiz_description)): ?>
            	<p><?= nl2br($quiz_description) ?></p>
            <?php else: ?>

	     <ul>
                <li>The quiz duration is 25 minutes. Please manage your time wisely.</li>
                <li>Do not press the <strong>Esc</strong> key, as it will automatically submit your quiz.</li>
                <li>Avoid using keyboard shortcuts like <strong>Alt + Tab</strong>, as this will also result in automatic submission.</li>
                <li>Pay attention to the hints provided during the quiz to help you with your answers.</li>
            </ul>
	     <?php endif; ?>
	    <p>Click the button below to start the quiz.</p>
	     <?php if($quiz_attempt && $quiz_attempt->user_attempt > 0): ?>
                <span style = "color:red;"> Already Attempted </span>
             <?php else: ?>
             <button id="fullscreen-btn">Start Quiz</button>
             <?php endif; ?>
        </div>

        <!-- Quiz section (hidden initially) -->
        <div id="quiz-section" style="display: none;">
            
               <div id="timer">Time Remaining: <?php echo isset($timer) ? $timer : ''; ?>:00</div>
                  <div id="color-legend">
                  <h4>Question Status Legend</h4>
    		 <div class="legend-row">
        	  <div class="legend-item">
            	   <div class="legend-color not-attempted"></div> 
            	    <span>Not Attempted</span>
        	  </div>
         
       		<div class="legend-item">
            	 <div class="legend-color skipped"></div> 
            	  <span>Visited but Not Answered / Skipped</span>
        	</div>
        	<div class="legend-item">
            	 <div class="legend-color answered"></div> 
                   <span>Answered</span>
        	</div>
    	      </div>
           </div>
            <form id="quiz_form" action="<?php echo site_url('home/quiz_submit'); ?>" method="POST">
                <input type="hidden" name="referring_url" value="<?php echo current_url(); ?>">
                <input type="hidden" id="comp_progress" name="comp_progress" value="0">
                <div id="main-container">
                    <!-- Sidebar with question numbers -->
                    <div id="question-numbers"></div>
                    <!-- Main content area where questions will be displayed -->
                    <div id="question-container"></div>
                </div>
                <div class="submit-btn">
                    <button type="button" onclick="updateProgressAndSubmit()"> <i class="fas fa-check-circle"></i> Final Submit</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const questions = <?php echo json_encode($questions); ?>;
        const isApmosysUser = <?php echo json_encode($is_apmosys_user); ?>;
        const timervalue = <?php echo $timer; ?>;
        let currentQuestionIndex = 0;
        let answers = {};
        let timer;
        let timeLeft = timervalue * 60;
        let isSubmitting = false;
        let questionStatus = {};

        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }

        shuffleArray(questions);

        function renderQuestionNumbers() {
            const container = document.getElementById('question-numbers');
             container.innerHTML = `<div class="sidebar-header" style="color: black; font-weight: bold; grid-column: 1 / -1; text-align: center;">Question Palette</div>`;

            questions.forEach((question, index) => {
                const questionDiv = document.createElement('div');
                questionDiv.textContent = index + 1;

                const status = questionStatus[question.id] || 'not-attempted';

                if (status === 'not-attempted' && answers[question.id] === undefined) {
                    questionDiv.classList.add('visited-not-answered');
                } else {
                    questionDiv.classList.add(status);
                }

                questionDiv.addEventListener('click', () => {
                    currentQuestionIndex = index;
                    renderQuestion();
                });

                container.appendChild(questionDiv);
            });
        }

        function updateQuestionStatus(questionId, status) {
            questionStatus[questionId] = status;
            renderQuestionNumbers();
        }

        function renderQuestion() {
            const question = questions[currentQuestionIndex];
            const container = document.getElementById('question-container');

            container.innerHTML = '';

            // Shuffle the options if the user is not using Apmosys
            const options = isApmosysUser ? [
                { value: question.optiona, label: question.optiona },
                { value: question.optionb, label: question.optionb },
                { value: question.optionc, label: question.optionc },
                { value: question.optiond, label: question.optiond }
            ] : shuffleOptions([
                { value: question.optiona, label: question.optiona },
                { value: question.optionb, label: question.optionb },
                { value: question.optionc, label: question.optionc },
                { value: question.optiond, label: question.optiond }
            ]);

            // Filter out options that contain '--'
            const filteredOptions = options.filter(option => !option.value.includes('--'));

            let questionHtml = `<p><strong>Question ${currentQuestionIndex + 1}:</strong> ${question.question_text}</p>`;

            // Render the filtered options
            filteredOptions.forEach(option => {
                questionHtml += `
                    <div>
                        <input type="radio" name="question_${question.id}" value="${option.value}"
                            ${answers[question.id] === option.value ? 'checked' : ''}
                            onclick="storeAnswer('${question.id}', '${option.value}')"> ${option.label}
                    </div>
                `;
            });

            questionHtml += `
                <div>
                   <br />
                    <button type="button" class="prev" ${currentQuestionIndex === 0 ? 'disabled' : ''} onclick="navigateQuestion('prev')">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button type="button" class="next" onclick="navigateQuestion('next')">
                        <i class="fas fa-arrow-right"></i> Next
                    </button>
                    <button type="button" class="skip" onclick="navigateQuestion('skip')">
                        <i class="fas fa-times"></i> Skip
                    </button>
                </div>
            `;

            container.innerHTML = questionHtml;

            if (!answers[question.id]) {
                updateQuestionStatus(question.id, 'skipped');
            }
        }

        function shuffleOptions(options) {
            for (let i = options.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [options[i], options[j]] = [options[j], options[i]];
            }
            return options;
        }

        function storeAnswer(questionId, answer) {
            answers[questionId] = answer;
            updateQuestionStatus(questionId, 'answered');
        }

        function navigateQuestion(direction) {
            if (direction === 'prev' && currentQuestionIndex > 0) {
                currentQuestionIndex--;
            } else if (direction === 'next' && currentQuestionIndex < questions.length - 1) {
                currentQuestionIndex++;
            } else if (direction === 'skip' && currentQuestionIndex < questions.length - 1) {
                currentQuestionIndex++;
                updateQuestionStatus(questions[currentQuestionIndex].id, 'skipped');
            }

            renderQuestion();
        }

        function updateProgressAndSubmit() {
            if (isSubmitting) return;
            isSubmitting = true;

            const formData = new FormData(document.getElementById('quiz_form'));
            let correctAnswersCount = 0;

            questions.forEach(question => {
                const userAnswer = answers[question.id] || '';
                if (userAnswer === question.correct_ans) {
                    correctAnswersCount++;
                }
            });

            const totalQuestions = questions.length;
            const compPercentage = (correctAnswersCount / totalQuestions) * 100;

            document.getElementById('comp_progress').value = compPercentage;
            clearInterval(timer);
            document.getElementById('quiz_form').submit();
        }

        function startTimer() {
            timer = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    updateProgressAndSubmit();
                } else {
                    timeLeft--;
                    const minutes = Math.floor(timeLeft / 60);
                    const seconds = timeLeft % 60;
                    document.getElementById('timer').textContent = `Time Remaining: ${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                }
            }, 1000);
        }

        function startQuiz() {
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            } else if (document.documentElement.mozRequestFullScreen) {
                document.documentElement.mozRequestFullScreen();
            } else if (document.documentElement.webkitRequestFullscreen) {
                document.documentElement.webkitRequestFullscreen();
            } else if (document.documentElement.msRequestFullscreen) {
                document.documentElement.msRequestFullscreen();
            }

            document.getElementById('instructions').style.display = 'none';
            document.getElementById('quiz-section').style.display = 'block';
            renderQuestion();
            startTimer();
        }

        document.addEventListener('fullscreenchange', () => {
if (document.fullscreenElement) {
document.getElementById('instructions').style.display = 'none';
document.getElementById('quiz-section').style.display = 'block';
renderTable(currentPage);
renderPagination();
startTimer();
document.getElementById('fullscreen-btn').style.display = 'none';
} else {
updateProgressAndSubmit();
}
});


// Auto-submit on link clicks
document.querySelectorAll('a').forEach(link => {
link.addEventListener('click', (event) => {
if (document.fullscreenElement) {
event.preventDefault();
// updateProgressAndSubmit();
// setTimeout(() => {
// window.location.href = link.href;
// }, 100);
}
});
});

// Prevent Esc key to avoid exiting fullscreen
window.addEventListener('keydown', function(event) {
if (event.key === 'Escape') { // Check if the Escape key is pressed
event.preventDefault(); // Prevent the default action (exiting fullscreen)
// if (document.fullscreenElement) {
// updateProgressAndSubmit();
// }
}
});

// Prevent Alt + Tab (you can't block Alt + Tab directly in most browsers, but we can block Alt key combinations)
document.addEventListener('keydown', function(event) {
if ((event.altKey && (event.key === 'Tab' || event.key === 'ArrowLeft' || event.key === 'ArrowRight'))) {
event.preventDefault(); // Prevent the default action for Alt + Tab, Alt + Left, Alt + Right
// if (document.fullscreenElement) {
// updateProgressAndSubmit();
// }
}
});

// Prevent Alt + Esc (if that's needed)
document.addEventListener('keydown', function(event) {
if (event.altKey && event.key === 'Escape') {
event.preventDefault(); // Prevent Alt + Escape from closing fullscreen or switching windows
}
});


window.addEventListener('blur', function() {
        if (document.fullscreenElement) {
            
            updateProgressAndSubmit();
        }
    });

    document.getElementById('fullscreen-btn').addEventListener('click', startQuiz);
    </script>
</body>
</html>

