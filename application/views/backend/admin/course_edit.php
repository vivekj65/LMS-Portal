<?php
$course_details = $this->crud_model->get_course_by_id($course_id)->row_array();
?>
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i>
                    <?php echo get_phrase('update') . ': ' . $course_details['title']; ?></h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="header-title my-1"><?php echo get_phrase('course_manager'); ?></h4>
                    </div>
                    <div class="col-md-6">
                        <a href="<?php echo site_url('admin/preview/' . $course_id); ?>"
                            class="alignToTitle btn btn-outline-secondary btn-rounded btn-sm ml-1 my-1"
                            target="_blank"><?php echo get_phrase('view_on_frontend'); ?> <i
                                class="mdi mdi-arrow-right"></i> </a>

                        <a href="<?php echo site_url('admin/courses'); ?>"
                            class="alignToTitle btn btn-outline-secondary btn-rounded btn-sm my-1"> <i
                                class=" mdi mdi-keyboard-backspace"></i>
                            <?php echo get_phrase('back_to_course_list'); ?></a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        <form class="required-form"
                            action="<?php echo site_url('admin/course_actions/edit/' . $course_id); ?>" method="post"
                            enctype="multipart/form-data" autocomplete="off">
                            <div id="basicwizard">
                                <ul class="nav nav-pills nav-justified form-wizard-header">
                                    <li class="nav-item">
                                        <a href="#curriculum" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-account-circle"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('curriculum'); ?></span>
                                        </a>
                                    </li>
                                    <?php if (addon_status('live-class')) : ?>
                                    <li class="nav-item">
                                        <a href="#live-class" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-video-account"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('live_class'); ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>

                                    <?php if (addon_status('noticeboard')) : ?>
                                    <li class="nav-item">
                                        <a href="#noticeboard" onclick="load_notic_list()" data-toggle="tab"
                                            class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-clipboard-text-outline"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('noticeboard'); ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>

                                    <?php if (addon_status('course_analytics')) : ?>
                                    <li class="nav-item">
                                        <a href="#course_analytics" onclick="load_analytics_chart()" data-toggle="tab"
                                            class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-chart-bar"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('analytics'); ?></span>
                                        </a>
                                    </li>
                                    <?php endif; ?>

                                    <li class="nav-item">
                                        <a href="#basic" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-fountain-pen-tip"></i>
                                            <span class="d-none d-sm-inline"><?php echo get_phrase('basic'); ?></span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#media" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-library-video"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('Upload Preview'); ?></span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#requirements" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-bell-alert"></i>
                                            <span
                                                class="d-none d-sm-inline"><?php echo get_phrase('About_Course'); ?></span>
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a href="#outcomes" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-camera-control"></i>
                                            <span class="d-none d-sm-inline"><?php echo get_phrase('outcomes'); ?></span>
                                        </a>
                                    </li> -->
                                    <!-- <li class="nav-item">
                                        <a href="#pricing" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-currency-cny"></i>
                                            <span class="d-none d-sm-inline"><?php echo get_phrase('pricing'); ?></span>
                                        </a>
                                    </li> -->

                                    <!-- <li class="nav-item">
                                        <a href="#seo" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-tag-multiple"></i>
                                            <span class="d-none d-sm-inline"><?php echo get_phrase('seo'); ?></span>
                                        </a>
                                    </li> -->
                                    <li class="nav-item">
                                        <a href="#finish" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                                            <i class="mdi mdi-checkbox-marked-circle-outline"></i>
                                            <span class="d-none d-sm-inline"><?php echo get_phrase('finish'); ?></span>
                                        </a>
                                    </li>
                                    <li class="w-100 bg-white pb-3">
                                        <!--ajax page loader-->
                                        <div class="ajax_loader w-100">
                                            <div class="ajax_loaderBar"></div>
                                        </div>
                                    </li>
                                </ul>

                                <div class="tab-content b-0 mb-0">
                                    <div class="tab-pane" id="curriculum">
                                        <?php
    // Set default course type for new courses
    $course_type = isset($course_details['course_type']) ? $course_details['course_type'] : 'general';
    
    if ($course_type == 'general') :
        include 'curriculum.php';
    elseif ($course_type == 'scorm' && addon_status('scorm_course') == true) :
        include 'scorm_curriculum.php';
    elseif ($course_type == 'scorm' && addon_status('scorm_course') != true) :
    ?>
                                        <div class="row justify-content-center">
                                            <div class="col-md-6">
                                                <div class="alert alert-warning" role="alert">
                                                    <h4 class="alert-heading"><?= get_phrase('heads_up'); ?>!</h4>
                                                    <p><?= get_phrase('currently_the_scorm_course_addon_is_deactivate'); ?>.
                                                        <?= get_phrase('please_activate_the_scorm_course_addon_to_use_it'); ?>.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- LIVE CLASS CODE BASE -->
                                    <?php if (addon_status('live-class')) : ?>
                                    <?php include 'live_class.php'; ?>
                                    <?php endif; ?>
                                    <!-- LIVE CLASS CODE BASE -->

                                    <!-- NOTICEBOARD CODE BASE -->
                                    <?php if (addon_status('noticeboard')) : ?>
                                    <div class="tab-pane" id="noticeboard">
                                        <?php include 'noticeboard.php'; ?>
                                    </div>
                                    <?php endif; ?>
                                    <!-- NOTICEBOARD CODE BASE -->

                                    <!-- COURSE ANALYTICS CODE BASE -->
                                    <?php if (addon_status('course_analytics')) : ?>
                                    <div class="tab-pane" id="course_analytics">
                                        <?php include 'course_analytics.php'; ?>
                                    </div>
                                    <?php endif; ?>
                                    <!-- COURSE ANALYTICS CODE BASE -->

                                    <div class="tab-pane" id="basic">
                                        <div class="row justify-content-center">
                                            <!-- Thumbnail image on the left -->
                                            <div class="col-xl-4 col-lg-5 col-md-6 mb-3">
                                                <div class="form-group">
                                                    <label
                                                        for="course_thumbnail"><?php echo get_phrase('thumbnail_image'); ?>
                                                        <span
                                                            class="text-danger">(<?php echo get_phrase('required'); ?>)</span></label>
                                                    <div>
                                                        <img src="<?php echo $this->crud_model->get_course_thumbnail_url($course_details['id']); ?>"
                                                            alt="Course Thumbnail" class="img-fluid rounded"
                                                            style="width:100%;max-width:250px;aspect-ratio:1/1;object-fit:cover;background:#eee;">
                                                    </div>
                                                    <small
                                                        class="form-text text-muted"><?php echo get_phrase('course_thumbnail').' (600 x 600)'; ?></small>
                                                </div>
                                            </div>
                                            <!-- Form fields on the right -->
                                            <div class="col-xl-8 col-lg-7 col-md-6">
                                                <div class="row">

                                                    <!-- Old Instructor(s) -->
                                                    <div class="col-md-12 mb-3">
                                                        <label
                                                            class="font-weight-bold"><?php echo get_phrase('old_instructor(s)'); ?></label>
                                                        <div>
                                                            <?php
                                                                // Split the user_id field by commas
                                                                $instructor_identifiers = explode(',', $course_details['user_id']);
                                                                $instructor_identifiers = array_map('trim', $instructor_identifiers);
                                                                $instructor_identifiers = array_filter($instructor_identifiers); // Remove empty values

                                                                foreach ($instructor_identifiers as $identifier) :
                                                                    if (is_numeric($identifier)) {
                                                                        // Handle numeric ID
                                                                        $instructor_details = $this->user_model->get_instructor($identifier)->row_array();
                                                                        if (!$instructor_details) continue; // Skip if not found
                                                            ?>
                                                            <div class="d-inline-block mr-3 mb-2">
                                                                <img class="rounded-circle"
                                                                    src="<?php echo $this->user_model->get_user_image_url($instructor_details['id']); ?>"
                                                                    height="30px" alt="">
                                                                <span
                                                                    style="font-weight: 700; font-size: 15px; vertical-align: sub; margin-left: 6px;">
                                                                    <?php echo html_escape($instructor_details['first_name'].' '.$instructor_details['last_name']); ?>
                                                                </span>
                                                                <?php if (count($instructor_identifiers) > 1 && $course_details['creator'] != $identifier) : ?>
                                                                <a href="javascript:void(0)"
                                                                    onclick="confirm_modal('<?php echo site_url('admin/remove_an_instructor/'.$course_details['id'].'/'.$identifier); ?>');"
                                                                    style="display: inline-block; height: 20px; width: 20px; border-radius: 50%; background-color: rgb(239,83,80); color: white; margin-left: 6px; vertical-align: sub;">
                                                                    <i class="mdi mdi-window-close"
                                                                        style="margin-left: 3px; font-weight: bold; vertical-align: middle;"></i>
                                                                </a>
                                                                <?php endif; ?>
                                                            </div>
                                                            <?php } else {
                // Handle text name
                ?>
                                                            <div class="d-inline-block mr-3 mb-2">
                                                                <span
                                                                    style="font-weight: 700; font-size: 15px; vertical-align: sub; margin-left: 6px;">
                                                                    <?php echo "Guest Name : " . html_escape($identifier); ?>
                                                                </span>
                                                            </div>
                                                            <?php }
        endforeach; ?>
                                                        </div>
                                                    </div>

                                                    <!-- Add Instructor -->
                                                    <div class="col-md-12 mb-3">
                                                        <label class="font-weight-bold"
                                                            for="new_instructor"><?php echo get_phrase('add_new_instructor'); ?></label>
                                                        <select class="select2 form-control select2-multiple"
                                                            data-toggle="select2" multiple="multiple"
                                                            data-placeholder="Choose ..." name="new_instructors[]">
                                                            <?php $instructors = $this->user_model->get_instructor()->result_array(); ?>
                                                            <?php foreach ($instructors as $key => $instructor) : ?>
                                                            <option
                                                                value="<?php echo html_escape($instructor['id']); ?>">
                                                                <?php echo html_escape($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                                                                ( <?php echo html_escape($instructor['email']); ?> )
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <!-- Course Title -->
                                                    <div class="col-md-12 mb-3">
                                                        <label
                                                            for="course_title"><?php echo get_phrase('course_title'); ?>
                                                            <span class="required">*</span></label>
                                                        <input type="text" class="form-control" id="course_title"
                                                            name="title" pattern="^[a-zA-Z0-9\s]+$"
    title="Only letters, numbers, and spaces are allowed
                                                            placeholder="<?php echo get_phrase('enter_course_title'); ?>"
                                                            value="<?php echo $course_details['title']; ?>" required>
                                                    </div>
                                                    <!-- Category -->
                                                    <div class="col-md-6 mb-3">
                                                        <label
                                                            for="sub_category_id"><?php echo get_phrase('category'); ?>
                                                            <span class="required">*</span></label>
                                                        <select class="form-control select2" data-toggle="select2"
                                                            name="sub_category_id" id="sub_category_id" required>
                                                            <option value="">
                                                                <?php echo get_phrase('select_a_category'); ?></option>
                                                            <?php foreach ($categories->result_array() as $category) : ?>
                                                            <optgroup label="<?php echo $category['name']; ?>">
                                                                <?php $sub_categories = $this->crud_model->get_sub_categories($category['id']);
                                                                    foreach ($sub_categories as $sub_category) : ?>
                                                                <option value="<?php echo $sub_category['id']; ?>"
                                                                    <?php if ($sub_category['id'] == $course_details['sub_category_id']) echo 'selected'; ?>>
                                                                    <?php echo $sub_category['name']; ?></option>
                                                                <?php endforeach; ?>
                                                            </optgroup>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <!-- Level -->
                                                    <div class="col-md-6 mb-3">
                                                        <label for="level"><?php echo get_phrase('level'); ?></label>
                                                        <select class="form-control select2" data-toggle="select2"
                                                            name="level" id="level">
                                                            <option value="beginner"
                                                                <?php if ($course_details['level'] == "beginner") echo 'selected'; ?>>
                                                                <?php echo get_phrase('beginner'); ?></option>
                                                            <option value="advanced"
                                                                <?php if ($course_details['level'] == "advanced") echo 'selected'; ?>>
                                                                <?php echo get_phrase('advanced'); ?></option>
                                                            <option value="intermediate"
                                                                <?php if ($course_details['level'] == "intermediate") echo 'selected'; ?>>
                                                                <?php echo get_phrase('intermediate'); ?></option>
                                                        </select>
                                                    </div>
                                                    <!-- Meta Keywords -->
                                                    <div class="col-md-12 mb-3">
                                                        <label
                                                            for="meta_keywords"><?php echo get_phrase('meta_keywords'); ?></label>
                                                        <input type="text" class="form-control bootstrap-tag-input"
                                                            id="meta_keywords" name="meta_keywords"
                                                            data-role="tagsinput" style="width: 100%;"
                                                            value="<?php echo $course_details['meta_keywords']; ?>"
                                                            placeholder="<?php echo get_phrase('write_a_keyword_and_then_press_enter_button'); ?>" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end tab pane -->

                                    <div class="tab-pane" id="requirements">
                                        <div class="row justify-content-center">
                                            <div class="col-xl-12">

                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label"
                                                        for="language_made_in"><?php echo get_phrase('language_made_in'); ?></label>
                                                    <div class="col-md-10">
                                                        <select class="form-control select2" data-toggle="select2"
                                                            name="language_made_in" id="language_made_in">
                                                            <?php foreach ($languages as $language) : ?>
                                                            <option value="<?php echo $language; ?>"
                                                                <?php if ($course_details['language'] == $language) echo 'selected'; ?>>
                                                                <?php echo ucfirst($language); ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">

                                                <div class="form-group row">
                                                    <label class="col-md-2 col-form-label"
                                                        for="requirements"><?php echo get_phrase('requirements'); ?></label>
                                                    <div class="col-md-10">
                                                        <div id="requirement_area">
                                                            <?php if (count(json_decode($course_details['requirements'])) > 0) : ?>
                                                            <?php
                                                                $counter = 0;
                                                                foreach (json_decode($course_details['requirements']) as $requirement) : ?>
                                                            <?php if ($counter == 0) :
                                                                        $counter++; ?>
                                                            <div class="d-flex">
                                                                <div class="flex-grow-1">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="requirements[]" id="requirements"
                                                                            placeholder="<?php echo get_phrase('provide_requirements'); ?>"
                                                                            value="<?php echo $requirement; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        style="" name="button"
                                                                        onclick="appendRequirement()"> <i
                                                                            class="fa fa-plus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php else : ?>
                                                            <div class="d-flex mt-2">
                                                                <div class="flex-grow-1 px-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="requirements[]" id="requirements"
                                                                            placeholder="<?php echo get_phrase('provide_requirements'); ?>"
                                                                            value="<?php echo $requirement; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-danger btn-sm"
                                                                        style="margin-top: 0px;" name="button"
                                                                        onclick="removeRequirement(this)"> <i
                                                                            class="fa fa-minus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                            <?php endforeach; ?>
                                                            <?php else : ?>
                                                            <div class="d-flex mt-2">
                                                                <div class="flex-grow-1 px-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="requirements[]" id="requirements"
                                                                            placeholder="<?php echo get_phrase('provide_requirements'); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        style="" name="button"
                                                                        onclick="appendRequirement()"> <i
                                                                            class="fa fa-plus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>

                                                            <div id="blank_requirement_field">
                                                                <div class="d-flex mt-2">
                                                                    <div class="flex-grow-1 px-3">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control"
                                                                                name="requirements[]" id="requirements"
                                                                                placeholder="<?php echo get_phrase('provide_requirements'); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            style="margin-top: 0px;" name="button"
                                                                            onclick="removeRequirement(this)"> <i
                                                                                class="fa fa-minus"></i> </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label"
                                                        for="outcomes"><?php echo get_phrase('outcomes'); ?></label>
                                                    <div class="col-md-10">
                                                        <div id="outcomes_area">
                                                            <?php if (count(json_decode($course_details['outcomes'])) > 0) : ?>
                                                            <?php
                                                                $counter = 0;
                                                                foreach (json_decode($course_details['outcomes']) as $outcome) : ?>
                                                            <?php if ($counter == 0) :
                                                                        $counter++; ?>
                                                            <div class="d-flex">
                                                                <div class="flex-grow-1">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="outcomes[]"
                                                                            placeholder="<?php echo get_phrase('provide_outcomes'); ?>"
                                                                            value="<?php echo $outcome; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        name="button" onclick="appendOutcome()"> <i
                                                                            class="fa fa-plus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php else : ?>
                                                            <div class="d-flex mt-2">
                                                                <div class="flex-grow-1 px-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="outcomes[]"
                                                                            placeholder="<?php echo get_phrase('provide_outcomes'); ?>"
                                                                            value="<?php echo $outcome; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-danger btn-sm"
                                                                        style="margin-top: 0px;" name="button"
                                                                        onclick="removeOutcome(this)"> <i
                                                                            class="fa fa-minus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                            <?php endforeach; ?>
                                                            <?php else : ?>
                                                            <div class="d-flex mt-2">
                                                                <div class="flex-grow-1 px-3">
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control"
                                                                            name="outcomes[]"
                                                                            placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    <button type="button" class="btn btn-success btn-sm"
                                                                        name="button" onclick="appendOutcome()"> <i
                                                                            class="fa fa-plus"></i> </button>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                            <div id="blank_outcome_field">
                                                                <div class="d-flex mt-2">
                                                                    <div class="flex-grow-1 px-3">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control"
                                                                                name="outcomes[]" id="outcomes"
                                                                                placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            style="margin-top: 0px;" name="button"
                                                                            onclick="removeOutcome(this)"> <i
                                                                                class="fa fa-minus"></i> </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label"
                                                        for="description"><?php echo get_phrase('description'); ?></label>
                                                    <div class="col-md-10">
                                                        <textarea name="description" id="description"
                                                            class="form-control"><?php echo $course_details['description']; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- end row -->

                                    </div>

                                    <!-- <div class="tab-pane" id="outcomes">
                                        <div class="row justify-content-center">
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label" for="outcomes"><?php echo get_phrase('outcomes'); ?></label>
                                                    <div class="col-md-10">
                                                        <div id="outcomes_area">
                                                            <?php if (count(json_decode($course_details['outcomes'])) > 0) : ?>
                                                                <?php
                                                                $counter = 0;
                                                                foreach (json_decode($course_details['outcomes']) as $outcome) : ?>
                                                                    <?php if ($counter == 0) :
                                                                        $counter++; ?>
                                                                        <div class="d-flex mt-2">
                                                                            <div class="flex-grow-1 px-3">
                                                                                <div class="form-group">
                                                                                    <input type="text" class="form-control" name="outcomes[]" placeholder="<?php echo get_phrase('provide_outcomes'); ?>" value="<?php echo $outcome; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="">
                                                                                <button type="button" class="btn btn-success btn-sm" name="button" onclick="appendOutcome()"> <i class="fa fa-plus"></i> </button>
                                                                            </div>
                                                                        </div>
                                                                    <?php else : ?>
                                                                        <div class="d-flex mt-2">
                                                                            <div class="flex-grow-1 px-3">
                                                                                <div class="form-group">
                                                                                    <input type="text" class="form-control" name="outcomes[]" placeholder="<?php echo get_phrase('provide_outcomes'); ?>" value="<?php echo $outcome; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="">
                                                                                <button type="button" class="btn btn-danger btn-sm" style="margin-top: 0px;" name="button" onclick="removeOutcome(this)"> <i class="fa fa-minus"></i> </button>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                <?php endforeach; ?>
                                                            <?php else : ?>
                                                                <div class="d-flex mt-2">
                                                                    <div class="flex-grow-1 px-3">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" name="outcomes[]" placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="button" class="btn btn-success btn-sm" name="button" onclick="appendOutcome()"> <i class="fa fa-plus"></i> </button>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                            <div id="blank_outcome_field">
                                                                <div class="d-flex mt-2">
                                                                    <div class="flex-grow-1 px-3">
                                                                        <div class="form-group">
                                                                            <input type="text" class="form-control" name="outcomes[]" id="outcomes" placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="">
                                                                        <button type="button" class="btn btn-danger btn-sm" style="margin-top: 0px;" name="button" onclick="removeOutcome(this)"> <i class="fa fa-minus"></i> </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->

                                    <!-- <div class="tab-pane" id="pricing">
                                        <div class="row justify-content-center">
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <div class="offset-md-2 col-md-10">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" name="is_free_course" id="is_free_course" value="1" <?php if ($course_details['is_free_course'] == 1) echo 'checked'; ?> onclick="togglePriceFields(this.id)">
                                                            <label class="custom-control-label" for="is_free_course"><?php echo get_phrase('check_if_this_is_a_free_course'); ?></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="paid-course-stuffs">
                                                    <div class="form-group row mb-3">
                                                        <label class="col-md-2 col-form-label" for="price"><?php echo get_phrase('course_price') . ' (' . currency_code_and_symbol() . ')'; ?></label>
                                                        <div class="col-md-10">
                                                            <input type="number" class="form-control" id="price" name="price" min="0" placeholder="<?php echo get_phrase('enter_course_course_price'); ?>" value="<?php echo $course_details['price']; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-3">
                                                        <div class="offset-md-2 col-md-10">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" name="discount_flag" id="discount_flag" value="1" <?php if ($course_details['discount_flag'] == 1) echo 'checked'; ?> onclick="toggleDiscountFields(this.id)">
                                                                <label class="custom-control-label" for="discount_flag"><?php echo get_phrase('check_if_this_course_has_discount'); ?></label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-3">
                                                        <label class="col-md-2 col-form-label" for="discounted_price"><?php echo get_phrase('discounted_price') . ' (' . currency_code_and_symbol() . ')'; ?></label>
                                                        <div class="col-md-10">
                                                            <input type="number" class="form-control" name="discounted_price" id="discounted_price" onkeyup="calculateDiscountPercentage(this.value)" value="<?php echo $course_details['discounted_price']; ?>" min="0">
                                                            <small class="text-muted"><?php echo get_phrase('this_course_has'); ?> <span id="discounted_percentage" class="text-danger">0%</span> <?php echo get_phrase('discount'); ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->

                                    <div class="tab-pane" id="media">
                                        <div class="row justify-content-center">
                                            <div class="col-xl-6">
                                                <div class="form-group row mb-3 align-items-center">
                                                    <label class="col-md-4 col-form-label"
                                                        for="course_overview_provider"><?php echo get_phrase('course_overview_provider'); ?></label>
                                                    <div class="col-md-8">
                                                        <select class="form-control select2" data-toggle="select2"
                                                            name="course_overview_provider"
                                                            id="course_overview_provider">
                                                            <option value="youtube"
                                                                <?php if ($course_details['course_overview_provider'] == 'youtube') echo 'selected'; ?>>
                                                                <?php echo get_phrase('youtube'); ?></option>
                                                            <option value="vimeo"
                                                                <?php if ($course_details['course_overview_provider'] == 'vimeo') echo 'selected'; ?>>
                                                                <?php echo get_phrase('vimeo'); ?></option>
                                                            <option value="html5"
                                                                <?php if ($course_details['course_overview_provider'] == 'html5') echo 'selected'; ?>>
                                                                <?php echo get_phrase('HTML5'); ?></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-3 align-items-center">
                                                    <label class="col-md-4 col-form-label"
                                                        for="course_overview_url"><?php echo get_phrase('course_overview_url'); ?></label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control"
                                                            name="course_overview_url" id="course_overview_url"
                                                            placeholder="E.g: https://www.youtube.com/watch?v=oBtf8Yglw2w"
                                                            value="<?php echo $course_details['video_url'] ?>"
                                                            onkeyup="validateUrl(); showPreview();">
                                                        <small id="url-error" class="text-danger"
                                                            style="display:none;"><?php echo 'Please Enter a Valid URL' ?></small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-6 d-flex align-items-center justify-content-center">
                                                <div id="video-preview" style="width: 100%; max-width: 400px;">
                                                    <!-- Preview will be injected here -->
                                                </div>
                                            </div>
                                        </div> <!-- end row -->
                                    </div>

                                    <!-- <div class="tab-pane" id="seo">
                                        <div class="row justify-content-center">
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label" for="website_keywords"><?php echo get_phrase('meta_keywords'); ?></label>
                                                    <div class="col-md-10">
                                                        <input type="text" class="form-control bootstrap-tag-input" id="meta_keywords" name="meta_keywords" data-role="tagsinput" style="width: 100%;" value="<?php echo $course_details['meta_keywords']; ?>" placeholder="<?php echo get_phrase('write_a_keyword_and_then_press_enter_button'); ?>" . />
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="col-xl-12">
                                                <div class="form-group row mb-3">
                                                    <label class="col-md-2 col-form-label" for="meta_description"><?php echo get_phrase('meta_description'); ?></label>
                                                    <div class="col-md-10">
                                                        <textarea name="meta_description" class="form-control"><?php echo $course_details['meta_description']; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 
                                    </div> -->
                                    <div class="tab-pane" id="finish">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="text-center">
                                                    <h2 class="mt-0"><i class="mdi mdi-check-all"></i></h2>
                                                    <h3 class="mt-0"><?php echo get_phrase('thank_you'); ?> !</h3>

                                                    <p class="w-75 mb-2 mx-auto">
                                                        <?php echo get_phrase('you_are_just_one_click_away'); ?></p>

                                                    <div class="mb-3 mt-3">
                                                        <button type="button" id="submit-button"
                                                            class="btn btn-primary text-center"
                                                            onclick="checkRequiredFields()"><?php echo get_phrase('submit'); ?></button>
                                                    </div>
                                                </div>
                                            </div> <!-- end col -->
                                        </div> <!-- end row -->
                                    </div>

                                    <ul class="list-inline mb-0 wizard text-center">
                                        <li class="previous list-inline-item">
                                            <a href="javascript::" class="btn btn-info"> <i
                                                    class="mdi mdi-arrow-left-bold"></i> </a>
                                        </li>
                                        <li class="next list-inline-item" id="nextButton">
                                            <a href="javascript::" class="btn btn-info"> <i
                                                    class="mdi mdi-arrow-right-bold"></i> </a>
                                        </li>
                                    </ul>

                                </div> <!-- tab-content -->
                            </div> <!-- end #progressbarwizard-->
                        </form>
                    </div>
                </div><!-- end row-->
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    initSummerNote(['#description']);
    togglePriceFields('is_free_course');
});
</script>

