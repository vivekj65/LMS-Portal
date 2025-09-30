<?php 
    $query = "SELECT id, email FROM `users` WHERE role_id != 1";
    $res = $this->db->query($query);
    $users = $res->result_array();
    $users_json = json_encode($users); // Convert to JSON for JavaScript
?>

<script type="text/javascript">
function showAjaxModal(url, header) {
    jQuery('#scrollable-modal .modal-body').html(
        '<div style="text-align:center;"><img src="<?php echo base_url().'assets/global/bg-pattern-light.svg'; ?>" /></div>'
        );
    jQuery('#scrollable-modal .modal-title').html('...');
    jQuery('#scrollable-modal').modal('show', {
        backdrop: 'true'
    });

    $.ajax({
        url: url,
        success: function(response) {
            jQuery('#scrollable-modal .modal-body').html(response);
            jQuery('#scrollable-modal .modal-title').html(header);
        }
    });
}

function showLargeModal(url, header) {
    // SHOWING AJAX PRELOADER IMAGE
    jQuery('#large-modal .modal-body').html(
        '<div style="text-align:center;margin-top:200px;"><img src="<?php echo base_url().'assets/global/bg-pattern-light.svg'; ?>" height = "50px" /></div>'
        );
    jQuery('#large-modal .modal-title').html('...');
    // LOADING THE AJAX MODAL
    jQuery('#large-modal').modal('show', {
        backdrop: 'true'
    });

    // SHOW AJAX RESPONSE ON REQUEST SUCCESS
    $.ajax({
        url: url,
        success: function(response) {
            jQuery('#large-modal .modal-body').html(response);
            jQuery('#large-modal .modal-title').html(header);
        }
    });
}



const users = <?php echo $users_json; ?>;

function showSelectModal(header) {
    jQuery('#selectOptionModalLabel').html(header);

    const select = jQuery('#dropdownOptions');
    select.empty();
    select.append('<option value="">-- Select --</option>');
    users.forEach(user => {
        select.append(`<option value="${user.id}">${user.email}</option>`);
    });
    jQuery('#select-option-modal').modal('show');
}

function handleSelectOption() {
    const userId = jQuery('#dropdownOptions').val();
    const courseId = selectedCourseId;
    const startDate = jQuery('#startDate').val();
    const endDate = jQuery('#endDate').val();

    if (!userId || !courseId) {
        alert('Please select a user.');
        return;
    }
    $.ajax({
        url: '<?php echo site_url("admin/share_course"); ?>',
        type: 'POST',
        data: {
            user_id: userId,
            course_id: courseId,
            start_date: startDate,
            end_date: endDate
        },
        success: function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                $('#select-option-modal').modal('hide');
                $.NotificationApp.send("Success!", res.message, "top-right", "rgba(0,0,0,0.2)", "success");
            } else {
                $.NotificationApp.send("Failed!", res.message, "top-right", "rgba(0,0,0,0.2)", "error");
            }
        },
        error: function() {
            $.NotificationApp.send("Error!", "AJAX request failed.", "top-right", "rgba(0,0,0,0.2)", "error");
        }
    });
}

// Call this before showSelectModal so course ID is available globally
let selectedCourseId = null;

function showSelectModal(header, courseId) {
    selectedCourseId = courseId;
    jQuery('#selectOptionModalLabel').html(header);

    const select = jQuery('#dropdownOptions');
    select.empty();
    select.append('<option value="">-- Select --</option>');
    users.forEach(user => {
        select.append(`<option value="${user.id}">${user.email}</option>`);
    });

    jQuery('#select-option-modal').modal('show');
}
</script>

<!-- (Large Modal)-->
<div class="modal fade" id="large-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Large modal</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                ...
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<!-- Scrollable modal -->
<div class="modal fade" id="scrollable-modal" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scrollableModalTitle">Modal title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body ml-2 mr-2">

            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal"><?php echo get_phrase("close"); ?></button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<script type="text/javascript">
function confirm_modal(delete_url) {
    jQuery('#alert-modal').modal('show', {
        backdrop: 'static'
    });
    document.getElementById('update_link').setAttribute('href', delete_url);
}
</script>

<!-- Info Alert Modal -->
<div id="alert-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body p-4">
                <div class="text-center">
                    <i class="dripicons-information h1 text-info"></i>
                    <h4 class="mt-2"><?php echo get_phrase("heads_up"); ?>!</h4>
                    <p class="mt-3"><?php echo get_phrase("are_you_sure"); ?>?</p>
                    <button type="button" class="btn btn-info my-2"
                        data-dismiss="modal"><?php echo get_phrase("cancel"); ?></button>
                    <a href="#" id="update_link" class="btn btn-danger my-2"><?php echo get_phrase("continue"); ?></a>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
function ajax_confirm_modal(delete_url, elem_id) {
    jQuery('#ajax-alert-modal').modal('show', {
        backdrop: 'static'
    });
    $("#appent_link_a").bind("click", function() {
        delete_by_ajax_calling(delete_url, elem_id);
    });
}

function delete_by_ajax_calling(delete_url, elem_id) {
    $.ajax({
        url: delete_url,
        success: function(response) {
            var response = JSON.parse(response);
            if (response.status == 'success') {
                $('#' + elem_id).fadeOut(600);
                $.NotificationApp.send("<?php echo get_phrase('success'); ?>!", response.message,
                    "top-right", "rgba(0,0,0,0.2)", "success");
            } else {
                $.NotificationApp.send("<?php echo get_phrase('oh_snap'); ?>!", response.message,
                    "top-right", "rgba(0,0,0,0.2)", "error");
            }
        }
    });
}
</script>

<!-- Info Alert Modal -->
<div id="ajax-alert-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body p-4">
                <div class="text-center" id="appent_link">
                    <i class="dripicons-information h1 text-info"></i>
                    <h4 class="mt-2"><?php echo get_phrase("heads_up"); ?>!</h4>
                    <p class="mt-3"><?php echo get_phrase("are_you_sure"); ?>?</p>
                    <button type="button" class="btn btn-info my-2"
                        data-dismiss="modal"><?php echo get_phrase("cancel"); ?></button>
                    <a id="appent_link_a" href="javascript:;" class="btn btn-danger my-2"
                        data-dismiss="modal"><?php echo get_phrase("continue"); ?></a>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


<!-- Select Option Modal -->
<div class="modal fade" id="select-option-modal" tabindex="-1" role="dialog" aria-labelledby="selectOptionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="selectOptionModalLabel">Select an Option</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="dropdownOptions">Choose one: </label>
                <select class="form-control" id="dropdownOptions">
                    <option value="">-- Select --</option>
                    <!-- <option value="option1">Option 1</option>
                    <option value="option2">Option 2</option>
                    <option value="option3">Option 3</option> -->
                </select>
                <div class="form-row m-1">
                    <div class="form-group col-md-6">
                        <label for="startDate"><?php echo get_phrase('start_date'); ?>:</label>
                        <input type="date" class="form-control" id="startDate">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="endDate"><?php echo get_phrase('end_date'); ?>:</label>
                        <input type="date" class="form-control" id="endDate">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-dismiss="modal"><?php echo get_phrase("close"); ?></button>
                <button type="button" class="btn btn-primary"
                    onclick="handleSelectOption()"><?php echo get_phrase("submit"); ?></button>
            </div>
        </div>
    </div>
</div>