<?php
    $this->load->database();

    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;
    $quiz_query = $this->db->where('department', $department_id);
    $quiz_query = $this->db->get('quizzes');
    $quiz_enrol_query = $this->db->select('qe.*, q.title, q.department') 
    ->from('quiz_enrol qe') 
    ->join('quizzes q', 'qe.quiz_id = q.id', 'inner') 
    ->where('q.department', $department_id) 
    ->get(); 

   
    $apmosys_query = $this->db->like('email', '@apmosys.com');
    $apmosys_query = $this->db->where('role_id',2);
    $apmosys_query = $this->db->where('department_id', $department_id);
    $apmosys_query = $this->db->get('users'); 

    $this->db->not_like('email','@apmosys.com');
    $this->db->where('role_id', 2);
    $external_query = $this->db->get('users');

    $this->db->select('quiz_enrol.id');  
    $this->db->from('quiz_enrol');
    $this->db->join('users', 'users.id = quiz_enrol.user_id');
    $this->db->join('quizzes', 'quizzes.id = quiz_enrol.quiz_id');
    $this->db->where('quizzes.department', $department_id);
    $this->db->like('users.email', '@apmosys.com'); 
    
    $quiz_enrollment_query = $this->db->get();
    $number_of_quiz_enrollments_apmosys = $quiz_enrollment_query->num_rows();

    $this->db->select('quiz_enrol.id');  
    $this->db->from('quiz_enrol');
    $this->db->join('users', 'users.id = quiz_enrol.user_id');
    $this->db->join('quizzes', 'quizzes.id = quiz_enrol.quiz_id');
    $this->db->where('quizzes.department', $department_id);
    $this->db->not_like('users.email', '@apmosys.com'); 
    
    $external_quiz_enrollment_query = $this->db->get();
    $number_of_quiz_enrollments_external = $external_quiz_enrollment_query->num_rows();


    $status_wise_courses = $this->crud_model->get_status_wise_courses();
    $number_of_courses = $status_wise_courses['pending']->num_rows() + $status_wise_courses['active']->num_rows();
    $number_of_lessons = $this->crud_model->get_lessons()->num_rows();
    $number_of_enrolment = $this->crud_model->enrol_history()->num_rows();
    
    $number_of_students = $apmosys_query->num_rows();
    $number_of_external = $external_query->num_rows();
    $number_of_quizzes = $quiz_query->num_rows();
    $number_of_quiz_enrollments = $quiz_enrol_query->num_rows();
?>