<script type="text/javascript">
var blank_outcome = jQuery('#blank_outcome_field').html();
var blank_requirement = jQuery('#blank_requirement_field').html();
jQuery(document).ready(function() {
    jQuery('#blank_outcome_field').hide();
    jQuery('#blank_requirement_field').hide();
    calculateDiscountPercentage($('#discounted_price').val());
});

function appendOutcome() {
    jQuery('#outcomes_area').append(blank_outcome);
}

function removeOutcome(outcomeElem) {
    jQuery(outcomeElem).parent().parent().remove();
}

function appendRequirement() {
    jQuery('#requirement_area').append(blank_requirement);
}

function removeRequirement(requirementElem) {
    jQuery(requirementElem).parent().parent().remove();
}

function ajax_get_sub_category(category_id) {
    $.ajax({
        url: '<?php echo site_url('admin/ajax_get_sub_category/'); ?>' + category_id,
        success: function(response) {
            jQuery('#sub_category_id').html(response);
        }
    });
}

function priceChecked(elem) {
    if (jQuery('#discountCheckbox').is(':checked')) {

        jQuery('#discountCheckbox').prop("checked", false);
    } else {

        jQuery('#discountCheckbox').prop("checked", true);
    }
}

function topCourseChecked(elem) {
    if (jQuery('#isTopCourseCheckbox').is(':checked')) {

        jQuery('#isTopCourseCheckbox').prop("checked", false);
    } else {

        jQuery('#isTopCourseCheckbox').prop("checked", true);
    }
}

