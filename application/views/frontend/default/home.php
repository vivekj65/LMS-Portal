<?php
 $user_details = $this->user_model->get_user($this->session->userdata('user_id'))->row_array();
?>
<section class="home-banner-area" style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('<?= base_url("uploads/system/" . get_frontend_settings('banner_image')); ?>');
        background-position: center center;
        background-size: cover;
        background-repeat: no-repeat;
        padding: 200px 0 160px;
        color: #fff;
        position: relative;">
    <div class="container-lg">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="home-banner-wrap">
                    <h1 class="display-4 mb-4 animate__animated animate__fadeInUp" style="font-weight: 600;"><?php echo get_frontend_settings('banner_title'); ?></h1>
                    <p class="lead mb-5 animate__animated animate__fadeInUp animate__delay-1s"><?php echo get_frontend_settings('banner_sub_title'); ?></p>
                    <form class="animate__animated animate__fadeInUp animate__delay-2s" action="<?php echo site_url('home/search'); ?>" method="get">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control" name="query" placeholder="<?php echo site_phrase('what_do_you_want_to_learn'); ?>?" style="border-radius: 50px 0 0 50px; padding: 0 30px;">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit" style="border-radius: 0 50px 50px 0; padding: 0 35px;"><i class="fas fa-search"></i> Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="wave-shape" style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="position: relative; display: block; width: calc(100% + 1.3px); height: 60px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #fff;"></path>
        </svg>
    </div>
</section>

