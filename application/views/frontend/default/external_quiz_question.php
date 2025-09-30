<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Questions</title>
    <style>
        /* .container {
            margin: 20px;
        } */
        table {
            width: 100%;
            border-collapse: collapse;
            display: none; 
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .pagination {
            display: flex;
            justify-content: right;
            margin-top: 10px;
        }
        .pagination a {
            margin: 0 5px;
            padding: 8px 16px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #007bff;
        }
        .pagination a.active {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
        }
        .pagination a:hover {
            background-color: #ddd;
        }
        .search {
            margin-bottom: 20px;
            display: flex;
            justify-content: right;
        }
        .search input {
            padding: 8px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .text-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .submit-btn {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .submit-btn button {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        #timer {
            font-size: 20px;
            margin-bottom: 20px;
            color: #ff0000; 
        }
        #fullscreen-btn {
            margin: 20px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        #instructions {
            display: none; 
            text-align: center;
        }
        #alert {
            display: none; 
            color: green;
        }
        #registration-section {
            background-color: #f9f9f9;  
            border-radius: 8px;  
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);  
            padding: 20px; 
            margin: 20px auto;  
            max-width: 400px; 
        }
        #registration-section h4 {
            text-align: center;  
            margin-bottom: 20px;  
            color: #333;  
        } 
        .text-input:focus {
            border-color: #007bff; 
            outline: none; 
        }
        .submit-btn button:hover {
            background-color: #0056b3;  
        }

        #registration-section {
    background-color: #ffffff;  /* White background for better contrast */
    border-radius: 8px;  
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);  
    padding: 30px; 
    margin: 30px auto;  
    max-width: 600px; 
}

#registration-section h4 {
    text-align: center;  
    margin-bottom: 40px;  
    color: #333;  
} 

.text-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 2px;  /* Spacing between inputs */
    transition: border-color 0.3s;  /* Smooth border color transition */
}

.text-input:focus {
    border-color: #007bff; 
    outline: none; 
}

.submit-btn button {
    width: 100%;  /* Full width button */
    padding: 12px;  /* Increased padding */
    border: none;
    background-color: #007bff;
    color: white;
    cursor: pointer;
    border-radius: 4px;  /* Rounded corners */
    transition: background-color 0.3s;  /* Smooth background color transition */
}

.submit-btn button:hover {
    background-color: #0056b3;  
}

label {
  display: block;
  margin: 10px 0 5px;
  color: black;
  font-weight:bold;
}


    </style>
</head>
<body>
<div class="container">
    <div id="registration-section">
        <h4>Registration</h4>
        <form id="registration-form">
            <label for="title">College ID<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" id="college_id" required class="text-input" pattern="[A-Za-z0-9]+" title="Only letters and digits are Allowed">
            <label for="title">First Name<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" id="first_name" required class="text-input" pattern="[A-Za-z\s]+" title="Only letters Allowed">
            <label for="title">Last Name<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" id="last_name" required class="text-input" pattern="[A-Za-z\s]+" title="Only letters Allowed">
            <label for="title">Email<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="email" id="email" required class="text-input"
       pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
       title="Please enter a valid email address (e.g., xyz@gmail.com)">
            <label for="title">University<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" id="university" required class="text-input" pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed">
            <div class="submit-btn">
                <button type="submit">Register</button>
            </div>
        </form>
    </div>
    
   <div id="instructions" style="display: none;">
     <h4>Instructions</h4>
      <p>Welcome to the quiz! Please read the instructions carefully before starting.</p>
        <ul>
          <li>The quiz duration is 25 minutes. Please manage your time wisely.</li>
          <li>Do not press the <strong>Esc</strong> key, as it will automatically submit your quiz.</li>
          <li>Avoid using keyboard shortcuts like <strong>Alt + Tab</strong>, as this will also result in automatic submission.</li>
          <li>Pay attention to the hints provided during the quiz to help you with your answers.</li>
        </ul>
         <p>Click the button below to start the quiz.</p>
          <button id="fullscreen-btn">Start Quiz</button>
           <div id="alert">Registration Successful!</div>
     </div>

     <div id="quiz-section" style="display: none;">
        <h4>Quiz Questions</h4>
        <div id="timer">Time Remaining: 25:00</div>
        <div class="search">
            <input type="text" id="search" placeholder="Search questions...">
        </div>
        <form id="quiz_form" action="<?php echo site_url('home/quiz_submit'); ?>" method="POST">
            <input type="hidden" name="referring_url" value="<?php echo current_url(); ?>">
            <input type="hidden" id="comp_progress" name="comp_progress" value="0">
            <table id="quiz_questions">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Option A</th>
                        <th>Option B</th>
                        <th>Option C</th>
                        <th>Option D</th>
                        <!--<th style="display:none;">Your Answer</th> -->
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <div class="submit-btn">
                <button type="button" onclick="updateProgressAndSubmit()">Submit</button>
            </div>
        </form>
        <div class="pagination" id="pagination"></div>
    </div>
</div>

<script>
const questions = <?php echo json_encode($questions); ?>;
const isApmosysUser = <?php echo json_encode($is_apmosys_user); ?>;
const rowsPerPage = 100;
let currentPage = 1;
let searchQuery = '';
let timer;
let timeLeft = 1500; // 25 minutes in seconds
let isSubmitting = false;

function shuffleOptions(options) {
    for (let i = options.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [options[i], options[j]] = [options[j], options[i]];
    }
    return options;
}

