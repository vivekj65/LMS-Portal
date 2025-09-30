<!DOCTYPE html>
<html>
<head>
    <title>My Surveys</title>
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
        .Submitted {
         color: gray;
         pointer-events: none;
         text-decoration: none;
        }

         .modal-footer button {
          background-color: #5CB85C;  
          color: white;  
          border: 1px solid #5CB85C;  
          outline: none;  
          box-shadow: none; 
       }

     .modal-footer button:hover {
       background-color: #4cae4c;  
       border-color: #4cae4c;  
      }

     .modal-footer button:focus {
       outline: none;  
       box-shadow: none;  
     }
    </style>
</head>
<body>
    <div class="container">
        <br /><br /> 
        <h4>My Surveys</h4>
          <?php if ($this->session->flashdata('survey_success')): ?>
    <div class="modal fade" id="successAlert" tabindex="-1" role="dialog" aria-labelledby="successAlertLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successAlertLabel">Response Submitted</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->session->flashdata('survey_success'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" style = "background-color:#5CB85C;" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('survey_success')): ?>
    <script type="text/javascript">
        $(document).ready(function() {
          $('#successAlert').modal('show');
          $('#successAlert').on('hidden.bs.modal', function () {
             <?php $this->session->unset_userdata('survey_success'); ?>
             location.reload(); 
          });
        });
    </script>
 <?php endif; ?>
        <div class="search">
            <input type="text" id="search" placeholder="Search surveys...">
        </div>
        <table id="my_surveys">
            <thead>
                <tr>
                    <th>Survey Title</th>
                    <th>Description</th>
                    <th>Your Response</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <div class="pagination" id="pagination"></div>
    </div>
     
    <script>
        const surveys = <?php echo json_encode($surveys); ?>;
        const baseUrl = '<?php echo $config['base_url']; ?>';
	const rowsPerPage = 5;
        let currentPage = 1;
        let searchQuery = '';

         function renderTable(page) {
            const tableBody = document.querySelector('#my_surveys tbody');
            tableBody.innerHTML = '';
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            const filteredSurveys = surveys.filter(survey => 
                survey.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                survey.description.toLowerCase().includes(searchQuery.toLowerCase())
            );

            const paginatedItems = filteredSurveys.slice(start, end);
            paginatedItems.forEach(survey => {
               const row = document.createElement('tr');
               const responseText = survey.response ? 'Submitted' : 'Not submitted';
               row.innerHTML = `
                <td><a href="http://192.168.12.113/academy-lms/index.php/home/survey_question/${survey.id}" class="${responseText}">${survey.title}</a></td>
		<td>${survey.description}</td>
                <td>${responseText}</td>`;
                tableBody.appendChild(row); 
              });
           }

        function renderPagination() {
            const pagination = document.getElementById('pagination');
            const filteredSurveys = surveys.filter(survey => 
                survey.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                survey.description.toLowerCase().includes(searchQuery.toLowerCase())
            );
            const pageCount = Math.ceil(filteredSurveys.length / rowsPerPage);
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


