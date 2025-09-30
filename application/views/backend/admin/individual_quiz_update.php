<!DOCTYPE html>
<html>
<head>
    <title>Update Quiz</title>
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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
        input[type="submit"]:hover {
            background-color: #218838;
        }
        
        /* Modal styles */
        .modal {
            display: none; 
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
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            right: 20px;
            top: 10px;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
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
    <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

 
<div class="container">
    
    <h4>Update Quiz</h4>
    <form action="<?php echo site_url('admin/individual_quiz_update/' . htmlspecialchars($quiz['id'], ENT_QUOTES, 'UTF-8')); ?>" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($quiz['id'], ENT_QUOTES, 'UTF-8'); ?>">
        
        <label for="title">Quiz Title<span style="color: red;font-size: 1.2em;">*</span></label>
         <input type="text" name="title" value="<?php echo isset($quiz['title']) ? htmlspecialchars($quiz['title']) : ''; ?>" required>
        <br>

        <label for="timer">Timer (in minutes): <span style="color: red;font-size: 1.2em;">*</span></label>
        <input type="text" name="timer" value="<?php echo isset($quiz['timer']) ? htmlspecialchars($quiz['timer']) : ''; ?>" pattern="\d+" title="Only numbers are allowed" required>
        <br>

        <label for="description">Description</label>
        <textarea id="description" name="description"><?php echo isset($quiz['description']) ? htmlspecialchars($quiz['description'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
        <br>
        
        <input type="submit" value="Update Quiz">
    </form>
</div>

<!-- Modal -->
<?php if (isset($show_error_modal) && $show_error_modal): ?>
    <div id="errorModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="errorMessage"><?php echo isset($error) ? $error : ''; ?></p>
        </div>
    </div>
<?php endif; ?>

<script>
    // Function to show the modal with the error message
    function showErrorModal(message) {
        document.getElementById('errorMessage').innerText = message;
        var modal = document.getElementById('errorModal');
        modal.style.display = "block";
    }

    // Close the modal when the user clicks the "X"
    document.getElementsByClassName('close')[0].onclick = function() {
        document.getElementById('errorModal').style.display = "none";
    }

    // Close the modal if the user clicks anywhere outside the modal
    window.onclick = function(event) {
        var modal = document.getElementById('errorModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Automatically show the modal if error flag is set
    <?php if (isset($show_error_modal) && $show_error_modal): ?>
        showErrorModal("<?php echo isset($error) ? $error : ''; ?>");
    <?php endif; ?>
</script>

</body>
</html>

