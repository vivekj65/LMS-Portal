<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Quiz Questions</title>
<style>
    .container {
        margin: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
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
    .correct-answer {
        color: green;  
    }
    .user-answer.correct {
        color: green;  
    }
    .user-answer.incorrect {
        color: red;  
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

</style>
</head>
<body>
<div class="container">
    <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>
    <br /><br />
    <h4>Quiz Results</h4>
    <div class="search">
        <input type="text" id="search" placeholder="Search questions...">
    </div>
    <table id="quiz_questions">
        <thead>
            <tr>
                <th>Question No</th>
                <th>Question</th>
                <th>Option A</th>
                <th>Option B</th>
                <th>Option C</th>
                <th>Option D</th>
                <th>Your Answer</th>
                <th>Correct Answer</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
    <div class="pagination" id="pagination"></div>
</div>

<script>
const questions = <?php echo json_encode($questions); ?>;
const rowsPerPage = 10;
let currentPage = 1;
let searchQuery = '';

function getUserResponseForQuestion(question, index) {
    const responses = question.user_response.split('/');

    // Determine which response to display based on the index
    const responseIndex = index % responses.length; // Use modulo to handle more responses than options
    return responses[responseIndex].trim(); // Trim whitespace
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
        question.optiond.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.user_response.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.correct_ans.toLowerCase().includes(searchQuery.toLowerCase())
    );

    const paginatedItems = filteredQuestions.slice(start, end);

    paginatedItems.forEach((question, index) => {
        const row = document.createElement('tr');
        const response = getUserResponseForQuestion(question, start + index);
        const userAnswerClass = response.toLowerCase() === question.correct_ans.toLowerCase() ? 'user-answer correct' : 'user-answer incorrect';

        row.innerHTML = `
            <td>${start + index + 1}</td> <!-- Display question number -->
            <td>${question.question_text}</td>
            <td>${question.optiona}</td>
            <td>${question.optionb}</td>
            <td>${question.optionc}</td>
            <td>${question.optiond}</td>
            <td class="${userAnswerClass}">${response}</td>
            <td class="correct-answer">${question.correct_ans}</td>
        `;
        
        tableBody.appendChild(row);
    });
}

function renderPagination() {
    const pagination = document.getElementById('pagination');
    const filteredQuestions = questions.filter(question =>
        question.question_text.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiona.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionb.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionc.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiond.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.user_response.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.correct_ans.toLowerCase().includes(searchQuery.toLowerCase())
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

function initialize() {
    renderTable(currentPage);
    renderPagination();
}

document.getElementById('search').addEventListener('input', (event) => {
    searchQuery = event.target.value;
    currentPage = 1;
    renderTable(currentPage);
    renderPagination();
});

document.addEventListener('DOMContentLoaded', (event) => {
    initialize();
});
</script>
</body>
</html>

