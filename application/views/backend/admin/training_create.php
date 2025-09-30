<!DOCTYPE html>
<html>
<head>
    <title>Create New Training</title>
</head>
<body>


   


 <a href= "javascript:window.history.back();" class="back-button">
    <button class="back-btn" style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
   </button>
</a>

<!-- Form for Creating New Training -->
<div class="container">
    <h4>Create New Training</h4>
    <form id="trainingForm" action="<?php echo site_url('admin/training_create'); ?>" method="post">
        <label for="training_name">Training Name<span style="color: red;font-size: 1.2em;">*</span></label>
        <!--<input type="text" name="training_name" value="<?php echo isset($_POST['training_name']) ? htmlspecialchars($_POST['training_name']) : ''; ?>" required> -->
	<input type="text" name="training_name" value="<?php echo isset($_POST['training_name']) ? htmlspecialchars($_POST['training_name']) : ''; ?>" 
       required pattern="^(?=.*[a-zA-Z])(?=.*\S).{1,}$" 
       title="Training name must contain at least one letter and cannot be only special characters or numbers.">
        <br><br>

        <div class="form-group">
            <label for="start_date">Start Date<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="date" id="start_date" name="start_date" value="<?php echo isset($_POST['start_date']) ? htmlspecialchars($_POST['start_date']) : ''; ?>" required onchange="updateEndDate()">
        </div>

        <div class="form-group">
            <label for="end_date">End Date<span style="color: red;font-size: 1.2em;">*</span></label>
            <input type="date" id="end_date" name="end_date" value="<?php echo isset($_POST['end_date']) ? htmlspecialchars($_POST['end_date']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label for="duration">
                Duration (In Hours)
                <span style="color: red; font-size: 1.2em;">*</span>
            </label>
            <input 
                type="text" 
                id="duration" 
                name="duration" 
                value="<?php echo isset($_POST['duration']) ? htmlspecialchars($_POST['duration']) : ''; ?>" 
                pattern="^\d+(\.\d{1,2})?$" 
                title="Duration must be a number (e.g., 1, 0.5, 2.25). Up to 2 decimal places allowed." 
                required
            >
            <span class="unit">Hrs</span>
        </div>

        <label for="trainer_name">Trainer Name<span style="color: red;font-size: 1.2em;">*</span></label>
        <input type="text" name="trainer_name" value="<?php echo isset($_POST['trainer_name']) ? htmlspecialchars($_POST['trainer_name']) : ''; ?>" required pattern="[A-Za-z\s]+" title="Trainer name must contain only letters and spaces">
        <br><br>

        <div id="employeeContainer">
            <?php if (isset($_POST['emp_id'])): ?>
                <?php foreach ($_POST['emp_id'] as $key => $emp_id): ?>
                    <div class="form-group employee-group">
                        <label for="emp_id[]">Employee ID</label>
                        <input type="text" name="emp_id[]" value="<?php echo htmlspecialchars($emp_id); ?>" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers">
                        <label for="emp_name[]">Employee Name</label>
                        <input type="text" name="emp_name[]" value="<?php echo isset($_POST['emp_name'][$key]) ? htmlspecialchars($_POST['emp_name'][$key]) : ''; ?>" pattern="^[A-Za-z\s]+$" title="Employee Name must contain only letters and spaces">
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="form-group employee-group">
                    <label for="emp_id[]">Employee ID</label>
                    <input type="text" name="emp_id[]" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers">
                    <label for="emp_name[]">Employee Name</label>
                    <input type="text" name="emp_name[]" pattern="^[A-Za-z\s]+$" title="Employee Name must contain only letters and spaces">
                </div>
            <?php endif; ?>
        </div>

        <button type="button" class="btn-secondary add-employee" onclick="addEmployee()">
            <i class="fas fa-plus"></i> Add Employee
        </button>
        <br><br>

        <input type="hidden" id="emp_names" name="emp_names">
        <input type="hidden" id="emp_ids" name="emp_ids">

        <div class="form-submit">
            <input type="submit" value="Create Training">
        </div>
    </form>