<section class="home-fact-area py-5 bg-white">
    <div class="container-lg">
        <div class="row justify-content-center">
            <?php $courses = $this->crud_model->get_courses(); ?>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="home-fact-box text-center p-4 h-100 rounded shadow-sm" style="background: #f8f9fa; transition: all 0.3s ease;">
                    <div class="icon-box mb-3">
                        <i class="fas fa-bullseye fa-3x text-primary"></i>
                    </div>
                    <div class="text-box">
                        <h3 class="h4 mb-3"><?php
                            $status_wise_courses = $this->crud_model->get_status_wise_courses();
                            $number_of_courses = $status_wise_courses['active']->num_rows();
                            echo $number_of_courses . ' ' . site_phrase('online_courses'); ?></h3>
                        <p class="mb-0 text-muted"><?php echo site_phrase('explore_a_variety_of_fresh_topics'); ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4 mb-md-0">
                <div class="home-fact-box text-center p-4 h-100 rounded shadow-sm" style="background: #f8f9fa; transition: all 0.3s ease;">
                    <div class="icon-box mb-3">
                        <i class="fa fa-check fa-3x text-success"></i>
                    </div>
                    <div class="text-box">
                        <h3 class="h4 mb-3"><?php echo site_phrase('expert_instruction'); ?></h3>
                        <p class="mb-0 text-muted"><?php echo site_phrase('find_the_right_course_for_you'); ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="home-fact-box text-center p-4 h-100 rounded shadow-sm" style="background: #f8f9fa; transition: all 0.3s ease;">
                    <div class="icon-box mb-3">
                        <i class="fa fa-clock fa-3x text-info"></i>
                    </div>
                    <div class="text-box">
                        <h3 class="h4 mb-3"><?php echo site_phrase('lifetime_access'); ?></h3>
                        <p class="mb-0 text-muted"><?php echo site_phrase('learn_on_your_schedule'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php if (strpos($user_details['email'], '@apmosys.com') !== false): ?> 
<section class="course-carousel-area bg-light py-5">
    <div class="container-lg">
        <div class="row">
            <div class="col">
                <h2 class="course-carousel-title mb-4 text-center"><?php echo site_phrase('top_courses'); ?></h2>

                <!-- Animated page loader -->
                <?php include "animated-page-loader.php"; ?>

                <div class="course-carousel shown-after-loading" style="display: none;">
                    <?php $top_courses = $this->crud_model->get_top_courses()->result_array();
                    $cart_items = $this->session->userdata('cart_items');
                    foreach ($top_courses as $top_course) : ?>
                        <div class="course-box-wrap">
                            <a href="<?php echo site_url('home/course/' . rawurlencode(slugify($top_course['title'])) . '/' . $top_course['id']); ?>" class="has-popover">
                                <div class="course-box rounded shadow-sm bg-white h-100" style="transition: all 0.3s ease;">
                                    <div class="course-image position-relative">
                                        <img src="<?php echo $this->crud_model->get_course_thumbnail_url($top_course['id']); ?>" alt="" class="img-fluid w-100 rounded-top">
                                        <?php if ($top_course['is_free_course'] == 1): ?>
                                            <div class="price-tag position-absolute bg-success text-white py-1 px-3" style="right: 0; top: 20px;">
                                                <span class="fw-bold"><?php echo site_phrase('free'); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div class="price-tag position-absolute bg-dark text-white py-1 px-3" style="right: 0; top: 20px;">
                                                <span class="fw-bold">
                                                    <?php if ($top_course['discount_flag'] == 1) : ?>
                                                        <small class="text-decoration-line-through"><?php echo currency($top_course['price']); ?></small>
                                                        <?php echo currency($top_course['discounted_price']); ?>
                                                    <?php else : ?>
                                                        <?php echo currency($top_course['price']); ?>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="course-details p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="title text-truncate mb-0"><?php echo $top_course['title']; ?></h5>
                                            <div class="rating">
                                                <?php
                                                $total_rating =  $this->crud_model->get_ratings('course', $top_course['id'], true)->row()->rating;
                                                $number_of_ratings = $this->crud_model->get_ratings('course', $top_course['id'])->num_rows();
                                                if ($number_of_ratings > 0) {
                                                    $average_ceil_rating = ceil($total_rating / $number_of_ratings);
                                                } else {
                                                    $average_ceil_rating = 0;
                                                }
                                                ?>
                                                <div class="rating-stars">
                                                    <?php for ($i = 1; $i < 6; $i++) : ?>
                                                        <?php if ($i <= $average_ceil_rating) : ?>
                                                            <i class="fas fa-star text-warning"></i>
                                                        <?php else : ?>
                                                            <i class="far fa-star text-muted"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                    <span class="d-inline-block average-rating align-middle ms-1"><?php echo $average_ceil_rating; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="instructors text-muted small mb-3"><?php echo $top_course['short_description']; ?></p>
                                        
                                        <div class="course-meta d-flex justify-content-between align-items-center">
                                            <div class="course-student-count">
                                                <i class="fas fa-users text-primary"></i>
                                                <span class="ms-1"><?php echo $this->crud_model->enrol_history($top_course['id'])->num_rows() . ' ' . site_phrase('students'); ?></span>
                                            </div>
                                            <?php if ($top_course['course_type'] == 'general') : ?>
                                                <div class="course-duration">
                                                    <i class="far fa-clock text-primary"></i>
                                                    <span class="ms-1">
                                                        <?php
                                                        $total_duration = 0;
                                                        $lessons = $this->crud_model->get_lessons('course', $top_course['id'])->result_array();
                                                        foreach ($lessons as $lesson) {
                                                            if ($lesson['lesson_type'] != "other") {
                                                                $time_array = explode(':', $lesson['duration']);
                                                                $hour_to_seconds = $time_array[0] * 60 * 60;
                                                                $minute_to_seconds = $time_array[1] * 60;
                                                                $seconds = $time_array[2];
                                                                $total_duration += $hour_to_seconds + $minute_to_seconds + $seconds;
                                                            }
                                                        }
                                                        echo gmdate("H:i", $total_duration) . ' ' . site_phrase('hours');
                                                        ?>
                                                    </span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="course-footer p-3 border-top">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="btn-group" role="group">
                                                <?php if (!is_purchased($top_course['id'])) : ?>
                                                    <?php if ($top_course['is_free_course'] == 1) :
                                                        if ($this->session->userdata('user_login') != 1) {
                                                            $url = "#";
                                                        } else {
                                                            $url = site_url('home/get_enrolled_to_free_course/' . $top_course['id']);
                                                        } ?>
                                                        <a href="<?php echo $url; ?>" class="btn btn-primary btn-sm" onclick="handleEnrolledButton()">
                                                            <i class="fas fa-graduation-cap me-1"></i> <?php echo site_phrase('enroll_now'); ?>
                                                        </a>
                                                    <?php else : ?>
                                                        <button type="button" class="btn <?php echo in_array($top_course['id'], $cart_items) ? 'btn-success' : 'btn-outline-primary'; ?> btn-sm add-to-cart-btn" id="<?php echo $top_course['id']; ?>" onclick="handleCartItems(this)">
                                                            <i class="fas <?php echo in_array($top_course['id'], $cart_items) ? 'fa-check' : 'fa-shopping-cart'; ?> me-1"></i>
                                                            <?php echo in_array($top_course['id'], $cart_items) ? site_phrase('added_to_cart') : site_phrase('add_to_cart'); ?>
                                                        </button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <a href="<?php echo site_url('home/my_courses'); ?>" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-check me-1"></i> <?php echo site_phrase('purchased'); ?>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-outline-secondary btn-sm wishlist-btn <?php if ($this->crud_model->is_added_to_wishlist($top_course['id'])) echo 'active'; ?>" title="Add to wishlist" onclick="handleWishList(this)" id="<?php echo $top_course['id']; ?>">
                                                    <i class="fas fa-heart"></i>
                                                </button>
                                            </div>
                                            <a href="<?php echo site_url('home/compare?course-1=' . rawurlencode(slugify($top_course['title'])) . '&&course-id-1=' . $top_course['id']); ?>" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-balance-scale me-1"></i> <?php echo site_phrase('compare'); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="course-carousel-area">
    <div class="container-lg">
        <div class="row">
            <div class="col">
                <h2 class="course-carousel-title"><?php echo site_phrase('top') . ' 10 ' . site_phrase('latest_courses'); ?></h2>

                <!-- Animated page loader -->
                <?php include "animated-page-loader.php"; ?>

                <div class="course-carousel shown-after-loading" style="display: none;">
                    <?php
                    $latest_courses = $this->crud_model->get_latest_10_course();
                    foreach ($latest_courses as $latest_course) : ?>
                        <div class="course-box-wrap">
                            <a href="<?php echo site_url('home/course/' . rawurlencode(slugify($latest_course['title'])) . '/' . $latest_course['id']); ?>" class="has-popover">
                                <div class="course-box">
                                    <div class="course-image">
                                        <img src="<?php echo $this->crud_model->get_course_thumbnail_url($latest_course['id']); ?>" alt="" class="img-fluid">
                                    </div>
                                    <div class="course-details">
                                        <h5 class="title"><?php echo $latest_course['title']; ?></h5>
                                        <p class="instructors">
                                            <?php
                                            if ($latest_course['multi_instructor']) {
                                                $instructor_details = $this->user_model->get_multi_instructor_details_with_csv($latest_course['user_id']);
                                                foreach ($instructor_details as $key => $instructor_detail) {
                                                    echo $instructor_detail['first_name'] . ' ' . $instructor_detail['last_name'];
                                                    echo $key + 1 == count($instructor_details) ? '' : ', ';
                                                }
                                            } else {
                                                $instructor_details = $this->user_model->get_all_user($latest_course['user_id'])->row_array();
                                                echo $instructor_details['first_name'] . ' ' . $instructor_details['last_name'];
                                            }
                                            ?>
                                        </p>
                                        <div class="rating">
                                            <?php
                                            $total_rating =  $this->crud_model->get_ratings('course', $latest_course['id'], true)->row()->rating;
                                            $number_of_ratings = $this->crud_model->get_ratings('course', $latest_course['id'])->num_rows();
                                            if ($number_of_ratings > 0) {
                                                $average_ceil_rating = ceil($total_rating / $number_of_ratings);
                                            } else {
                                                $average_ceil_rating = 0;
                                            }

                                            for ($i = 1; $i < 6; $i++) : ?>
                                                <?php if ($i <= $average_ceil_rating) : ?>
                                                    <i class="fas fa-star filled"></i>
                                                <?php else : ?>
                                                    <i class="fas fa-star"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                            <span class="d-inline-block average-rating"><?php echo $average_ceil_rating; ?></span>
                                        </div>

                                        <div class="d-block">
                                            <p class="text-left text-secondary d-inline-block course-compare" style="font-size: 13px; cursor : pointer; font-weight : 500; color : #4d98ad !important;" redirect_to="<?php echo site_url('home/compare?course-1=' . rawurlencode(slugify($latest_course['title'])) . '&&course-id-1=' . $latest_course['id']); ?>">
                                                <i class="fas fa-balance-scale"></i> <?php echo site_phrase('compare'); ?>
                                            </p>
                                            <?php if ($latest_course['is_free_course'] == 1) : ?>
                                                <p class="price text-right d-inline-block float-right"><?php echo site_phrase('free'); ?></p>
                                            <?php else : ?>
                                                <?php if ($latest_course['discount_flag'] == 1) : ?>
                                                    <p class="price text-right d-inline-block float-right"><small><?php echo currency($latest_course['price']); ?></small><?php echo currency($latest_course['discounted_price']); ?></p>
                                                <?php else : ?>
                                                    <p class="price text-right d-inline-block float-right"><?php echo currency($latest_course['price']); ?></p>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </a>

                            <div class="webui-popover-content">
                                <div class="course-popover-content">
                                    <?php if ($latest_course['last_modified'] == "") : ?>
                                        <div class="last-updated"><?php echo site_phrase('last_updated') . ' ' . date('D, d-M-Y', $latest_course['date_added']); ?></div>
                                    <?php else : ?>
                                        <div class="last-updated"><?php echo site_phrase('last_updated') . ' ' . date('D, d-M-Y', $latest_course['last_modified']); ?></div>
                                    <?php endif; ?>

                                    <div class="course-title">
                                        <a href="<?php echo site_url('home/course/' . rawurlencode(slugify($latest_course['title'])) . '/' . $latest_course['id']); ?>"><?php echo $latest_course['title']; ?></a>
                                    </div>
                                    <div class="course-meta">
                                        <?php if ($latest_course['course_type'] == 'general') : ?>
                                            <span class=""><i class="fas fa-play-circle"></i>
                                                <?php echo $this->crud_model->get_lessons('course', $latest_course['id'])->num_rows() . ' ' . site_phrase('lessons'); ?>
                                            </span>
                                            <span class=""><i class="far fa-clock"></i>
                                                <?php
                                                $total_duration = 0;
                                                $lessons = $this->crud_model->get_lessons('course', $latest_course['id'])->result_array();
                                                foreach ($lessons as $lesson) {
                                                    if ($lesson['lesson_type'] != "other") {
                                                        $time_array = explode(':', $lesson['duration']);
                                                        $hour_to_seconds = $time_array[0] * 60 * 60;
                                                        $minute_to_seconds = $time_array[1] * 60;
                                                        $seconds = $time_array[2];
                                                        $total_duration += $hour_to_seconds + $minute_to_seconds + $seconds;
                                                    }
                                                }
                                                echo gmdate("H:i:s", $total_duration) . ' ' . site_phrase('hours');
                                                ?>
                                            </span>
                                        <?php elseif ($latest_course['course_type'] == 'scorm') : ?>
                                            <span class="badge badge-light"><?= site_phrase('scorm_course'); ?></span>
                                        <?php endif; ?>
                                        <span class=""><i class="fas fa-closed-captioning"></i><?php echo ucfirst($latest_course['language']); ?></span>
                                    </div>
                                    <div class="course-subtitle"><?php echo $latest_course['short_description']; ?></div>
                                    <div class="what-will-learn">
                                        <ul>
                                            <?php
                                            $outcomes = json_decode($latest_course['outcomes']);
                                            foreach ($outcomes as $outcome) : ?>
                                                <li><?php echo $outcome; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="popover-btns">
                                        <?php if (is_purchased($latest_course['id'])) : ?>
                                            <div class="purchased">
                                                <a href="<?php echo site_url('home/my_courses'); ?>"><?php echo site_phrase('already_purchased'); ?></a>
                                            </div>
                                        <?php else : ?>
                                            <?php if ($latest_course['is_free_course'] == 1) :
                                                if ($this->session->userdata('user_login') != 1) {
                                                    $url = "#";
                                                } else {
                                                    $url = site_url('home/get_enrolled_to_free_course/' . $latest_course['id']);
                                                } ?>
                                                <a href="<?php echo $url; ?>" class="btn add-to-cart-btn big-cart-button" onclick="handleEnrolledButton()"><?php echo site_phrase('get_enrolled'); ?></a>
                                            <?php else : ?>
                                                <button type="button" class="btn add-to-cart-btn <?php if (in_array($latest_course['id'], $cart_items)) echo 'addedToCart'; ?> big-cart-button-<?php echo $latest_course['id']; ?>" id="<?php echo $latest_course['id']; ?>" onclick="handleCartItems(this)">
                                                    <?php
                                                    if (in_array($latest_course['id'], $cart_items))
                                                        echo site_phrase('added_to_cart');
                                                    else
                                                        echo site_phrase('add_to_cart');
                                                    ?>
                                                </button>
                                            <?php endif; ?>
                                            <button type="button" class="wishlist-btn <?php if ($this->crud_model->is_added_to_wishlist($latest_course['id'])) echo 'active'; ?>" title="Add to wishlist" onclick="handleWishList(this)" id="<?php echo $latest_course['id']; ?>"><i class="fas fa-heart"></i></button>
                                        <?php endif; ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<script type="text/javascript">
    function handleWishList(elem) {

        $.ajax({
            url: '<?php echo site_url('home/handleWishList'); ?>',
            type: 'POST',
            data: {
                course_id: elem.id
            },
            success: function(response) {
                if (!response) {
                    window.location.replace("<?php echo site_url('login'); ?>");
                } else {
                    if ($(elem).hasClass('active')) {
                        $(elem).removeClass('active')
                    } else {
                        $(elem).addClass('active')
                    }
                    $('#wishlist_items').html(response);
                }
            }
        });
    }

    function handleCartItems(elem) {
        url1 = '<?php echo site_url('home/handleCartItems'); ?>';
        url2 = '<?php echo site_url('home/refreshWishList'); ?>';
        $.ajax({
            url: url1,
            type: 'POST',
            data: {
                course_id: elem.id
            },
            success: function(response) {
                $('#cart_items').html(response);
                if ($(elem).hasClass('addedToCart')) {
                    $('.big-cart-button-' + elem.id).removeClass('addedToCart')
                    $('.big-cart-button-' + elem.id).text("<?php echo site_phrase('add_to_cart'); ?>");
                } else {
                    $('.big-cart-button-' + elem.id).addClass('addedToCart')
                    $('.big-cart-button-' + elem.id).text("<?php echo site_phrase('added_to_cart'); ?>");
                }
                $.ajax({
                    url: url2,
                    type: 'POST',
                    success: function(response) {
                        $('#wishlist_items').html(response);
                    }
                });
            }
        });
    }

    function handleEnrolledButton() {
        $.ajax({
            url: '<?php echo site_url('home/isLoggedIn'); ?>',
            success: function(response) {
                if (!response) {
                    window.location.replace("<?php echo site_url('login'); ?>");
                }
            }
        });
    }

    $(document).ready(function() {
        if (!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            if ($(window).width() >= 840) {
                $('a.has-popover').webuiPopover({
                    trigger: 'hover',
                    animation: 'pop',
                    placement: 'horizontal',
                    delay: {
                        show: 500,
                        hide: null
                    },
                    width: 330
                });
            } else {
                $('a.has-popover').webuiPopover({
                    trigger: 'hover',
                    animation: 'pop',
                    placement: 'vertical',
                    delay: {
                        show: 100,
                        hide: null
                    },
                    width: 335
                });
            }
        }
    });

    $('.course-compare').click(function(e) {
        e.preventDefault()
        var redirect_to = $(this).attr('redirect_to');
        window.location.replace(redirect_to);
    });
</script>