function renderTable(page) {
    const tableBody = document.querySelector('#quiz_questions tbody');
    tableBody.innerHTML = '';
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    const filteredQuestions = questions.filter(question =>
        question.question_text.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiona.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionb.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionc.toLowerCase().includes(searchQuery.toLowerCase()) || 
        question.optiond.toLowerCase().includes(searchQuery.toLowerCase())
    );

    const paginatedItems = filteredQuestions.slice(start, end);

    paginatedItems.forEach(question => {
        if (question.comp_progress <= 0) {
            const row = document.createElement('tr');
            const options = [
                { label: question.optiona, value: question.optiona },
                { label: question.optionb, value: question.optionb },
                { label: question.optionc, value: question.optionc },
                { label: question.optiond, value: question.optiond }
            ].filter(option => option.label && !option.label.includes('--'));

            const displayOptions = isApmosysUser ? options : shuffleOptions(options);
            let optionsHtml = displayOptions.map(option => 
                `<td><input type="radio" name="question_${question.id}" value="${option.value}" onclick="populateAnswer(this, '${question.id}')"> ${option.label}</td>`
            ).join('');

            row.innerHTML = `
                <td>${question.question_text}</td>
                ${optionsHtml}
                <input type="hidden" name="your_answer_${question.id}" class="text-input" readonly>
            `;
            tableBody.appendChild(row);
        }
    });

    if (paginatedItems.length > 0) {
        document.querySelector('#quiz_questions').style.display = 'table';
    }
}

function renderPagination() {
    const pagination = document.getElementById('pagination');
    const filteredQuestions = questions.filter(question =>
        question.question_text.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiona.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionb.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionc.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiond.toLowerCase().includes(searchQuery.toLowerCase())
    );
    const pageCount = Math.ceil(filteredQuestions.length / rowsPerPage);
    pagination.innerHTML = '';

    for (let i = 1; i <= pageCount; i++) {
        const pageLink = document.createElement('a');
        pageLink.href = '#';
        pageLink.innerText = i;
        if (i === currentPage) {
            pageLink.classList.add('active');
        }
        pageLink.addEventListener('click', (event) => {
            event.preventDefault();
            currentPage = i;
            renderTable(currentPage);
            renderPagination();
        });
        pagination.appendChild(pageLink);
    }
}

function populateAnswer(radioButton, questionId) {
    const answerInput = document.querySelector(`input[name="your_answer_${questionId}"]`);
    answerInput.value = radioButton.value;
}

function updateProgressAndSubmit() {
    if (isSubmitting) return;
    isSubmitting = true;

    const formData = new FormData(document.getElementById('quiz_form'));
    let correctAnswersCount = 0;

    questions.forEach(question => {
        const userAnswerKey = `question_${question.id}`;
        const userAnswer = formData.get(userAnswerKey) || '';
        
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

function enterFullScreen() {
    if (document.documentElement.requestFullscreen) {
        document.documentElement.requestFullscreen();
    } else if (document.documentElement.mozRequestFullScreen) {
        document.documentElement.mozRequestFullScreen();
    } else if (document.documentElement.webkitRequestFullscreen) {
        document.documentElement.webkitRequestFullscreen();
    } else if (document.documentElement.msRequestFullscreen) {
        document.documentElement.msRequestFullscreen();
    }
}

function showAlert(message, duration) {
    const alertDiv = document.getElementById('alert');
    alertDiv.innerText = message;
    alertDiv.style.display = 'block';
    setTimeout(() => {
        alertDiv.style.display = 'none';
    }, duration);
}

function startQuiz() {
    document.getElementById('quiz-section').style.display = 'block';
    renderTable(currentPage);  
    renderPagination();  
    startTimer();  
}
 
function getQuizIdFromUrl() {
    const pathSegments = window.location.pathname.split('/');
    return pathSegments[pathSegments.length - 1]; 
}

function initialize() {
    
document.getElementById('registration-form').addEventListener('submit', function(event) {
    event.preventDefault();  

    const college_id = document.getElementById('college_id').value;
    const first_name = document.getElementById('first_name').value;
    const last_name = document.getElementById('last_name').value;
    const email = document.getElementById('email').value;
    const university = document.getElementById('university').value;
    const quiz_id = getQuizIdFromUrl(); 

    const emailPattern = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address (e.g., rani@gmail.com)');
        return;  // Prevent submission
    }

    fetch('<?php echo site_url('home/register_user'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ college_id, first_name, last_name, email, university, quiz_id }), 
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = 'http://192.168.12.113/academy-lms/index.php/home/my_quizzes';  
        } else {
            alert('You have already attempted the Quiz!!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('You have already attempted the Quiz!!');
    });
 });


    document.getElementById('fullscreen-btn').addEventListener('click', () => {
        enterFullScreen();
    });

    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement) {
            updateProgressAndSubmit();  
        } else {
            document.getElementById('instructions').style.display = 'none';
            startQuiz();  
            document.getElementById('fullscreen-btn').style.display = 'none';
        }
    });

    document.getElementById('search').addEventListener('input', (event) => {
        searchQuery = event.target.value;
        currentPage = 1;
        renderTable(currentPage);
        renderPagination();
    });

    window.addEventListener('blur', function() {
        if (document.fullscreenElement) {
            updateProgressAndSubmit();
        }
    });

      document.addEventListener('keydown', function(event) {
        if ((event.altKey && event.key === 'ArrowLeft') || (event.altKey && event.key === 'ArrowRight')) {
            // Prevent default browser back/forward navigation
            event.preventDefault();

            // Trigger the function to submit the quiz
            if (document.fullscreenElement) {
                updateProgressAndSubmit();  // Automatically submit the quiz when the user presses Alt+Left/Right
            }
        }
    });

}

// Initialize when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', initialize);
</script>
</body>
</html>


