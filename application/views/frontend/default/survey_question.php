<!DOCTYPE html>
 <html lang="en">
  <head>
   <meta charset="UTF-8">
    <title>Survey Questions</title>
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
</style>
</head>
<body>
<div class="container">
  <h4>Survey Questions</h4>
   <div class="search">
    <input type="text" id="search" placeholder="Search questions...">
   </div>
    <form id="survey_form" action = "<?php echo site_url('home/survey_submit'); ?>" method="POST">
      <input type="hidden" name="referring_url" value="<?php echo current_url(); ?>">
        <table id="survey_questions">
      <thead>
        <tr>
          <th>Question No</th>
          <th>Question</th>
          <th>Option A</th>
          <th>Option B</th>
          <th>Option C</th>
          <th>Your Response</th>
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

      <script>
        const questions = <?php echo json_encode($questions); ?>;
        const rowsPerPage = 100;
        let currentPage = 1;
        let searchQuery = '';

        function renderTable(page) {
          const tableBody = document.querySelector('#survey_questions tbody');
          tableBody.innerHTML = '';
          const start = (page - 1) * rowsPerPage;
          const end = start + rowsPerPage;

          const filteredQuestions = questions.filter(question =>
            question.id.toLowerCase().includes(searchQuery.toLowerCase()) ||
            question.question_text.toLowerCase().includes(searchQuery.toLowerCase()) ||
            question.optiona.toLowerCase().includes(searchQuery.toLowerCase()) ||
            question.optionb.toLowerCase().includes(searchQuery.toLowerCase()) ||
            question.optionc.toLowerCase().includes(searchQuery.toLowerCase())
          );
          
          const paginatedItems = filteredQuestions.slice(start, end);
          let questionNumber = start + 1;
          paginatedItems.forEach(question => {
          const row = document.createElement('tr');
          row.innerHTML = `
           <td>${questionNumber}</td>
           <td>${question.question_text}</td>
           <td>${question.optiona}</td>
           <td>${question.optionb}</td>
           <td>${question.optionc}</td>
           <td><input type="text" name="responses[${question.id}]" class="text-input" placeholder="Enter your answer"></td>`;
            tableBody.appendChild(row);
            questionNumber++;
	  });
       }

      function renderPagination() {
        const pagination = document.getElementById('pagination');
        const filteredQuestions = questions.filter(question =>
        question.id.toLowerCase().includes(searchQuery.toLowerCase()) || 
        question.question_text.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optiona.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionb.toLowerCase().includes(searchQuery.toLowerCase()) ||
        question.optionc.toLowerCase().includes(searchQuery.toLowerCase())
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

    function updateProgressAndSubmit() {
      const formData = new FormData(document.getElementById('survey_form'));
      document.getElementById('survey_form').submit();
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

    initialize();
   </script>
 </body>
</html>