function isFreeCourseChecked(elem) {

    if (jQuery('#' + elem.id).is(':checked')) {
        $('#price').prop('required', false);
    } else {
        $('#price').prop('required', true);
    }
}

function calculateDiscountPercentage(discounted_price) {
    if (discounted_price > 0) {
        var actualPrice = jQuery('#price').val();
        if (actualPrice > 0) {
            var reducedPrice = actualPrice - discounted_price;
            var discountedPercentage = (reducedPrice / actualPrice) * 100;
            if (discountedPercentage > 0) {
                jQuery('#discounted_percentage').text(discountedPercentage.toFixed(2) + "%");

            } else {
                jQuery('#discounted_percentage').text('<?php echo '0%'; ?>');
            }
        }
    }
}

$('.on-hover-action').mouseenter(function() {
    var id = this.id;
    $('#widgets-of-' + id).show();
});
$('.on-hover-action').mouseleave(function() {
    var id = this.id;
    $('#widgets-of-' + id).hide();
});

function togglePriceFields(checkboxId) {
    var checkbox = document.getElementById(checkboxId);
    var priceField = document.getElementById("price");

    if (checkbox.checked) {
        priceField.readOnly = true; // Make price field readonly if checkbox is checked
        priceField.value = ""; // Optionally clear the value when unchecked
    } else {
        priceField.readOnly = false; // Enable price field if checkbox is unchecked
    }
}

