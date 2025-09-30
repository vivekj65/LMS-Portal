<!DOCTYPE html>
<html>
<head>
    <title>Add Survey Questions</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 950px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
     
        .option-group {
            margin-bottom: 10px;
        } 
       
        .modal {
           display: none; 
           position: fixed; 
           z-index: 1000;  
           left: 0;
           top: 0;
           width: 100%; 
           height: 100%; 
           overflow: auto; 
           background-color: rgba(0,0,0,0.6);  
       }

        .modal-content {
         background-color: #fff;
         margin: 0;  
         padding: 20px;
         border: none;
         width: 100%; 
         height: 100%;  
         max-width: 100%;  
         max-height: 100%;  
         overflow-y: auto;  
         box-shadow: none;  
         display: flex;
         flex-direction: column; 
  }

   .close-button {
      color: #aaa;
      font-size: 40px;
      font-weight: bold;
      position: absolute;  
      top: 10px;
      right: 20px;
   }

  .close-button:hover,
   .close-button:focus {
     color: #333;
     text-decoration: none;
     cursor: pointer;
 }

 h4 {
    margin-top: 0;
    text-align:center;
 }

 form {
    display: flex;
    flex-direction: column;
    height: 100%;
    justify-content: center; 
 }

 input[type="submit"] {
    margin-top: 20px; 
    background-color: #727CF5;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
 }

  table {
    width: 100%;  
    border-collapse: collapse; 
    margin-bottom: 20px;  
  }

  th, td {
    padding: 10px;  
    text-align: left;  
    border-bottom: 1px solid #ddd; 
  }

 th {
    background-color: #f4f4f4;  
    font-weight: bold;  
    color: #333;  
 }

 tr:nth-child(even) {
    background-color: #f9f9f9;  
 }

tr:nth-child(odd) {
    background-color: #fff;  
}

tr:hover {
    background-color: #f1f1f1;  
}

.table-container {
    overflow-x: auto; 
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

</style>
</head>
<body>
     <?php if ($this->session->flashdata('success_questions')): ?>
        <div id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('success_questions'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error_message')): ?>
        <div id="failedAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $this->session->flashdata('error_message'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>


   <script>
    $(document).ready(function () {
      
        <?php if ($this->session->flashdata('success_questions')): ?>
            setTimeout(function () {
                $('#successAlert').alert('close');  
                <?php $this->session->unset_userdata('success_questions'); ?>
            }, 3000);
        <?php endif; ?>
    });
  </script>

<script>
    $(document).ready(function () {
      
        <?php if ($this->session->flashdata('error_message')): ?>
            setTimeout(function () {
                $('#failedAlert').alert('close');  
                <?php $this->session->unset_userdata('error_message'); ?>
            }, 3000);
        <?php endif; ?>
    });
  </script>
    <div class="container">
    <h4><?php echo htmlspecialchars($survey['title'], ENT_QUOTES, 'UTF-8'); ?>&nbsp;-&nbsp;Survey Questions</h4>
      <a href= "javascript:window.history.back();" class="back-button">
      <button style="background-color:#313A46">
         <i class="fa fa-arrow-left"></i> Back
      </button>
    </a>

     <button id="openFormButton">Add New Question</button>
     <br /><br />  
        <table id="questionsTable" class="display">
            <thead>
                <tr>
                    <th>Question Number</th>
                    <th>Question Text</th>
                    <th>Option A</th>
                    <th>Option B</th>
                    <th>Option C</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $index => $question): ?>
                    <?php
                         $current_page = $this->uri->segment(4) ? $this->uri->segment(4) : 0;
                         $limit = 10;
                        ?>

                    <tr>
                       <td><?php echo $index + 1 + $current_page ?></td>
                       <td><?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?></td>
                       <td><?php echo htmlspecialchars($question['optiona'], ENT_QUOTES, 'UTF-8'); ?></td>
                       <td><?php echo htmlspecialchars($question['optionb'], ENT_QUOTES, 'UTF-8'); ?></td>
                       <td><?php echo htmlspecialchars($question['optionc'], ENT_QUOTES, 'UTF-8'); ?></td>
                       <td class="actions">
                       <a href="#" class="edit-button" data-id="<?php echo htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8'); ?>" data-text="<?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?>" data-optiona="<?php echo htmlspecialchars($question['optiona'], ENT_QUOTES, 'UTF-8'); ?>" data-optionb="<?php echo htmlspecialchars($question['optionb'], ENT_QUOTES, 'UTF-8'); ?>" data-optionc="<?php echo htmlspecialchars($question['optionc'], ENT_QUOTES, 'UTF-8'); ?>">
                         <i class="fas fa-edit" style="color:blue;" title="Edit"></i>
                       </a>&nbsp;
                        <a href="<?php echo site_url('admin/survey_question_delete/' . htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8')); ?>" 
                            onclick="return confirm('Are you sure you want to delete this <?php echo htmlspecialchars($question['question_text'], ENT_QUOTES, 'UTF-8'); ?> question?');">
                         <i class="fas fa-trash-alt" style="color:red;" title="Delete"></i>
                        </a>
                       </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="pagination">
            <?php echo $pagination; ?>
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="questionModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h4 id="modalTitle">Add Question</h4>
            <form id="questionForm" action="<?php echo site_url('admin/survey_view/'.$survey['id']); ?>" method="post">
            <input type="hidden" name="question_id" id="question_id" value="">
                <label for="question">Question:</label>
                <input type="text" name="question_text" id="question_text" required>
                
                <div class="option-group">
                    <label for="optiona">Option A:</label>
                    <input type="text" name="optiona" id="optiona" required>
                </div>
                
                <div class="option-group">
                    <label for="optionb">Option B:</label>
                    <input type="text" name="optionb" id="optionb" required>
                </div>
                
                <div class="option-group">
                    <label for="optionc">Option C:</label>
                    <input type="text" name="optionc" id="optionc" required> 
                </div>
                
                <br>
                <input type="submit" value="Submit Question">
            </form>
        </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById("questionModal");
    var btn = document.getElementById("openFormButton");
    var span = document.getElementsByClassName("close-button")[0];
    var editButtons = document.querySelectorAll('.edit-button');

    btn.onclick = function() {
        document.getElementById('questionForm').reset();  
        document.getElementById('question_id').value = "";  
        document.getElementById('modalTitle').textContent = "Add Question";  
        modal.style.display = "block";
    }

    editButtons.forEach(function(button) {
        button.onclick = function() {
            var questionId = button.getAttribute('data-id');
            var questionText = button.getAttribute('data-text');
            var optionA = button.getAttribute('data-optiona');
            var optionB = button.getAttribute('data-optionb');
            var optionC = button.getAttribute('data-optionc');

            document.getElementById('question_id').value = questionId;
            document.getElementById('question_text').value = questionText;
            document.getElementById('optiona').value = optionA;
            document.getElementById('optionb').value = optionB;
            document.getElementById('optionc').value = optionC;

            document.getElementById('modalTitle').textContent = "Edit Question";  
            modal.style.display = "block";  
        }
    });

    span.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
});

    </script>
</body>
</html>

