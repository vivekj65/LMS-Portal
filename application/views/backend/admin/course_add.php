<?php
$departments = $this->crud_model->get_department()->result_array();
// print_r($departments);
?>
<div class="row ">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i>
                    <?php echo get_phrase('add_new_course'); ?></h4>
            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div>

<style>
/* Hide the recent color (current color) buttons in Summernote color palette */
.note-color .note-current-color-button {
    display: none !important;
}

/* Optional: Hide the divider line before the palette */
.note-color .note-color-row:first-child {
    display: none !important;
}

.box {
    width: 20px;
}

#video-preview iframe {
    width: 60%;
    height: 150px;
    border: none;
    margin-left: 20px;
    border-radius: 20px;
}

.course-stepper {
    background: #f4f8fb;
    border-radius: 4px;
    padding: 0.5rem 0;
    border: 1px solid #e0e7ef;
}

.course-stepper .nav-link {
    color: #4b5563;
    font-weight: 500;
    border: none;
    background: transparent;
    transition: background 0.2s, color 0.2s;
    position: relative;
}

.course-stepper .nav-link.active,
.course-stepper .nav-link:focus,
.course-stepper .nav-link:hover {
    background: #6c63ff !important;
    /* Your highlight color */
    color: #fff !important;
    border-radius: 0;
}
</style>


