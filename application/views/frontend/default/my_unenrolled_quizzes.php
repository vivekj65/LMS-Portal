<?php
$config['base_url'] = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == "on") ? "https" : "http");
$config['base_url'] .= "://".$_SERVER['HTTP_HOST'];
$config['base_url'] .= str_replace(basename($_SERVER['SCRIPT_NAME']),"",$_SERVER['SCRIPT_NAME']);
$config['base_url'] = rtrim($config['base_url'], '/');  
?>

<!DOCTYPE html>
<html>
<head>
    <title>Unenrolled Quizzes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        .disabled {
            color: gray;
            pointer-events: none;
            text-decoration: none;
        }
        .enroll-button {
            background-color: #808080; 
            color: white;  
            border: none;  
            padding: 10px 15px; 
            font-size: 12px; 
            cursor: pointer;  
            border-radius: 5px;  
            display: flex;  
            align-items: center;  
        }

        .enroll-button i {
            margin-right: 5px;  
        }

        .enroll-button:hover {
            background-color: #696969;  
        }

    </style>
</head>
<body>
    <div class="container">
        <h4>Available Quizzes</h4>
        <div class="search">
           <input type="text" id="search" placeholder="Search quizzes...">
        </div>
        <table id="unenrolled_quizzes">
            <thead>
                <tr>
                    <th>Quiz Title</th>
                    <th>Description</th>
                    <th>Enroll</th>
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
            const tableBody = document.querySelector('#unenrolled_quizzes tbody');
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
                row.innerHTML = `
                    <td>${quiz.title}</td>
                    <td>${quiz.description}</td>
                    <td>
                        <form action="${baseUrl}/index.php/home/enroll" method="post">
                          <input type="hidden" name="quiz_id" value="${quiz.id}">
                            <button type="submit" class="enroll-button">
                              <i class="fas fa-user-plus"></i> Enroll
                            </button>
                        </form>
                    </td>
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

