<?php
$status_wise_courses = $this->crud_model->get_status_wise_courses();
?>
<!-- ========== Left Sidebar Start ========== -->
<div class="left-side-menu left-side-menu-detached">
    <div class="leftbar-user">
        <a href="<?php echo site_url(strtolower($this->session->userdata('role')) . '/manage_profile'); ?>">
            <div class="d-flex align-items-center">
                <img src="<?php echo $this->user_model->get_user_image_url($this->session->userdata('user_id')); ?>"
                    alt="user-image" class="rounded-circle">
                <div class="user-info ml-2">
                    <?php
					$admin_details = $this->user_model->get_all_user($this->session->userdata('user_id'))->row_array();
					?>
                    <h5 class="m-0"><?php echo $admin_details['first_name'] . ' ' . $admin_details['last_name']; ?></h5>
                    <p class="text-muted mb-0">Admin</p>
                </div>
            </div>
        </a>
    </div>

    <!--- Sidemenu -->
    <ul class="metismenu side-nav side-nav-light">

        <li class="side-nav-title side-nav-item"><?php echo get_phrase('navigation'); ?></li>

        <li class="side-nav-item <?php if ($page_name == 'dashboard') echo 'active'; ?>">
            <a href="<?php echo site_url('admin/dashboard'); ?>" class="side-nav-link">
                <i class="fas fa-tachometer-alt"></i>
                <span><?php echo get_phrase('dashboard'); ?></span>
            </a>
        </li>

        <li class="side-nav-item <?php if ($page_name == 'scheduler') echo 'active'; ?>">
            <a href="<?php echo site_url('admin/scheduler'); ?>" class="side-nav-link">
            <i class="fas fa-calendar"></i>

                <span><?php echo get_phrase('scheduler'); ?></span>
            </a>
        </li>

        <li class="side-nav-item <?php if ($page_name == 'trainingpaths') echo 'active'; ?>">
            <a href="<?php echo site_url('user/trainingpaths'); ?>" class="side-nav-link">
            <i class="fas fa-flag"></i>
                <span><?php echo get_phrase('trainingpath'); ?></span>
            </a>
        </li>

        <?php if (has_permission('course')) : ?>
        <li
            class="side-nav-item <?php if ($page_name == 'courses' || $page_name == 'course_add' || $page_name == 'course_edit' || $page_name == 'categories' || $page_name == 'category_add' || $page_name == 'category_edit' || $page_name == 'coupons' || $page_name == 'coupon_add' || $page_name == 'coupon_edit' || $page_name == 'add_bundle' || $page_name == 'manage_course_bundle' || $page_name == 'edit_bundle' || $page_name == 'active_bundle_subscription_report' || $page_name == 'expire_bundle_subscription_report' || $page_name == 'bundle_invoice') echo 'active'; ?>">
            <a href="javascript: void(0);"
                class="side-nav-link <?php if ($page_name == 'courses' || $page_name == 'course_add' || $page_name == 'course_edit' || $page_name == 'categories' || $page_name == 'category_add' || $page_name == 'category_edit' || $page_name == 'coupons' || $page_name == 'coupon_add' || $page_name == 'coupon_edit') : ?> active <?php endif; ?>">
                <i class="dripicons-archive"></i>
                <span> <?php echo get_phrase('courses'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <?php if (has_permission('course')) : ?>
                <li class="<?php if ($page_name == 'courses' || $page_name == 'course_edit') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/courses'); ?>"><?php echo 'Manage Courses'; ?></a>
                </li>
                <?php endif; ?>

                <!--<?php if (has_permission('course')) : ?>
						<li class="<?php if ($page_name == 'course_add') echo 'active'; ?>">
							<a href="<?php echo site_url('admin/course_form/add_course'); ?>"><?php echo get_phrase('add_new_course'); ?></a>
						</li>
					<?php endif; ?> -->

                <?php if (has_permission('category')) : ?>
                <li
                    class="<?php if ($page_name == 'categories' || $page_name == 'category_add' || $page_name == 'category_edit') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/categories'); ?>"><?php echo 'Course Category'; ?></a>
                </li>
                <?php endif; ?>

                <li class="<?php if ($page_name == 'enrol_history') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/enrol_history'); ?>"><?php echo 'Course Enroll History'; ?></a>
                </li>

                <!-- <li class="<?php if ($page_name == 'enrol_student') echo 'active'; ?>">
                                                <a href="<?php echo site_url('admin/enrol_student'); ?>"><?php echo 'Enroll Trainee'; ?></a>
                                        </li> -->

                <li class="<?php if ($page_name == 'bulk_enrolment') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/bulk_enrolment'); ?>"><?php echo 'Course Enrollment'; ?></a>
                </li>

                <li class="<?php if ($page_name == 'course_quiz_questions') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/course_quiz_questions'); ?>"><?php echo 'Upload Quiz Questions'; ?></a>
                </li>

                <!--<?php if (has_permission('coupon')) : ?>
						<li class="<?php if ($page_name == 'coupons' || $page_name == 'coupon_add' || $page_name == 'coupon_edit') echo 'active'; ?>">
							<a href="<?php echo site_url('admin/coupons'); ?>">
								<?php echo 'Coupons'; ?>
							</a>
						</li>
					<?php endif; ?> -->

                <?php if (addon_status('course_bundle')) : ?>
                <li class="side-nav-item">
                    <a href="javascript: void(0);" aria-expanded="false"><?php echo get_phrase('course_bundle'); ?>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="side-nav-third-level" aria-expanded="false">
                        <li class="<?php if ($page_name == 'add_bundle') echo 'active'; ?>">
                            <a
                                href="<?php echo site_url('addons/bundle/add_bundle_form'); ?>"><?php echo get_phrase('add_new_bundle'); ?></a>
                        </li>
                        <li class="<?php if ($page_name == 'manage_course_bundle') echo 'active'; ?>">
                            <a
                                href="<?php echo site_url('addons/bundle/manage_bundle'); ?>"><?php echo get_phrase('manage_bundle'); ?></a>
                        </li>
                        <li
                            class="<?php if ($page_name == 'active_bundle_subscription_report' || $page_name == 'expire_bundle_subscription_report' || $page_name == 'bundle_invoice') echo 'active'; ?>">
                            <a
                                href="<?php echo site_url('addons/bundle/subscription_report/active'); ?>"><?php echo get_phrase('subscription_report'); ?></a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (has_permission('enrolment')) : ?>
        <li class="side-nav-item <?php if ($page_name == 'individual_quiz_index') : ?> active <?php endif; ?>">
            <a href="javascript: void(0);"
                class="side-nav-link <?php if ($page_name == 'individual_quiz_index') : ?> active <?php endif; ?>">
                <i class="dripicons-question"></i>
                <span> <?php echo get_phrase('quiz'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'invidual_quiz_index') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/individual_quiz_index'); ?>"><?php echo get_phrase('quizzes'); ?></a>
                </li>
                <li class="<?php if ($page_name == 'invidual_quiz_question_upload') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/individual_quiz_question_upload'); ?>"><?php echo 'Upload Quiz Questions'; ?></a>
                </li>
                <!--<li class="<?php if ($page_name == 'quiz_user_enrolment') echo 'active'; ?>">
                                                <a href="<?php echo site_url('admin/quiz_user_enrolment'); ?>"><?php echo 'Quiz User Enrollment'; ?></a>
					</li> -->
                <li class="<?php if ($page_name == 'quiz_bulk_enrolment') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/quiz_bulk_enrolment'); ?>"><?php echo 'Quiz User Enrollment'; ?></a>
                </li>
                <li class="<?php if ($page_name == 'quiz_enrolment_history') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/quiz_enrolment_data'); ?>"><?php echo 'Quiz Enrollment History'; ?></a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (has_permission('enrolment')): ?>
            <li
                class="side-nav-item <?php if ($page_name == 'survey_index' || $page_name == 'survey_bulk_enrolment'): ?> active <?php endif; ?>">
                <a href="javascript: void(0);"
                    class="side-nav-link <?php if ($page_name == 'survey_index' || $page_name == 'survey_bulk_enrolment'): ?> active <?php endif; ?>">
                    <i class="fas fa-poll"></i>
                    <span> <?php echo get_phrase('surveys'); ?></span>
                    <span class="menu-arrow"></span>
                </a>
                <ul class="side-nav-second-level" aria-expanded="false">
                    <!-- <li class="<?php if ($page_name == 'survey_index')
                        echo 'active'; ?>">
                        <a href="<?php echo site_url('admin/survey_index'); ?>"><?php echo get_phrase('surveys'); ?></a>
                    </li>
                    <li class="<?php if ($page_name == 'survey_bulk_enrolment')
                    echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/survey_bulk_enrolment'); ?>"><?php echo 'Survey User Enrollment'; ?></a>
                    </li> -->
                    <!--<li class="<?php if ($page_name == 'survey_user_enrolment')
                        echo 'active'; ?>">
                                                <a href="<?php echo site_url('admin/survey_user_enrolment'); ?>"><?php echo 'Survey User Enrollment'; ?></a>
                                        </li> -->
                    <!-- <li class="<?php if ($page_name == 'survey_enrolment_history')
                        echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/survey_enrolment_data'); ?>"><?php echo 'Enrollment History'; ?></a>
                </li> -->
                  <li class="<?php if ($page_name == 'response_survey')
                        echo 'active'; ?>">
                        <a href="<?php echo site_url('admin/response_new_survey'); ?>"><?php echo 'Survey Dashboard'; ?></a>
                    </li>
                    
                    <li class="<?php if ($page_name == 'create_survey')
                        echo 'active'; ?>">
                        <a href="<?php echo site_url('admin/create_new_survey'); ?>"><?php echo 'Create Survey'; ?></a>
                    </li>
                    <li class="<?php if ($page_name == 'assign_survey')
                        echo 'active'; ?>">
                        <a href="<?php echo site_url('admin/assign_new_survey'); ?>"><?php echo 'Assign Survey'; ?></a>
                    </li>
                    <li class="<?php if ($page_name == 'my_forms')
                        echo 'active'; ?>">
                        <a href="<?php echo site_url('admin/my_forms'); ?>"><?php echo 'Fill Survey'; ?></a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>


        <?php if (has_permission('enrolment')) : ?>
        <li class="side-nav-item <?php if (
    $page_name == 'training_index' || 
    $page_name == 'training_users'
    ) : ?> active <?php endif; ?>">
            <a href="javascript: void(0);" class="side-nav-link <?php if (
    $page_name == 'training_index' || 
    $page_name == 'training_users'
    ) : ?> active <?php endif; ?>">
                <i class="fas fa-chalkboard-teacher"></i>
                <span> <?php echo 'Training Tracker'; ?></span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'survey_index') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/training_index'); ?>"><?php echo get_phrase('trainings'); ?></a>
                </li>
                <li class="<?php if ($page_name == 'training_users') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/training_users'); ?>"><?php echo 'Upload Training Users'; ?></a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (has_permission('enrolment')) : ?>
        <li class="side-nav-item <?php if ($page_name == 'department_index') : ?> active <?php endif; ?>">
            <a href="javascript: void(0);"
                class="side-nav-link <?php if ($page_name == 'department_index' ): ?> active <?php endif; ?>">
                <i class="dripicons-folder"></i>
                <span><?php echo get_phrase('Departments'); ?></span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'department_index') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('admin/department_index'); ?>"><?php echo get_phrase('departments'); ?></a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (has_permission('revenue')) : ?>
        <li class="side-nav-item">
            <a href="javascript: void(0);"
                class="side-nav-link <?php if ($page_name == 'admin_revenue' || $page_name == 'instructor_revenue' || $page_name == 'invoice') : ?> active <?php endif; ?>">
                <i class="dripicons-box"></i>
                <span> <?php echo get_phrase('report'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'admin_revenue') echo 'active'; ?>"> <a
                        href="<?php echo site_url('admin/admin_revenue'); ?>"><?php echo 'Admin Revenue'; ?></a> </li>
                <?php if (get_settings('allow_instructor') == 1) : ?>
                <li class="<?php if ($page_name == 'instructor_revenue') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/instructor_revenue'); ?>">
                        <?php echo 'Instructor Revenue'; ?>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


            <!-- <?php if (has_permission('progression')) : ?>
            <li class="side-nav-item">
                <a href="<?php echo site_url('admin/progression'); ?>"
                    class="side-nav-link <?php if ($page_name == 'progression') : ?> active <?php endif; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span><?php echo get_phrase('progression'); ?></span>
                </a>
            </li>
            <?php endif; ?> -->

        <?php if (has_permission('user')) : ?>
        <li
            class="side-nav-item <?php if ($page_name == 'admins' || $page_name == 'admin_add' || $page_name == 'admin_edit' || $page_name == 'admin_permission' || $page_name == 'instructors' || $page_name == 'instructor_add' || $page_name == 'instructor_edit' || $page_name == 'instructor_payout' || $page_name == 'instructor_settings' || $page_name == 'application_list' || $page_name == 'users' || $page_name == 'user_add' || $page_name == 'user_edit') : ?> active <?php endif; ?>">
            <a href="javascript: void(0);"
                class="side-nav-link <?php if ($page_name == 'admins' || $page_name == 'admin_add' || $page_name == 'admin_edit' || $page_name == 'admin_permission' || $page_name == 'instructors' || $page_name == 'instructor_add' || $page_name == 'instructor_edit' || $page_name == 'instructor_payout' || $page_name == 'instructor_settings' || $page_name == 'application_list' || $page_name == 'users' || $page_name == 'user_add' || $page_name == 'user_edit') : ?> active <?php endif; ?>">
                <i class="dripicons-box"></i>
                <span> <?php echo get_phrase('users'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <?php if (has_permission('admins')) : ?>
                <li
                    class="side-nav-item <?php if ($page_name == 'admins' || $page_name == 'admin_add' || $page_name == 'admin_edit' || $page_name == 'admin_permission') : ?> active <?php endif; ?>">
                    <a href="javascript: void(0);"
                        class="<?php if ($page_name == 'admins' || $page_name == 'admin_add' || $page_name == 'admin_edit' || $page_name == 'admin_permission') : ?> active <?php endif; ?>"
                        aria-expanded="false"><?php echo get_phrase('admins'); ?>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="side-nav-third-level" aria-expanded="false">
                        <li
                            class="<?php if ($page_name == 'admins' || $page_name == 'admin_edit' || $page_name == 'admin_permission') : ?> active <?php endif; ?>">
                            <a href="<?php echo site_url('admin/admins'); ?>"
                                class="<?php if ($page_name == 'admins' || $page_name == 'admin_edit' || $page_name == 'admin_permission') : ?> active <?php endif; ?>"><?php echo 'Manage Admins'; ?></a>
                        </li>
                        <!--<li class="<?php if ($page_name == 'admin_add') echo 'active'; ?>">
									<a href="<?php echo site_url('admin/admin_form/add_admin_form'); ?>"><?php echo get_phrase('add_new_admin'); ?></a>
								</li>-->
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (has_permission('instructor')) : ?>
                <li
                    class="side-nav-item <?php if ($page_name == 'instructors' || $page_name == 'instructor_edit') : ?> active <?php endif; ?>">
                    <a href="javascript: void(0);" aria-expanded="false"
                        class="<?php if ($page_name == 'instructors' || $page_name == 'instructor_edit') : ?> active <?php endif; ?>">
                        <?php echo get_phrase('instructors'); ?>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="side-nav-third-level" aria-expanded="false">
                        <li
                            class="<?php if ($page_name == 'instructors' || $page_name == 'instructor_edit') echo 'active'; ?>">
                            <a
                                href="<?php echo site_url('admin/instructors'); ?>"><?php echo 'Manage Instructors'; ?></a>
                        </li>
                        <!--<li class="<?php if ($page_name == 'instructor_add') echo 'active'; ?>">
									<a href="<?php echo site_url('admin/instructor_form/add_instructor_form'); ?>"><?php echo get_phrase('add_new_instructor'); ?></a>
								</li> -->
                        <li class="<?php if ($page_name == 'instructor_payout') echo 'active'; ?>">
                            <a href="<?php echo site_url('admin/instructor_payout'); ?>">
                                <?php echo 'Instructor Payout'; ?>
                                <span
                                    class="badge badge-danger-lighten"><?php echo $this->crud_model->get_pending_payouts()->num_rows(); ?></span>
                            </a>
                        </li>
                        <li class="<?php if ($page_name == 'instructor_settings') echo 'active'; ?>">
                            <a
                                href="<?php echo site_url('admin/instructor_settings'); ?>"><?php echo 'Instructor Settings'; ?></a>
                        </li>
                        <li class="<?php if ($page_name == 'application_list') echo 'active'; ?>">
                            <a href="<?php echo site_url('admin/instructor_application'); ?>">
                                <?php echo get_phrase('applications'); ?>
                                <span
                                    class="badge badge-danger-lighten"><?php echo $this->user_model->get_pending_applications()->num_rows(); ?></span>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>

                <?php if (has_permission('student')) : ?>
                <li
                    class="side-nav-item <?php if ($page_name == 'users' || $page_name == 'user_add' || $page_name == 'user_edit') : ?> active <?php endif; ?>">
                    <a href="javascript: void(0);" aria-expanded="false"
                        class="<?php if ($page_name == 'users' || $page_name == 'user_add' || $page_name == 'user_edit') : ?> active <?php endif; ?>"><?php echo get_phrase('students'); ?>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul class="side-nav-third-level" aria-expanded="false">
                        <li class="<?php if ($page_name == 'users' || $page_name == 'user_edit') echo 'active'; ?>">
                            <a href="<?php echo site_url('admin/users'); ?>"><?php echo 'Manage Students'; ?></a>
                        </li>
                        <!--<li class="<?php if ($page_name == 'user_add') echo 'active'; ?>">
									<a href="<?php echo site_url('admin/user_form/add_user_form'); ?>"><?php echo get_phrase('add_new_student'); ?></a>
								</li> -->
                    </ul>
                </li>
                <?php endif; ?>

                <li class="side-nav-item <?php if (in_array($page_name, ['requests', 'request_edit'])) echo 'active'; ?>">
    <a href="javascript:void(0);" aria-expanded="false"
        class="<?php if (in_array($page_name, ['requests', 'request_edit'])) echo 'active'; ?>">
        <?php echo get_phrase('requests'); ?>
        <span class="menu-arrow"></span>
    </a>
    <ul class="side-nav-third-level" aria-expanded="false">
        <li class="<?php if (in_array($page_name, ['requests', 'request_edit'])) echo 'active'; ?>">
            <a href="<?php echo site_url('admin/requests'); ?>">Manage Request</a>
        </li>
    </ul>
</li>
            </ul>
        </li>
        <?php endif; ?>

        <!--	<?php if (addon_status('offline_payment')) : ?>
			<li class="side-nav-item">
				<a href="javascript: void(0);" class="side-nav-link <?php if ($page_name == 'offline_payment_pending' || $page_name == 'offline_payment_approve' || $page_name == 'offline_payment_suspended') : ?> active <?php endif; ?>">
					<i class="dripicons-box"></i>
					<span> <?php echo 'Offline Payment'; ?></span>
					<span class="menu-arrow"></span>
				</a>
				<ul class="side-nav-second-level" aria-expanded="false">
					<li class="<?php if ($page_name == 'offline_payment_pending') echo 'active'; ?>">
						<a href="<?php echo site_url('addons/offline_payment/pending'); ?>">
							<?php echo 'Pending Request'; ?>
							<span class="badge badge-danger-lighten badge-pill float-right"><?php echo get_pending_offline_payment(); ?></span></span>
						</a>
					</li>
					<li class="<?php if ($page_name == 'offline_payment_approve') echo 'active'; ?>">
						<a href="<?php echo site_url('addons/offline_payment/approve'); ?>"><?php echo 'Accepted Request'; ?></a>
					</li>
					<li class="<?php if ($page_name == 'offline_payment_suspended') echo 'active'; ?>">
						<a href="<?php echo site_url('addons/offline_payment/suspended'); ?>"><?php echo 'Suspended Request'; ?></a>
					</li>
				</ul>
			</li>
		<?php endif; ?>-->

		<?php if (has_permission('messaging')) : ?>
			<li class="side-nav-item">
				<a href="<?php echo site_url('admin/message'); ?>" class="side-nav-link <?php if ($page_name == 'message' || $page_name == 'message_new' || $page_name == 'message_read') echo 'active'; ?>">
					<i class="dripicons-message"></i>
					<span><?php echo get_phrase('message'); ?></span>
				</a>
			</li>
		<?php endif; ?> 


        <?php if (addon_status('customer_support')) : ?>
        <li
            class="side-nav-item <?php if ($page_name == 'tickets' || $page_name == 'support_category' || $page_name == 'support_macro' || $page_name == 'create_ticket') : ?> active <?php endif; ?>">
            <a href="javascript: void(0);" class="side-nav-link">
                <i class="dripicons-help"></i>
                <span> <?php echo get_phrase('customer_support'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'tickets') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/customer_support/tickets/opened'); ?>"><?php echo get_phrase('ticket_list'); ?></a>
                </li>
                <li class="<?php if ($page_name == 'support_category') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/customer_support/get_support_categories'); ?>"><?php echo get_phrase('support_category'); ?></a>
                </li>
                <li class="<?php if ($page_name == 'support_macro') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/customer_support/get_support_macros'); ?>"><?php echo get_phrase('macro'); ?></a>
                </li>
                <li class="<?php if ($page_name == 'create_ticket') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/customer_support/create_support_ticket'); ?>"><?php echo get_phrase('create_ticket'); ?></a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <?php if (has_permission('addon')) : ?>
        <li class="side-nav-item">
            <a href="<?php echo site_url('admin/addon'); ?>"
                class="side-nav-link <?php if ($page_name == 'addons' || $page_name == 'addon_add' || $page_name == 'available_addons') : ?> active <?php endif; ?>">
                <i class="dripicons-graph-pie"></i>
                <span><?php echo get_phrase('addons'); ?></span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (has_permission('theme')) : ?>
        <li class="side-nav-item">
            <a href="<?php echo site_url('admin/theme_settings'); ?>"
                class="side-nav-link <?php if ($page_name == 'theme_settings') echo 'active'; ?>">
                <i class="dripicons-brush"></i>
                <span><?php echo get_phrase('themes'); ?></span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (has_permission('settings')) : ?>
        <li
            class="side-nav-item  <?php if ($page_name == 'system_settings' || $page_name == 'frontend_settings' || $page_name == 'payment_settings' || $page_name == 'smtp_settings' || $page_name == 'manage_language' || $page_name == 'about' || $page_name == 'themes') : ?> active <?php endif; ?>">
            <a href="javascript: void(0);" class="side-nav-link">
                <i class="dripicons-toggles"></i>
                <span> <?php echo get_phrase('settings'); ?> </span>
                <span class="menu-arrow"></span>
            </a>
            <ul class="side-nav-second-level" aria-expanded="false">
                <li class="<?php if ($page_name == 'system_settings') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/system_settings'); ?>"><?php echo 'System Settings'; ?></a>
                </li>

                <li class="<?php if ($page_name == 'frontend_settings') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/frontend_settings'); ?>"><?php echo 'Website Settings'; ?></a>
                </li>

                <?php if (addon_status('certificate')) : ?>
                <li class="<?php if ($page_name == 'certificate_settings') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/certificate/settings'); ?>"><?php echo 'Certificate Settings'; ?></a>
                </li>
                <?php endif; ?>

                <?php if (addon_status('amazon-s3')) : ?>
                <li class="<?php if ($page_name == 's3_settings') echo 'active'; ?>">
                    <a href="<?php echo site_url('addons/amazons3/settings'); ?>"><?php echo 'S3 Settings'; ?></a>
                </li>
                <?php endif; ?>

                <?php if (addon_status('live-class')) : ?>
                <li class="<?php if ($page_name == 'live_class_settings') echo 'active'; ?>">
                    <a
                        href="<?php echo site_url('addons/liveclass/settings'); ?>"><?php echo 'Live Class Settings'; ?></a>
                </li>
                <?php endif; ?>

                <li class="<?php if ($page_name == 'payment_settings') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/payment_settings'); ?>"><?php echo 'Payment Settings'; ?></a>
                </li>
                <li class="<?php if ($page_name == 'manage_language') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/manage_language'); ?>"><?php echo 'Language Settings'; ?></a>
                </li>
                <li class="<?php if ($page_name == 'smtp_settings') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/smtp_settings'); ?>"><?php echo 'SMTP Settings'; ?></a>
                </li>
                <li class="<?php if ($page_name == 'about') echo 'active'; ?>">
                    <a href="<?php echo site_url('admin/about'); ?>"><?php echo get_phrase('about'); ?></a>
                </li>
            </ul>
        </li>
        <?php endif; ?>

        <li class="side-nav-item <?php if ($page_name == 'manage_profile') echo 'active'; ?>">
            <a href="<?php echo site_url(strtolower($this->session->userdata('role')) . '/manage_profile'); ?>"
                class="side-nav-link">
                <i class="dripicons-user"></i>
                <span><?php echo 'Manage Profile'; ?></span>
            </a>
        </li>

        <li class="side-nav-item">
            <a href="<?php echo site_url('login/logout'); ?>" class="side-nav-link">
                <i class="dripicons-exit"></i>
                <span><?php echo get_phrase('logout'); ?></span>
            </a>
        </li>
    </ul>
</div>

<style>
.left-side-menu {
    background: #193d8a !important;
    color: #ffffff;
    margin-top: 0;
    padding-top: 0;
    min-height: 100vh;
    position: relative;
}

.leftbar-user {
    padding: 20px;
    background: rgba(255, 255, 255, 0.1);
    margin-bottom: 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.leftbar-user a {
    text-decoration: none;
}

.leftbar-user img {
    width: 45px;
    height: 45px;
    border: 2px solid #ffffff;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.leftbar-user .user-info h5 {
    color: #ffffff;
    font-size: 15px;
    margin-bottom: 3px;
}

.leftbar-user .user-info p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 12px;
}

.side-nav {
    background: #193d8a !important;
}

.side-nav-item {
    margin-bottom: 5px;
}

.side-nav-link {
    color: rgba(255, 255, 255, 0.8) !important;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    margin: 0 10px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.side-nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff !important;
    text-decoration: none;
}

.side-nav-link i {
    font-size: 18px;
    margin-right: 10px;
    color: rgba(255, 255, 255, 0.6);
}

.side-nav-link:hover i {
    color: #ffffff;
}

.side-nav-title {
    color: rgba(255, 255, 255, 0.5) !important;
    padding: 12px 20px;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.side-nav .active>.side-nav-link {
    background: #ffffff !important;
    color: #193d8a !important;
    font-weight: 500;
}

.side-nav .active>.side-nav-link i {
    color: #193d8a !important;
}

.side-nav-second-level {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 5px;
    margin: 5px 10px;
}

.side-nav-second-level a {
    color: rgba(255, 255, 255, 0.7) !important;
    padding: 8px 20px;
    font-size: 13px;
}

.side-nav-second-level a:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.1);
}

.menu-arrow {
    color: rgba(255, 255, 255, 0.5);
}

.logout-section {
    margin-top: auto;
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.logout-btn {
    display: flex;
    align-items: center;
    color: #ffffff;
    padding: 10px 15px;
    border-radius: 5px;
    transition: all 0.3s ease;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.1);
}

.logout-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    text-decoration: none;
}

.logout-btn i {
    margin-right: 10px;
    font-size: 16px;
}

.logout-btn span {
    font-size: 14px;
    font-weight: 500;
}
</style>