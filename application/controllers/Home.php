<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        header("Access-Control-Allow-Origin: *"); // Allow all domains (adjust as needed)
        header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type");
        // Your own constructor code
        $this->load->database();
        $this->load->library('session');
        // $this->load->library('stripe');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');

        // CHECK CUSTOM SESSION DATA
        $this->session_data();
    }

    public function index()
    {
        $this->home();
    }

    public function verification_code()
    {
        if (!$this->session->userdata('register_email')) {
            redirect(site_url('home/sign_up'), 'refresh');
        }
        $page_data['page_name'] = "verification_code";
        $page_data['page_title'] = site_phrase('verification_code');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function home()
    {
        $page_data['page_name'] = "home";
        $page_data['page_title'] = site_phrase('home');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function shopping_cart()
    {
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }
        $page_data['page_name'] = "shopping_cart";
        $page_data['page_title'] = site_phrase('shopping_cart');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

     public function view_quiz_response($quiz_id = "") {
        $this->load->model('Quiz_model');
        $user_id = $this->session->userdata('user_id');
        $questions = $this->Quiz_model->get_response_by_quiz_id($user_id, $quiz_id);
       
        if ($questions === false) {
            show_error('No questions found or an error occured.');
        }
    
        $page_data['questions'] = $questions;
        $page_data['page_name'] = "view_quiz_response";
        $page_data['page_title'] =site_url("home/view_quiz_response/" . $quiz_id);
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

  public function courses()
{
    if (!$this->session->userdata('layout')) {
        $this->session->set_userdata('layout', 'list');
    }
    $layout = $this->session->userdata('layout');

    $selected_category_id = "all";
    $selected_price = "all";
    $selected_level = "all";
    $selected_language = "all";
    $selected_rating = "all";

    // Get the category ID from slug if provided
    if (isset($_GET['category']) && !empty($_GET['category']) && $_GET['category'] != "all") {
        $selected_category_id = $this->crud_model->get_category_id($_GET['category']);
    }

    // Other filters (only applied if category is not "all")
    if ($selected_category_id != "all") {
        if (isset($_GET['price']) && !empty($_GET['price'])) {
            $selected_price = $_GET['price'];
        }
        if (isset($_GET['level']) && !empty($_GET['level'])) {
            $selected_level = $_GET['level'];
        }
        if (isset($_GET['language']) && !empty($_GET['language'])) {
            $selected_language = $_GET['language'];
        }
        if (isset($_GET['rating']) && !empty($_GET['rating'])) {
            $selected_rating = $_GET['rating'];
        }
    }

    // Fetch courses
    if ($selected_category_id == "all") {
        // Fetch all courses without applying other filters
        if (!addon_status('scorm_course')) {
            $this->db->where('course_type', 'general');
        }
        $this->db->where('status', 'active');
        $total_rows = $this->db->get('course')->num_rows();

        $config = pagintaion($total_rows, 100);
        $config['base_url'] = site_url('home/courses/');
        $this->pagination->initialize($config);

        if (!addon_status('scorm_course')) {
            $this->db->where('course_type', 'general');
        }
        $this->db->where('status', 'active');
        $page_data['courses'] = $this->db->get('course', $config['per_page'], $this->uri->segment(3))->result_array();
    } else {
        // Apply filters if category is not "all"
        $courses = $this->crud_model->filter_course($selected_category_id, $selected_price, $selected_level, $selected_language, $selected_rating);
        $page_data['courses'] = $courses;
    }

    // Page rendering variables
    $page_data['page_name'] = "courses_page";
    $page_data['page_title'] = site_phrase('courses');
    $page_data['layout'] = $layout;
    $page_data['selected_category_id'] = $selected_category_id;
    $page_data['selected_price'] = $selected_price;
    $page_data['selected_level'] = $selected_level;
    $page_data['selected_language'] = $selected_language;
    $page_data['selected_rating'] = $selected_rating;

    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}


    public function set_layout_to_session()
    {
        $layout = $this->input->post('layout');
        $this->session->set_userdata('layout', $layout);
    }

    public function course($slug = "", $course_id = "")
    {
        $this->access_denied_courses($course_id);
        $page_data['course_id'] = $course_id;
        $page_data['page_name'] = "course_page";
        $page_data['page_title'] = site_phrase('course');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function instructor_page($instructor_id = "")
    {
        $page_data['page_name'] = "instructor_page";
        $page_data['page_title'] = site_phrase('instructor_page');
        $page_data['instructor_id'] = $instructor_id;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function my_courses()
    {
        if ($this->session->userdata('user_login') != true) {
            redirect(site_url('home'), 'refresh');
        }

        $page_data['page_name'] = "my_courses";
        $page_data['page_title'] = site_phrase("my_courses");
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function all_courses()
    {
        if ($this->session->userdata('user_login') != true) {
            redirect(site_url('home'), 'refresh');
        }

        $page_data['page_name'] = "all_courses";
        $page_data['page_title'] = site_phrase("all_courses");
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

     public function quiz_question($quiz_id = "") {
        $this->load->model('Quiz_model');
        $user_id = $this->session->userdata('user_id');
        $questions = $this->Quiz_model->get_questions_by_quiz_id($user_id, $quiz_id);
    
        if ($questions === false) {
            show_error('No questions found or an error occurred.');
        }
    
        $user_email = $this->db->select('email')->from('users')->where('id', $user_id)->get()->row()->email;
        $is_apmosys_user = strpos($user_email, '@apmosys.com') !== false;
    	$quiz_description = !empty($questions[0]['instruction']) ? $questions[0]['instruction'] : '';
        $timer = !empty($questions[0]['timer']) ? $questions[0]['timer'] : '';   
	$page_data['questions'] = $questions;
        $page_data['is_apmosys_user'] = $is_apmosys_user;
	$page_data['quiz_description'] = $quiz_description; 
	$page_data['timer'] = $timer; 
	$page_data['user_id'] = $user_id;
	$page_data['quiz_id'] = $quiz_id;
        $page_data['page_name'] = "quiz_question";
        $page_data['page_title'] = site_url("home/quiz_question/" . $quiz_id);
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }
    
       public function external_quiz_question($quiz_id = "") {
        $this->load->model('Quiz_model');
        $user_id = $this->session->userdata('user_id');
       
        $questions = $this->Quiz_model->get_questions_by_quiz_id($user_id, $quiz_id);
    
        if ($questions === false) {
            show_error('No questions found or an error occurred.');
        }
    
        $user_email = $this->db->select('email')->from('users')->where('id', $user_id)->get()->row()->email;
        $is_apmosys_user = strpos($user_email, '@apmosys.com') !== false;
    
        $page_data['questions'] = $questions;
        $page_data['is_apmosys_user'] = $is_apmosys_user;
        $page_data['page_name'] = "external_quiz_question";
        $page_data['page_title'] = site_url("home/external_quiz_question/" . $quiz_id);
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function register_user() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $quiz_id = $data['quiz_id'];
        
        $college_id = $data['college_id'];
	    $first_name = $data['first_name'];
        $last_name = $data['last_name'];
        $email = $data['email'];
        $university = $data['university'];
        
        $this->db->where('college_id', $college_id);
        $existing_user = $this->db->get('users');
        
        if ($existing_user->num_rows() > 0) {
           
            $user_id = $existing_user->row()->id;
    
            $this->db->where('user_id', $user_id);
            $this->db->where('quiz_id', $quiz_id);
            $query = $this->db->get('quiz_enrol');
    
            if ($query->num_rows() > 0) {
                echo json_encode(['status' => 'error', 'message' => 'Already Attempted for quiz_id ' . $quiz_id]);
                return;
            }
        } else {
            
            $default_password = 'defaultPassword123'; 
            $password = sha1($default_password);
            
            $user_data = [
                'college_id' => $college_id,
		        'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'university' => $university,
                'password' => $password,
                'status' => 1,
		        'role_id' => 2,
            ];
    
            $this->db->insert('users', $user_data);
            $user_id = $this->db->insert_id();
        }
    
        $enrollment_data = [
            'user_id' => $user_id,
            'quiz_id' => $quiz_id, 
        ];
    
        $this->db->insert('quiz_enrol', $enrollment_data);
    
        $this->session->set_userdata('user_id', $user_id);
        $this->session->set_userdata('name', $first_name . ' ' . $last_name);
        $this->session->set_userdata('user_login', '1');
        
        $redirect_url = site_url('home/external_quiz_question') . '?user_id=' . $user_id . '&name=' . urlencode($first_name . ' ' . $last_name);
        echo json_encode(['status' => 'success', 'redirect_url' => $redirect_url]);
    }
     
      
     public function my_quizzes() {
         
        $this->load->model('Quiz_model');
        $user_id = $this->session->userdata('user_id');
        $page_data['quizzes'] = $this->Quiz_model->get_user_quizzes($user_id);
        $page_data['page_name'] = "my_quizzes";
        $page_data['page_title'] = site_phrase("my_quizzes");
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

      public function my_unenrolled_quizzes() {
        $this->load->model('Quiz_model');
        $user_id = $this->session->userdata('user_id');
        $page_data['quizzes'] = $this->Quiz_model->get_unenrolled_quizzes($user_id);
        $page_data['page_name'] = "my_unenrolled_quizzes";
        $page_data['page_title'] = site_phrase("my_unenrolled_quizzes");
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }
    
     public function enroll() {
        $this->load->model('Quiz_model');
        $userId = $this->session->userdata('user_id');
        $quizId = $this->input->post('quiz_id');
    
        log_message('info', 'User ID: ' . $userId . ' Quiz ID: ' . $quizId); 
    
        if ($userId && $quizId) {
            
            $quiz = $this->Quiz_model->get_quiz($quizId);  
            if ($this->Quiz_model->enroll_user($userId, $quizId)) {
               redirect('home/my_quizzes');
            } else {
                $this->session->set_flashdata('message', 'Enrollment failed for quiz "' . $quiz->title . '".');
                $this->session->set_flashdata('message_type', 'error');
                redirect('home/my_quizzes');
            }
        } else {
            $this->session->set_flashdata('message', 'Invalid data.');
            $this->session->set_flashdata('message_type', 'error');
            redirect('home/my_quizzes');
        }
    }
    
      public function quiz_submit() {
        $this->load->model('Quiz_model');
        
        $user_id = $this->session->userdata('user_id');
        $referring_url = $this->input->post('referring_url');
        $parsed_url = parse_url($referring_url);
        $path = $parsed_url['path'];
        $segments = explode('/', trim($path, '/'));
        $quiz_id = (int)end($segments);
        $comp_progress = $this->input->post('comp_progress');  
        $quiz_name = $this->Quiz_model->get_quiz_name_by_id($quiz_id);
        
        $answers = [];
        foreach ($this->input->post() as $key => $value) {
            if (strpos($key, 'your_answer_') === 0) {
                $answers[] = $value;
            }
        }
        $csv_answers = implode('/ ', $answers);
        if (isset($comp_progress) && $comp_progress >= 0 && $comp_progress <= 100) {
            $updateStatus = $this->Quiz_model->update_completion_progress($quiz_id, $user_id, $comp_progress,$csv_answers);
            if ($updateStatus) {
                $this->session->set_flashdata('quiz_success', '"' . $quiz_name . '" Quiz Response Submitted Successfully.');
		redirect(site_url('home/my_quizzes'), 'refresh'); 
            }  
        }  
    }

      public function survey_question($survey_id = "") {
         
        $this->load->model('Survey_model');
        $user_id = $this->session->userdata('user_id');
        $questions = $this->Survey_model->get_questions_by_survey_id($user_id, $survey_id);

        if ($questions === false) {
            show_error('No questions found or an error occured.');
        }
    
        $page_data['questions'] = $questions;
        $page_data['page_name'] = "survey_question";
        $page_data['page_title'] =site_url("home/survey_question/" . $survey_id);
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    } 

   public function my_surveys() {
        
        $this->load->model('Survey_model');
        $user_id = $this->session->userdata('user_id');
        $page_data['surveys'] = $this->Survey_model->get_user_surveys($user_id);
        $page_data['page_name'] = "my_surveys";
        $page_data['page_title'] = site_phrase("my_surveys");
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }


      // application/controllers/YourController.php
public function my_forms(): void {
    $this->load->model('Form_model');

    $page_data['forms'] = $this->Form_model->get_all_form_enrols(); // <-- You missed this!
    $page_data['page_name'] = "my_forms";
    $page_data['page_title'] = site_phrase("my_forms");
    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}

    public function survey_submit() {
        $this->load->model('Survey_model');
        $user_id = $this->session->userdata('user_id');
        $referring_url = $this->input->post('referring_url');
        $parsed_url = parse_url($referring_url);
        $path = $parsed_url['path'];
        $segments = explode('/', trim($path, '/'));
        $survey_id = (int)end($segments);
        $survey_name = $this->Survey_model->get_survey_name_by_id($survey_id);
        $user_response = $this->input->post('responses');
        if (is_array($user_response)) {
          $question_ids = array_keys($user_response);  
          $question_id_string = implode('/', $question_ids);  
          $response_string = implode('/', $user_response);
          $updateResponse = $this->Survey_model->update_completion_progress($survey_id, $user_id, $response_string, $question_id_string);
          if($updateResponse) {
             $this->session->set_flashdata('survey_success', '"' . $survey_name . '" Survey Response Submitted Successfully.');
             redirect(site_url('home/my_surveys'), 'refresh'); 
          }
        }
    }

   
   
    public function my_messages($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('user_login') != true) {
            redirect(site_url('home'), 'refresh');
        }
        if ($param1 == 'read_message') {
            $page_data['message_thread_code'] = $param2;
        } elseif ($param1 == 'send_new') {
            $message_thread_code = $this->crud_model->send_new_private_message();
            $this->session->set_flashdata('flash_message', site_phrase('message_sent'));
            redirect(site_url('home/my_messages/read_message/' . $message_thread_code), 'refresh');
        } elseif ($param1 == 'send_reply') {
            $this->crud_model->send_reply_message($param2); //$param2 = message_thread_code
            $this->session->set_flashdata('flash_message', site_phrase('message_sent'));
            redirect(site_url('home/my_messages/read_message/' . $param2), 'refresh');
        }
        $page_data['page_name'] = "my_messages";
        $page_data['page_title'] = site_phrase('my_messages');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function my_notifications()
    {
        $page_data['page_name'] = "my_notifications";
        $page_data['page_title'] = site_phrase('my_notifications');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function my_wishlist()
    {
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }
        $my_courses = $this->crud_model->get_courses_by_wishlists();
        $page_data['my_courses'] = $my_courses;
        $page_data['page_name'] = "my_wishlist";
        $page_data['page_title'] = site_phrase('my_wishlist');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function purchase_history()
    {
        if ($this->session->userdata('user_login') != true) {
            redirect(site_url('home'), 'refresh');
        }

        $total_rows = $this->crud_model->purchase_history($this->session->userdata('user_id'))->num_rows();
        $config = array();
        $config = pagintaion($total_rows, 10);
        $config['base_url']  = site_url('home/purchase_history');
        $this->pagination->initialize($config);
        $page_data['per_page']   = $config['per_page'];

        if (addon_status('offline_payment') == 1) :
            $this->load->model('addons/offline_payment_model');
            $page_data['pending_offline_payment_history'] = $this->offline_payment_model->pending_offline_payment($this->session->userdata('user_id'))->result_array();
        endif;

        $page_data['page_name']  = "purchase_history";
        $page_data['page_title'] = site_phrase('purchase_history');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

       // it's feedback controller
public function feedback()
{
    // Ensure the user is logged in (optional)
    if ($this->session->userdata('user_login') != true) {
        redirect(site_url('home'), 'refresh');
    }

    // Load the User_model to access the get_instructors method
    $this->load->model('User_model');

    // Get the list of instructors and pass it to the view
    $page_data['instructors'] = $this->User_model->get_instructors();
    $page_data['courses'] = $this->User_model->get_courses();

    // Check if the form was submitted
    if ($this->input->server('REQUEST_METHOD') === 'POST') {
        // Load the database library if not already loaded
        $this->load->database();

        // Retrieve form data
        $data = array(
            'first_name' => $this->input->post('first_name'),
            'last_name' => $this->input->post('last_name'),
            'feedback' => $this->input->post('feedback'),
            'instructor' => $this->input->post('instructor'),
            'category' => $this->input->post('category'),
            'course' => $this->input->post('course'),
            'training_start_date' => $this->input->post('training_start_date'), 
            'training_end_date' => $this->input->post('training_end_date'),
            'rating' => $this->input->post('rating'),
        );

        // Insert the data into the feedback table
        $this->db->insert('feedback', $data);

          $this->session->set_flashdata('flash_message', site_phrase('Thank You! Your Feedback Submitted Successfully'));

        // Redirect to a success page or show a success message
        redirect(site_url('home/feedback'), 'refresh');
    }

    // Set the page name and title for the feedback page
    $page_data['page_name'] = "feedback";
    $page_data['page_title'] = site_phrase("Feedback");

    // Load the feedback view file and pass the instructors list
    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}



    public function profile($param1 = "")
    {
        if ($this->session->userdata('user_login') != true) {
            redirect(site_url('home'), 'refresh');
        }

        if ($param1 == 'user_profile') {
            $page_data['page_name'] = "user_profile";
            $page_data['page_title'] = site_phrase('user_profile');
        } elseif ($param1 == 'user_credentials') {
            $page_data['page_name'] = "user_credentials";
            $page_data['page_title'] = site_phrase('credentials');
        } elseif ($param1 == 'user_photo') {
            $page_data['page_name'] = "update_user_photo";
            $page_data['page_title'] = site_phrase('update_user_photo');
        }
        $page_data['user_details'] = $this->user_model->get_user($this->session->userdata('user_id'));
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function update_profile($param1 = "")
    {
        if ($param1 == 'update_basics') {
            $this->user_model->edit_user($this->session->userdata('user_id'));
            redirect(site_url('home/profile/user_profile'), 'refresh');
        } elseif ($param1 == "update_credentials") {
            $this->user_model->update_account_settings($this->session->userdata('user_id'));
            redirect(site_url('home/profile/user_credentials'), 'refresh');
        } elseif ($param1 == "update_photo") {
            if (isset($_FILES['user_image']) && $_FILES['user_image']['name'] != "") {
                unlink('uploads/user_image/' . $this->db->get_where('users', array('id' => $this->session->userdata('user_id')))->row('image') . '.jpg');
                $data['image'] = md5(rand(10000, 10000000));
                $this->db->where('id', $this->session->userdata('user_id'));
                $this->db->update('users', $data);
                $this->user_model->upload_user_image($data['image']);
            }
            $this->session->set_flashdata('flash_message', site_phrase('updated_successfully'));
            redirect(site_url('home/profile/user_photo'), 'refresh');
        }
    }

    public function handleWishList($return_number = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            echo false;
        } else {
            if (isset($_POST['course_id'])) {
                $course_id = $this->input->post('course_id');
                $this->crud_model->handleWishList($course_id);
            }
            if ($return_number == 'true') {
                echo sizeof($this->crud_model->getWishLists());
            } else {
                $this->load->view('frontend/' . get_frontend_settings('theme') . '/wishlist_items');
            }
        }
    }
    public function handleCartItems($return_number = "")
    {
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }

        $course_id = $this->input->post('course_id');
        $previous_cart_items = $this->session->userdata('cart_items');
        if (in_array($course_id, $previous_cart_items)) {
            $key = array_search($course_id, $previous_cart_items);
            unset($previous_cart_items[$key]);
        } else {
            array_push($previous_cart_items, $course_id);
        }

        $this->session->set_userdata('cart_items', $previous_cart_items);
        if ($return_number == 'true') {
            echo sizeof($previous_cart_items);
        } else {
            $this->load->view('frontend/' . get_frontend_settings('theme') . '/cart_items');
        }
    }

    public function handleCartItemForBuyNowButton()
    {
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }

        $course_id = $this->input->post('course_id');
        $previous_cart_items = $this->session->userdata('cart_items');
        if (!in_array($course_id, $previous_cart_items)) {
            array_push($previous_cart_items, $course_id);
        }
        $this->session->set_userdata('cart_items', $previous_cart_items);
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/cart_items');
    }

    public function refreshWishList()
    {
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/wishlist_items');
    }

    public function refreshShoppingCart()
    {
        $page_data['coupon_code'] = $this->input->post('couponCode');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/shopping_cart_inner_view', $page_data);
    }

    public function isLoggedIn()
    {
        if ($this->session->userdata('user_login') == 1)
            echo true;
        else
            echo false;
    }

    //choose payment gateway
    public function payment()
    {
        if ($this->session->userdata('user_login') != 1)
            redirect('login', 'refresh');

        $page_data['total_price_of_checking_out'] = $this->session->userdata('total_price_of_checking_out');
        $page_data['page_title'] = site_phrase("payment_gateway");
        $this->load->view('payment/index', $page_data);
    }

    // SHOW PAYPAL CHECKOUT PAGE
    public function paypal_checkout($payment_request = "only_for_mobile")
    {
        if ($this->session->userdata('user_login') != 1 && $payment_request != 'true')
            redirect('home', 'refresh');

        //checking price
        if ($this->session->userdata('total_price_of_checking_out') == $this->input->post('total_price_of_checking_out')) :
            $total_price_of_checking_out = $this->input->post('total_price_of_checking_out');
        else :
            $total_price_of_checking_out = $this->session->userdata('total_price_of_checking_out');
        endif;
        $page_data['payment_request'] = $payment_request;
        $page_data['user_details']    = $this->user_model->get_user($this->session->userdata('user_id'))->row_array();
        $page_data['amount_to_pay']   = $total_price_of_checking_out;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/paypal_checkout', $page_data);
    }

    // PAYPAL CHECKOUT ACTIONS
    public function paypal_payment($user_id = "", $amount_paid = "", $paymentID = "", $paymentToken = "", $payerID = "", $payment_request_mobile = "")
    {
        $paypal_keys = get_settings('paypal');
        $paypal = json_decode($paypal_keys);

        if ($paypal[0]->mode == 'sandbox') {
            $paypalClientID = $paypal[0]->sandbox_client_id;
            $paypalSecret   = $paypal[0]->sandbox_secret_key;
        } else {
            $paypalClientID = $paypal[0]->production_client_id;
            $paypalSecret   = $paypal[0]->production_secret_key;
        }

        //THIS IS HOW I CHECKED THE PAYPAL PAYMENT STATUS
        $status = $this->payment_model->paypal_payment($paymentID, $paymentToken, $payerID, $paypalClientID, $paypalSecret);
        if (!$status) {
            $this->session->set_flashdata('error_message', site_phrase('an_error_occurred_during_payment'));
            redirect('home/shopping_cart', 'refresh');
        }
        $this->crud_model->enrol_student($user_id);
        $this->crud_model->course_purchase($user_id, 'paypal', $amount_paid);
        $this->email_model->course_purchase_notification($user_id, 'paypal', $amount_paid);
        $this->session->set_flashdata('flash_message', site_phrase('payment_successfully_done'));
        if ($payment_request_mobile == 'true') :
            $course_id = $this->session->userdata('cart_items');
            redirect('home/payment_success_mobile/' . $course_id[0] . '/' . $user_id . '/paid', 'refresh');
        else :
            $this->session->set_userdata('cart_items', array());
            redirect('home/my_courses', 'refresh');
        endif;
    }

    // SHOW STRIPE CHECKOUT PAGE
    public function stripe_checkout($payment_request = "only_for_mobile")
    {
        if ($this->session->userdata('user_login') != 1 && $payment_request != 'true')
            redirect('home', 'refresh');

        //checking price
        $total_price_of_checking_out = $this->session->userdata('total_price_of_checking_out');
        $page_data['payment_request'] = $payment_request;
        $page_data['user_details']    = $this->user_model->get_user($this->session->userdata('user_id'))->row_array();
        $page_data['amount_to_pay']   = $total_price_of_checking_out;
        $this->load->view('payment/stripe/stripe_checkout', $page_data);
    }

    // STRIPE CHECKOUT ACTIONS
    public function stripe_payment($user_id = "", $payment_request_mobile = "", $session_id = "")
    {
        //THIS IS HOW I CHECKED THE STRIPE PAYMENT STATUS
        $response = $this->payment_model->stripe_payment($user_id, $session_id);

        if ($response['payment_status'] === 'succeeded') {
            // STUDENT ENROLMENT OPERATIONS AFTER A SUCCESSFUL PAYMENT
            $check_duplicate = $this->crud_model->check_duplicate_payment_for_stripe($response['transaction_id'], $session_id);
            if ($check_duplicate == false) :
                $this->crud_model->enrol_student($user_id);
                $this->crud_model->course_purchase($user_id, 'stripe', $response['paid_amount'], $response['transaction_id'], $session_id);
                $this->email_model->course_purchase_notification($user_id, 'stripe', $response['paid_amount']);
            else :
                //duplicate payment
                $this->session->set_flashdata('error_message', site_phrase('session_time_out'));
                redirect('home/shopping_cart', 'refresh');
            endif;

            if ($payment_request_mobile == 'true') :
                $course_id = $this->session->userdata('cart_items');
                $this->session->set_flashdata('flash_message', site_phrase('payment_successfully_done'));
                redirect('home/payment_success_mobile/' . $course_id[0] . '/' . $user_id . '/paid', 'refresh');
            else :
                $this->session->set_userdata('cart_items', array());
                $this->session->set_flashdata('flash_message', site_phrase('payment_successfully_done'));
                redirect('home/my_courses', 'refresh');
            endif;
        } else {
            if ($payment_request_mobile == 'true') :
                $course_id = $this->session->userdata('cart_items');
                $this->session->set_flashdata('flash_message', $response['status_msg']);
                redirect('home/payment_success_mobile/' . $course_id[0] . '/' . $user_id . '/error', 'refresh');
            else :
                $this->session->set_flashdata('error_message', $response['status_msg']);
                redirect('home/shopping_cart', 'refresh');
            endif;
        }
    }


    public function lesson($slug = "", $course_id = "", $lesson_id = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            if ($this->session->userdata('admin_login') != 1) {
                redirect('home', 'refresh');
            }
        }

        $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();

        if ($course_details['course_type'] == 'general') {
            $sections = $this->crud_model->get_section('course', $course_id);
            if ($sections->num_rows() > 0) {
                $page_data['sections'] = $sections->result_array();
                if ($lesson_id == "") {
                    $default_section = $sections->row_array();
                    $page_data['section_id'] = $default_section['id'];
                    $lessons = $this->crud_model->get_lessons('section', $default_section['id']);
                    if ($lessons->num_rows() > 0) {
                        $default_lesson = $lessons->row_array();
                        $lesson_id = $default_lesson['id'];
                        $page_data['lesson_id']  = $default_lesson['id'];
                    }
                } else {
                    $page_data['lesson_id']  = $lesson_id;
                    $section_id = $this->db->get_where('lesson', array('id' => $lesson_id))->row()->section_id;
                    $page_data['section_id'] = $section_id;
                }
            } else {
                $page_data['sections'] = array();
            }
        } else if ($course_details['course_type'] == 'scorm') {
            $this->load->model('addons/scorm_model');
            $scorm_course_data = $this->scorm_model->get_scorm_curriculum_by_course_id($course_id);
            $page_data['scorm_curriculum'] = $scorm_course_data->row_array();
        }

        // Check if the lesson contained course is purchased by the user
        if (isset($page_data['lesson_id']) && $page_data['lesson_id'] > 0 && $course_details['course_type'] == 'general') {
            if ($this->session->userdata('role_id') != 1 && $course_details['user_id'] != $this->session->userdata('user_id')) {
                if (!is_purchased($course_id)) {
                    redirect(site_url('home/course/' . slugify($course_details['title']) . '/' . $course_details['id']), 'refresh');
                }
            }
        } else if ($course_details['course_type'] == 'scorm' && $scorm_course_data->num_rows() > 0) {
            if ($this->session->userdata('role_id') != 1 && $course_details['user_id'] != $this->session->userdata('user_id')) {
                if (!is_purchased($course_id)) {
                    redirect(site_url('home/course/' . slugify($course_details['title']) . '/' . $course_details['id']), 'refresh');
                }
            }
        } else {
            if (!is_purchased($course_id)) {
                redirect(site_url('home/course/' . slugify($course_details['title']) . '/' . $course_details['id']), 'refresh');
            }
        }


        $page_data['course_details']  = $course_details;
        $page_data['course_id']  = $course_id;
        $page_data['page_name']  = 'lessons';
        $page_data['page_title'] = $course_details['title'];
        $this->load->view('lessons/index', $page_data);
    }

    public function my_courses_by_category()
    {
        $category_id = $this->input->post('category_id');
        $course_details = $this->crud_model->get_my_courses_by_category_id($category_id)->result_array();
        $page_data['my_courses'] = $course_details;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/reload_my_courses', $page_data);
    }

    public function search($search_string = "")
    {
        if (isset($_GET['query']) && !empty($_GET['query'])) {
            $search_string = $_GET['query'];
            $page_data['courses'] = $this->crud_model->get_courses_by_search_string($search_string)->result_array();
        } else {
            $this->session->set_flashdata('error_message', site_phrase('no_search_value_found'));
            redirect(site_url(), 'refresh');
        }

        if (!$this->session->userdata('layout')) {
            $this->session->set_userdata('layout', 'list');
        }
        $page_data['layout']     = $this->session->userdata('layout');
        $page_data['page_name'] = 'courses_page';
        $page_data['search_string'] = $search_string;
        $page_data['page_title'] = site_phrase('search_results');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }
    public function my_courses_by_search_string()
    {
        $search_string = $this->input->post('search_string');
        $course_details = $this->crud_model->get_my_courses_by_search_string($search_string)->result_array();
        $page_data['my_courses'] = $course_details;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/reload_my_courses', $page_data);
    }

    public function get_my_wishlists_by_search_string()
    {
        $search_string = $this->input->post('search_string');
        $course_details = $this->crud_model->get_courses_of_wishlists_by_search_string($search_string);
        $page_data['my_courses'] = $course_details;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/reload_my_wishlists', $page_data);
    }

    public function reload_my_wishlists()
    {
        $my_courses = $this->crud_model->get_courses_by_wishlists();
        $page_data['my_courses'] = $my_courses;
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/reload_my_wishlists', $page_data);
    }

    public function get_course_details()
    {
        $course_id = $this->input->post('course_id');
        $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();
        echo $course_details['title'];
    }

    public function rate_course()
    {
        $data['review'] = $this->input->post('review');
        $data['ratable_id'] = $this->input->post('course_id');
        $data['ratable_type'] = 'course';
        $data['rating'] = $this->input->post('starRating');
        $data['date_added'] = strtotime(date('D, d-M-Y'));
        $data['user_id'] = $this->session->userdata('user_id');
        $this->crud_model->rate($data);
    }

    public function about_us()
    {
        $page_data['page_name'] = 'about_us';
        $page_data['page_title'] = site_phrase('about_us');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function terms_and_condition()
    {
        $page_data['page_name'] = 'terms_and_condition';
        $page_data['page_title'] = site_phrase('terms_and_condition');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function privacy_policy()
    {
        $page_data['page_name'] = 'privacy_policy';
        $page_data['page_title'] = site_phrase('privacy_policy');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }
    public function cookie_policy()
    {
        $page_data['page_name'] = 'cookie_policy';
        $page_data['page_title'] = site_phrase('cookie_policy');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }


    // Version 1.1
    public function dashboard($param1 = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }

        if ($param1 == "") {
            $page_data['type'] = 'active';
        } else {
            $page_data['type'] = $param1;
        }

        $page_data['page_name']  = 'instructor_dashboard';
        $page_data['page_title'] = site_phrase('instructor_dashboard');
        $page_data['user_id']    = $this->session->userdata('user_id');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function create_course()
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }

        $page_data['page_name'] = 'create_course';
        $page_data['page_title'] = site_phrase('create_course');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function edit_course($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }

        if ($param2 == "") {
            $page_data['type']   = 'edit_course';
        } else {
            $page_data['type']   = $param2;
        }
        $page_data['page_name']  = 'manage_course_details';
        $page_data['course_id']  = $param1;
        $page_data['page_title'] = site_phrase('edit_course');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function course_action($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }

        if ($param1 == 'create') {
            if (isset($_POST['create_course'])) {
                $this->crud_model->add_course();
                redirect(site_url('home/create_course'), 'refresh');
            } else {
                $this->crud_model->add_course('save_to_draft');
                redirect(site_url('home/create_course'), 'refresh');
            }
        } elseif ($param1 == 'edit') {
            if (isset($_POST['publish'])) {
                $this->crud_model->update_course($param2, 'publish');
                redirect(site_url('home/dashboard'), 'refresh');
            } else {
                $this->crud_model->update_course($param2, 'save_to_draft');
                redirect(site_url('home/dashboard'), 'refresh');
            }
        }
    }


    public function sections($action = "", $course_id = "", $section_id = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }

        if ($action == "add") {
            $this->crud_model->add_section($course_id);
        } elseif ($action == "edit") {
            $this->crud_model->edit_section($section_id);
        } elseif ($action == "delete") {
            $this->crud_model->delete_section($course_id, $section_id);
            $this->session->set_flashdata('flash_message', site_phrase('section_deleted'));
            redirect(site_url("home/edit_course/$course_id/manage_section"), 'refresh');
        } elseif ($action == "serialize_section") {
            $container = array();
            $serialization = json_decode($this->input->post('updatedSerialization'));
            foreach ($serialization as $key) {
                array_push($container, $key->id);
            }
            $json = json_encode($container);
            $this->crud_model->serialize_section($course_id, $json);
        }
        $page_data['course_id'] = $course_id;
        $page_data['course_details'] = $this->crud_model->get_course_by_id($course_id)->row_array();
        return $this->load->view('frontend/' . get_frontend_settings('theme') . '/reload_section', $page_data);
    }

    public function manage_lessons($action = "", $course_id = "", $lesson_id = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }
        if ($action == 'add') {
            $this->crud_model->add_lesson();
            $this->session->set_flashdata('flash_message', site_phrase('lesson_added'));
        } elseif ($action == 'edit') {
            $this->crud_model->edit_lesson($lesson_id);
            $this->session->set_flashdata('flash_message', site_phrase('lesson_updated'));
        } elseif ($action == 'delete') {
            $this->crud_model->delete_lesson($lesson_id);
            $this->session->set_flashdata('flash_message', site_phrase('lesson_deleted'));
        }
        redirect('home/edit_course/' . $course_id . '/manage_lesson');
    }

    public function lesson_editing_form($lesson_id = "", $course_id = "")
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }
        $page_data['type']      = 'manage_lesson';
        $page_data['course_id'] = $course_id;
        $page_data['lesson_id'] = $lesson_id;
        $page_data['page_name']  = 'lesson_edit';
        $page_data['page_title'] = site_phrase('update_lesson');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function download($filename = "")
    {
        $tmp           = explode('.', $filename);
        $fileExtension = strtolower(end($tmp));
        $yourFile = base_url() . 'uploads/lesson_files/' . $filename;
        $file = @fopen($yourFile, "rb");

        header('Content-Description: File Transfer');
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($yourFile));
        while (!feof($file)) {
            print(@fread($file, 1024 * 8));
            ob_flush();
            flush();
        }
    }

    // Version 1.3 codes
    public function get_enrolled_to_free_course($course_id)
    {
        if ($this->session->userdata('user_login') == 1) {
            $this->crud_model->enrol_to_free_course($course_id, $this->session->userdata('user_id'));
            redirect(site_url('home/my_courses'), 'refresh');
        } else {
            redirect(site_url('login'), 'refresh');
        }
    }

    // Version 1.4 codes
    public function login()
    {
        if ($this->session->userdata('admin_login')) {
            redirect(site_url('admin'), 'refresh');
        } elseif ($this->session->userdata('user_login')) {
            redirect(site_url('user'), 'refresh');
        }
        $page_data['page_name'] = 'login';
        $page_data['page_title'] = site_phrase('login');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function sign_up()
    {
      // $this->session->unset_userdata('admin_login');
      //$this->session->unset_userdata('user_login'); 
       if ($this->session->userdata('admin_login')) {
            redirect(site_url('admin'), 'refresh');
        } elseif ($this->session->userdata('user_login')) {
            redirect(site_url('user'), 'refresh');
        }
        $page_data['page_name'] = 'sign_up';
        $page_data['page_title'] = site_phrase('sign_up');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    public function forgot_password()
    {
        if ($this->session->userdata('admin_login')) {
            redirect(site_url('admin'), 'refresh');
        } elseif ($this->session->userdata('user_login')) {
            redirect(site_url('user'), 'refresh');
        }
        $page_data['page_name'] = 'forgot_password';
        $page_data['page_title'] = site_phrase('forgot_password');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

      public function submit_quiz($from = "")
{
    $submitted_quiz_info = array();
    $container = array();
    $quiz_id = $this->input->post('lesson_id');
    $quiz_questions = $this->crud_model->get_quiz_questions($quiz_id)->result_array();
    $total_correct_answers = 0;

    foreach ($quiz_questions as $quiz_question) {
        $submitted_answer_status = 0;
        $correct_answers = json_decode($quiz_question['correct_answers']);
        $submitted_answers = array();
        
        foreach ($this->input->post($quiz_question['id']) as $each_submission) {
            if (isset($each_submission)) {
                array_push($submitted_answers, $each_submission);
            }
        }
        
        sort($correct_answers);
        sort($submitted_answers);
        
        if ($correct_answers == $submitted_answers) {
            $submitted_answer_status = 1;
            $total_correct_answers++;
        }
        
        $container = array(
            "question_id" => $quiz_question['id'],
            'submitted_answer_status' => $submitted_answer_status,
            "submitted_answers" => json_encode($submitted_answers),
            "correct_answers"  => json_encode($correct_answers),
        );
        array_push($submitted_quiz_info, $container);
    }

    $page_data['quiz_id'] = $quiz_id;
    $page_data['submitted_quiz_info']   = $submitted_quiz_info;
    $page_data['total_correct_answers'] = $total_correct_answers;
    $page_data['total_questions'] = count($quiz_questions);
    
    // Update user's watch history if all answers are correct
    if ($total_correct_answers === count($quiz_questions)) {
        $this->update_watch_history($quiz_id);
    }
    
    if ($from == 'mobile') {
        $this->load->view('mobile/quiz_result', $page_data);
    } else {
        $this->load->view('lessons/quiz_result', $page_data);
    }
}

private function update_watch_history($lesson_id)
{
    // Get the current user's ID from the session
    $user_id = $this->session->userdata('user_id');

    // Fetch user details directly from the database
    $this->db->where('id', $user_id);
    $user_details = $this->db->get('users')->row_array();

    if ($user_details) {
        // Decode the watch history JSON
        $watch_history_array = json_decode($user_details['watch_history'], true);

        // Update progress for the specified lesson
        $lesson_found = false;

        for ($i = 0; $i < count($watch_history_array); $i++) {
            if ($watch_history_array[$i]['lesson_id'] == $lesson_id) {
                $watch_history_array[$i]['progress'] = 1; // Set progress to 1
                $lesson_found = true;
                break;
            }
        }

        // If lesson not found, add a new entry
        if (!$lesson_found) {
            $watch_history_array[] = array(
                'lesson_id' => $lesson_id,
                'progress' => 1
            );
        }

        // Update the user's watch history in the database
        $this->db->where('id', $user_id);
        $this->db->update('users', array('watch_history' => json_encode($watch_history_array)));
    }
}


       

    private function access_denied_courses($course_id)
    {
        $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();
        if ($course_details['status'] == 'draft' && $course_details['user_id'] != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error_message', site_phrase('you_do_not_have_permission_to_access_this_course'));
            redirect(site_url('home'), 'refresh');
        } elseif ($course_details['status'] == 'pending') {
            if ($course_details['user_id'] != $this->session->userdata('user_id') && $this->session->userdata('role_id') != 1) {
                $this->session->set_flashdata('error_message', site_phrase('you_do_not_have_permission_to_access_this_course'));
                redirect(site_url('home'), 'refresh');
            }
        }
    }

    public function invoice($purchase_history_id = '')
    {
        if ($this->session->userdata('user_login') != 1) {
            redirect('home', 'refresh');
        }
        $purchase_history = $this->crud_model->get_payment_details_by_id($purchase_history_id);
        if ($purchase_history['user_id'] != $this->session->userdata('user_id')) {
            redirect('home', 'refresh');
        }
        $page_data['payment_info'] = $purchase_history;
        $page_data['page_name'] = 'invoice';
        $page_data['page_title'] = 'invoice';
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    /** COURSE COMPARE STARTS */
    public function compare()
    {
        $course_id_1 = (isset($_GET['course-id-1']) && !empty($_GET['course-id-1'])) ? $_GET['course-id-1'] : null;
        $course_id_2 = (isset($_GET['course-id-2']) && !empty($_GET['course-id-2'])) ? $_GET['course-id-2'] : null;
        $course_id_3 = (isset($_GET['course-id-3']) && !empty($_GET['course-id-3'])) ? $_GET['course-id-3'] : null;

        $page_data['page_name'] = 'compare';
        $page_data['page_title'] = site_phrase('course_compare');
        $page_data['courses'] = $this->crud_model->get_courses()->result_array();
        $page_data['course_1_details'] = $course_id_1 ? $this->crud_model->get_course_by_id($course_id_1)->row_array() : array();
        $page_data['course_2_details'] = $course_id_2 ? $this->crud_model->get_course_by_id($course_id_2)->row_array() : array();
        $page_data['course_3_details'] = $course_id_3 ? $this->crud_model->get_course_by_id($course_id_3)->row_array() : array();
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }
    /** COURSE COMPARE ENDS */

    public function page_not_found()
    {
        $page_data['page_name'] = '404';
        $page_data['page_title'] = site_phrase('404_page_not_found');
        $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
    }

    // AJAX CALL FUNCTION FOR CHECKING COURSE PROGRESS
    function check_course_progress($course_id)
    {
        echo course_progress($course_id);
    }

    // This is the function for rendering quiz web view for mobile
    public function quiz_mobile_web_view($lesson_id = "")
    {
        $data['lesson_details'] = $this->crud_model->get_lessons('lesson', $lesson_id)->row_array();
        $data['page_name'] = 'quiz';
        $this->load->view('mobile/index', $data);
    }


    // CHECK CUSTOM SESSION DATA
    public function session_data()
    {
        // SESSION DATA FOR CART
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }

        // SESSION DATA FOR FRONTEND LANGUAGE
        if (!$this->session->userdata('language')) {
            $this->session->set_userdata('language', get_settings('language'));
        }
    }

    // SETTING FRONTEND LANGUAGE
    public function site_language()
    {
        $selected_language = $this->input->post('language');
        $this->session->set_userdata('language', $selected_language);
        echo true;
    }


    //FOR MOBILE
    public function course_purchase($auth_token = '', $course_id  = '')
    {
        $this->load->model('jwt_model');
        if (empty($auth_token) || $auth_token == "null") {
            $page_data['cart_item'] = $course_id;
            $page_data['user_id'] = '';
            $page_data['is_login_now'] = 0;
            $page_data['enroll_type'] = null;
            $page_data['page_name'] = 'shopping_cart';
            $this->load->view('mobile/index', $page_data);
        } else {

            $logged_in_user_details = json_decode($this->jwt_model->token_data_get($auth_token), true);

            if ($logged_in_user_details['user_id'] > 0) {

                $credential = array('id' => $logged_in_user_details['user_id'], 'status' => 1, 'role_id' => 2);
                $query = $this->db->get_where('users', $credential);
                if ($query->num_rows() > 0) {
                    $row = $query->row();
                    $page_data['cart_item'] = $course_id;
                    $page_data['user_id'] = $row->id;
                    $page_data['is_login_now'] = 1;
                    $page_data['enroll_type'] = null;
                    $page_data['page_name'] = 'shopping_cart';

                    $cart_item = array($course_id);
                    $this->session->set_userdata('cart_items', $cart_item);
                    $this->session->set_userdata('user_login', '1');
                    $this->session->set_userdata('user_id', $row->id);
                    $this->session->set_userdata('role_id', $row->role_id);
                    $this->session->set_userdata('role', get_user_role('user_role', $row->id));
                    $this->session->set_userdata('name', $row->first_name . ' ' . $row->last_name);
                    $this->load->view('mobile/index', $page_data);
                }
            }
        }
    }

    //FOR MOBILE
    public function get_enrolled_to_free_course_mobile($course_id = "", $user_id = "", $get_request = "")
    {
        if ($get_request == "true") {
            $this->crud_model->enrol_to_free_course_mobile($course_id, $user_id);
        }
    }

    //FOR MOBILE
    public function payment_success_mobile($course_id = "", $user_id = "", $enroll_type = "")
    {
        if ($course_id > 0 && $user_id > 0) :
            $page_data['cart_item'] = $course_id;
            $page_data['user_id'] = $user_id;
            $page_data['is_login_now'] = 1;
            $page_data['enroll_type'] = $enroll_type;
            $page_data['page_name'] = 'shopping_cart';

            $this->session->unset_userdata('user_id');
            $this->session->unset_userdata('role_id');
            $this->session->unset_userdata('role');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('user_login');
            $this->session->unset_userdata('cart_items');

            $this->load->view('mobile/index', $page_data);
        endif;
    }

    //FOR MOBILE
    public function payment_gateway_mobile($course_id = "", $user_id = "")
    {
        if ($course_id > 0 && $user_id > 0) :
            $page_data['page_name'] = 'payment_gateway';
            $this->load->view('mobile/index', $page_data);
        endif;
    }
    
    public function form_fill($form_id = null) {
    $this->load->model('Form_model');
    $form = $this->Form_model->get_form_by_id($form_id);
    // print(json_encode($form));
    $page_data['form'] = $form;
    $page_data['form_id'] = $form_id;
    $page_data['page_name'] = "fill_form";
    $page_data['page_title'] = "Fill Form";
    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}

}