// Initialize the checkbox and price field state on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePriceFields('is_free_course');
});

function toggleDiscountFields(checkboxId) {
    var checkbox = document.getElementById(checkboxId);
    var discountedPriceField = document.getElementById("discounted_price");

    if (checkbox.checked) {
        discountedPriceField.readOnly = false; // Make the discounted price field editable
    } else {
        discountedPriceField.readOnly = true; // Make the discounted price field readonly
        discountedPriceField.value = ""; // Optionally clear the field if checkbox is unchecked
        document.getElementById("discounted_percentage").innerText = "0%"; // Reset discount percentage
    }
}

// Initialize the checkbox and discounted price field state on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleDiscountFields('discount_flag');
});

function validateUrl() {
    var urlField = document.getElementById("course_overview_url");
    var submitButton = document.getElementById("submit-button");
    var errorMessage = document.getElementById("url-error");

    // Regular expression to check if URL is in proper format
    var urlPattern = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,6}(\/[^\s]*)?$/;

    // Check if the URL field is empty
    if (urlField.value.trim() === "") {
        // If the URL field is empty, show the submit button and hide the error message
        errorMessage.style.display = 'none';
        submitButton.style.display = 'inline';
    }
    // Check if the URL is valid
    else if (urlPattern.test(urlField.value)) {
        // If the URL is valid, hide error message and show submit button
        errorMessage.style.display = 'none';
        submitButton.style.display = 'inline';
    }
    // If the URL is invalid
    else {
        // If the URL is invalid, show error message and hide submit button
        errorMessage.style.display = 'inline';
        submitButton.style.display = 'none';
    }
}

