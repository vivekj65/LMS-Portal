<?php
   $this->load->model('Survey_model');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Surveys</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <!-- Font Awesome CDN -->
   <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->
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

    </style>
</head>
<body style="padding-top: 30px;">
    <h4>Surveys</h4>
    <a href="<?php echo site_url('admin/survey_create'); ?>">Create New Survey</a>
    
    
    <form method="get" action="<?php echo site_url('admin/survey_index'); ?>" class="search-form mt-3" id="filterForm">
    <div class="select-wrapper">
        <select name="survey_id" id="surveySelect" onchange="handleSelectChange();">
            <?php
           
            $survey_id = isset($_GET['survey_id']) ? $_GET['survey_id'] : null;
            if (!$survey_id) {
                echo '<option value="">Select a Survey</option>';
            }

            foreach ($surveys_filter as $survey) {
                $selected = ($survey['id'] == $survey_id) ? 'selected' : '';
                echo '<option value="' . $survey['id'] . '" ' . $selected . '>' . htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8') . '</option>';
            }
            ?>
        </select>
    </div>
    
    <button type="submit" id="applyFilterButton">Apply Filter</button>
    <a href="<?php echo site_url('admin/survey_index'); ?>" id="clearFilterButton" class="clear-btn" style="display: none;">Clear</a>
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
    <table id="surveysTable" class="display">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Survey Name</th>
                <th>Description</th>
		<th>Total Questions</th>
                <th>Actions</th>  
            </tr>
        </thead>
        <tbody>
            <?php foreach ($surveys as $index => $survey): ?>
                <?php
                    $current_page = $this->uri->segment(3) ? $this->uri->segment(3) : 0;
                    $limit = 10;
                    $question_count = $this->Survey_model->get_question_count($survey['id']);
		?>

                <tr>
                    <td> <?php echo $index + 1 + $current_page ?> </td>
                    <td>
                        <a href="<?php echo site_url('admin/survey_view/' . htmlspecialchars($survey['id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <?php echo htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($survey['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                     <td><?php echo htmlspecialchars($question_count, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="actions">
                         
			<a href="<?php echo site_url('admin/survey_view/' . htmlspecialchars($survey['id'], ENT_QUOTES, 'UTF-8')); ?>">
   			  <i class="fas fa-question-circle" style="color:green;" title="Survey Questions"></i>
			</a>
			<a href="<?php echo site_url('admin/survey_update/' . htmlspecialchars($survey['id'], ENT_QUOTES, 'UTF-8')); ?>">
                            <i class="fas fa-edit" style="color:blue;" title="Edit"></i>
                        </a>  
                        <a href="<?php echo site_url('admin/survey_delete/' . htmlspecialchars($survey['id'], ENT_QUOTES, 'UTF-8')); ?>" 
                            onclick="return confirm('Are you sure you want to delete this <?php echo htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8'); ?> Survey?');">
                         <i class="fas fa-trash-alt" style="color:red;" title="Delete"></i>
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
            $('#surveysTable').DataTable({
                "paging": false,         
                "searching": false,    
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

