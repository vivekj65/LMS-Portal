<?php
  $this->load->database();
  $query = $this->db->get('trainings');
  $trainings = $query->result_array();
?>

<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo 'Upload Training Users'; ?></h4>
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
                <a href="<?php echo site_url('admin/training_download_csv'); ?>" class="btn btn-secondary">Download Training Employee Addition CSV</a>
             </div>
             <br />
            <div class="col-lg-12">
                <form action="training_users/enrol" method="post" enctype="multipart/form-data">
                  <div class="form-group">
                  <label for="training"><?php echo 'Select Training'; ?><span class="required">*</span></label><br />
                    <select name="training_id" id="training" class="form-control" required>
                        <option value="">-- Select Training --</option>
                        <?php foreach ($trainings as $training): ?>
                            <option value="<?php echo $training['id']; ?>">
                             <?php 
                                $start_date = date('d/m/Y', strtotime($training['start_date']));
                                $end_date = date('d/m/Y', strtotime($training['end_date']));
                                echo $training['training_name'] . " (" . $start_date . " - " . $end_date . ") - <strong>" . $training['trainer_name'] . "</strong>";
                            ?>
                         </option>
                        <?php endforeach; ?>
                    </select>
                    <br />
                     <label for="upload"><?php echo 'Bulk Enroll (Only CSV File is Allowed)'; ?><span class="required">*</span></label><br />
		     <input type="file" name="csv_file" /><br /><br />
                    <button type="submit" class="btn btn-primary"><?php echo get_phrase('Upload'); ?></button>
                   </div>  
                </form>
               </div>
            </div> 
        </div>  
    </div> 
</div>

