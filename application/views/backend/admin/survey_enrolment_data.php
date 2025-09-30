<!DOCTYPE html>
<html>
<head>
    <title>Survey Enrollment History</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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

        .actions i {
            cursor: pointer;
            color: #313A46; 
        }

        .actions i:hover {
            color: #0056b3; 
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

        .search-form select {
            padding: 8px 12px;       
            font-size: 14px;        
            width: 250px;            
            border: 1px solid #ccc;  
            border-radius: 4px;      
            background-color: #fff;  
            color: #333;             
            appearance: none;        
            -webkit-appearance: none;  
            -moz-appearance: none;    
            transition: border-color 0.3s, box-shadow 0.3s ease; 
}

        .search-form select:focus {
          border-color: #007bff;   
          outline: none;            
          box-shadow: 0 0 5px rgba(0, 123, 255, 0.5); 
        }

        .search-form select option {
            padding: 10px; 
        }

        .search-form select::-ms-expand {
           display: none;  
         }

        .search-form .select-wrapper {
           position: relative;  
        }

      .search-form .select-wrapper::after {
         content: "\f0d7";  
         font-family: "Font Awesome 6 Free"; 
         position: absolute;
         right: 10px;
         top: 50%;
         transform: translateY(-50%);
         font-size: 16px;
         color: #007bff;
         pointer-events: none;  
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
    
       <?php if ($this->session->flashdata('success_enrol')): ?>
        <div id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success_enrol'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
       <?php endif; ?>

    <script>
      $(document).ready(function () {
       <?php if ($this->session->flashdata('success_enrol')): ?>
            setTimeout(function () {
                $('#successAlert').alert('close');  
                <?php $this->session->unset_userdata('success_enrol'); ?>
            }, 3000);
        <?php endif; ?>
    });
   </script>
     
      <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

    
    <form method="get" action="<?php echo site_url('admin/survey_enrolment_data'); ?>" class="search-form mt-3" id="filterForm">
<div class="select-wrapper">
    <select name="survey_id" id="surveySelect" onchange="handleSelectChange();">
        <?php
        
        $survey_id = isset($_GET['survey_id']) ? $_GET['survey_id'] : null;

       
        echo '<option value="" ' . ($survey_id === null ? 'selected' : '') . '>Select a Survey</option>';

       
        usort($surveys_filter, function ($a, $b) {
            return strcmp($a['title'], $b['title']);   
        });

        
        foreach ($surveys_filter as $survey) {
            
            $selected = ($survey['id'] == $survey_id) ? 'selected' : '';
            
            echo '<option value="' . $survey['id'] . '" ' . $selected . '>' . htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
        ?>
    </select>
</div>

    
    <button type="submit" id="applyFilterButton">Apply Filter</button>
    <a href="<?php echo site_url('admin/survey_enrolment_data'); ?>" id="clearFilterButton" class="clear-btn" style="display: none;">Clear</a>
</form>

<script>
    
    function handleSelectChange() {
        var surveySelect = document.getElementById('surveySelect');
        var applyButton = document.getElementById('applyFilterButton');
        var clearButton = document.getElementById('clearFilterButton');
        isFilterApplied = false;

        if (surveySelect.value) {
            applyButton.style.display = 'inline-block'; 
            clearButton.style.display = 'none';  
        } else {
            applyButton.style.display = 'inline-block'; 
            clearButton.style.display = 'none';   
        }
    }

   document.getElementById('filterForm').onsubmit = function(event) {
        var applyButton = document.getElementById('applyFilterButton');
        var clearButton = document.getElementById('clearFilterButton');
        var surveySelect = document.getElementById('surveySelect');
        
        if (surveySelect.value) {
            applyButton.style.display = 'none';  
            clearButton.style.display = 'inline-block';  
            isFilterApplied = true;   
        }

        if (!surveySelect.value) {
            event.preventDefault();
            alert("Please select a Survey.");
        }
    };

    function checkSurveyIdInURL() {
        const urlParams = new URLSearchParams(window.location.search);
        const surveyId = urlParams.get('survey_id');  
        if (surveyId) {
            document.getElementById('applyFilterButton').style.display = 'none';
            document.getElementById('clearFilterButton').style.display = 'inline-block';
        }
    }

     window.onload = function() {
        handleSelectChange();   
        checkSurveyIdInURL();    
    };
</script>

      
           


    <table id="surveyenrolhistoryTable1" class="display">
        <thead>
            <tr>
                <th>Survey Title</th>
                <th>Total Enrollments</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($surveys as $survey): ?>
                <tr>
                    <td>
                        <a href="<?php echo site_url('admin/survey_enrolment_history/' . htmlspecialchars($survey['survey_id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <?php echo htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($survey['enrolment_count'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="actions">
                        <a href="<?php echo site_url('admin/survey_enrolment_history/' . htmlspecialchars($survey['survey_id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <i class="fas fa-eye" title="View"></i>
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
            $('#surveyenrolhistoryTable1').DataTable({
                "paging": false,         
                "searching": false,    
                "info": false,            
                "lengthChange": false,
		 "columnDefs": [
                 {
                  "targets": 2,   
                  "orderable": false 
                 }
        ] 
            });
        });
    </script>
</body>
</html>

