<!-- Add these in your main layout if not already present -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo $page_title; ?></h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>
<style>
    .dataTables_length select {
    padding: 4px 8px;
    line-height: 1.5;
    font-size: 14px;
    height: auto;
    box-sizing: border-box;
    appearance: auto; /* For consistent browser styling */
    -webkit-appearance: auto;
    -moz-appearance: auto;
}
</style>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3 header-title"><?php echo get_phrase('student'); ?></h4>
                <div class="table-responsive-sm mt-4">
                    <table id="requests-datatable" class="table table-bordered table-centered mb-0">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Name </th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Requested Courses</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                            <?php if (!empty($users)): $i = 1; foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo isset($user['department_id']) ? htmlspecialchars($user['department_id']) : 'N/A'; ?></td>
                                    <td><?php echo isset($user['title']) ? htmlspecialchars($user['title']) : 'N/A'; ?></td>
                               
                                        <td>
                                            <?php if (isset($user['is_approved']) && $user['is_approved'] == 1): ?>
                                                <button class="btn btn-success btn-sm" disabled>Approved</button>
                                            <?php elseif (
                                                isset($user['is_approved']) && $user['is_approved'] == 0 &&
                                                isset($user['shared_at']) && $user['shared_at'] != '' && $user['shared_at'] != '0000-00-00 00:00:00'
                                            ): ?>
                                                <button class="btn btn-danger btn-sm" disabled>Rejected</button>
                                            <?php else: ?>
                                                <!-- Button trigger for Approve modal -->
                                                <button type="button" class="btn btn-success btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#approveModal"
                                                        data-userid="<?php echo $user['user_id']; ?>"
                                                        data-courseid="<?php echo $user['course_id']; ?>"
                                                        data-id="<?php echo $user['id']; ?>">
                                                Approve
                                                </button>
                                                <a href="<?php echo site_url('admin/reject_request/' . $user['id']); ?>" class="btn btn-danger btn-sm">Reject</a>
                                            <?php endif; ?>
                                        </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No requests found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div> 
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<!-- Bootstrap Modal for Approve -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="approveForm" method="post" action="<?php echo site_url('admin/approve_request'); ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="approveModalLabel">Approve Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" value="<?php echo $user['id']; ?>" name="id" id="approve_id">
          <input type="hidden" value="<?php echo $user['user_id']; ?>" name="user_id" id="approve_user_id">
          <input type="hidden" value="<?php echo $user['course_id']; ?>" name="course_id" id="approve_course_id">
          <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" name="start_date" id="start_date" required>
          </div>
          <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end_date" name="end_date" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Approve</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Add Bootstrap JS if not already included -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
           // Set today's date as the minimum selectable date
      const today = new Date().toISOString().split('T')[0];
    const startDateInput = document.getElementById("start_date");
    const endDateInput = document.getElementById("end_date");

    startDateInput.setAttribute("min", today);
    endDateInput.setAttribute("min", today);

    // When start date changes, update end date's min accordingly
    startDateInput.addEventListener("change", function () {
        const startDate = startDateInput.value;
        endDateInput.setAttribute("min", startDate);

        // If end date is earlier than start date, reset end date
        if (endDateInput.value < startDate) {
            endDateInput.value = "";
        }
    })
$(document).ready(function() {
    console.log('Document is ready');
    const users = <?php echo json_encode($users); ?>;
    console.log('Users data:', users);
    $('#requests-datatable').DataTable({
        "order": [],
        "language": {
            "emptyTable": "No requests found."
        }
    });

    // Populate the user ID in the approve modal
    $('#approveModal').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget);
      var userId = button.data('userid');
      var courseId = button.data('courseid');
      var id = button.data('id');
      var modal = $(this);
      modal.find('#approve_user_id').val(userId);
      modal.find('#approve_course_id').val(courseId);
      modal.find('#approve_id').val(id);
    });
});
</script>