<form action="<?php echo site_url('admin/sections/'.$param2.'/add'); ?>" method="post">
    <div class="form-group">
        <label for="title"><?php echo get_phrase('title'); ?><span style="color: red;font-size: 1.2em;">*</span></label>
        <input class="form-control" type="text" name="title" id="title"pattern="[0-9A-Za-z\s]+" title="Only letters, numbers & spaces are allowed" required>
        <small class="text-muted"><?php echo get_phrase('provide_a_section_name'); ?></small>
    </div>
    <div class="text-right">
        <button class = "btn btn-success" type="submit" name="button"><?php echo get_phrase('submit'); ?></button>
    </div>
</form>
