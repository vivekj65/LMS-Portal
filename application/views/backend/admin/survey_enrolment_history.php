<!DOCTYPE html>
<html>
<head>
    <title>Survey Enrollment History</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <style>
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
        .pagination-info {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
            color: #333;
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
    <h4>Survey Enrollment History</h4>
     <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

    <table id="surveyenrolhistoryTable" class="display">
        <thead>
            <tr>
                <th>Survey Title</th>
                <th>Enrolled User</th>
                <th>Enrolled Date</th>
                <th>Survey Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($enrolments as $enrolment): ?>
                <tr>
                 <?php $user_response = $enrolment['response'] ? 'Submitted': 'Not Submitted' ?>
                    <td>
                        <a href="<?php echo site_url('admin/survey_view/' . htmlspecialchars($enrolment['survey_id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <?php echo htmlspecialchars($enrolment['survey_title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($enrolment['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo date('d-m-Y', $enrolment['date_added']); ?></td>
                    <td><?php echo htmlspecialchars($user_response, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="actions">
                        <?php if($user_response == 'Submitted'): ?>
                        <a href="<?php echo site_url('admin/survey_user_response_view/' . htmlspecialchars($enrolment['id'], ENT_QUOTES, 'UTF-8')); ?>">
                         <i class="fas fa-poll" style="color:blue;" title="View User Response"></i>
                        </a>
                       <?php endif; ?>
                        <a href="<?php echo site_url('admin/survey_enrolment_delete/' . htmlspecialchars($enrolment['id'], ENT_QUOTES, 'UTF-8')); ?>" 
                            onclick="return confirm('Are you sure you want to un-enrol the user <?php echo htmlspecialchars($enrolment['user_name'], ENT_QUOTES, 'UTF-8'); ?> for the Survey <?php echo htmlspecialchars($enrolment['survey_title'], ENT_QUOTES, 'UTF-8'); ?>   ');">
                         <i class="fas fa-user-times" style="color:red;" title="Un-Enrol"></i>
                        </a>
                    </td>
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
            $('#surveyenrolhistoryTable').DataTable({
                "paging": false,         
                "searching": true,    
                "info": false,            
                "lengthChange": false,
		 "columnDefs": [
                  {
                  "targets": 4,   
                  "orderable": false 
                  }
        ] 
            });
        });
    </script>
</body>
</html>