</div>

<!-- Modal for Error Message -->
<div id="errorModal" class="modal_data">
    <div class="modal-content">
        <span class="close1">&times;</span>
        <p style = "margin-top:30px;" id="errorMessage"></p>
    </div>
</div>

<script>
    // Function to show the modal with the error message
    function showErrorModal(message) {
        // Check if the message is not empty
        if (message && message.trim() !== '') {
            document.getElementById('errorMessage').innerText = message;
            var modal = document.getElementById('errorModal');
            modal.style.display = "block"; // Show the modal
        }
    }

    // Close the modal when the user clicks the "X"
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

    // Check if there's an error message passed from the controller
    <?php if (isset($error_message) && !empty($error_message)): ?>
        // Call showErrorModal() with the PHP error message
        showErrorModal("<?php echo addslashes($error_message); ?>");
    <?php endif; ?>
</script>


<!-- Validation Modal for Date Check -->
<div id="validationModal" class="modal_data">
    <div class="modal-content">
        <span class="close">&times;</span>
        <p>The start date cannot be later than the end date. Please correct the dates and try again.</p>
    </div>
</div>

<script>
    document.getElementById('trainingForm').addEventListener('submit', function(event) {
        const startDate = new Date(document.getElementById('start_date').value);
        const endDate = new Date(document.getElementById('end_date').value);

        if (startDate > endDate) {
            event.preventDefault(); 
            document.getElementById('validationModal').style.display = 'block';
        } else {
            const employeeGroups = document.querySelectorAll('.employee-group');
            const empNames = [];
            const empIds = [];

            employeeGroups.forEach(group => {
                const empName = group.querySelector('input[name="emp_name[]"]').value;
                const empId = group.querySelector('input[name="emp_id[]"]').value;
                if (empName && empId) {
                    empNames.push(empName);
                    empIds.push(empId);
                }
            });

            document.getElementById('emp_names').value = empNames.join(', ');
            document.getElementById('emp_ids').value = empIds.join(', ');
        }
    });

    const modal = document.getElementById('validationModal');
    const span = document.getElementsByClassName('close')[0];

    span.onclick = function() {
        modal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }

   // function addEmployee() {
     //   const container = document.getElementById('employeeContainer');
       // const newGroup = document.createElement('div');
       // newGroup.className = 'form-group employee-group';
      //  newGroup.innerHTML = `
        //    <label for="emp_id[]">Employee ID</label>
          //  <input type="text" name="emp_id[]" pattern="^[A-Za-z0-9]+$" title="Employee ID must contain only letters and numbers">
          //  <label for="emp_name[]">Employee Name</label>
          //  <input type="text" name="emp_name[]" oninput="validateEmpName(this)">
          //  <button type="button" onclick="removeEmployee(this)" class="btn-danger">
            //    <i class="fas fa-minus"></i>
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

 

    function validateEmpName(inputElement) {
      const pattern = /^[A-Za-z\s]*$/;  
      if (!pattern.test(inputElement.value)) {
        inputElement.setCustomValidity("Employee Name must contain only letters and spaces.");
      } else {
        inputElement.setCustomValidity("");
      }
   }
    

    function removeEmployee(button) {
        button.parentElement.remove();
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

<!--<script>
    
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
    
    function updateEndDate() {
        var startDate = document.getElementById("start_date").value;
        var endDateInput = document.getElementById("end_date");
        
        if (startDate) {
            endDateInput.setAttribute("min", startDate); 
        }
    }

    function setMinDate() {
        var today = new Date().toISOString().split('T')[0];  
        document.getElementById("start_date").setAttribute("min", today);
        document.getElementById("end_date").setAttribute("min", today);
    }

    document.addEventListener('DOMContentLoaded', function() {
        setMinDate(); 
        updateEndDate(); 
    });
</script>

<script>
    document.querySelector("form").addEventListener("submit", function(event) {
        var duration = document.getElementById("duration").value;
	if (duration == 0) {
            alert("Duration cannot be 0.");
            event.preventDefault(); 
        }
    });
</script>

</body>
</html>

