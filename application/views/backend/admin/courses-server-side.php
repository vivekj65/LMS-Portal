<!-- Main Content -->
<div class="content-wrapper">
    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="page-icon me-3">
                <i class="mdi mdi-book-open-variant"></i>
            </div>
            <h1 class="page-title mb-0"><?php echo get_phrase('Courses'); ?></h1>
        </div>
        <a href="<?php echo site_url('admin/course_form/add_course'); ?>" class="btn btn-primary btn-add-course">
            <i class="mdi mdi-plus me-1"></i>
            <?php echo get_phrase('Add New Course'); ?>
        </a>
    </div>

    <!-- Course Stats -->
    <div class="course-stats mb-4">
        <div class="row g-3">
            <div class="col-sm-6 col-xl-4">
                <div class="stat-card h-100">
                    <a href="<?php echo site_url('admin/courses?status=active'); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon bg-primary-soft rounded me-3">
                                    <i class="mdi mdi-book text-primary"></i>
                                    
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number mb-1">
                                        <?php echo $status_wise_courses['active']->num_rows(); ?></h3>
                                    <p class="stat-label mb-0"><?php echo get_phrase('Active Courses'); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="stat-card h-100">
                    <a href="<?php echo site_url('admin/courses?status=pending'); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon bg-warning-soft rounded me-3">
                                    <i class="mdi mdi-timer-sand text-warning"></i>
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number mb-1">
                                        <?php echo $status_wise_courses['pending']->num_rows(); ?></h3>
                                    <p class="stat-label mb-0"><?php echo get_phrase('Pending Courses'); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="stat-card h-100">
                    <a href="<?php echo site_url('admin/courses?stat==us=active&price=free'); ?>"
                        class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon bg-success-soft rounded me-3">
                                    <i class="mdi mdi-gift text-success"></i>
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number mb-1">
                                        <?php echo $this->crud_model->get_free_and_paid_courses('free')->num_rows(); ?>
                                    </h3>
                                    <p class="stat-label mb-0"><?php echo get_phrase('Free Courses'); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- <div class="col-sm-6 col-xl-3">
                <div class="stat-card h-100">
                    <a href="<?php echo site_url('admin/courses?price=paid'); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon bg-info-soft rounded me-3">
                                    <i class="mdi mdi-currency-usd text-info"></i>
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-number mb-1">
                                        <?php echo $this->crud_model->get_free_and_paid_courses('paid')->num_rows(); ?>
                                    </h3>
                                    <p class="stat-label mb-0"><?php echo get_phrase('Paid Courses'); ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div> -->
        </div>
    </div>

    <!-- Course List Section -->
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0"><?php 
                
                echo get_phrase('Course List'); ?></h5>
                <!-- <div class="d-flex gap-2">
                    <div class="search-box">
                        <input type="text" class="form-control" placeholder="Search courses...">
                        <i class="mdi mdi-magnify search-icon"></i>
                    </div>
                </div> -->
            </div>

            <!-- Filters -->
            <form class="course-filters mb-4" action="<?php echo site_url('admin/courses'); ?>" method="get">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select class="form-select" name="category_id" id="category_id">
                            <option value="all" <?php if ($selected_category_id == 'all') echo 'selected'; ?>>
                                <?php echo get_phrase('All Categories'); ?></option>
                            <?php foreach ($categories->result_array() as $category) : ?>
                            <optgroup label="<?php echo $category['name']; ?>">
                                <?php $sub_categories = $this->crud_model->get_sub_categories($category['id']);
                                    foreach ($sub_categories as $sub_category) : ?>
                                <option value="<?php echo $sub_category['id']; ?>"
                                    <?php if ($selected_category_id == $sub_category['id']) echo 'selected'; ?>>
                                    <?php echo $sub_category['name']; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select" name="status" id="status">
                            <option value="all" <?php if ($selected_status == 'all') echo 'selected'; ?>>
                                <?php echo get_phrase('All Status'); ?></option>
                            <option value="active" <?php if ($selected_status == 'active') echo 'selected'; ?>>
                                <?php echo get_phrase('Active'); ?></option>
                            <option value="pending" <?php if ($selected_status == 'pending') echo 'selected'; ?>>
                                <?php echo get_phrase('Pending'); ?></option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select" name="instructor_id" id="instructor_id">
                            <option value="all" <?php if ($selected_instructor_id == 'all') echo 'selected'; ?>>
                                <?php echo get_phrase('All Instructors'); ?></option>
                            <?php foreach ($instructors as $instructor) : ?>
                            <option value="<?php echo $instructor['id']; ?>"
                                <?php if ($selected_instructor_id == $instructor['id']) echo 'selected'; ?>>
                                <?php echo $instructor['first_name'] . ' ' . $instructor['last_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- <div class="col-md-2">
                        <select class="form-select" name="price" id="price">
                            <option value="all" <?php if ($selected_price == 'all') echo 'selected'; ?>>
                                <?php echo get_phrase('All Prices'); ?></option>
                            <option value="free" <?php if ($selected_price == 'free') echo 'selected'; ?>>
                                <?php echo get_phrase('Free'); ?></option>
                            <option value="paid" <?php if ($selected_price == 'paid') echo 'selected'; ?>>
                                <?php echo get_phrase('Paid'); ?></option>
                        </select>
                    </div> -->

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="mdi mdi-filter-variant me-1"></i> <?php echo get_phrase('Filter'); ?>
                        </button>
                        <a href="<?php echo site_url('admin/courses'); ?>" class="btn btn-light">
                            <i class="mdi mdi-refresh"></i>
                        </a>
                    </div>
                </div>
            </form>

            <!-- Course Cards -->
            <div class="row" id="course-card-list">
                <?php if (count($courses) > 0): ?>
                <?php foreach ($courses as $key => $row): 
                    $instructor_details = $this->user_model->get_all_user($row['user_id'])->row_array();
                    $category_details = $this->crud_model->get_category_details_by_id($row['sub_category_id'])->row_array();
                    $sections = $this->crud_model->get_section('course', $row['id']);
                    $lessons = $this->crud_model->get_lessons('course', $row['id']);
                    $enroll_history = $this->crud_model->enrol_history($row['id']);

                    $status_badge = "badge-success-lighten";
                    if ($row['status'] == 'pending') {
                        $status_badge = "badge-danger-lighten";
                    } elseif ($row['status'] == 'draft') {
                        $status_badge = "badge-dark-lighten";
                    }

                    $price_badge = "badge-dark-lighten";
                    $price = 0;
                    if ($row['is_free_course'] == null) {
                        if ($row['discount_flag'] == 1) {
                            $price = currency($row['discounted_price']);
                        } else {
                            $price = currency($row['price']);
                        }
                    } elseif ($row['is_free_course'] == 1) {
                        $price_badge = "badge-success-lighten";
                        $price = get_phrase('free');
                    }

                    $view_course_on_frontend_url = site_url('home/course/' . rawurlencode(slugify($row['title'])) . '/' . $row['id']);
                    $edit_this_course_url = site_url('admin/course_form/course_edit/' . $row['id']);
                    $section_and_lesson_url = site_url('admin/course_form/course_edit/' . $row['id']);
                    $delete_course_url = "confirm_modal('" . site_url('admin/course_actions/delete/' . $row['id']) . "')";
                    $share_course_url = "showSelectModal('" . addslashes($row['title']) . "', '" . $row['id'] . "')";

                    if ($row['status'] == 'active') {
                        $course_status_changing_message = get_phrase('mark_as_pending');
                        if ($row['user_id'] != $this->session->userdata('user_id')) {
                            $course_status_changing_action = "showAjaxModal('" . site_url('modal/popup/mail_on_course_status_changing_modal/pending/' . $row['id'] . '/' . $selected_category_id . '/' . $selected_instructor_id . '/' . $selected_price . '/' . $selected_status) . "', '" . $course_status_changing_message . "')";
                        } else {
                            $course_status_changing_action = "confirm_modal('" . site_url('admin/change_course_status_for_admin/pending/' . $row['id'] . '/' . $selected_category_id . '/' . $selected_status . '/' . $selected_instructor_id . '/' . $selected_price) . "')";
                        }
                    } else { 
                        $course_status_changing_message = get_phrase('mark_as_active');
                        if ($row['user_id'] != $this->session->userdata('user_id')) {
                            $course_status_changing_action = "showAjaxModal('" . site_url('modal/popup/mail_on_course_status_changing_modal/active/' . $row['id'] . '/' . $selected_category_id . '/' . $selected_instructor_id . '/' . $selected_price . '/' . $selected_status) . "', '" . $course_status_changing_message . "')";
                        } else {
                            $course_status_changing_action = "confirm_modal('" . site_url('admin/change_course_status_for_admin/active/' . $row['id'] . '/' . $selected_category_id . '/' . $selected_status . '/' . $selected_instructor_id . '/' . $selected_price) . "')";
                        }
                    }
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="course-card shadow-sm rounded-lg h-100 d-flex flex-column">
                        <!-- <?php
                            // Get thumbnail path (adjust field name if needed)
                            $thumbnail_url = base_url('uploads/thumbnails/course_thumbnails/course-thumbnail.png');
                            if (!empty($row['thumbnail'])) {
                                $thumbnail_url = $this->crud_model->get_course_thumbnail_url($row['id']);
                            }
                        ?> -->
                        <img src="<?php echo $this->crud_model->get_course_thumbnail_url($row['id']); ?>"
                                                            alt="Course Thumbnail" class="img-fluid rounded"
                                                            style="width:100%;max-width:250px;aspect-ratio:1/1;object-fit:cover;background:#eee;">

                        <!-- <img src="<?php echo $thumbnail_url; ?>" alt="Course Thumbnail" class="img-fluid rounded-top"
                            style="height:180px;object-fit:cover;width:100%;"> -->
                        <div class="card-body flex-grow-1">
                            <h5 class="course-title mb-2">
                                <a href="<?php echo $edit_this_course_url; ?>"
                                    class="text-dark"><?php echo $row['title']; ?></a>
                            </h5>
                            <div class="mb-2">
                                <span
                                    class="badge <?php echo $status_badge; ?>"><?php echo get_phrase($row['status']); ?></span>
                                <span class="badge <?php echo $price_badge; ?>"><?php echo $price; ?></span>
                                <span class="badge badge-dark-lighten"><?php echo $category_details['name']; ?></span>
                            </div>
                            <div class="mb-2">
                                <!-- <small class="text-muted"><?php echo get_phrase('Instructor'); ?>: <b><?php echo $instructor_details['first_name'] . ' ' . $instructor_details['last_name']; ?></b></small> -->
                                <small class="text-muted">
                                    <?php echo get_phrase('Instructor'); ?>:
                                    <b>
                                        <?php
                                        $user_id_value = $row['user_id'];

                                        if (preg_match('/^\d+(,\d+)*$/', $user_id_value)) {
                                            $user_ids = explode(',', $user_id_value);
                                            $instructor_names = [];

                                            foreach ($user_ids as $uid) {
                                                $this->db->where('id', $uid);
                                                $user = $this->db->get('users')->row_array();

                                                if ($user) {
                                                    $instructor_names[] = $user['first_name'] . ' ' . $user['last_name'];
                                                }
                                            }
                                            echo implode(', ', $instructor_names);
                                        } else {
                                            echo html_escape($user_id_value);
                                        }
                                        ?>
                                    </b>
                                </small>




                            </div>
                            <div class="mb-2">
                                <small class="text-muted"><?php echo get_phrase('Sections'); ?>:
                                    <?php echo $sections->num_rows(); ?> | <?php echo get_phrase('Lessons'); ?>:
                                    <?php echo $lessons->num_rows(); ?></small>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted"><?php echo get_phrase('Enrolled'); ?>:
                                    <?php echo $enroll_history->num_rows(); ?></small>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <a href="<?php echo $view_course_on_frontend_url; ?>" target="_blank"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="<?php echo get_phrase('View'); ?>"><i class="mdi mdi-eye"></i></a>
                                <a href="<?php echo $edit_this_course_url; ?>" class="btn btn-sm btn-outline-primary"
                                    title="<?php echo get_phrase('Edit'); ?>"><i class="mdi mdi-pencil"></i></a>
                                <a href="javascript:;" onclick="<?php echo $course_status_changing_action; ?>"
                                    class="btn btn-sm btn-outline-warning"
                                    title="<?php echo $course_status_changing_message; ?>"><i
                                        class="mdi mdi-refresh"></i></a>
                                <a href="javascript:;" onclick="<?php echo $delete_course_url; ?>"
                                    class="btn btn-sm btn-outline-danger" title="<?php echo get_phrase('Delete'); ?>"><i
                                        class="mdi mdi-delete"></i></a>
                                <a href="javascript:;" onclick="<?php echo $share_course_url; ?>"
                                    class="btn btn-sm btn-outline-info" title="<?php echo get_phrase('Share'); ?>"><i
                                        class="mdi mdi-share-variant"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center py-5 w-100">
                    <img src="<?php echo base_url('assets/backend/images/empty-state.svg'); ?>"
                        class="empty-state-image mb-3" alt="No courses">
                    <h5 class="empty-state-text"><?php echo get_phrase('No courses found'); ?></h5>
                    <p class="text-muted"><?php echo get_phrase('Start by adding your first course!'); ?></p>
                    <a href="<?php echo site_url('admin/course_form/add_course'); ?>" class="btn btn-primary">
                        <i class="mdi mdi-plus me-1"></i> <?php echo get_phrase('Add New Course'); ?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom CSS for modern LMS look */
.content-wrapper {
    padding: 30px;
    background: #f8f9fc;
}


.page-header .page-icon {
    width: 40px;
    height: 40px;
    background: #f0f3ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.page-header .page-icon i {
    font-size: 24px;
    color: #556ee6;
}

.page-title {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
}

.btn-add-course {
    padding: 8px 16px;
    font-weight: 500;
    border-radius: 6px;
}

.stat-card .card {
    transition: transform 0.2s;
    border-radius: 6px;
}

.stat-card .card:hover {
    transform: translateY(-3px);
}

.stat-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}

