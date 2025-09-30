<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<div class="row ">

	<div class="col-xl-12">
		<div class="card">
			<div class="card-body">
				<h4 class="page-title"> <i class="mdi mdi-apple-keyboard-command title_icon"></i> <?php echo get_phrase('manage_profile'); ?></h4>
			</div> <!-- end card body-->
		</div> <!-- end card -->
	</div><!-- end col-->
</div>

<div class="row ">
	<div class="col-xl-7">
		<div class="card">
			<div class="card-body">
				<h4 class="header-title mb-3"><?php echo get_phrase('basic_info'); ?></h4>
				<?php
				foreach($edit_data as $row):
					$social_links = json_decode($row['social_links'], true);?>
					<?php echo form_open(site_url('admin/manage_profile/update_profile_info/'.$row['id']) , array('class' => 'form-horizontal form-groups-bordered validate','target'=>'_top' , 'enctype' => 'multipart/form-data'));?>

					<div class="form-group">
						<label><?php echo get_phrase('first_name');?><span style="color: red;font-size: 1.2em;">*</span></label>
						<input type="text" class="form-control" name="first_name" value="<?php echo $row['first_name'];?>" required/>
					</div>

					<div class="form-group">
						<label><?php echo get_phrase('last_name');?><span style="color: red;font-size: 1.2em;">*</span></label>
						<input type="text" class="form-control" name="last_name" value="<?php echo $row['last_name'];?>" required/>
					</div>

					 <div class="form-group">
                                                <label><?php echo get_phrase('department');?></label>
                                                <input type="text" class="form-control" name="department_id" value="<?php echo $row['department_id'];?>" readonly />
                                        </div>

					 <div class="form-group">
                                                <label><?php echo get_phrase('manager');?></label>
                                                <input type="text" class="form-control" name="manager" value="<?php echo $row['manager'];?>" readonly />
                                        </div>

					 <div class="form-group">
                                                <label><?php echo 'Reporting Manager';?></label>
                                                <input type="text" class="form-control" name="reporting_manager" value="<?php echo $row['reporting_manager'];?>" readonly />
                                        </div>


					<div class="form-group">
						<label><?php echo get_phrase('email');?><span style="color: red;font-size: 1.2em;">*</span></label>
						<input type="email" class="form-control" name="email" value="<?php echo $row['email'];?>" required readonly>
					</div>

					<!--<div class="form-group">
						<label><?php echo get_phrase('facebook_link');?></label>
						<input type="text" class="form-control" name="facebook_link" value="<?php echo $social_links['facebook'];?>"/>
					</div>

					<div class="form-group">
						<label><?php echo get_phrase('twitter_link');?></label>
						<input type="text" class="form-control" name="twitter_link" value="<?php echo $social_links['twitter'];?>" />
					</div>

					<div class="form-group">
						<label><?php echo get_phrase('linkedin_link');?></label>
						<input type="text" class="form-control" name="linkedin_link" value="<?php echo $social_links['linkedin'];?>"/>
					</div> -->

					<div class="form-group">
						<label><?php echo get_phrase('a_short_title_about_yourself'); ?></label>
						<textarea rows="5" id="short-title" class="form-control" name="title" placeholder="<?php echo get_phrase('a_short_title_about_yourself'); ?>"><?php echo $row['title']; ?></textarea>
					</div>

					<div class="form-group">
						<label><?php echo get_phrase('biography'); ?></label>
						<textarea rows="5" class="form-control" name="biography" id="biography" placeholder="<?php echo get_phrase('biography'); ?>"><?php echo $row['biography']; ?></textarea>
					</div>


					<div class="form-group">
						<label> <?php echo get_phrase('photo'); ?> <small>(<?php echo get_phrase('the_image_size_should_be_any_square_image'); ?>)</small> </label>
						<div class="d-flex mt-2">
							<div class="">
								<img class = "rounded-circle img-thumbnail" src="<?php echo $this->user_model->get_user_image_url($this->session->userdata('user_id')); ?>" alt="" style="height: 50px; width: 50px;">
							</div>
							<div class="flex-grow-1 pl-2">
								<div class="input-group">
									<div class="custom-file">
										<input type="file" class="custom-file-input" name = "user_image" id="user_image" onchange="changeTitleOfImageUploader(this)" accept="image/*">
										<label class="custom-file-label ellipsis" for=""><?php echo get_phrase('choose_file'); ?></label>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row justify-content-center">
						<button type="submit" class="btn btn-primary"><?php echo get_phrase('update_profile');?></button>
					</div>
				</form>
				<?php
			endforeach;
			?>
		</form>
	</div> <!-- end card body-->
</div> <!-- end card -->
</div>
<div class="col-xl-5">
	<div class="card">
		<div class="card-body">
			<?php foreach($edit_data as $row): ?>
				<?php echo form_open(site_url('admin/manage_profile/change_password/'.$row['id']) , array('class' => 'form-horizontal form-groups-bordered validate','target'=>'_top'));?>
				<div class="form-group">
					<label><?php echo get_phrase('current_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
					<input type="password" class="form-control" name="current_password" value="" required/>
					
				</div> 

				     <!--<div class="form-group">
            <label><?php echo get_phrase('current_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
            <div class="input-group">
                <input type="password" class="form-control" name="current_password" id="current_password" value="" required/>
                <div class="input-group-append">
                    <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('current_password')">
                        <i id="eye_current" class="fa fa-eye"></i>
                    </span>
                </div>
            </div>
        </div> -->
				<div class="form-group">
					<label><?php echo get_phrase('new_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
					<input type="password" class="form-control" name="new_password" value="" required/>
				</div>
				<div class="form-group">
					<label><?php echo get_phrase('confirm_new_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
					<input type="password" class="form-control" name="confirm_password" value="" required/>
				</div> 

                  <!--                <div class="form-group">
            <label><?php echo get_phrase('new_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
            <div class="input-group">
                <input type="password" class="form-control" name="new_password" id="new_password" value="" required/>
                <div class="input-group-append">
                    <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('new_password')">
                        <i id="eye_current" class="fa fa-eye"></i>
                    </span>
                </div>
            </div>
        </div>


                <div class="form-group">
            <label><?php echo get_phrase('confirm_new_password');?><span style="color: red;font-size: 1.2em;">*</span></label>
            <div class="input-group">
                <input type="password" class="form-control" name="confirm_new_password" id="confirm_new_password" value="" required/>
                <div class="input-group-append">
                    <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('confirm_new_password')">
                        <i id="eye_current" class="fa fa-eye"></i>
                    </span>
                </div>
            </div>
        </div> -->


				<div class="row justify-content-center">
					<button type="submit" class="btn btn-info"><?php echo get_phrase('update_password');?></button>
				</div>
			</form>
		<?php endforeach; ?>
	</div>
</div>
</div>
</div>

<script type="text/javascript">
$(document).ready(function () {
	initSummerNote(['#biography']);
});
</script>

<script>
    function togglePassword(fieldId) {
        var passwordField = document.getElementById(fieldId);
        var eyeIcon = document.getElementById('eye_' + fieldId);
        
        // Toggle the type of password field
        if (passwordField.type === "password") {
            passwordField.type = "text";
            // Change the icon to show crossed eye
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = "password";
            // Change the icon back to normal eye
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>