<!-- Course Statistics -->
<div class="row mt-0">
    <div class="col-12">
        <div class="row">
            <!-- Courses -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon mr-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Total Courses</h6>
                            <h3 class="mb-0"><?php echo $number_of_courses; ?></h3>
                             <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-primary" style="width: 120%"></div>
                            </div>
                            <a href="<?php echo site_url('admin/courses'); ?>" class="btn btn-link p-0">
                                View Details <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Enrollments -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Course Enrollments</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_enrolment; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                                <a href="<?php echo site_url('admin/enrol_history'); ?>" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ApMoSys Users -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">ApMoSys Users</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_students; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-info" style="width: 100%"></div>
                                </div>
                                <a href="<?php echo site_url('admin/users'); ?>" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- External Users -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">External Users</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_external; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-warning" style="width: 100%"></div>
                                </div>
                                <a href="#" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="row">
            <!-- Quizzes -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card quiz-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Total Quizzes</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_quizzes; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                                </div>
                                <a href="<?php echo site_url('admin/individual_quiz_index'); ?>" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-question-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quiz Enrollments -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card quiz-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Quiz Enrollments</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_quiz_enrollments; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                                <a href="<?php echo site_url('admin/quiz_enrolment_data'); ?>" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ApMoSys Quiz Enrollments -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card quiz-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">ApMoSys Quiz Enrollments</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_quiz_enrollments_apmosys; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-info" style="width: 100%"></div>
                                </div>
                                <a href="<?php echo site_url('admin/quiz_enrolment_data'); ?>" class="btn btn-link p-0">
                                    View Details <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- External Quiz Enrollments -->
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card quiz-stat">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">External Quiz Enrollments</h6>
                                <h3 class="mt-0 mb-2"><?php echo $number_of_quiz_enrollments_external; ?></h3>
                                <div class="progress mb-2" style="height: 5px;">
                                    <div class="progress-bar bg-warning" style="width: 100%"></div>
                                </div>
                                    <!-- <a href="<?php echo site_url('admin/quiz_enrolment_data'); ?>" class="btn btn-link p-0">
                                        View Details <i class="fas fa-arrow-right ml-1"></i>
                                    </a> -->
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Main Layout -->
<div class="container-fluid py-4">
<div class="row">
    <!-- Course Overview Card -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Course Overview</h5>
                    <div class="dropdown">
                        <button class="btn btn-link p-0" type="button" id="courseOverviewMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="courseOverviewMenu">
                            <a class="dropdown-item" href="<?php echo site_url('admin/courses'); ?>">View All Courses</a>
                        </div>
                    </div>
                </div>
                <div class="my-4 chartjs-chart" style="height: 202px;">
                    <canvas id="project-status-chart"></canvas>
                </div>
                <div class="row text-center mt-2 py-2">
                    <div class="col-6">
                        <div class="course-stat active">
                            <i class="fas fa-check-circle mb-2"></i>
                            <h3 class="font-weight-normal mb-1">
                                <?php echo $status_wise_courses['active']->num_rows(); ?>
                            </h3>
                            <p class="text-muted mb-0">Active Courses</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="course-stat pending">
                            <i class="fas fa-clock mb-2"></i>
                            <h3 class="font-weight-normal mb-1">
                                <?php echo $status_wise_courses['pending']->num_rows(); ?>
                            </h3>
                            <p class="text-muted mb-0">Pending Courses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Most Enrolled Courses Card -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Most Enrolled Courses</h6>
                    <!-- <a href="#" class="btn btn-link p-0">See all</a> -->
                </div>
                <div>
                    <?php
                    $most_enrolled_courses = $this->db->query("SELECT e.course_id, FROM_UNIXTIME(e.date_added) AS date_time, c.title, COUNT(*) AS size FROM enrol AS e INNER JOIN course AS c ON c.id = e.course_id GROUP BY e.course_id, c.title, date_time ORDER BY size DESC LIMIT 5;")->result_array();
                    foreach ($most_enrolled_courses as $course) {
                        $icon = '';
                        foreach ($course_icons as $key => $url) {
                            if (stripos($course['title'], $key) !== false) {
                                $icon = $url;
                                break;
                            }
                        }
                        if ($icon == '') $icon = 'https://img.icons8.com/color/48/000000/book.png';
                    ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?php echo $icon; ?>" class="rounded mr-2" width="40">
                        <div>
                            <h6 class="mb-0"><?php echo htmlspecialchars($course['title']); ?></h6>
                            <small class="text-muted"><?php echo date('d M Y', strtotime($course['date_time'])); ?> &nbsp; • &nbsp; <?php echo $course['size']; ?> enrolments</small>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Add Chart.js for bar chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Example Performance Chart
  var ctx = document.getElementById('performanceChart').getContext('2d');
  var performanceChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['M', 'T', 'W', 'T', 'F', 'S', 'Today'],
      datasets: [{
        label: 'Utilization',
        data: [48, 34, 108, 85, 35, 40, 40],
        backgroundColor: '#193d8a'
      }]
    },
    options: {
      legend: { display: false },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>

<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
}
.card, .stat-card {
  border: none;
  border-radius: 18px;
  box-shadow: 0 4px 24px rgba(25, 61, 138, 0.08);
  background: #fff;
}
.card:hover, .stat-card:hover {
  transform: translateY(-4px) scale(1.01);
  box-shadow: 0 8px 32px rgba(25, 61, 138, 0.15);
}
.stat-card h3 {
  font-size: 24px;
  font-weight: 600;
  color: #2c3e50;
}
.stat-card h6 {
  font-size: 13px;
  font-weight: 500;
  color: #193d8a;
}
.btn-link {
  color: #193d8a;
  font-weight: 600;
  border-radius: 6px;
  transition: background 0.2s, color 0.2s;
}
.btn-link:hover {
  background: #193d8a;
  color: #fff;
}
.badge-danger {
  background: rgba(255, 0, 0, 0.1);
  color: #ff0000;
}
.badge-warning {
  background: rgba(241, 180, 76, 0.1);
  color: #f1b44c;
}
.table th, .table td {
  vertical-align: middle;
  font-size: 13px;
  border: none;
}
.table-bordered th, .table-bordered td {
  border: 1px solid #e0e7ff !important;
}
</style>

