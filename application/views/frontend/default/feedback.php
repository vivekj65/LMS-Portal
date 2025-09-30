
<?php $social_links = json_decode($user_details['social_links'], true); ?>
<?php include "profile_menus.php"; ?>

<section class="user-dashboard-area">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="user-dashboard-box">
                    <div class="user-dashboard-sidebar">
                        <div class="user-box">
                            <img src="<?php echo $this->user_model->get_user_image_url($this->session->userdata('user_id')); ?>" alt="" class="img-fluid">
                            <div class="name">
                                <div class="name"><?php echo $user_details['first_name'].' '.$user_details['last_name']; ?></div>
                            </div>
                        </div>
                        <div class="user-dashboard-menu">
                            <ul>
                                <li class="active"><a href="<?php echo site_url('home/profile/user_profile'); ?>"><?php echo site_phrase('profile'); ?></a></li>
                                <li><a href="<?php echo site_url('home/profile/user_credentials'); ?>"><?php echo site_phrase('account'); ?></a></li>
                                <li><a href="<?php echo site_url('home/profile/user_photo'); ?>"><?php echo site_phrase('photo'); ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="user-dashboard-content">
                        <div class="content-title-box">
                            <div class="title"><?php echo site_phrase('Feedback'); ?></div>
                            <div class="subtitle"><?php echo site_phrase('add_your_feedback_to_help_us__improve'); ?>.</div>
                        </div>
                        <!-- <form action="<?php echo site_url('home/update_profile/update_basics'); ?>" method="post"> -->
                            <form action="<?php echo site_url('home/feedback'); ?>" method="post">

                            <div class="content-box">
                                <div class="basic-group">
                                    <div class="form-group">
                                        <label for="FristName"><?php echo site_phrase('basics'); ?>:</label>
					 <input type="text" class="form-control" name = "first_name" id="FristName" placeholder="<?php echo site_phrase('first_name'); ?>" value="<?php echo $user_details['first_name']; ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control" name = "last_name" placeholder="<?php echo site_phrase('last_name'); ?>" value="<?php echo $user_details['last_name']; ?>" readonly>
                                    </div>
                                  
                                <div class="form-group">
                                  <label for="Feedback"><?php echo site_phrase('feedback'); ?>:</label>
                                  <textarea class="form-control" name="feedback" id="Feedback"></textarea>
                                 </div>

                              

                                  <!--  <div class="form-group">
                                  <label for="Instructor"><?php echo site_phrase('instructor'); ?>:</label>
                                   <select class="form-control" name="instructor" id="Instructor"  style="height: 50px;">
                                   <option value="">-- Select Instructor --</option>
                                   <option value="Asutosh Maharana"> Asutosh Maharana</option>
                                    <option value="Bansi Prasad">Bansi Prasad</option>
                                     <option value="Asutosh Maharana">	Asutosh Maharana</option>
                                      <option value="Sonu Das">	Sonu Das</option>
                                         
                                           </select>
                                              </div>  -->


                                             
    <div class="form-group">
    <label for="instructor">Select Instructor:</label>
    <select name="instructor" class="form-control" style="height: 50px;" required>
        <option value="">--Select Instructor--</option>
        <?php foreach($instructors as $instructor): ?>
            <option value="<?php echo $instructor->first_name . ' ' . $instructor->last_name; ?>">
                <?php echo $instructor->first_name . ' ' . $instructor->last_name; ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>


                                              <div class="form-group">
    <label for="Category"><?php echo site_phrase('category'); ?>:</label>
    <select class="form-control" name="category" id="Category" style="height: 50px;">
        <option value="">-- Select Category --</option>
        <option value="Course">Course</option>
       
    </select>
</div>

<div class="form-group">
    <label for="course">Select Training Name:</label>
    <select name="course" class="form-control" style="height: 50px;" required>
        <option value="">--Select Training Name--</option>
        <?php foreach($courses as $course): ?>
            <option value="<?php echo $course->title; ?>"> <!-- Use 'title' as it's the column name -->
                <?php echo $course->title; ?> <!-- Display the course title -->
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="training_start_date">Training Start Date:</label>
        <input type="date" name="training_start_date" class="form-control" id="training_start_date" required>
    </div>

    <div class="form-group col-md-6">
        <label for="training_end_date">Training End Date:</label>
        <input type="date" name="training_end_date" class="form-control" id="training_end_date" required>
    </div>
    
       <div class = "text-center" id="date-error-message" style="color: red; display: none;">End date must be later than the start date.</div>
    
