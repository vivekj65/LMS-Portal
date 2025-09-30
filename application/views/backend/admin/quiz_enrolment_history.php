<!DOCTYPE html>
<html>
<head>
    <title>Quiz Enrollment History</title>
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

        .progress-bar-container {
            width: 150px;
            background-color: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
            
        }

        .progress-bar {
            height: 20px;
            line-height: 20px;
            color: white;
            text-align: center;
            white-space: nowrap;
            background-color: #4caf50;
             
        }

        .progress-bar.low {
            background-color: red;
        }

        .progress-bar.medium {
            background-color: orange;
        }

        .progress-bar.high {
            background-color: green;
        }
	.pagination-info {
            margin-top: 10px;
            text-align: left;
            font-size: 14px;
            color: #333;
        }
	 .search-form {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;  
        }

        .search-form input {
            padding: 8px;
            font-size: 14px;
            margin-right: 10px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .search-form button {
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .search-form button:hover {
            background-color: #0056b3;
        }

        .search-form .clear-btn {
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            background-color: #f44336; 
            color: white;
            border: none;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .search-form .clear-btn:hover {
            background-color: #d32f2f;  
            transform: scale(1.05);  
        }

        .search-form .clear-btn:focus {
            outline: none;
            box-shadow: 0 0 4px 2px rgba(212, 63, 58, 0.8);  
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
    <h4>Quiz Enrollment History</h4>
       <br />    
     <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

    <div style="text-align: right; margin-bottom: 40px;">
      <a href="<?php echo site_url('admin/quiz_enrolment_export/' . $quiz_id); ?>" class="btn" 
        style="background-color: #313A46; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
       <i class = "fa fa-download"></i> Export Quiz Enrollment History
     </a>
    </div>
    <form method="get" action="<?php echo site_url('admin/quiz_enrolment_history/' . $quiz_id); ?>" class="search-form">
        <input type="text" id="searchBox" name="search" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Search By Email" />
        <button type="submit" id="applyFilterButton">Apply Filter</button>
        <a href="<?php echo site_url('admin/quiz_enrolment_history/' .$quiz_id); ?>" class="clear-btn">Clear</a>
    </form>
    <table id="quizenrolhistoryTable" class="display">
        <thead>
            <tr>
                <th>College ID</th>
	        <th>Email </th>
		<th>Quiz Title</th>
                <!--<th>Enrolled User</th> -->
                <th>Enrolled Date</th>
		<th>User Type</th>
		<!--<th>University</th> -->
                <th>Score</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($enrolments as $enrolment): ?>
                <tr>
                   <td><?php echo htmlspecialchars($enrolment['college_id'] ?: 'NA', ENT_QUOTES, 'UTF-8'); ?></td>
                   <td><?php echo htmlspecialchars($enrolment['email'] ?: 'NA', ENT_QUOTES, 'UTF-8'); ?></td>
		   <td>
                       <a href="<?php echo site_url('admin/individual_quiz_view/' . htmlspecialchars($enrolment['quiz_id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <?php echo htmlspecialchars($enrolment['quiz_title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </td>
                    <!--<td><?php echo htmlspecialchars($enrolment['user_name'], ENT_QUOTES, 'UTF-8'); ?></td> -->
                    <td>
                     <?php
                      $date = new DateTime($enrolment['date_added']);
                      echo $date->format('d-m-Y'); 
                     ?>
                    </td>
                        <td>
                        <?php 
                          if (strpos($enrolment['email'], '@apmosys.com') !== false) {
                            echo 'ApMoSys user';
                          } else {
                            echo 'External user';
                          }
                        ?>
                    </td>
		    <!-- <td><?php echo htmlspecialchars($enrolment['university'] ?: 'NA', ENT_QUOTES, 'UTF-8'); ?></td> -->
		    <td>
                        <div class="progress-bar-container">
                            <?php
                                $progressClass = 'high';
                                if ($enrolment['comp_progress'] <= 40) {
                                    $progressClass = 'low';
                                } elseif ($enrolment['comp_progress'] <= 79) {
                                    $progressClass = 'medium';
                                }
                            ?>
                            <div class="progress-bar <?php echo $progressClass; ?>" style="width: <?php echo htmlspecialchars($enrolment['comp_progress'], ENT_QUOTES, 'UTF-8'); ?>%;">
                                <?php echo htmlspecialchars($enrolment['comp_progress'], ENT_QUOTES, 'UTF-8'); ?>%
                            </div>
                        </div>
                    </td>
                    <td class="actions">

                        <?php  if ($enrolment['user_attempt'] == 1): ?>
                                <a href="<?php echo site_url('admin/quiz_reinitiate/' . htmlspecialchars($enrolment['id'], ENT_QUOTES, 'UTF-8')); ?>"
                                 onclick="return confirm('Are you sure you want to re-initiate the Quiz for user <?php echo htmlspecialchars($enrolment['user_name'], ENT_QUOTES, 'UTF-8'); ?> for the Quiz <?php echo htmlspecialchars($enrolment['quiz_title'], ENT_QUOTES, 'UTF-8'); ?>?');">
                                  <i class="fas fa-redo" style="color:green;" title="Re-initiate Quiz"></i>
                                </a>
                        <?php endif; ?>

                        <a href="<?php echo site_url('admin/quiz_enrolment_delete/' . htmlspecialchars($enrolment['id'], ENT_QUOTES, 'UTF-8')); ?>" 
                            onclick="return confirm('Are you sure you want to un-enrol the user <?php echo htmlspecialchars($enrolment['user_name'], ENT_QUOTES, 'UTF-8'); ?> for the Quiz <?php echo htmlspecialchars($enrolment['quiz_title'], ENT_QUOTES, 'UTF-8'); ?>   ');">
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
       $('#quizenrolhistoryTable').DataTable({
         "paging": false,         
         "searching": false,    
         "info": false,            
         "lengthChange": false,
         "columnDefs": [
            {
                "targets": 7,   
                "orderable": false 
            }
        ]
      });
   });
    </script>
</body>
</html>