<div class="row">
    <div class="col-xl-12">
        <form class="required-form" action="<?php echo site_url('admin/course_actions/add'); ?>" method="post"
            enctype="multipart/form-data">
            <div id="basicwizard">

                <ul class="nav nav-pills nav-justified form-wizard-header">
                    <li class="nav-item">
                        <a href="#basic" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                            <i class="mdi mdi-fountain-pen-tip"></i>
                            <span class="d-none d-sm-inline"><?php echo get_phrase('Course_Details'); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#media" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                            <i class="mdi mdi-library-video"></i>
                            <span class="d-none d-sm-inline"><?php echo get_phrase('Upload_Preview'); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#requirements" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                            <i class="mdi mdi-bell-alert"></i>
                            <span class="d-none d-sm-inline"><?php echo get_phrase('About_Course'); ?></span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="#finish" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                            <i class="mdi mdi-checkbox-marked-circle-outline"></i>
                            <span class="d-none d-sm-inline"><?php echo get_phrase('finish'); ?></span>
                        </a>
                    </li>
                    <li class="w-100 bg-white pb-3">
                        <div class="ajax_loader w-100">
                            <div class="ajax_loaderBar"></div>
                        </div>
                    </li>
                </ul>

                <div class="tab-content b-0 mb-0 m-2">
                    <div class="tab-pane active" id="basic">
                        <div class="row justify-content-center">
                            <!-- <div class="col-xl-11"> -->
                            <div class="card border-0 shadow-sm rounded-lg p-1" style="background: #fafbfc;">
                                <div class="row g-4 align-items-start">
                                    <!-- Thumbnail Upload (course_media_add.php) -->
                                    <div class="col-md-4">
                                        <label
                                            class="form-label fw-semibold"><?php echo get_phrase('Thumbnail Image'); ?>
                                            <span class="text-muted">(<?php echo get_phrase('Required'); ?>
                                                )</span></label>
                                        <div class="thumbnail-upload-box text-center p-0 mb-2">
                                            <?php include 'course_media_add.php'; ?>
                                            <div id="thumbnail-preview-container"
                                                style="display:none; margin-top:15px;">
                                                <img id="thumbnailPreview" src="" alt="Selected Thumbnail"
                                                    style="max-width:100%; max-height:120px; border-radius:8px; border:1px solid #e0e0e0;">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Course Info Fields -->
                                    <div class="col-md-8">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label
                                                    class="form-label fw-semibold"><?php echo get_phrase('Course Title'); ?>
                                                    <span class="text-muted">(<?php echo get_phrase('Required'); ?>
                                                        )</span></label>
                                                <input type="text" class="form-control" name="title" maxlength="100"
                                                    required
                                                    placeholder="<?php echo get_phrase('Enter course title'); ?>">
                                                <div class="text-end small text-muted mt-1">
                                                    <span id="titleCharCount">0</span>/100
                                                </div>
                                            </div>


                                            <!-- Add Instructor Button -->
                                            <div class="col-md-12 mb-3">
                                                <label
                                                    class="font-weight-bold d-block"><?php echo get_phrase('Add Instructor'); ?></label>
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    id="addInstructorBtn">
                                                    <?php echo get_phrase('Add Instructor'); ?>
                                                </button>
                                            </div>

                                            <!-- Instructor Type Selection -->
                                            <div class="col-md-12 mb-3" id="instructorTypeSection"
                                                style="display: none;">
                                                <label
                                                    class="form-label"><?php echo get_phrase('Select Instructor Type'); ?></label><br>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="instructor_type"
                                                        id="regularInstructor" value="regular">
                                                    <label class="form-check-label"
                                                        for="regularInstructor"><?php echo get_phrase('Regular'); ?></label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="instructor_type"
                                                        id="guestInstructor" value="guest">
                                                    <label class="form-check-label"
                                                        for="guestInstructor"><?php echo get_phrase('Guest'); ?></label>
                                                </div>
                                            </div>

                                            <!-- Regular Instructor Select -->
                                            <div class="col-md-12 mb-3" id="regularInstructorSelect"
                                                style="display: none;">
                                                <label
                                                    class="font-weight-bold"><?php echo get_phrase('Choose Instructor(s)'); ?></label>
                                                <select class="select2 form-control select2-multiple"
                                                    data-toggle="select2" id="instructorSelect" multiple="multiple"
                                                    data-placeholder="Choose ..." name="new_instructors[]">
                                                    <?php $instructors = $this->user_model->get_instructor()->result_array(); ?>
                                                    <?php foreach ($instructors as $key => $instructor) : ?>
                                                    <option value="<?php echo html_escape($instructor['id']); ?>">
                                                        <?php echo html_escape($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                                                        (<?php echo html_escape($instructor['email']); ?>)
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <!-- Guest Instructor Input -->
                                            <div class="col-md-12 mb-3" id="guestInstructorInput"
                                                style="display: none;">
                                                <label class="form-label"
                                                    for="guest_instructor_name"><?php echo get_phrase('Guest Instructor Name'); ?></label>
                                                <input type="text" class="form-control" name="guest_instructor_name"
                                                    placeholder="<?php echo get_phrase('Enter guest instructor name'); ?>">
                                            </div>


                                            <div class="col-md-6">
                                                <label class="form-label"><?php echo get_phrase('Category'); ?>
                                                    <span class="text-muted">*</span></label>
                                                <select class="form-control" name="sub_category_id" required>
                                                    <option value="">
                                                        <?php echo get_phrase('Select a category'); ?>
                                                    </option>
                                                    <?php foreach ($categories->result_array() as $category): ?>
                                                    <optgroup label="<?php echo $category['name']; ?>">
                                                        <?php $sub_categories = $this->crud_model->get_sub_categories($category['id']);
                                                            foreach ($sub_categories as $sub_category): ?>
                                                        <option value="<?php echo $sub_category['id']; ?>">
                                                            <?php echo $sub_category['name']; ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </optgroup>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label"><?php echo get_phrase('Department'); ?>
                                                    <span class="text-muted" style='color:red;'>*</span></label>
                                                <select class="form-control" name="dep" required>
                                                    <option value="">
                                                        <?php echo get_phrase('Select Department'); ?>
                                                    </option>
                                                    <?php foreach ($departments as $dept): ?>
                                                    <option value="<?= $dept['deptName'] ?>">
                                                        <?= $dept['deptName'] ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <label class="form-label"><?php echo get_phrase('Course Level'); ?><span class="text-muted">(<?php echo get_phrase('Required'); ?>
                                                )</span>
                                                </label>
                                                <select class="form-control" name="level" required>
                                                    <option value="">
                                                       Select course level
                                                    </option>
                                                    
                                                    <option value="beginner">
                                                        <?php echo get_phrase('Beginner'); ?>
                                                    </option>
                                                    <option value="intermediate">
                                                        <?php echo get_phrase('Intermediate'); ?>
                                                    </option>
                                                    <option value="advanced">
                                                        <?php echo get_phrase('Advanced'); ?>
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-3">
                                                <!-- <div class="form-group row mb-3"> -->
                                                <label class="form-label"
                                                    for="website_keywords"><?php echo get_phrase('meta_keywords'); ?></label>
                                                <div class="col-md-12">
                                                    <input type="text" class="form-control bootstrap-tag-input"
                                                        id="meta_keywords" name="meta_keywords" data-role="tagsinput"
                                                        style="width: 100%;"
                                                        placeholder="<?php echo get_phrase('write_a_keyword_and_then_press_enter_button'); ?>" />
                                                </div>
                                                <!-- </div> -->
                                            </div>
                                        </div>
                                        <!-- <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-outline-secondary">
                                                    <?php echo get_phrase('Back'); ?></button>
                                                <button type="submit" class="btn btn-primary">
                                                    <?php echo get_phrase('Save as Draft'); ?></button>
                                            </div> -->
                                    </div>
                                </div>
                            </div>
                            <!-- </div> end col -->
                        </div> <!-- end row -->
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
                                            <?php foreach ($languages as $language): ?>
                                            <option value="<?php echo $language; ?>">
                                                <?php echo ucfirst($language); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-md-2 col-form-label"
                                        for="requirements"><?php echo get_phrase('requirements'); ?></label>
                                    <div class="col-md-10">
                                        <div id="requirement_area">
                                            <div class="d-flex mt-2">
                                                <div class="flex-grow-1 px-0">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="requirements[]"
                                                            id="requirements"
                                                            placeholder="<?php echo get_phrase('provide_requirements'); ?>">
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <button type="button" class="btn btn-success btn-sm" style=""
                                                        name="button" onclick="appendRequirement()"> <i
                                                            class="fa fa-plus"></i> </button>
                                                </div>
                                            </div>
                                            <div id="blank_requirement_field">
                                                <div class="d-flex mt-2">
                                                    <div class="flex-grow-1 px-0">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control"
                                                                name="requirements[]" id="requirements"
                                                                placeholder="<?php echo get_phrase('provide_requirements'); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="">
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            style="margin-top: 0px;" name="button"
                                                            onclick="removeRequirement(this)"> <i
                                                                class="fa fa-minus"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-3">
                                    <label class="col-md-2 col-form-label"
                                        for="outcomes"><?php echo get_phrase('outcomes'); ?></label>
                                    <div class="col-md-10">
                                        <div id="outcomes_area">
                                            <div class="d-flex mt-2">
                                                <div class="flex-grow-1 px-0">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="outcomes[]"
                                                            id="outcomes"
                                                            placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <button type="button" class="btn btn-success btn-sm" name="button"
                                                        onclick="appendOutcome()"> <i class="fa fa-plus"></i> </button>
                                                </div>
                                            </div>
                                            <div id="blank_outcome_field">
                                                <div class="d-flex mt-2">
                                                    <div class="flex-grow-1 px-0">
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" name="outcomes[]"
                                                                id="outcomes"
                                                                placeholder="<?php echo get_phrase('provide_outcomes'); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="">
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            style="margin-top: 0px;" name="button"
                                                            onclick="removeOutcome(this)"> <i class="fa fa-minus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row mb-3">
                                    <label class="col-md-2 col-form-label"
                                        for="description"><?php echo get_phrase('description'); ?></label>
                                    <div class="col-md-10">
                                        <textarea name="description" id="description" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="tab-pane" id="media">
                        <div class="row">
                            <div class="col-md-12 d-flex">
                                <!-- Left Side: Form Inputs -->
                                <div class="w-50 pe-3">
                                    <!-- Course Overview Provider -->
                                    <div class="form-group mb-3">
                                        <label
                                            for="course_overview_provider"><?php echo get_phrase('course_overview_provider'); ?></label>
                                        <select class="form-control select2" data-toggle="select2"
                                            name="course_overview_provider" id="course_overview_provider">
                                            <option value="youtube"><?php echo get_phrase('youtube'); ?></option>
                                            <option value="vimeo"><?php echo get_phrase('vimeo'); ?></option>
                                            <option value="html5"><?php echo get_phrase('HTML5'); ?></option>
                                        </select>
                                    </div>

                                    <!-- Course Overview URL -->
                                    <div class="form-group mb-3">
                                        <label
                                            for="course_overview_url"><?php echo get_phrase('course_overview_url'); ?></label>
                                        <input type="text" class="form-control" name="course_overview_url"
                                            id="course_overview_url"
                                            placeholder="E.g: https://www.youtube.com/watch?v=oBtf8Yglw2w"
                                            onkeyup="validateUrl(); showPreview();">
                                        <small id="url-error" class="text-danger" style="display:none;">
                                            <?php echo 'Please Enter a Valid URL'; ?>
                                        </small>
                                    </div>
                                </div>

                                <!-- Right Side: Video Preview -->
                                <div class="w-50 ps-3">
                                    <div id="video-preview" style="margin-top:10px; display:none;"></div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane" id="finish">
                        <div class="row">
                            <div class="col-12">
                                <div class="text-center">
                                    <h2 class="mt-0"><i class="mdi mdi-check-all"></i></h2>
                                    <h3 class="mt-0"><?php echo get_phrase("thank_you"); ?> !</h3>

                                    <p class="w-75 mb-2 mx-auto">
                                        <?php echo get_phrase('you_are_just_one_click_away'); ?></p>

                                    <div class="mb-3 mt-3">
                                        <button type="button" id="submit-button" class="btn btn-primary text-center"
                                            onclick="checkRequiredFields()"><?php echo get_phrase('submit'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <ul class="list-inline mb-0 wizard text-center">
                    <li class="previous list-inline-item">
                        <a href="javascript::" class="btn btn-info"> <i class="mdi mdi-arrow-left-bold"></i> </a>
                    </li>
                    <li class="next list-inline-item" id="nextButton">
                        <a href="javascript::" class="btn btn-info"> <i class="mdi mdi-arrow-right-bold"></i> </a>
                    </li>
                </ul>

            </div> <!-- tab-content -->
    </div> <!-- end #progressbarwizard-->
    </form>
</div>
</div> <!-- end row-->
</div> <!-- end card-body-->
</div> <!-- end card-->
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
document.getElementById('addInstructorBtn').addEventListener('click', function() {
    document.getElementById('instructorTypeSection').style.display = 'block';
});

// Listen to instructor type radio selection
document.querySelectorAll('input[name="instructor_type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const selected = this.value;
        if (selected === 'regular') {
            document.getElementById('regularInstructorSelect').style.display = 'block';
            document.getElementById('guestInstructorInput').style.display = 'none';
        } else if (selected === 'guest') {
            document.getElementById('guestInstructorInput').style.display = 'block';
            document.getElementById('regularInstructorSelect').style.display = 'none';
        }
    });
});

