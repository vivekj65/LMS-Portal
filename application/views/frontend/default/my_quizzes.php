<?php
$config['base_url'] = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$config['base_url'] .= "://".$_SERVER['HTTP_HOST'];
$config['base_url'] .= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);
$user_details = $this->user_model->get_user($this->session->userdata('user_id'))->row_array();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Quizzes</title>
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
        
        .progress-bar-container {
            width: 150px;
            background-color: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
            margin-left: 10px;
        }
        
        .progress-bar {
            height: 20px;
            line-height: 20px;
            color: white;
            text-align: center;
            white-space: nowrap;
            background-color: #4caf50;
            transition: width 0.4s ease;
        }

        .disabled {
          color: gray;
          pointer-events: none;
          text-decoration: none;
        }
    </style>
</head>
<body>
  
    <script>
    // Disable Alt + Left Arrow (Back) and Alt + Right Arrow (Forward)
    document.addEventListener('keydown', function(event) {
        if (event.altKey && (event.key === 'ArrowLeft' || event.key === 'ArrowRight')) {
            // Prevent the default behavior (navigation)
            event.preventDefault();
        }
    });

    // Function to prevent backward and forward navigation by pushing history states
    (function() {
        function preventBackAndForward() {
            // Push multiple history states to make it hard for the user to go back or forward
            history.pushState(null, null, location.href);
            history.pushState(null, null, location.href);
            history.pushState(null, null, location.href);
        }

        // Call the function to immediately prevent any back navigation on page load
        preventBackAndForward();

        // Replace the current history state to avoid any backward navigation
        history.replaceState(null, null, location.href);

        // Add an event listener for popstate (when the back/forward buttons are clicked)
        window.onpopstate = function() {
            // If the user tries to go back, force them forward and prevent it
            preventBackAndForward();
            history.go(1); // Forces the browser to move forward in history
        };

        // Use an interval to monitor history and keep pushing states to prevent back navigation
        setInterval(function() {
            // Push additional history states to keep the user from using the back button
            preventBackAndForward();
        }, 100); // Run this every 100 milliseconds to keep the state updated
    })();

      window.onbeforeunload = function(e) {
          var message = 'Are you sure you want to leave? Proceed.';
          e.returnValue = message; 
          return message;  
        }; 
  </script>

  <div class="container">
        <br /><br /> 
        <h4>My Quiz</h4>
         <?php if ($this->session->flashdata('quiz_success')): ?>
    <div class="modal fade" id="successAlert" tabindex="-1" role="dialog" aria-labelledby="successAlertLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successAlertLabel">Thank You!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->session->flashdata('quiz_success'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('quiz_success')): ?>
    <script type="text/javascript">
        $(document).ready(function() {
          $('#successAlert').modal('show');
          $('#successAlert').on('hidden.bs.modal', function () {
             <?php $this->session->unset_userdata('quiz_success'); ?>
             location.reload(); 
          });
        });
    </script>
<?php endif; ?>
	<div class="search">
           <input type="text" id="search" placeholder="Search quizzes...">
        </div>
        <table id="my_quizzes">
            <thead>
                <tr>
                    <th>Quiz Name</th>
                    <th>Description about the Quiz</th>
		                <?php if (strpos($user_details['email'], '@apmosys.com') !== false): ?>   
                    <th>Score</th>
                      
		     <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <div class="pagination" id="pagination"></div>
    </div>
     
    <script>
        const quizzes = <?php echo json_encode($quizzes); ?>;
        const baseUrl = '<?php echo $config['base_url']; ?>';
        const rowsPerPage = 5;
        let currentPage = 1;
        let searchQuery = '';

        function renderTable(page) {
    const tableBody = document.querySelector('#my_quizzes tbody');
    tableBody.innerHTML = '';
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    const filteredQuizzes = quizzes.filter(quiz => 
        quiz.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
        quiz.description.toLowerCase().includes(searchQuery.toLowerCase())
    );  

    const paginatedItems = filteredQuizzes.slice(start, end);

    paginatedItems.forEach(quiz => {
        const row = document.createElement('tr');

        let progressColor;
        if (quiz.comp_progress >= 0 && quiz.comp_progress <= 40) {
            progressColor = 'red';
        } else if (quiz.comp_progress >= 41 && quiz.comp_progress <= 79) {
            progressColor = 'orange';
        } else {
            progressColor = 'green';
        }

        //const isDisabled = quiz.comp_progress > 0 ? 'disabled' : '';
        //const is_Disabled = quiz.comp_progress == 0 ? 'disabled': '';

        const isDisabled = quiz.user_attempt == 1 ? 'disabled' : '';
        const is_Disabled = quiz.user_attempt != 1 ? 'disabled': '';

	row.innerHTML = `
            <td><a href="http://192.168.12.113/academy-lms/index.php/home/quiz_question/${quiz.id}" class="${isDisabled}">${quiz.title}</a></td>
                <td>${quiz.description}</td>
                    <?php if (strpos($user_details['email'], '@apmosys.com') !== false): ?>  
                <td>
                <div class="progress-bar-container">
                    <div class="progress-bar" style="width: ${quiz.comp_progress}%; background-color: ${progressColor};">
                        ${quiz.comp_progress}%
                    </div>
                </div>
            </td>
           
	    <?php endif; ?>
        `;
        tableBody.appendChild(row);
    });
}

    function renderPagination() {
            const pagination = document.getElementById('pagination');
            const filteredQuizzes = quizzes.filter(quiz => 
                quiz.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                quiz.description.toLowerCase().includes(searchQuery.toLowerCase())
            );
            const pageCount = Math.ceil(filteredQuizzes.length / rowsPerPage);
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

        initialize();
    </script>
</body>
</html>

