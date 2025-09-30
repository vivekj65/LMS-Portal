<!-- Include DataTables and Export CSS/JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<style>
          div.dt-button-info {

  color: #000000;    
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);

}

/* Make the popup title (h2) black as well */
div.dt-button-info h2 {
  color: #000000 !important;
  font-size: 25px;
  margin-bottom: 10px;
}


</style>

<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo get_phrase('enrol_history'); ?></h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
              <h4 class="mb-3 header-title"><?php echo get_phrase('enrol_histories'); ?></h4>
              <div class="row justify-content-md-center">
                  <div class="col-xl-12">
                      <form class="form-inline" action="<?php echo site_url('admin/enrol_history/filter_by_date_range') ?>" method="get">
                          <div class="col-xl-5">
                              <div class="form-group">
                                  <div id="reportrange" class="form-control" data-toggle="date-picker-range" data-target-display="#selectedValue" style="width: 100%;">
                                      <i class="mdi mdi-calendar"></i>&nbsp;
                                      <span id="selectedValue"><?php echo date("F d, Y" , $timestamp_start) . " - " . date("F d, Y" , $timestamp_end);?></span> <i class="mdi mdi-menu-down"></i>
                                  </div>
                                  <input id="date_range" type="hidden" name="date_range" value="<?php echo date("d F, Y" , $timestamp_start) . " - " . date("d F, Y" , $timestamp_end);?>">
                              </div>
                          </div>

                          <!-- Username Filter -->
                          <div class="col-xl-1.5">
                              <select class="form-control" name="user_id" >
                                  <option value=""><?php echo get_phrase('select_user'); ?></option>
                                  <?php  $users=$this->user_model->get_user(); ?>
                                  <?php foreach ($users->result_array() as $user): ?>
                                      <option value="<?php  echo $user['id']; ?>" <?php echo ($user['id'] == $this->input->get('user_id')) ? 'selected' : ''; ?>><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></option>
                                  <?php endforeach; ?>
                              </select>
                          </div>

                          <!-- Enrolled Course Filter -->
                          <!-- <div class="col-xl-1.5" style="margin-left:10px">
                              <select class="form-control" name="course_id">
                                  <option value=""><?php echo get_phrase('select_course'); ?></option>
                                  <?php  $courses=$this->crud_model->get_courses(); ?>
                                  <?php foreach ($courses->result_array() as $course): ?>
                                      <option value="<?php echo $course['id']; ?>" <?php echo ($course['id'] == $this->input->get('course_id')) ? 'selected' : ''; ?>><?php echo $course['title']; ?></option>
                                  <?php endforeach; ?>
                              </select>
                          </div> -->
                          <div class="col-xl-1">
                              <button type="submit" class="btn btn-info" id="submit-button" onclick="update_date_range();"> <?php echo get_phrase('filter');?></button>
                          </div>
                          <div class="col-xl-1">
                              <a href="<?php echo site_url('admin/enrol_history'); ?>" class="btn btn-secondary" id="reset-button"><?php echo get_phrase('Clear'); ?></a>
                          </div> 
                      </form>
                  </div>
              </div>

              <div class="table-responsive-sm mt-4">
                  <?php if (count($enrol_history->result_array()) > 0): ?>
                      <table id="enrolTable" class="table table-striped table-centered mb-0">
                          <thead>
                              <tr>
                                  <th><?php echo get_phrase('photo'); ?></th>
                                  <th><?php echo get_phrase('user_name'); ?></th>
                                  <th><?php echo get_phrase('enrolled_course'); ?></th>
                                  <th><?php echo get_phrase('enrolment_date'); ?></th>
                                  <th><?php echo get_phrase('progress'); ?></th>
                                  <th><?php echo get_phrase('actions'); ?></th>
                              </tr>
                          </thead>
                          <tbody>
                              <?php foreach ($enrol_history->result_array() as $enrol):
                                  $user_data = $this->db->get_where('users', array('id' => $enrol['user_id']))->row_array();
                                  $course_data = $this->db->get_where('course', array('id' => $enrol['course_id']))->row_array();?>
                                  <tr>
                                      <td>
                                          <img src="<?php echo $this->user_model->get_user_image_url($enrol['user_id']); ?>" alt="" height="50" width="50" class="img-fluid rounded-circle img-thumbnail">
                                      </td>
                                      <td>
                                          <b><?php echo $user_data['first_name'].' '.$user_data['last_name']; ?></b><br>
                                          <small><?php echo get_phrase('email').': '.$user_data['email']; ?></small>
                                      </td>
                                      <td><strong><a href="<?php echo site_url('admin/course_form/course_edit/'.$course_data['id']); ?>" target="_blank"><?php echo $course_data['title']; ?></a></strong></td>
                                      <td><?php echo date('D, d-M-Y', $enrol['date_added']); ?></td>
                                      <td>
                                          <div class="progress" style="height: 5px;">
                                              <div class="progress-bar progress-bar-striped bg-danger" role="progressbar" style="width: <?php echo course_progress($enrol['course_id'],$enrol['user_id']); ?>%" aria-valuenow="<?php echo course_progress($enrol['course_id'],$enrol['user_id']); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                          </div>
                                          <small><?php echo ceil(course_progress($enrol['course_id'],$enrol['user_id'])); ?>% <?php echo site_phrase('completed'); ?></small>
                                      </td>
                                      <td>
                                          <button type="button" class="btn btn-outline-danger btn-icon btn-rounded btn-sm" onclick="confirm_modal('<?php echo site_url('admin/enrol_history_delete/'.$enrol['id']); ?>');"> <i class="dripicons-trash"></i> </button>
                                      </td>
                                  </tr>
                              <?php endforeach; ?>
                          </tbody>
                      </table>
                  <?php else: ?>
                      <div class="img-fluid w-100 text-center">
                          <img style="opacity: 1; width: 100px;" src="<?php echo base_url('assets/backend/images/file-search.svg'); ?>"><br>
                          <?php echo get_phrase('no_data_found'); ?>
                      </div>
                  <?php endif; ?>
              </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function update_date_range() {
    var x = $("#selectedValue").html();
    $("#date_range").val(x);
}

// Initialize DataTable with export buttons
$(document).ready(function() {
    $('#enrolTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copy', className: 'btn btn-secondary' },
            { extend: 'csv', className: 'btn btn-secondary' },
            { extend: 'excel', className: 'btn btn-secondary' },
            { extend: 'pdf', className: 'btn btn-secondary' },
            { extend: 'print', className: 'btn btn-secondary' }
        ],
        pageLength: 10,
        order: []
    });
});
</script>