$(document).ready(function() {
    $('#instructorSelect').select2({
        maximumSelectionLength: 2,
        width: '100%',
        language: {
            maximumSelected: function(args) {
                return `You can only select ${args.maximum} instructors.`;
            }
        }
    });

});
</script>

<script type="text/javascript">
// ...existing code...
$(document).ready(function() {
    initSummerNote(['#description']); // Remove this line

});
// ...existing code...



var blank_outcome = jQuery('#blank_outcome_field').html();
var blank_requirement = jQuery('#blank_requirement_field').html();
jQuery(document).ready(function() {
    jQuery('#blank_outcome_field').hide();
    jQuery('#blank_requirement_field').hide();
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
                jQuery('#discounted_percentage').text(discountedPercentage.toFixed(2) + '%');

            } else {
                jQuery('#discounted_percentage').text('<?php echo '0%'; ?>');
            }
        }
    }
}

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

function showPreview() {
    var provider = document.getElementById("course_overview_provider").value;
    var url = document.getElementById("course_overview_url").value.trim();
    var previewDiv = document.getElementById("video-preview");

    if (!url) {
        previewDiv.style.display = "none";
        previewDiv.innerHTML = "";
        return;
    }

    let embedHtml = "";

    if (provider === "youtube") {
        // Extract YouTube video ID
        var match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([\w-]{11})/);
        if (match && match[1]) {
            embedHtml =
                `<iframe width="420" height="236" src="https://www.youtube.com/embed/${match[1]}" frameborder="0" allowfullscreen></iframe>`;
        }
    } else if (provider === "vimeo") {
        // Extract Vimeo video ID
        var match = url.match(/vimeo\.com\/(\d+)/);
        if (match && match[1]) {
            embedHtml =
                `<iframe src="https://player.vimeo.com/video/${match[1]}" width="420" height="236" frameborder="0" allowfullscreen></iframe>`;
        }
    } else if (provider === "html5") {
        // Show HTML5 video
        embedHtml = `<video width="420" height="236" controls>
                        <source src="${url}">
                        Your browser does not support the video tag.
                     </video>`;
    }

    if (embedHtml) {
        previewDiv.style.display = "block";
        previewDiv.innerHTML = embedHtml;
    } else {
        previewDiv.style.display = "none";
        previewDiv.innerHTML = "";
    }
}

// Update preview when provider changes
document.getElementById("course_overview_provider").addEventListener("change", showPreview);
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

<style media="screen">
body {
    overflow-x: hidden;
}
</style>

<script>
document.getElementById('submit-button').addEventListener('click', function(e) {
    var requiredFields = document.querySelectorAll('.required-form [required]');
    var missingFields = [];
    requiredFields.forEach(function(field) {
        // For select and input/textarea
        if (!field.value.trim()) {
            var label = document.querySelector('label[for="' + field.id + '"]');
            if (label) {
                missingFields.push(label.innerText.replace('*', '').trim());
            }
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (missingFields.length > 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Please fill all required fields',
            html: 'The following fields are required:<br><ul style="text-align:left;">' +
                missingFields.map(f => `<li>${f}</li>`).join('') +
                '</ul>',
            confirmButtonText: 'OK'
        });
        // Scroll to first missing field
        if (requiredFields[0]) {
            requiredFields[0].scrollIntoView({
                behavior: "smooth",
                block: "center"
            });
        }
        return false;
    }
});
</script>
<style>
.is-invalid {
    border-color: #dc3545 !important;
    background-color: #fff0f0 !important;
}

label.required:after {
    content: " *";
    color: #dc3545;
} 
</style>