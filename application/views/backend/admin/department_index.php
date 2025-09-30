<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .notification {
            display: none;
            background-color: #28a745; 
            color: white;
            padding: 10px;
            border-radius: 5px;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            transition: opacity 0.5s ease;
        }

        .button-container {
            margin: 20px 0;
        }

        .button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 10px;
        }

        .primary {
            background-color: #007bff;  
            color: white;
        }

        .secondary {
            background-color: #6c757d;  
            color: white;
        }

        .pagination {
            display: flex;
            justify-content: flex-end; 
            margin-top: 20px; 
        }

        .pagination span, .pagination a {
            margin: 0 5px; 
        }

        .pagination span.current {
            font-weight: bold; 
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #000;
        }

        .actions a:hover {
            color: #007bff; 
        }

        .actions i {
            font-size: 1.2em; 
        }
    </style>
</head>
<body style="padding-top: 30px;">
    <h4>Departments</h4>
    <!--<div class="button-container">
        <button id="fetchDepartments" class="button secondary">Sync Departments from iShine</button>
        
    </div>
    
    <div id="notification" class="notification">Department Sync Success!</div> -->

    <script>

        document.getElementById('fetchDepartments').addEventListener('click', function() {
            var notification = document.getElementById('notification');
            notification.style.display = 'block';
            notification.style.opacity = '1';
            
            setTimeout(function() {
                notification.style.opacity = '0';
                setTimeout(function() {
                    notification.style.display = 'none';
                }, 500); 
            }, 40000);  

            window.location.href = '<?php echo site_url("Department_Controller/fetchAndInsert_users"); ?>';
        });

        document.getElementById('viewDepartments').addEventListener('click', function() {
            window.location.href = '<?php echo site_url("admin/department_index"); ?>';
        });
    </script>

    <table id="departmentsTable" class="display">
        <thead>
            <tr>
                <th>Department Name</th>
                <th>Department Abbreviation</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $department): ?>
                <tr>
                    <td><?php echo htmlspecialchars($department['deptName'], ENT_QUOTES, 'UTF-8'); ?></td> 
                    <td><?php echo htmlspecialchars($department['deptAbbreviation'], ENT_QUOTES, 'UTF-8'); ?></td> 
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="pagination-info">
        <?php echo $pagination_info; ?>  
    </div>
    
    <div class="pagination">
        <?php echo $pagination; ?>
    </div>
    <script>
        $(document).ready(function() {
            $('#departmentsTable').DataTable({
                "paging": false,         
                "searching": false,    
                "info": false,            
                "lengthChange": false 
            });
        });
    </script>
</body>
</html>