.stat-icon i {
    font-size: 20px;
}

.bg-primary-soft {
    background-color: rgba(85, 110, 230, 0.1);
}

.bg-warning-soft {
    background-color: rgba(255, 199, 0, 0.1);
}

.bg-success-soft {
    background-color: rgba(10, 207, 151, 0.1);
}

.bg-info-soft {
    background-color: rgba(50, 197, 250, 0.1);
}

.stat-number {
    font-size: 22px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 2px !important;
}

.stat-label {
    color: #6c757d;
    font-weight: 500;
    font-size: 13px;
    margin-bottom: 0;
}

.stat-content {
    min-width: 0;
}

.search-box {
    position: relative;
    width: 250px;
}

.search-box .form-control {
    padding-left: 40px;
    border-radius: 6px;
    height: 38px;
}

.search-box .search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

.course-filters .form-select {
    border-radius: 6px;
    padding: 8px 15px;
    height: 38px;
}

.course-list-table {
    border-collapse: separate;
    border-spacing: 0 6px;
}

.course-list-table thead th {
    background: none;
    border: none;
    color: #6c757d;
    font-weight: 600;
    padding: 12px 15px;
    font-size: 13px;
}

.course-list-table tbody tr {
    background: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    border-radius: 6px;
    transition: transform 0.2s;
}

.course-list-table tbody tr:hover {
    transform: translateY(-2px);
}

.course-list-table td {
    padding: 12px 15px;
    border: none;
    vertical-align: middle;
}

.empty-state-image {
    width: 160px;
    opacity: 0.7;
}

.empty-state-text {
    color: #2c3e50;
    font-weight: 600;
    font-size: 16px;
}

/* Add after your existing styles */
.course-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 24px rgba(44, 62, 80, 0.10), 0 1.5px 4px rgba(44, 62, 80, 0.08);
    transition: transform 0.15s, box-shadow 0.15s;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.course-card:hover {
    transform: translateY(-4px) scale(1.015);
    box-shadow: 0 8px 32px rgba(44, 62, 80, 0.16), 0 2px 8px rgba(44, 62, 80, 0.10);
}

.course-title {
    font-size: 18px;
    font-weight: 600;
}

.card-footer .btn-group .btn {
    margin-right: 4px;
}

.card-footer .btn-group .btn:last-child {
    margin-right: 0;
}

.course-card img {
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    width: 100%;
    height: 180px;
    object-fit: cover;
}
</style>