function getYoutubeEmbed(url) {
    var regExp = /^.*(youtu\.be\/|youtube\.com\/(watch\?(.*&)?v=|embed\/|v\/))([^#&?]*).*/;
    var match = url.match(regExp);
    return (match && match[4].length == 11) ? 'https://www.youtube.com/embed/' + match[4] : null;
}

function getVimeoEmbed(url) {
    var regExp =
        /vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|)(\d+)(?:$|\/|\?)/;
    var match = url.match(regExp);
    return (match && match[3]) ? 'https://player.vimeo.com/video/' + match[3] : null;
}

function showPreview() {
    var provider = $('#course_overview_provider').val();
    var url = $('#course_overview_url').val();
    var preview = '';
    if (provider === 'youtube') {
        var embed = getYoutubeEmbed(url);
        if (embed) {
            preview = '<iframe width="100%" height="200" src="' + embed +
                '" frameborder="0" allowfullscreen style="border-radius:12px;"></iframe>';
        }
    } else if (provider === 'vimeo') {
        var embed = getVimeoEmbed(url);
        if (embed) {
            preview = '<iframe width="100%" height="200" src="' + embed +
                '" frameborder="0" allowfullscreen style="border-radius:12px;"></iframe>';
        }
    } else if (provider === 'html5' && url) {
        preview = '<video width="100%" height="200" controls style="border-radius:12px;"><source src="' + url +
            '"></video>';
    }
    $('#video-preview').html(preview);
}
$('#course_overview_provider, #course_overview_url').on('change keyup', showPreview);
$(document).ready(function() {
    showPreview();
});
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Function to hide/show the "Next" button depending on the active tab
    function checkNextButton() {
        var activeTab = $('.tab-pane.active'); // Get the currently active tab
        var nextButton = $('#nextButton'); // "Next" button

        // If the active tab is the 'finish' tab, hide the "Next" button
        if (activeTab.attr('id') === 'finish') {
            nextButton.hide(); // Hide the "Next" button
        } else {
            nextButton.show(); // Show the "Next" button
        }
    }

    // Call the function on page load to check if the "Next" button should be hidden
    checkNextButton();

    // Optional: Listen for tab changes and check if the "Next" button needs to be hidden
    $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
        checkNextButton(); // Recheck the active tab after switching
    });
});
</script>