<?php
    $get_courses = $this->user_model->get_all_courses()->result_array();
?>
<style>
.disabled-course {
    opacity: 0.6;
    pointer-events: none;
    position: relative;
    filter: grayscale(100%);
}

.disabled-course .btn {
    pointer-events: none;
    opacity: 0.6;
    cursor: not-allowed;
}

.course-image .badge-danger {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 10px;
}
</style>


<?php include "profile_menus.php"; ?>

<section class="my-courses-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <table class="table table-striped table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>S.no</th>
                            <th>Title & Instructor</th>
                            <th>Category</th>
                            <th>Lessons</th>
                            <!-- <th>Enrolled</th> -->
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($get_courses as $course): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td class="text-start">
                                <strong><?php echo htmlspecialchars($course['title']); echo $course['id'];  ?></strong><br>
                            </td>
                            <td>
                                <?php
                                    // Fetch category name from category table
                                    $category = $this->db->get_where('category', array('id' => $course['category_id']))->row();
                                    $category_name = $category ? $category->name : 'N/A';
                                ?>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($category_name); ?></span>
                            </td>
                            <td>
                                <?php
                                    $sections = $this->crud_model->get_section('course', $course['id'])->num_rows();
                                    $lessons = $this->crud_model->get_lessons('course', $course['id'])->num_rows();
                                ?>
                                <div><strong>Sections:</strong> <?php echo $sections; ?></div>
                                <div><strong>Lessons:</strong> <?php echo $lessons; ?></div>
                            </td>
                            <!-- <td>
                                <div><strong>Enrollment:</strong></div>
                                <?php echo $this->crud_model->enrol_history($course['id'])->num_rows(); ?>
                            </td> -->
                            <td>
                                <?php if($course['status'] == 'active'): ?>
                                <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                          <td>
                               <?php
    $this->db->where('course_id', $course['id']);
    $this->db->where('user_id', $this->session->userdata('user_id'));
    $this->db->order_by('id', 'DESC');
    $enrol_record = $this->db->get('enrol')->row();

    $btn_class = 'btn-outline-primary';
    $btn_text = 'Request Access';
    $btn_disabled = false;

    $now = date('Y-m-d H:i:s');

    if ($enrol_record) {
        if ($enrol_record->is_approved == null ) {
            $btn_class = 'btn-info';
            $btn_text = 'Requested';
            $btn_disabled = true;
        } elseif ($enrol_record->is_approved == 1) {
            if (!empty($enrol_record->start_date) && !empty($enrol_record->end_date)) {
                if ($enrol_record->start_date <= $now && $enrol_record->end_date > $now) {
                    $btn_class = 'btn-success';
                    $btn_text = 'Access Granted';
                    $btn_disabled = true;
                } elseif ($enrol_record->start_date > $now) {
                    $btn_class = 'btn-warning';
                    $btn_text = 'Not Started';
                    $btn_disabled = true;
                } elseif ($enrol_record->is_approved == null || $enrol_record->end_date < $now) {
                    $btn_class = 'btn-outline-danger';
                    $btn_text = 'Request Again';
                    $btn_disabled = false;
                }
            } else {
                $btn_class = 'btn-outline-secondary';
                $btn_text = 'Request Again';
                $btn_disabled = false;
            }
        }
    }
?>
<button class="btn btn-sm <?php echo $btn_class; ?> request-btn"
        data-course-id="<?php echo $course['id']; ?>"
        <?php if ($btn_disabled) echo 'disabled'; ?>>
    <?php echo $btn_text; ?>
</button>

                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.request-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const courseId = btn.dataset.courseId;
                
            try {
                const response = await fetch('<?php echo site_url("user/request_course_access"); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ course_id: courseId })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = (await response.text()).trim();
                console.log('Raw server response:', result);

                switch (result) {
                    case 'success':
                        Swal.fire('Requested!', 'Your access request has been sent.', 'success');
                        updateButton(btn, 'Requested', true);
                        break;


                    case 'missing':
                        Swal.fire('Error', 'Missing course or user information.', 'error');
                        break;

                    default:
                        Swal.fire({
                            title: 'Error',
                            html: `Unexpected response from server:<br><br><code>${result}</code>`,
                            icon: 'error'
                        });
                        break;
                }
            } catch (error) {
                console.error('Fetch error:', error);
                Swal.fire({
                    title: 'Error',
                    html: `Request failed:<br><br><code>${error.message}</code>`,
                    icon: 'error'
                });
            }
        });
    });

    function updateButton(button, text, disabled) {
        button.textContent = text;
        button.disabled = disabled;
        button.classList.add('btn-secondary');
        button.classList.remove('btn-outline-primary');
    }
});
</script>

