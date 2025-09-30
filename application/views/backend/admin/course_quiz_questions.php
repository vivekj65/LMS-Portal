<?php
  $this->load->database();
    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;
  $this->db->where('department', $department_id);
  $courses = $this->db->get('course')->result_array();
  $quizzes = []; 
?>

<div class="row">
  <div class="col-xl-12">
    <div class="card">
      <div class="card-body">
        <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo 'Course Quiz Questions Upload'; ?></h4>
      </div>
    </div>
  </div>
</div>

<?php if ($this->session->flashdata('errors_new')): ?>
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
                    <?php echo $this->session->flashdata('errors_new'); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('errors_new')): ?>
    <script type="text/javascript">
        $(document).ready(function() {
          $('#errorModal').modal('show');
          $('#errorModal').on('hidden.bs.modal', function () {
             <?php $this->session->unset_userdata('errors_new'); ?>
             location.reload(); 
          });
        });
    </script>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-xl-7">
    <div class="card">
      <div class="card-body">
        <div class="wrapper" style="text-align:center;">
          <a href="<?php echo site_url('admin/course_quiz_questions_upload_download_csv'); ?>" class="btn btn-secondary">Download Course Quiz Questions Upload CSV</a>
        </div>
        <br />

        <div class="col-lg-12">
          <form action="course_quiz_questions/enrol" method="post" enctype="multipart/form-data">
            <div class="form-group">
              <!-- Course Select Dropdown -->
              <label for="course"><?php echo 'Select Course'; ?><span class="required">*</span></label><br />
              <select name="course_id" id="course" class="form-control" required>
                <option value="">-- Select Course --</option>
                <?php foreach ($courses as $course): ?>
                  <option value="<?php echo $course['id']; ?>"><?php echo $course['title']; ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <!-- Quiz Select Dropdown -->
              <label for="quiz"><?php echo 'Select Quiz'; ?><span class="required">*</span></label><br />
              <select name="quiz_id" id="quiz" class="form-control" required>
                <option value="">-- Select Quiz --</option>
                <!-- Quiz options will be populated via AJAX -->
              </select>
            </div>

            <div class="form-group">
              <label for="upload"><?php echo 'Upload Quiz Questions (Only CSV file is allowed)'; ?><span class="required">*</span></label><br />
              <input type="file" name="csv_file" /><br /><br />
              <button type="submit" class="btn btn-primary"><?php echo get_phrase('Upload'); ?></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- AJAX Script to Populate Quizzes Based on Course Selection -->
<script type="text/javascript">
  $(document).ready(function() {
    $('#course').change(function() {
      var course_id = $(this).val();
      if (course_id) {
        // AJAX request to fetch quizzes based on selected course
        $.ajax({
          url: '<?php echo site_url('admin/get_quizzes_by_course'); ?>',
          type: 'POST',
          data: { course_id: course_id },
          dataType: 'json',
          success: function(response) {
            var quiz_dropdown = $('#quiz');
            quiz_dropdown.empty();
            quiz_dropdown.append('<option value="">-- Select Quiz --</option>');
            $.each(response, function(index, quiz) {
              quiz_dropdown.append('<option value="' + quiz.id + '">' + quiz.title + '</option>');
            });
          }
        });
      } else {
        // Clear the quiz dropdown if no course is selected
        $('#quiz').empty().append('<option value="">-- Select Quiz --</option>');
      }
    });
  });
</script>