</div>





                               <!-- RATING STAR -->
                                    

 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Star Rating</title>
    <style>
        .rating {
            direction: rtl;
            display: inline-flex;
            font-size: 4em;
            position: relative;
            display: flex;
            justify-content: center;

        }

        .rating input {
            display: none;
        }

        .rating label {
            cursor: pointer;
            color: gray;
            transition: color 0.3s ease;
        }

        .rating input:checked ~ label {
            color: gold;
        }

        .rating input:not(:checked) ~ label:hover,
        .rating input:not(:checked) ~ label:hover ~ label {
            color: gold;
            
        }

        .content-update-box {
         display: flex;             /* Enable Flexbox */
         justify-content: center;   /* Center horizontally */
         align-items: center;       /* Center vertically (optional, depending on the height of the container) */
         height: 100px;             /* Add a fixed height if needed for vertical centering */
        }

       #save-button {
         margin: 0;                 /* Remove any default margin */
       }

       


       

    </style>
</head>
<body>
    <div class="rating">
        <input type="radio" id="star5" name="rating" value="5" />
        <label for="star5" title="5 stars">★</label>
        <input type="radio" id="star4" name="rating" value="4" />
        <label for="star4" title="4 stars">★</label>
        <input type="radio" id="star3" name="rating" value="3" />
        <label for="star3" title="3 stars">★</label>
        <input type="radio" id="star2" name="rating" value="2" />
        <label for="star2" title="2 stars">★</label>
        <input type="radio" id="star1" name="rating" value="1" />
        <label for="star1" title="1 star">★</label>
    </div> 
</body> 

<!-- <style>
.rating {
           direction: rtl;
            display: inline-flex;
            position: relative;
            display: flex;
            justify-content: center;
}

.rating input {
    display: none;
}

.rating label {
    font-size: 3rem;
    cursor: pointer;
    transition: transform 0.2s ease, color 0.2s ease;
     margin-right: 10px;
}

.rating label:hover,
.rating label:hover ~ label {
    transform: scale(1.2);
    color: gold;
}

.rating input:checked ~ label {
    color: gold;
    transform: scale(1.2);
}

.rating input:checked + label:hover,
.rating input:checked + label:hover ~ label,
.rating input:checked ~ label:hover,
.rating input:checked ~ label:hover ~ label {
    color: gold;
    transform: scale(1.2);
}
</style>

<div class="rating">
    <input type="radio" id="star5" name="rating" value="5" />
    <label for="star5" title="Very Happy">😁</label>
    <input type="radio" id="star4" name="rating" value="4" />
    <label for="star4" title="Happy">😊</label>
    <input type="radio" id="star3" name="rating" value="3" />
    <label for="star3" title="Neutral">😐</label>
    <input type="radio" id="star2" name="rating" value="2" />
    <label for="star2" title="Sad">😞</label>
    <input type="radio" id="star1" name="rating" value="1" />
    <label for="star1" title="Very Sad">😢</label>
</div>

 -->



                              </div> 
                            </div>
                            <div class="content-update-box">
                                <button type="submit" class="btn" id = "save-button"><?= site_phrase('save'); ?></button>
                        </form>
                         <script>
    // Function to validate the dates
    function validateDates() {
        var startDate = document.getElementById('training_start_date').value;
        var endDate = document.getElementById('training_end_date').value;

        // Convert to Date objects to compare
        var start = new Date(startDate);
        var end = new Date(endDate);

        // Get elements
        var saveButton = document.getElementById('save-button');
        var errorMessage = document.getElementById('date-error-message');

        // Check if start date is greater than end date
        if (start > end) {
            // Show error message and hide Save button
            errorMessage.style.display = 'block';
            errorMessage.style.textAlign = 'center';  // Center the text inside the error message
            errorMessage.style.marginLeft = 'auto';   // Center the element by applying auto margins
            errorMessage.style.marginRight = 'auto';
            saveButton.style.display = 'none';
        } else {
            // Hide error message and show Save button
            errorMessage.style.display = 'none';
            saveButton.style.display = 'block';
        }
    }

    // Add event listeners to the date fields
    document.getElementById('training_start_date').addEventListener('change', validateDates);
    document.getElementById('training_end_date').addEventListener('change', validateDates);

    // Run the validation on page load to check if the form is pre-filled with invalid dates
    window.onload = validateDates;
</script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

