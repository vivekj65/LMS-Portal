<input type="hidden" name="lesson_type" value="video-url">
<input type="hidden" name="lesson_provider" value="html5">

<div class="form-group">
    <label><?php echo get_phrase('video_url'); ?>( <?php echo get_phrase('for_web_application'); ?> )<span style="color: red;font-size: 1.2em;">*</span></label>
    <input type="text" id = "html5_video_url" name = "html5_video_url" class="form-control" value="<?php echo $lesson_details['video_url']; ?>" placeholder="<?php echo get_phrase('this_video_will_be_shown_on_web_application'); ?>" required>
<div id="error-message" style="color: red; display: none;">
        <?php echo get_phrase('video_url_must_be_of_.mp4_format'); ?>
</div>
</div>

<div class="form-group">
    <label><?php echo get_phrase('duration'); ?>( <?php echo get_phrase('for_web_application'); ?> )</label>
    <input type="text" class="form-control" name="html5_duration" id = "html5_duration" data-show-meridian="false" value="<?php echo $lesson_details['duration']; ?>" style = " background-color: #f5f5f5;cursor: not-allowed;" readOnly>
</div>

<!--<div class="form-group">
    <label><?php echo get_phrase('thumbnail'); ?> <small>(<?php echo get_phrase('the_image_size_should_be'); ?>: 979 x 551)</small> </label>
    <div class="input-group">
        <div class="custom-file">
            <input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" onchange="changeTitleOfImageUploader(this)">
            <label class="custom-file-label" for="thumbnail"><?php echo get_phrase('thumbnail'); ?></label>
        </div>
    </div>
</div> -->

<!-- This portion is for mobile application video lesson -->
<div class="form-group">
    <label for="lesson_provider"><?php echo get_phrase('lesson_provider'); ?>( <?php echo get_phrase('for_mobile_application'); ?> )</label>
    <select class="form-control select2" data-toggle="select2" name="lesson_provider_for_mobile_application" id="lesson_provider_for_mobile_application">
        <option value="html5" <?php if(strtolower($lesson_details['video_type_for_mobile_application']) == 'html5') echo 'selected'; ?>>HTML5</option>
    </select>
</div>

<div class="form-group">
    <label><?php echo get_phrase('video_url'); ?>( <?php echo get_phrase('for_mobile_application'); ?> )</label>
    <input type="text" id = "html5_video_url_for_mobile_application" name = "html5_video_url_for_mobile_application" class="form-control" placeholder="<?php echo get_phrase('only'); ?> HTML5 <?php echo get_phrase('type_video_is_acceptable_for_mobile_application'); ?>" value="<?php echo $lesson_details['video_url_for_mobile_application']; ?>">
<div id="error-message1" style="color: red; display: none;">
        <?php echo get_phrase('video_url_must_be_of_.mp4_format'); ?>
</div>
</div>

<div class="form-group">
    <label><?php echo get_phrase('duration'); ?>( <?php echo get_phrase('for_mobile_application'); ?> )</label>
    <input type="text" class="form-control" name="html5_duration_for_mobile_application" id = "html5_duration_for_mobile_application" data-show-meridian="false" value="<?php echo $lesson_details['duration_for_mobile_application']; ?>" style = " background-color: #f5f5f5;
        cursor: not-allowed;" readOnly>
</div>

<script>
   function isValidVideoUrl(url) {
    // Regular expression to check if URL is an absolute URL with a .mp4 extension
    var mp4Pattern = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,6}(\/[^\s]*)?\.mp4$/i;
    return mp4Pattern.test(url);
}


    // Event listener for form submission
    document.getElementById('lessonForm').addEventListener('submit', function(event) {
        var videoUrl = document.getElementById('html5_video_url').value;
        var videoUrlmobile = document.getElementById('html5_video_url_for_mobile_application').value;
        
        // Prevent form submission if any video URL is invalid
        if (!isValidVideoUrl(videoUrl)) {
            event.preventDefault();
            document.getElementById('error-message').style.display = 'block';
            document.getElementById('addButton').style.display = 'none';
        } 
	 else if (!isValidVideoUrl(videoUrlmobile)) {
            event.preventDefault();
            document.getElementById('error-message1').style.display = 'block';
            document.getElementById('addButton').style.display = 'none';
        } 


 	else {
          
            document.getElementById('addButton').style.display = 'inline';
        }
    });

    // Event listener for web video URL input field
    document.getElementById('html5_video_url').addEventListener('input', function() {
        var videoUrl = document.getElementById('html5_video_url').value;
        
        if (videoUrl === '') {
            // If the field is empty, show the add button
            document.getElementById('addButton').style.display = 'inline';
            document.getElementById('error-message').style.display = 'none';
        } else if (isValidVideoUrl(videoUrl)) {
            // If the URL is valid, show the add button
            document.getElementById('addButton').style.display = 'inline';
            document.getElementById('error-message').style.display = 'none';
        } else {
            // If the URL is invalid, hide the add button and show error message
            document.getElementById('addButton').style.display = 'none';
            document.getElementById('error-message').style.display = 'block';
        }
    });

    // Event listener for mobile video URL input field
    document.getElementById('html5_video_url_for_mobile_application').addEventListener('input', function() {
        var videoUrlmobile = document.getElementById('html5_video_url_for_mobile_application').value;
        
        if (videoUrlmobile === '') {
            // If the field is empty, show the add button
            document.getElementById('addButton').style.display = 'inline';
            document.getElementById('error-message1').style.display = 'none';
        } else if (isValidVideoUrl(videoUrlmobile)) {
            // If the URL is valid, show the add button
            document.getElementById('addButton').style.display = 'inline';
            document.getElementById('error-message1').style.display = 'none';
        } else {
            // If the URL is invalid, hide the add button and show error message
            document.getElementById('addButton').style.display = 'none';
            document.getElementById('error-message1').style.display = 'block';
        }
    });

</script>

