<!DOCTYPE html>
<html>
<head>
    <title>Update Training</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: inline-block;
            margin-right: 10px;
        }

        .form-group input[type="text"] {
            width: 60px;
            display: inline-block;
            text-align: right;
        }

        .form-group .unit {
            display: inline-block;
            margin-left: 5px;
        }

        h4 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #727CF5;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .add-employee {
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        .form-submit {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .form-group input[type="date"] {
            padding: 5px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .modal-data {
            display: none; /* Ensure modal is hidden by default */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            border-radius: 4px;
        }

        .close {
            color: #aaa;
            float: left;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .close1 {
            color: #aaa;
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 28px;
            font-weight: bold;
        }

        .close1:hover,
        .close1:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .employee-group input[name="emp_name[]"] {
            width: 31%;
        }

        .employee-group input[name="emp_id[]"] {
            width: 20%;
        }

        .employee-group input[name="emp_id[]"],
        .employee-group input[name="emp_name[]"] {
            text-align: left;
        }

        .back-btn {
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

  <a href= "javascript:window.history.back();" class="back-button">
    <button class = "back-btn" style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
    </button>
  </a>

    <div class="container">
        <h4>Update Training</h4>
        <form id="trainingForm" action="<?php echo site_url('admin/training_update/' . htmlspecialchars($training['id'], ENT_QUOTES, 'UTF-8')); ?>" method="post">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($training['id'], ENT_QUOTES, 'UTF-8'); ?>">

            <label for="training_name">Training Name<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" name="training_name" value="<?php echo isset($training['training_name']) ? htmlspecialchars($training['training_name']) : ''; ?>" required  pattern="^(?=.*[a-zA-Z])(?=.*\S).{1,}$" 
       title="Training name must contain at least one letter and cannot be only special characters or numbers.">
            <br><br>

            <div class="form-group">
                <label for="start_date">Start Date<span style="color: red;font-size: 1.2em;">*</span></label>
                <input type="date" name="start_date" id="start_date" value="<?php echo isset($training['start_date']) ? htmlspecialchars($training['start_date']) : ''; ?>" required onchange="updateEndDate()">
            </div>

            <div class="form-group">
                <label for="end_date">End Date<span style="color: red;font-size: 1.2em;">*</span></label>
                <input type="date" name="end_date" id="end_date" value="<?php echo isset($training['end_date']) ? htmlspecialchars($training['end_date']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="duration">Duration<span style="color: red;font-size: 1.2em;">*</span></label>
                <?php $duration_value = isset($training['duration']) ? preg_replace('/\s*Hrs$/', '', $training['duration']) : ''; ?>
                <input type="text" id = "duration" name="duration" value="<?php echo htmlspecialchars($duration_value, ENT_QUOTES, 'UTF-8'); ?>" required>
                <span class="unit">Hrs</span>
            </div>

            <label for="trainer_name">Trainer Name<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="text" name="trainer_name" value="<?php echo isset($training['trainer_name']) ? htmlspecialchars($training['trainer_name']) : ''; ?>" required pattern="[A-Za-z\s]+" title="Trainer name must contain only letters and spaces">
            <br><br>

            <div id="employeeContainer">
                <?php
                    $emp_names = explode(',', $training['emp_names']);
                    $emp_ids = explode(',', $training['emp_ids']);
                    for ($i = 0; $i < count($emp_names); $i++) {
                        echo '<div class="form-group employee-group">
                            <label for="emp_id[]">Employee ID</label>
                            <input type="text" name="emp_id[]" value="' . htmlspecialchars(trim($emp_ids[$i]), ENT_QUOTES, 'UTF-8') . '" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers">
                            <label for="emp_name[]">Employee Name</label>
                            <input type="text" name="emp_name[]" value="' . htmlspecialchars(trim($emp_names[$i]), ENT_QUOTES, 'UTF-8') . '" pattern="^[A-Za-z\s]+$" title="Employee Name must contain only letters and spaces">
                            <button type="button" onclick="removeEmployee(this)" class="btn-danger">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>';
                    }
                ?>
            </div>

            <button type="button" class="btn-secondary add-employee" onclick="addEmployee()">
                <i class="fas fa-plus"></i> Add Employee
            </button>

            <div class="form-submit">
                <input type="submit" value="Update Training">
            </div>
        </form>
    </div>

    <!-- Modal for Error Message -->
    <div id="errorModal" class="modal-data">
        <div class="modal-content">
            <span class="close1">&times;</span>
            <p style="margin-top:30px;" id="errorMessage"></p>
        </div>
    </div>

    <div id="validationModal" class="modal-data">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>The start date cannot be later than the end date. Please correct the dates and try again.</p>
        </div>
    </div>

    <script>
        // Function to show the modal with the error message
        function showErrorModal(message) {
            if (message && message.trim() !== '') {
                document.getElementById('errorMessage').innerText = message;
                var modal = document.getElementById('errorModal');
                modal.style.display = "block"; // Show the modal
            }
        }

        // Close the error modal when the user clicks the "X"
        document.getElementsByClassName('close1')[0].onclick = function() {
            document.getElementById('errorModal').style.display = "none";
        }

        // Close the modal if the user clicks anywhere outside the modal
        window.onclick = function(event) {
            var modal = document.getElementById('errorModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Check if there's an error message passed from PHP
        <?php if (isset($error_message) && !empty($error_message)): ?>
            // Call showErrorModal() with the PHP error message
            showErrorModal("<?php echo addslashes($error_message); ?>");
        <?php endif; ?>

        // Form submission validation
        document.getElementById('trainingForm').addEventListener('submit', function(event) {
            const startDate = new Date(document.getElementById('start_date').value);
            const endDate = new Date(document.getElementById('end_date').value);

            if (startDate > endDate) {
                event.preventDefault();
                document.getElementById('validationModal').style.display = 'block';
            }
        });

        // Close the validation modal when the user clicks the "X"
        const modal = document.getElementById('validationModal');
        const span = document.getElementsByClassName('close')[0];

        span.onclick = function() {
            modal.style.display = 'none';
        }

        // Close the validation modal if the user clicks anywhere outside the modal
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Function to add an employee input field
        //function addEmployee() {
          //  const container = document.getElementById('employeeContainer');
          //  const newGroup = document.createElement('div');
           // newGroup.className = 'form-group employee-group';
           // newGroup.innerHTML = `
             //   <label for="emp_id[]">Employee ID</label>
              //  <input type="text" name="emp_id[]" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers">
               // <label for="emp_name[]">Employee Name</label>
               // <input type="text" name="emp_name[]" oninput="validateEmpName(this)">
               // <button type="button" onclick="removeEmployee(this)" class="btn-danger">
                 //   <i class="fas fa-minus"></i>
               // </button>
           // `;
           // container.appendChild(newGroup);
       // }

         
        function addEmployee() {
    const container = document.getElementById('employeeContainer');
    const newGroup = document.createElement('div');
    newGroup.className = 'form-group employee-group';
    newGroup.innerHTML = `
        <label for="emp_id[]">Employee ID:</label>
        <input type="text" name="emp_id[]" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers" oninput="checkDuplicateEmpId()">
        <label for="emp_name[]">Employee Name:</label>
        <input type="text" name="emp_name[]" id="emp_name" oninput="validateEmpName(this)">
        <button type="button" onclick="removeEmployee(this)" class="btn-danger">
            <i class="fas fa-minus"></i>
        </button>
    `;
    container.appendChild(newGroup);
}
 

        function validateEmpName(inputElement) {
            const pattern = /^[A-Za-z\s]*$/;  
            if (!pattern.test(inputElement.value)) {
              inputElement.setCustomValidity("Employee Name must contain only letters and spaces.");
            } else {
              inputElement.setCustomValidity("");
            }
        }

            function checkDuplicateEmpId() {
    const empIds = document.querySelectorAll('input[name="emp_id[]"]');
    const empIdValues = [];

    // Get all employee IDs
    empIds.forEach(function(input) {
        if (input.value) {
            empIdValues.push(input.value);
        }
    });

    // Check for duplicates
    const hasDuplicate = empIdValues.some(function(id, index) {
        return empIdValues.indexOf(id) !== index;
    });

    // Show alert and disable submit if duplicate found
     if (hasDuplicate) {
        alert("Duplicate Employee ID detected! Please enter unique Employee IDs.");
        document.getElementById('trainingForm').querySelector('input[type="submit"]').disabled = true;
    } else {
        document.getElementById('trainingForm').querySelector('input[type="submit"]').disabled = false;
    }
}


        // Function to remove an employee input field
        function removeEmployee(button) {
            const parentDiv = button.closest('.employee-group');
            if (parentDiv) {
                parentDiv.remove();
            }
        }

        
        document.getElementById('trainingForm').addEventListener('submit', function(event) {
    const empIds = document.querySelectorAll('input[name="emp_id[]"]');
    const empIdValues = [];

    // Get all employee IDs
    empIds.forEach(function(input) {
        if (input.value) {
            empIdValues.push(input.value);
        }
    });

    // Check for duplicates
    const hasDuplicate = empIdValues.some(function(id, index) {
        return empIdValues.indexOf(id) !== index;
    });

    if (hasDuplicate) {
        event.preventDefault();  // Prevent form submission
        alert("Duplicate Employee ID detected! Please enter unique Employee IDs.");
    }
});

    </script>

<!-- <script>
    
    function updateEndDate() {
        var startDate = document.getElementById("start_date").value;
        var endDateInput = document.getElementById("end_date");
        
       
        if (startDate) {
            endDateInput.setAttribute("min", startDate);  
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateEndDate();
    });
</script> -->

<script>
    // Function to set the minimum date for the end date based on the start date
    function updateEndDate() {
        var startDate = document.getElementById("start_date").value;
        var endDateInput = document.getElementById("end_date");
        
        if (startDate) {
            endDateInput.setAttribute("min", startDate);  // Set the min attribute of the end date input
        }
    }

    // Set the min attribute for both start and end date fields to today's date
    function setMinDate() {
        var today = new Date().toISOString().split('T')[0];  // Get today's date in YYYY-MM-DD format
        document.getElementById("start_date").setAttribute("min", today);
        document.getElementById("end_date").setAttribute("min", today);
    }

    // Call the function to set the min date when the page is loaded
    document.addEventListener('DOMContentLoaded', function() {
        setMinDate();  // Ensure no past dates are allowed
        updateEndDate();  // Also update the min date for the end date based on the start date
    });
</script>

<script>
    document.querySelector("form").addEventListener("submit", function(event) {
        var duration = document.getElementById("duration").value;

        // Check if the duration is 0
        if (duration == 0) {
            alert("Duration cannot be 0.");
            event.preventDefault();  // Prevent form submission
        }
    });
</script>

</body>
</html>


