<?php
  $this->load->database();
    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;
  $this->db->where('department', $department_id);
  $query = $this->db->get('quizzes');
  $quizzes = $query->result_array();
?>

<div class="row ">
  <div class="col-xl-12">
    <div class="card">
      <div class="card-body">
        <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo 'Quiz Questions Upload'; ?></h4>
      </div> 
    </div> 
  </div> 
</div>

<?php if ($this->session->flashdata('errors')): ?>
    <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel">Error</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo $this->session->flashdata('errors'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('errors')): ?>
    <script type="text/javascript">
        $(document).ready(function() {
          $('#errorModal').modal('show');
	  $('#errorModal').on('hidden.bs.modal', function () {
             <?php $this->session->unset_userdata('errors'); ?>
             location.reload(); 
          });
        });
    </script>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-xl-7">
    <div class="card">
      <div class="card-body">
         <div class = "wrapper" style = "text-align:center;">
           <a href="<?php echo site_url('admin/quiz_questions_upload_download_csv'); ?>" class="btn btn-secondary">Download CSV Template</a>
           <a href="<?php echo site_url('admin/quiz_questions_download_excel_fake'); ?>" class="btn btn-secondary"  style="margin-left: 10px;">Download Excel Template</a>

         </div>
      <br />
    <div class="col-lg-12">
      <form action="individual_quiz_question_upload/enrol" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="quiz"><?php echo 'Select Quiz'; ?><span class="required">*</span></label><br />
          <select name="quiz_id" id="quiz" class="form-control" required>
           <option value="">-- Select Quiz --</option>
           <?php foreach ($quizzes as $quiz): ?>
             <option value="<?php echo $quiz['id']; ?>"><?php echo $quiz['title']; ?></option>
           <?php endforeach; ?>
         </select>
     <br />
<label for="upload"><?php echo 'Upload Quiz Questions (CSV or Excel file allowed)'; ?><span class="required">*</span></label><br />
    <input type="file" name="csv_file" accept=".csv, .xls, .xlsx" required />
<br /><br />
      <button type="submit" class="btn btn-primary"><?php echo get_phrase('Upload'); ?></button>
    </div> 
   </form>
  </div>
 </div>  
 </div> 
 </div> 
</div>