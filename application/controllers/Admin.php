<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
require_once(APPPATH . '../vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->model('form_model');
        $this->load->library('session');
        $this->load->library('email');
        $this->load->model('TrainingTracker_model');
        /*cache control*/
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        if (!$this->session->userdata('cart_items')) {
            $this->session->set_userdata('cart_items', array());
        }
    }

    public function index()
    {
        if ($this->session->userdata('admin_login') == true) {
            $this->dashboard();
        } else {
            redirect(site_url('login'), 'refresh');
        }
    }

   
    public function dashboard()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $page_data['page_name'] = 'dashboard';
        $page_data['page_title'] = get_phrase('dashboard');
        $this->load->view('backend/index.php', $page_data);
    }

    public function categories($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('category');

        if ($param1 == 'add') {

               $category_name = $this->input->post('name');
    
    

	    $response = $this->crud_model->add_category();
            if ($response) {
              $this->session->set_flashdata('flash_message', get_phrase('data_added_successfully'));
            } else {
                $this->session->set_flashdata('error_message', get_phrase('category_name_already_exists'));
            }
            redirect(site_url('admin/categories'), 'refresh');
        } elseif ($param1 == "edit") {

            $response = $this->crud_model->edit_category($param2);
            if ($response) {
                $this->session->set_flashdata('flash_message', get_phrase('data_added_successfully'));
            } else {
                $this->session->set_flashdata('error_message', get_phrase('category_name_already_exists'));
            }
            redirect(site_url('admin/categories'), 'refresh');
        } elseif ($param1 == "delete") {

            $this->crud_model->delete_category($param2);
            $this->session->set_flashdata('flash_message', get_phrase('data_deleted'));
            redirect(site_url('admin/categories'), 'refresh');
        }
        $page_data['page_name'] = 'categories';
        $page_data['page_title'] = get_phrase('categories');
        $page_data['categories'] = $this->crud_model->get_categories($param2);
        $this->load->view('backend/index', $page_data);
    }

    public function category_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('category');

        if ($param1 == "add_category") {

            $page_data['page_name'] = 'category_add';
            $page_data['categories'] = $this->crud_model->get_categories()->result_array();
            $page_data['page_title'] = get_phrase('add_category');
        }
        if ($param1 == "edit_category") {

            $page_data['page_name'] = 'category_edit';
            $page_data['page_title'] = get_phrase('edit_category');
            $page_data['categories'] = $this->crud_model->get_categories()->result_array();
            $page_data['category_id'] = $param2;
        }

        $this->load->view('backend/index', $page_data);
    }

public function get_quiz_instruction($quiz_id) {
        $this->load->model('Quiz_model');
        $instruction = $this->Quiz_model->get_quiz_instruction($quiz_id);
        echo json_encode(['instruction' => $instruction]);
    }
   
 public function update_quiz_instruction() {
        $quiz_id = $this->input->post('quiz_id');
        $instruction = $this->input->post('instruction');
        $this->load->model('Quiz_model');
        $result = $this->Quiz_model->update_quiz_instruction($quiz_id, $instruction);
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function sub_categories_by_category_id($category_id = 0)
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        $category_id = $this->input->post('category_id');
        redirect(site_url("admin/sub_categories/$category_id"), 'refresh');
    }

    public function sub_category_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('category');

        if ($param1 == 'add_sub_category') {
            $page_data['page_name'] = 'sub_category_add';
            $page_data['page_title'] = get_phrase('add_sub_category');
        } elseif ($param1 == 'edit_sub_category') {
            $page_data['page_name'] = 'sub_category_edit';
            $page_data['page_title'] = get_phrase('edit_sub_category');
            $page_data['sub_category_id'] = $param2;
        }
        $page_data['categories'] = $this->crud_model->get_categories();
        $this->load->view('backend/index', $page_data);
    }

    public function instructors($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('instructor');

        if ($param1 == "add") {
            $this->user_model->add_user(true); // PROVIDING TRUE FOR INSTRUCTOR
            redirect(site_url('admin/instructors'), 'refresh');
        } elseif ($param1 == "edit") {
            $this->user_model->edit_user($param2);
            redirect(site_url('admin/instructors'), 'refresh');
        } elseif ($param1 == "delete") {
            $this->user_model->delete_user($param2);
            redirect(site_url('admin/instructors'), 'refresh');
        }

        $page_data['page_name'] = 'instructors';
        $page_data['page_title'] = get_phrase('instructor');
        $page_data['instructors'] = $this->user_model->get_instructor()->result_array();
        $this->load->view('backend/index', $page_data);
    }

    public function instructor_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('instructor');

        if ($param1 == 'add_instructor_form') {
            $page_data['page_name'] = 'instructor_add';
            $page_data['page_title'] = get_phrase('instructor_add');
            $this->load->view('backend/index', $page_data);
        } elseif ($param1 == 'edit_instructor_form') {
            $page_data['page_name'] = 'instructor_edit';
            $page_data['user_id'] = $param2;
            $page_data['page_title'] = get_phrase('instructor_edit');
	    $this->load->view('backend/index', $page_data);
        }
    }


 //*******************mail trigger*******************************
  


public function send_email($data){
            /*echo "<pre>";
            var_dump($data);die();
*/
                //******************mail to new users for completions of mandatory assignments
            if($data['email_type']=='new_student_email'){
                $new_user=$data['first_name']." ".$data['last_name'];
                $pass=$data['password'];
                $new_email=$data['email'];
                 $body="Welcome to Academy-LMS portal <b> $new_user </b>. <br/> Below are your credintial 
                 <br/>username:<b> $new_email</b>
                 <br/>password:<b> $pass</b> ";


            }

            if($data['email_type']=="new_student_enroll_course"){


             $new_enrol_course=$data['course_name'];
             $new_user=$data['user_name'];
             $new_email=$data['email'];
          //   echo "$new_email";die();
              $body="Congratulations <b> $new_user </b>! <br /><br /> You have been Enrolled to the Course<b> $new_enrol_course </b>. <br/><br /> You have to complete the course by 7 working days <br /><br />Please login in this link <strong>'http://192.168.12.113/academy-lms'</strong> with your credentials and do check on the same.<br /><br /><strong>Regards,</strong><br />Academy-LMS";//emailid is $new_email";


            }
            $this->load->library('email');

            $this->email->from('mohamed.owais@apmosys.com', 'Academy-LMS');
            //$this->email->to('birudeo.sangolkar@apmosys.com');
             $this->email->to("$new_email");

            //$this->email->cc('mohamed.owais@apmosys.com');
            //$this->email->cc('sonunigam.das@apmosys.com');
            //$this->email->bcc('them@their-example.com');
            
            $this->email->subject('Course Enrolment Confirmation!');
            /*$body="Welcome to Academy-LMS portal <b> $new_user </b>. <br/> You have to attend <b>'POSH training'</b> by today//emailid is $new_email";
*/          //var_dump($body);die();

            $this->email->message("$body");
             // Send email
           // $this->email->smtp_pass 

            $this->email->send();
           
            unset($data);
            unset($body);

        }

 
    public function users($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('student');

        if ($param1 == "add") {
            $this->user_model->add_user();

	    $new_student_email['first_name'] = html_escape($this->input->post('first_name'));
            $new_student_email['last_name'] = html_escape($this->input->post('last_name'));
            $new_student_email['password']=html_escape($this->input->post('password'));
            $new_student_email['email'] = html_escape($this->input->post('email'));
            $new_student_email['email_type']="new_student_email";
	        $this->send_email($new_student_email);


            redirect(site_url('admin/users'), 'refresh');
        } elseif ($param1 == "edit") {
            $this->user_model->edit_user($param2);
            redirect(site_url('admin/users'), 'refresh');
        } elseif ($param1 == "delete") {
            $this->user_model->delete_user($param2);
            redirect(site_url('admin/users'), 'refresh');
        }

        $page_data['page_name'] = 'users';
        $page_data['page_title'] = get_phrase('student');
        $page_data['users'] = $this->user_model->get_user($param2);
        $this->load->view('backend/index', $page_data);
    }

    public function add_shortcut_student()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('student');

        $is_instructor = 0;
        echo $this->user_model->add_shortcut_user($is_instructor);
    }

    public function user_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('student');

        if ($param1 == 'add_user_form') {
            $page_data['page_name'] = 'user_add';
            $page_data['page_title'] = get_phrase('student_add');
            $this->load->view('backend/index', $page_data);
        } elseif ($param1 == 'edit_user_form') {
            $page_data['page_name'] = 'user_edit';
            $page_data['user_id'] = $param2;
            $page_data['page_title'] = get_phrase('student_edit');
            $this->load->view('backend/index', $page_data);
        }
    }


    

  /*  public function enrol_history($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('enrolment');

        if ($param1 != "") {
            $date_range                   = $this->input->get('date_range');
            $date_range                   = explode(" - ", $date_range);
            $page_data['timestamp_start'] = strtotime($date_range[0]);
            $page_data['timestamp_end']   = strtotime($date_range[1]);
        } else {
            $first_day_of_month = "1 " . date("M") . " " . date("Y") . ' 00:00:00';
            $last_day_of_month = date("t") . " " . date("M") . " " . date("Y") . ' 23:59:59';
            $page_data['timestamp_start']   = strtotime($first_day_of_month);
            $page_data['timestamp_end']     = strtotime($last_day_of_month);
        }
        $page_data['page_name'] = 'enrol_history';
        $page_data['enrol_history'] = $this->crud_model->enrol_history_by_date_range($page_data['timestamp_start'], $page_data['timestamp_end']);
        $page_data['page_title'] = get_phrase('enrol_history');
        $this->load->view('backend/index', $page_data);
    }
*/
    public function enrol_student_old($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('enrolment');

        if ($param1 == 'enrol') {
            $this->crud_model->enrol_a_student_manually();
	
////////////////////////////////////////mail trigger on enrollement of user by admin
           
	     $enrol_student_course['course_id'] = $this->input->post('course_id');
             $enrol_student_course['user_id']   = $this->input->post('user_id');
             $enrol_student_course= $this->crud_model->get_courses_by_user_id_course_id($enrol_student_course['user_id'],$enrol_student_course['course_id']);

             $enrol_student_course['email_type']="new_student_enroll_course";
	   	     $this->send_email($enrol_student_course);	

            redirect(site_url('admin/enrol_history'), 'refresh');
        }
        $page_data['page_name'] = 'enrol_student';
        $page_data['page_title'] = get_phrase('enrol_a_student');
        $this->load->view('backend/index', $page_data);
    }


    public function enrol_student($param1 = "", $param2 = "")
{
    if ($param1 == 'enrol') {
    $this->load->helper('file'); // For writing to custom log file (if needed)

    // echo 'debug', 'Starting enrolment process'; // Log start

    $user_ids = $this->input->post('user_ids');
    $course_id = $this->input->post('course_id');
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    $goal = $this->input->post('goal');
    $description = $this->input->post('description');

    if (!empty($user_ids) && !empty($course_id)) {
        // echo 'debug', 'User IDs and Course ID received. Processing...';

        $error_users = [];

        foreach ($user_ids as $user_id) {

            $user_details = $this->user_model->get_user($user_id)->row_array();

            if (!empty($user_details)) {
                $this->crud_model->enrol_student($course_id, $user_id, $start_date, $end_date);

                $user_email = $user_details['email'];
                $user_full_name = $user_details['first_name'] . ' ' . $user_details['last_name'];

                $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();
                $course_title = $course_details['title'];

                $this->email_model->send_enrolment_notification($user_email, $user_full_name, $course_title);

                echo 'debug', "Enrolled and notified: $user_full_name <$user_email>";
        echo 'debug Redirected to enrol_history'; // This line won't execute because redirect exits

            } else {
                $error_users[ ] = $user_id;
                log_message('error', "User not found for ID: $user_id");
            }
        }

        if (!empty($error_users)) {
            $this->session->set_flashdata('error', 'Some users were not found: ' . implode(', ', $error_users));
            log_message('error', 'Flash error set. Redirecting with errors.');
        } else {
            $this->session->set_flashdata('success', 'All users enrolled successfully.');
            log_message('debug', 'All users enrolled. Redirecting...');
        }

        // Final redirect
        redirect(site_url('admin/enrol_history'));
    } else {
        $this->session->set_flashdata('error', 'Please select at least one user and a course.');
        log_message('error', 'User ID or Course ID missing. Redirecting...');
        redirect(site_url('admin/enrol_history'));
    }
}

    

    // Default view if page is directly opened
    // $page_data['page_name'] = 'enrol_history';
    // $page_data['page_title'] = get_phrase('enrol_history');
    // $this->load->view('backend/index', $page_data);
}

// log_message('debug', 'Inside ENROL method');




 public function bulk_enrolment($param1 = "") {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');

    if ($param1 == 'enrol') {
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {

            // Include PhpSpreadsheet for Excel support
            require_once(APPPATH . '../vendor/autoload.php');
            // use PhpOffice\PhpSpreadsheet\IOFactory;

            $file = $_FILES['csv_file'];
            $processed_pairs = [];
            $processed_emails = [];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->session->set_flashdata('errors', 'File upload error.');
                redirect('admin/bulk_enrolment');
                return;
            }

            $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_types = ['csv', 'xls', 'xlsx'];

            if (!in_array($fileType, $allowed_types)) {
                $this->session->set_flashdata('errors', 'Only CSV or Excel files (.csv, .xls, .xlsx) are allowed.');
                redirect('admin/bulk_enrolment');
                return;
            }

            $isEmpty = true;
            $emails = [];
            $expected_headers = ['User Email'];

            if ($fileType === 'csv') {
                if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                    $headers = fgetcsv($handle);
                    if ($headers !== $expected_headers) {
                        $this->session->set_flashdata('errors', 'Unsupported CSV file format.');
                        fclose($handle);
                        redirect('admin/bulk_enrolment');
                        return;
                    }

                    while (($data = fgetcsv($handle)) !== FALSE) {
                        if (!empty($data[0])) {
                            $emails[] = trim($data[0]);
                            $isEmpty = false;
                        }
                    }

                    fclose($handle);
                }
            } else {
                try {
                    $spreadsheet = IOFactory::load($file['tmp_name']);
                    $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                    $headers = array_values($sheetData[1]);
                    if ($headers !== $expected_headers) {
                        $this->session->set_flashdata('errors', 'Unsupported Excel file format.');
                        redirect('admin/bulk_enrolment');
                        return;
                    }

                    for ($i = 2; $i <= count($sheetData); $i++) {
                        $email = trim($sheetData[$i]['A']);
                        if (!empty($email)) {
                            $emails[] = $email;
                            $isEmpty = false;
                        }
                    }
                } catch (Exception $e) {
                    $this->session->set_flashdata('errors', 'Error reading Excel file: ' . $e->getMessage());
                    redirect('admin/bulk_enrolment');
                    return;
                }
            }

            if ($isEmpty) {
                $this->session->set_flashdata('errors', 'The file is empty.');
                redirect('admin/bulk_enrolment');
                return;
            }

            $course_id = $this->input->post('course_id');

            foreach ($emails as $email) {
                $user = $this->crud_model->get_user_by_email($email);
                if ($user) {
                    $user_id = $user->id;
                    $pair_key = $course_id . '_' . $user_id;

                    if (!isset($processed_pairs[$pair_key])) {
                        $exists = $this->crud_model->check_if_exists($course_id, $user_id);

                        if (!$exists) {
                            $this->crud_model->enrol_bulk_student($course_id, $user_id);

                            // Get course name
                            $course = $this->db->get_where('course', ['id' => $course_id])->row();
                            $course_name = $course ? $course->title : 'Unknown Course';
                            $user_name = $user->first_name . ' ' . $user->last_name;

                            // Email content
                            $message = "Dear $user_name,<br><br>";
                            $message .= "You have been successfully enrolled in the course: <strong>$course_name</strong>.<br><br>";
                            $message .= "Please login at <strong>http://192.168.12.113/academy-lms</strong> using your credentials.<br><br>";
                            $message .= "<strong>Best regards,</strong><br>Academy-LMS<br>";

                            if (!in_array($email, $processed_emails)) {
                                $this->load->library('email');
                                $this->email->from('mohamed.owais@apmosys.com', 'Academy-LMS');
                                $this->email->to($email);
                                $this->email->subject('Course Enrollment Confirmation');
                                $this->email->message($message);

                                if (!$this->email->send()) {
                                    log_message('error', "Failed to send email to: $email");
                                }

                                $processed_emails[] = $email;
                            }
                        }

                        $processed_pairs[$pair_key] = true;
                    }
                } else {
                    log_message('error', "Email not found in system: $email");
                }
            }
                
            $this->session->set_flashdata('success_enrol', 'Users Enrolled Successfully.');
            redirect('admin/enrol_history');
        } else {
            $this->session->set_flashdata('error', 'No file uploaded.');
            redirect('admin/bulk_enrolment');
        }
    }

    $page_data['page_name'] = 'bulk_enrolment';
    $page_data['page_title'] = get_phrase('Bulk Enrolment');
    $this->load->view('backend/index', $page_data);
}


  public function survey_index($param1 = ""){
    
    $this->load->model('Survey_model');

     $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    
    check_permission('enrolment');
    
    $this->load->library('pagination');
    $survey_id = (int)$this->input->get('survey_id'); 
   
    
    if ($survey_id > 0) {
        $this->db->where('id', $survey_id);  
    }
    $this->db->where('department', $department_id);
    $query = $this->db->get('surveys');
    $surveys_filter = $query->result_array(); 
    $config['base_url'] = site_url('admin/survey_index');
    $config['total_rows'] = $this->Survey_model->get_total_surveys($survey_id);
    $config['per_page'] = 10;
    $config['uri_segment'] = 3;
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';
     
    $this->pagination->initialize($config);
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    $data['surveys'] = $this->Survey_model->get_surveys($config['per_page'], $page,$survey_id);
    $data['surveys_filter'] = $surveys_filter;   
    $data['pagination'] = $this->pagination->create_links();

    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
    $data['page_name'] = 'survey_index';
    $data['page_title'] = get_phrase('Individual');
    $this->load->view('backend/index', $data);
}



public function survey_update($id = NULL) {
    $this->load->model('Survey_model');
    
    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

    if ($id === NULL || !is_numeric($id)) {
        show_404();
        return;
    }

    if ($this->input->post()) {
        $title = trim($this->input->post('title'));  
        $description = $this->input->post('description');
        if ($this->Survey_model->is_title_unique($title, $id)) {
          $data = array(
            'title' => $title,
            'description' => $description,
	    'department' => $department_id
          );

          if ($this->Survey_model->update_survey($id, $data)) {
             $this->session->set_flashdata('flash_message', 'Survey updated successfully!');
             redirect('admin/survey_index');
          } else {
               $this->load->view('backend/index', array(
                    'page_name' => 'survey_update',
                    'page_title' => 'Update Survey',
                    'error' => 'Unable to update survey',
                    'survey' => array('id' => $id, 'title' => $title, 'description' => $description),
                    'show_error_modal' => true   
                ));
            }
        } else {
            $this->load->view('backend/index', array(
                'page_name' => 'survey_update',
                'page_title' => 'Update Survey',
                'error' => 'The Survey title is already in use. Please choose a different title.',
                'survey' => array('id' => $id, 'title' => $title, 'description' => $description),
                'show_error_modal' => true   
            ));
        }
    } else {
        $survey = $this->Survey_model->get_survey($id);
        if (!$survey) {
            show_404();
        }
        
        $this->load->view('backend/index', array(
            'page_name' => 'survey_update',
            'page_title' => 'Update Survey',
            'survey' => $survey,
            'show_error_modal' => false   
        ));
    }
}

    
public function survey_delete($id) {
    $this->load->model('Survey_model');
    if ($this->Survey_model->delete_survey($id)) {
        redirect('admin/survey_index');
    } else {
        show_error('Unable to delete survey');
    }
}


public function survey_question_delete($id) {
    $this->load->model('SurveyQuestion_model');
    if ($this->SurveyQuestion_model->delete_question($id)) {
      redirect($this->input->server('HTTP_REFERER'));
    } else {
        show_error('Unable to delete question');
    }
}

public function survey_enrolment_delete($id) {
    $this->load->model('Survey_model');
    if ($this->Survey_model->delete_enrol_survey_user($id)) {
      $this->session->set_flashdata('flash_message', 'User Un-Enrolled Successfully!');
      redirect($this->input->server('HTTP_REFERER'));
    } else {
        show_error('Unable to delete question');
    }
}

 public function survey_create()
{
    $this->load->database();
    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;
    

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
        return;
    }

    if ($this->input->post()) {
        $title = trim($this->input->post('title'));
        $description = $this->input->post('description');
        if (!empty($title)) {
          $this->db->where('TRIM(title)', $title);  
	   $this->db->where('department', $department_id);

          $existing_survey = $this->db->get('surveys')->row();
          if ($existing_survey) {
            $page_data['error_message'] = 'A Survey with this title already exists. Please Enter a different title.';
          } else {
            $data = array(
                 'title' => $title,
                 'description' => $description,
		 'department' => $department_id
             );

            $survey_create = $this->db->insert('surveys', $data);
            if ($survey_create) {
	      $this->session->set_flashdata('flash_message', 'Survey Created successfully!');
              redirect(site_url('admin/survey_index'), 'refresh');
              return;
            }
          }
        } else {
            $page_data['error_message'] = 'The title field cannot be empty.';
        }
    }

    $page_data['page_name'] = 'survey_create';
    $page_data['page_title'] = get_phrase('Survey Create');
    $this->load->view('backend/index', $page_data);
}


 public function survey_view($survey_id = "") {
        $survey_id = intval($survey_id);
    
        $this->load->database();
    
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
    
        check_permission('enrolment');
    
        $this->load->library('pagination');
        $this->load->model('SurveyQuestion_model');
        $this->load->model('Survey_model');
    
        $config['base_url'] = site_url('admin/survey_view/' . $survey_id);
        $config['total_rows'] = $this->SurveyQuestion_model->get_total_questions($survey_id); 
        $config['per_page'] = 10;  
        $config['uri_segment'] = 4; 
        $config['full_tag_open'] = '<div class="pagination">';
        $config['full_tag_close'] = '</div>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Previous';
        $config['num_tag_open'] = '<span>';
        $config['num_tag_close'] = '</span>';
        $config['cur_tag_open'] = '<span class="current">';
        $config['cur_tag_close'] = '</span>';
         
        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
    
        $page_data['questions'] = $this->SurveyQuestion_model->get_questions($survey_id, $config['per_page'], $page);
        $page_data['pagination'] = $this->pagination->create_links();
    
        $page_data['survey'] = $this->Survey_model->get_survey($survey_id);
     
        if ($this->input->post()) {
        // If the question_id is present, we're editing an existing question
        $question_id = $this->input->post('question_id');
        $question_text = trim($this->input->post('question_text'));
        $this->db->where('survey_id', $survey_id);
        $this->db->where('TRIM(question_text)', $question_text);
        $existing_question = $this->db->get('survey_questions')->row();

        if ($existing_question && $existing_question->id != $question_id) {
            // Set flash data for the error message
            $this->session->set_flashdata('error_message', 'This question already exists in the Survey. Please use a different question.');
        } else {
            $data = array(
                'survey_id' => $survey_id,
                'question_text' => $question_text,

                'optiona' => $this->input->post('optiona'),
                'optionb' => $this->input->post('optionb'),
                'optionc' => $this->input->post('optionc'),
            );

            if ($question_id) {
                // Update the existing question
                $this->db->where('id', $question_id);
                $this->db->update('survey_questions', $data);
                $this->session->set_flashdata('success_questions', 'Question Updated Successfully.');
            } else {
                // Insert a new question
                $this->db->insert('survey_questions', $data);
                $this->session->set_flashdata('success_questions', 'Question Added Successfully.');
            }
            redirect(site_url('admin/survey_view/' . $survey_id), 'refresh');
        }
    }
    
        if (empty($page_data['survey'])) {
            show_404();
        }
    
        $page_data['page_name'] = 'survey_view';
        $page_data['page_title'] = 'Survey View';
        $this->load->view('backend/index', $page_data);
    }


    public function survey_enrolment_history($survey_id = null) {
      $this->load->model('Survey_model');
    
      if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
      }

      check_permission('enrolment');
    
      if (!$survey_id || !is_numeric($survey_id)) {
        show_error('Invalid survey ID');
      }

      $this->load->library('pagination');
      $config['base_url'] = site_url('admin/survey_enrolment_history/' . $survey_id);
      $config['total_rows'] = $this->Survey_model->get_total_enrolments($survey_id);
      $config['per_page'] = 10;  
      $config['uri_segment'] = 4; 
      $config['full_tag_open'] = '<div class="pagination">';
      $config['full_tag_close'] = '</div>';
      $config['first_link'] = 'First';
      $config['last_link'] = 'Last';
      $config['next_link'] = 'Next';
      $config['prev_link'] = 'Previous';
      $config['num_tag_open'] = '<span>';
      $config['num_tag_close'] = '</span>';
      $config['cur_tag_open'] = '<span class="current">';
      $config['cur_tag_close'] = '</span>';
    
      $this->pagination->initialize($config);

      $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

      $data['enrolments'] = $this->Survey_model->get_enrolments($survey_id, $config['per_page'], $page,$status);
      $data['pagination'] = $this->pagination->create_links();
      $start = $page + 1;
      $end = min($page + $config['per_page'], $config['total_rows']);
      $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
      $data['page_name'] = 'survey_enrolment_history';
      $data['page_title'] = get_phrase('Individual');
      $data['survey_id'] = $survey_id;
      $this->load->view('backend/index', $data);
   }

     public function survey_user_response_view($survey_id = null) {
        $this->load->model('Survey_model');
    
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
    
        check_permission('enrolment');
    
        $this->load->library('pagination');
        
        $config['base_url'] = site_url('admin/survey_user_response_view/' . $survey_id);
        $config['total_rows'] = $this->Survey_model->get_total_enrolments_user($survey_id);
        $config['per_page'] = 10;  
        $config['uri_segment'] = 4;   
        $config['full_tag_open'] = '<div class="pagination">';
        $config['full_tag_close'] = '</div>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Previous';
        $config['num_tag_open'] = '<span>';
        $config['num_tag_close'] = '</span>';
        $config['cur_tag_open'] = '<span class="current">';
        $config['cur_tag_close'] = '</span>';
    
        $this->pagination->initialize($config);
    
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
    
        $data['enrolments'] = $this->Survey_model->get_enrolments_user($config['per_page'], $page, $survey_id);
        $data['pagination'] = $this->pagination->create_links();
	$start = $page + 1;
        $end = min($page + $config['per_page'], $config['total_rows']);
        $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
        $data['page_name'] = 'survey_user_response_view';
        $data['page_title'] = get_phrase('Individual');
        $this->load->view('backend/index', $data);  
    }


   public function survey_bulk_enrolment($param1 = "") {
        
    if ($this->session->userdata('admin_login') != true) {
       redirect(site_url('login'), 'refresh');
    }
    
   // CHECK ACCESS PERMISSION 
   check_permission('enrolment');

   
   if ($param1 == 'enrol') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
        $file = $_FILES['csv_file'];
        if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
            $survey_id = $this->input->post('survey_id');
            $isEmpty = true;
            while (($data = fgetcsv($handle)) !== FALSE) {
                $email = trim($data[0]);
                if (!empty($email)) {
                    $isEmpty = false;
                    $user = $this->crud_model->get_user_by_email($email);
                    if ($user) {
                        $this->crud_model->survey_enrol_bulk_student($survey_id, $user->id);
                    }
                }
            }
            fclose($handle);
            if ($isEmpty) {
                $this->session->set_flashdata('errors', 'The CSV file is empty.');
            } else {
                $this->session->set_flashdata('success', 'Users enrolled successfully.');
            }
            redirect('admin/survey_enrolment_data');
            return;
        }
    }
}
   
   $page_data['page_name'] = 'survey_bulk_enrolment';
   $page_data['page_title'] = get_phrase('Survey Bulk Enrolment');
   $this->load->view('backend/index', $page_data);
  
   }

   public function survey_enrolment_data()
{
    $this->load->model('Survey_model');
      
   $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;


    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');
    
    $this->load->library('pagination');
    $survey_id = (int)$this->input->get('survey_id'); 
   
    $this->db->select('DISTINCT(surveys.title) as title,surveys.id');
    $this->db->from('survey_enrol');
    $this->db->join('surveys', 'surveys.id = survey_enrol.survey_id', 'left');

    if ($survey_id > 0) {
        $this->db->where('survey_enrol.survey_id', $survey_id);
    }
    $this->db->where('department', $department_id); 
    $query = $this->db->get();

    $surveys_filter = $query->result_array();
   

    $config['base_url'] = site_url('admin/survey_enrolment_data');
    $config['total_rows'] = $this->Survey_model->get_total_surveys_new($survey_id);
    $config['per_page'] = 10;  
    $config['uri_segment'] = 3; 
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';

    $this->pagination->initialize($config);

    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    
    $data['surveys'] = $this->Survey_model->get_surveys_new($config['per_page'], $page,$survey_id);
    $data['surveys_filter'] = $surveys_filter;
    $data['pagination'] = $this->pagination->create_links();
    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
    $data['page_name'] = 'survey_enrolment_data';
    $data['page_title'] = get_phrase('Survey Enrolment Data');
    $this->load->view('backend/index', $data);
}

public function course_quiz_questions_upload_download_csv() {
    ob_clean();
    $filename = 'Course_Quiz_Questions_Upload_' . date('d-m-Y') . '.csv';
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $output = fopen('php://output', 'w');
    $data = [
        ['Question Text','Option A','Option B','Option C','Option D','Correct Answer']
    ];
    
    if (!empty($data)) {
        foreach ($data as $row) {
          fputcsv($output, $row);
        }
    }
    
    fclose($output);
    exit();
}
public function course_quiz_questions($param1 = "") {
        
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        
        check_permission('enrolment');
        if ($param1 == 'enrol') {
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
                $file = $_FILES['csv_file'];
                if ($file['error'] !== UPLOAD_ERR_OK) {
                  $this->session->set_flashdata('errors_new', 'File upload error: ' . $file['error']);
                  redirect('admin/course_quiz_questions');
                  return;
                }
    
                $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
                if (empty($file['name']) || $fileType !== 'csv') {
                    $this->session->set_flashdata('errors_new', 'Only CSV files are allowed.');
                    redirect('admin/course_quiz_questions');
                    return;
                }
    
                if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                    $headers = fgetcsv($handle);
                    $expected_headers = ['Question Text', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer'];
                    if ($headers !== $expected_headers) {
                        $this->session->set_flashdata('errors_new', 'Unsupported CSV file. Incorrect headers.');
                        redirect('admin/course_quiz_questions');
                        fclose($handle);
                        return;
                    }
    
                    $quiz_id = $this->input->post('quiz_id');
                    $course_id = $this->input->post('course_id');
                     
                    while (($data = fgetcsv($handle)) !== FALSE) {
                        if (count($data) >= 6) {
                            $question_text = trim($data[0]);
                            $option_a = trim($data[1]);
                            $option_b = trim($data[2]);
                            $option_c = trim($data[3]);
                            $option_d = trim($data[4]);
                            $correct_ans = trim($data[5]);
    
                            $options_array = [];
                            if (!empty($option_a)) $options_array[] = $option_a;
                            if (!empty($option_b)) $options_array[] = $option_b;
                            if (!empty($option_c)) $options_array[] = $option_c;
                            if (!empty($option_d)) $options_array[] = $option_d;
    
                             
                            if (empty($options_array)) {
                                continue;
                            }
    
                            $options = json_encode($options_array);
                            $correct_answer_index = array_search($correct_ans, $options_array);
    
                            if ($correct_answer_index === false) {
                                $this->session->set_flashdata('errors_new', 'Correct answer does not match any option.');
                                redirect('admin/course_quiz_questions');
                                fclose($handle);
                                return;
                            }
                            
                            $correct_answer = json_encode([strval($correct_answer_index + 1)]);
                            
                            $existing_question = $this->db->get_where('question', [
                                'quiz_id' => (int)$quiz_id,
                                'title' => $question_text
                            ])->row();
    
                            if ($existing_question) {
                                $question_data = [
                                    'type' => 'multiple_choice',
                                    'number_of_options' => count($options_array),
                                    'options' => $options,
                                    'correct_answers' => $correct_answer,
                                ];
    
                                $this->db->where('id', $existing_question->id);
                                $this->db->update('question', $question_data);
                            } else {
                                $question_data = [
                                    'quiz_id' => (int)$quiz_id,
                                    'title' => $question_text,
                                    'type' => 'multiple_choice',
                                    'number_of_options' => count($options_array),
                                    'options' => $options,
                                    'correct_answers' => $correct_answer,
                                ];
    
                                $this->db->insert('question', $question_data);
                            }
                        }
                    }
    
                    fclose($handle);
    
                    $this->session->set_flashdata('flash_message', 'Quiz Questions uploaded successfully.');
                    redirect('admin/course_form/course_edit/' . $course_id);
                    return;
                } else {
                    $this->session->set_flashdata('errors_new', 'Unable to open the file.');
                    redirect('admin/course_quiz_questions');
                }
            } else {
                $this->session->set_flashdata('errors_new', 'No file uploaded.');
                redirect('admin/course_quiz_questions');
            }
        }
    
        $page_data['page_name'] = 'course_quiz_questions';
        $page_data['page_title'] = get_phrase('Quiz Questions Upload');
        $this->load->view('backend/index', $page_data);
    }

public function individual_quiz_question_upload($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        check_permission('enrolment');

        if ($param1 === 'enrol') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {

                $file = $_FILES['csv_file'];
                $quiz_id = $this->input->post('quiz_id');

                if ($file['error'] !== UPLOAD_ERR_OK || empty($file['name'])) {
                    $this->session->set_flashdata('errors', 'No file selected or upload error.');
                    redirect('admin/individual_quiz_question_upload');
                    return;
                }

                $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if (!in_array($fileType, ['csv', 'xlsx', 'xls'])) {
            echo "Enrol method hit successfully.";

                    $this->session->set_flashdata('errors', 'Only CSV or Excel files are allowed.');
                    redirect('admin/individual_quiz_question_upload');
                    return;
                }

                $data_rows = [];
                $expected_headers = ['Question Text', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer'];
                try {
                    if ($fileType === 'csv') {
                        
                        if (($handle = fopen($file['tmp_name'], 'r')) !== false) {
                            $headers = fgetcsv($handle);
                            if ($headers !== $expected_headers) {
                                fclose($handle);
                                $this->session->set_flashdata('errors', 'CSV headers are not supported!');
                                redirect('admin/individual_quiz_question_upload');
                                return;
                            }

                            while (($data = fgetcsv($handle)) !== false) {
                                $data_rows[] = $data;
                            }
                            fclose($handle);
                        } else {

                            $this->session->set_flashdata('errors', 'Unable to open CSV file.');
                            redirect('admin/individual_quiz_question_upload');
                            return;
                        }
                    } else {
            // echo "Enrol method hit successfully.";

                        // Excel file
                        require_once(APPPATH . '../vendor/autoload.php');

                        $spreadsheet = IOFactory::load($file['tmp_name']);
                        $sheet = $spreadsheet->getActiveSheet();
                        $rows = $sheet->toArray();

                        $headers = array_map('trim', $rows[0]);
                        if ($headers !== $expected_headers) {
                            $this->session->set_flashdata('errors', 'Excel headers are not supported!');
                            redirect('admin/individual_quiz_question_upload');
                            return;
                        }

                        unset($rows[0]);
                        $data_rows = array_values($rows);
                    }

                    foreach ($data_rows as $data) {
                        if (count($data) < 6) continue;

                        $question_text = trim($data[0]);
                        $option_a = trim($data[1]);
                        $option_b = trim($data[2]);
                        $option_c = trim($data[3]) ?: '--';
                        $option_d = trim($data[4]) ?: '--';
                        $correct_ans = trim($data[5]);

                        $question_type = '4_option';
                        if ($option_c === '--' && $option_d === '--') {
                            $question_type = 'true_false';
                        } elseif ($option_d === '--') {
                            $question_type = '3_option';
                        }

                        // Check if question already exists
                        $existing_question = $this->db->get_where('questions', [
                            'quiz_id' => (int)$quiz_id,
                            'question_text' => $question_text
                        ])->row();

                        $question_data = [
                            'optiona' => $option_a,
                            'optionb' => $option_b,
                            'optionc' => $option_c,
                            'optiond' => $option_d,
                            'correct_ans' => $correct_ans,
                            'question_type' => $question_type
                        ];

                        if ($existing_question) {
                            $this->db->where('id', $existing_question->id);
                            $this->db->update('questions', $question_data);
                        } else {
                            $question_data['quiz_id'] = (int)$quiz_id;
                            $question_data['question_text'] = $question_text;
                            $this->db->insert('questions', $question_data);
                        }
                    }

                    $this->session->set_flashdata('success_questions', 'Questions uploaded successfully.');
                    redirect('admin/individual_quiz_view/' . $quiz_id);
                    return;

                } catch (Exception $e) {
                    $this->session->set_flashdata('errors', 'File processing error: ' . $e->getMessage());
                    redirect('admin/individual_quiz_question_upload');
                    return;
                }

            } else {
                $this->session->set_flashdata('errors', 'Please upload a file.');
                redirect('admin/individual_quiz_question_upload');
                return;
            }
        }

        // If not 'enrol', load the upload page
        $page_data['page_name'] = 'individual_quiz_question_upload';
        $page_data['page_title'] = get_phrase('Quiz Questions Upload');
        $this->load->view('backend/index', $page_data);
    }


    public function get_quizzes_by_course()
{
    $course_id = $this->input->post('course_id');
    $this->db->where('course_id', $course_id);
    $this->db->where('lesson_type', 'quiz');
    $query = $this->db->get('lesson');
    echo json_encode($query->result_array());
} 
    
      
    
  public function quiz_questions_upload_download_csv() {
        
        ob_clean();
        $filename = 'Quiz_Questions_Upload_' . date('d-m-Y') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $output = fopen('php://output', 'w');
        
        $data = [
            ['Question Text','Option A','Option B','Option C','Option D','Correct Answer']
        ];

        if (!empty($data)) {
            foreach ($data as $row) {
            fputcsv($output, $row);
            }
        }
        
        fclose($output);
        exit();
    }

public function quiz_questions_download_excel_fake()
  {
    ob_clean();
    $filename = 'Quiz_Questions_Upload_' . date('d-m-Y') . '.xls';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    echo "<table border='1'>";
    echo "<tr>
            <th>Question Text</th>
            <th>Option A</th>
            <th>Option B</th>
            <th>Option C</th>
            <th>Option D</th>
            <th>Correct Answer</th>
          </tr>";
    
    // Sample row (can be dynamic)
    echo "<tr>
            <td></td><td></td><td></td><td></td><td></td><td></td>
          </tr>";

    echo "</table>";
    exit();
 }

  public function survey_download_csv() {
  
    ob_clean();
    $filename = 'Survey_Enrollments_' . date('d-m-Y') . '.csv';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('User Email'));
    fclose($output);
    
    exit();
}

    
  
  public function download_csv() {
  
    ob_clean();
    $filename = 'enrollments_' . date('d-m-Y') . '.csv';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('User Email'));
    fclose($output);
    
    exit();
  }

  public function download_excel() {
    ob_clean();
    $filename = 'enrollments_' . date('d-m-Y') . '.xlsx';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Cache-Control: max-age=0");

    // Output the header row
    echo "User Email\t\n";

    // You can add more rows like this:
    // echo "user@example.com\n";

    exit();
}


  public function quiz_download_csv_old() {
      $filename = 'Quiz_Enrollments_' . date('d-m-Y') . '.csv';
      
      header('Content-Type: text/csv');
      header('Content-Disposition: attachment;filename="' . $filename . '"');
      header('Cache-Control: max-age=0');

      $output = fopen('php://output', 'w');
      
      fputcsv($output, array('User Email')); 
      fclose($output);
      exit();
  }

  public function quiz_download_csv() {
    
    ob_clean();
    $filename = 'Quiz_Enrollments_' . date('d-m-Y') . '.csv';

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');
    
    $data = [
        ['User Email']
    ];

    if (!empty($data)) {

        foreach ($data as $row) {
            fputcsv($output, $row);
        }
    }
    
    fclose($output);
    exit();
}


public function quiz_download_excel() {
    // Prevent accidental output
    if (ob_get_length()) ob_end_clean();

    // Create a new spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Add sample header and row
    $sheet->setCellValue('A1', 'User Email');
    $sheet->setCellValue('A2', 'example@example.com'); // example row

    // File name
    $filename = 'Quiz_Enrollments_' . date('d-m-Y') . '.xlsx';

    // Set correct headers for Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    header('Expires: 0');

    // Save to output
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

  public function training_delete($id) {
    $this->load->model('Quiz_model');
    if ($this->Quiz_model->delete_trainings($id)) {
        redirect('admin/training_index');
    } else {
        show_error('Unable to delete training');
    }
}

 
public function training_index($param1 = "")
{
    $this->load->model('Quiz_model');
    
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');
    
    // Get filter parameters
    $start_date = $this->input->get('start_date');
    $end_date = $this->input->get('end_date');
    $search_term = $this->input->get('search');
    
    $this->load->model('TrainingTracker_model');
    // echo "Training Index method hit successfully.";

    $all_learning_items = $this->TrainingTracker_model->get_all_learning_items($start_date, $end_date, $search_term);

    // Pagination logic
    $total_learning_items = count($all_learning_items);
    $learning_items_per_page = 10;
    $learning_items_page = $this->input->get('lip') ?? 1;
    
    // Ensure page number doesn't exceed total pages
    $total_pages = ceil($total_learning_items / $learning_items_per_page);
    $learning_items_page = min($learning_items_page, max(1, $total_pages));
    
    $learning_items_offset = ($learning_items_page - 1) * $learning_items_per_page;

    // Slice the array to simulate pagination
    $paginated_learning_items = array_slice($all_learning_items, $learning_items_offset, $learning_items_per_page);

    // Store into view
    $data['learning_items'] = $paginated_learning_items;
    $data['learning_items_total'] = $total_learning_items;
    $data['learning_items_page'] = $learning_items_page;
    $data['learning_items_pages'] = $total_pages;
    $data['learning_items_offset'] = $learning_items_offset;
    $data['training_tracker_learning_items_analytics'] = $this->TrainingTracker_model->getTrainingTrackerAnalytics();
    $data['upcoming_sessions']= $this->TrainingTracker_model->getUpcomingSessions();
    // Create pagination links
    $lip_query = $_GET;
    unset($lip_query['lip']);
    $lip_base_url = current_url() . '?' . http_build_query($lip_query) . '&lip=';

    $learning_items_links = '';
    for ($i = 1; $i <= $data['learning_items_pages']; $i++) {
        $active = ($i == $learning_items_page) ? 'class="active-page"' : '';
        $learning_items_links .= "<a $active href='{$lip_base_url}{$i}'>$i</a> ";
    }
    $data['learning_items_pagination_links'] = $learning_items_links;

    // Other view data
    $data['page_name'] = 'training_index';
    $data['page_title'] = get_phrase('Individual');
    $this->load->view('backend/index', $data);
}


public function training_users($param1 = "") {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');

    if ($param1 == 'enrol') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
            $file = $_FILES['csv_file'];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->session->set_flashdata('errors', 'File upload error.');
                redirect('admin/training_users');
                return;
            }
            
            $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
            if ($fileType !== 'csv') {
                $this->session->set_flashdata('errors', 'Only CSV files are allowed.');
                redirect('admin/training_users');
                return;
            }
            
            if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                $headers = fgetcsv($handle);  
                $expected_headers = ['Employee ID','Employee Name'];
                if ($headers !== $expected_headers) {
                  $this->session->set_flashdata('errors', 'Unsupported CSV file!!');
                  redirect('admin/training_users');
                  fclose($handle);
                  return;
                }
  
                while (($data = fgetcsv($handle)) !== FALSE) {
                    if (isset($data[0]) && isset($data[1])) {
                        $emp_id = trim($data[0]);  
                        $emp_name = trim($data[1]);  
                        $training_id = $this->input->post('training_id');  
                        
                        $this->load->database();
                        $this->db->where('id', $training_id);
                        $training = $this->db->get('trainings')->row();
                        $new_emp_ids = $emp_id;
                        $new_emp_names = $emp_name;
                        
                        if ($training) {
                            if (!empty($training->emp_ids)) {
                                $emp_ids_array = explode(',', $training->emp_ids);
                                if (!in_array($emp_id, $emp_ids_array)) {
                                    $new_emp_ids = $training->emp_ids . ',' . $emp_id;
                                } else {
                                    $new_emp_ids = $training->emp_ids;   
                                }
                            }

                            if (!empty($training->emp_names)) {
                                $emp_names_array = explode(',', $training->emp_names);
                                if (!in_array($emp_name, $emp_names_array)) {
                                    $new_emp_names = $training->emp_names . ',' . $emp_name;
                                } else {
                                    $new_emp_names = $training->emp_names;   
                                }
                            }
                        }

                        $data_to_update = array(
                            'emp_ids' => $new_emp_ids,
                            'emp_names' => $new_emp_names
                        );

                        $this->db->where('id', $training_id);
                        $this->db->update('trainings', $data_to_update);
                        echo "Successfully added: $emp_name ($emp_id) to Training ID: $training_id<br />";
                    }
                }

                fclose($handle);   
                $this->session->set_flashdata('success_enrol', 'Employees Added Successfully');
                redirect('admin/training_index');
            } else {
                $this->session->set_flashdata('error', 'Unable to open the file.');
                redirect('admin/training_users');
            }
        } else {
            $this->session->set_flashdata('error', 'No file uploaded.');
            redirect('admin/training_users');
        }
    }

    $page_data['page_name'] = 'training_users';
    $page_data['page_title'] = get_phrase('Upload Training Users');
    $this->load->view('backend/index', $page_data);
}
 
    
 public function training_download_csv() {
    ob_clean();
    $filename = 'Training_Users_' . date('d-m-Y') . '.csv';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Employee ID', 'Employee Name'));
    fclose($output);
    exit();
}
  


 public function training_export($format = 'csv')
 {
    $this->load->model('Quiz_model');
    
    $start_date = $this->input->get('start_date');
    $end_date = $this->input->get('end_date');
    
    $data = $this->Quiz_model->get_trainings(null, null, $start_date, $end_date);
    
    $processed_data = array();
    foreach ($data as $row) {
        $emp_names = explode(',', $row['emp_names']);
        $emp_ids = explode(',', $row['emp_ids']);
        if (count($emp_names) === count($emp_ids)) {
            for ($i = 0; $i < count($emp_names); $i++) {
                $processed_data[] = array(
                    'Training Name' => $row['training_name'],
                    'Start Date' => date('d-m-Y', strtotime($row['start_date'])),
                    'End Date' => date('d-m-Y', strtotime($row['end_date'])),
                    'Duration' => $row['duration'],
                    'Trainer Name' => $row['trainer_name'],
                    'Employee Name' => trim($emp_names[$i]),
                    'Employee ID' => trim($emp_ids[$i])
                );
            }
        }
    }
    
    if ($format === 'csv') {
        ob_clean();
        $filename = "trainings_" . date('d-m-Y') . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, array('Training Name', 'Start Date', 'End Date', 'Duration', 'Trainer Name', 'Employee Name', 'Employee ID'));
        foreach ($processed_data as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }
 }



public function training_create()
{
    $this->load->database();

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
        return;
    }

    
    $error_message = '';

    if ($this->input->post()) {
        $training_data = array(
            'training_name' => trim($this->input->post('training_name')),
            'start_date' => $this->input->post('start_date'),
            'end_date' => $this->input->post('end_date'),
            'duration' => $this->input->post('duration') . ' Hrs',
            'trainer_name' => trim($this->input->post('trainer_name')),
            'emp_names' => $this->input->post('emp_names'),
            'emp_ids' => $this->input->post('emp_ids')
        );



        $this->db->where('TRIM(training_name)', $training_data['training_name']);
        $this->db->where('start_date', $training_data['start_date']);
        $this->db->where('end_date', $training_data['end_date']);
        $this->db->where('TRIM(trainer_name)', $training_data['trainer_name']);
        $query = $this->db->get('trainings')->row();

        if ($query) {
            $error_message = 'Training with the same name, Start and End Dates & Trainer already exists.';
        } else {
           
            if (!empty($training_data['duration'])) {
                $duration_value = str_replace(' Hrs', '', $training_data['duration']);
                if (!preg_match('/^\d+(\.\d{1,2})?$/', $duration_value)) {
                    $error_message = 'Please enter a valid number for duration (e.g., 2, 2.5, 2.25).';
                }
            }
            

            if (empty($error_message)) {
                if (!empty($training_data['training_name'])) {
	         

                    $training_data['Unique_survey_id'] = $this->generate_unique_survey_id();

                  $this->db->insert('trainings', $training_data);
                  $this->session->set_flashdata('success_training', 'Training Created Successfully!');
                  redirect(site_url('admin/training_index'), 'refresh');
                  return;
                  
                } else {
                  $error_message = 'Training Name is required.';
                }
            }
        }
    }

    
    $page_data['error_message'] = $error_message;
    $page_data['page_name'] = 'training_create';
    $page_data['page_title'] = get_phrase('Create Training');
    $this->load->view('backend/index', $page_data);
}

private function generate_unique_survey_id()
{
    $this->load->database();
    do {
        $id = strtoupper(bin2hex(random_bytes(6))); // 12-character hex string
        $this->db->where('Unique_survey_id', $id);
        $exists = $this->db->get('trainings')->row();
    } while ($exists);

    return $id;
}


public function training_update($id = NULL) {
    $this->load->model('Quiz_model');
    
    if ($id === NULL || !is_numeric($id)) {
        show_404();
        return;
    }

    $error_message = '';
    if ($this->input->post()) {
       
        $training_name = trim($this->input->post('training_name'));
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $duration = $this->input->post('duration') . ' Hrs';
        $trainer_name = trim($this->input->post('trainer_name'));

        $emp_names = $this->input->post('emp_name');
        $emp_ids = $this->input->post('emp_id');
        $emp_names_str = implode(',', $emp_names);
        $emp_ids_str = implode(',', $emp_ids);

        
        $data = array(
            'training_name' => $training_name,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'duration' => $duration,
            'trainer_name' => $trainer_name,
            'emp_names' => $emp_names_str,
            'emp_ids' => $emp_ids_str
        );

         
        $this->db->where('TRIM(training_name)', $training_name);
        $this->db->where('start_date', $start_date);
        $this->db->where('end_date', $end_date);
        $this->db->where('TRIM(trainer_name)', $trainer_name);
        $this->db->where('id !=', $id);  
        $existing_training = $this->db->get('trainings')->row();

        if ($existing_training) {
            $error_message = 'Training with the same name, Start and End Dates & Trainer already exists.';
        } elseif (!empty($duration)) {
            $duration_value = str_replace(' Hrs', '', $duration);
            if (!preg_match('/^\d+(\.\d{1,2})?$/', $duration_value)) {
                $error_message = 'Please enter a valid number for duration (e.g., 2, 2.5, 2.25).';
            }
        }

        if (empty($error_message)) {
            if ($this->Quiz_model->update_training($id, $data)) {
                $this->session->set_flashdata('success_training', 'Training Updated Successfully!');
 		redirect('admin/training_index');
            } else {
                $error_message = 'Unable to update training. Please try again later.';
            }
        }

       
        $this->load->view('backend/index', array(
            'page_name' => 'training_update',
            'page_title' => 'Update Training',
            'error_message' => $error_message,
            'training' => array(
                'id' => $id,
                'training_name' => $training_name,
                'start_date' => $start_date,
                'end_date' => $end_date,
                'duration' => $duration,
                'trainer_name' => $trainer_name,
                'emp_names' => $emp_names_str,
                'emp_ids' => $emp_ids_str
            )
        ));
    } else {
       
        $training = $this->Quiz_model->get_training($id);
        if (!$training) {
            show_404();
        }

        $this->load->view('backend/index', array(
            'page_name' => 'training_update',
            'page_title' => 'Update Training',
            'training' => $training
        ));
    }
}

 


        

  
public function individual_quiz_index($param1 = "") {
    $this->load->model('Quiz_model');

    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');

    $this->load->library('pagination');
    $quiz_id = (int)$this->input->get('quiz_id'); 

    if ($quiz_id > 0) {
        $this->db->where('id', $quiz_id);  
    }

    $this->db->where('department', $department_id);
    $query = $this->db->get('quizzes');
    $quizzes_filter = $query->result_array(); 

    $search_term = $this->input->get('search') ? $this->input->get('search') : '';
    $config['base_url'] = site_url('admin/individual_quiz_index');
    $config['total_rows'] = $this->Quiz_model->get_total_quizzes($search_term, $quiz_id); 
    $config['per_page'] = 10;  
    $config['uri_segment'] = 3; 
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';

    $this->pagination->initialize($config);
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    $data['search_term'] = $search_term;
    $data['quizzes'] = $this->Quiz_model->get_quizzes($config['per_page'], $page, $search_term, $quiz_id);
    $data['quizzes_filter'] = $quizzes_filter;
    $data['pagination'] = $this->pagination->create_links();

    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of {$config['total_rows']} entries";

    $data['counter_start'] = $start; // This is the important part

    $data['page_name'] = 'individual_quiz_index';
    $data['page_title'] = get_phrase('Individual');
    $this->load->view('backend/index', $data);
}

  

public function individual_quiz_create()
{
    $this->load->database();
    $user_id = $this->session->userdata('user_id');

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $department_id = $this->db->get_where('users', ['id' => $user_id])->row()->department_id;

    if ($this->input->post()) {
        $title = trim($this->input->post('title'));
        $timer = trim($this->input->post('timer'));
        $description = $this->input->post('description');

        $this->db->where('TRIM(title)', $title);
        $this->db->where('department', $department_id);
        $existing_quiz = $this->db->get('quizzes')->row();

        if ($existing_quiz) {
            redirect(site_url('admin/individual_quiz_create?error=exists'), 'refresh');
            return;
        }

        $data = [
            'title' => $title,
            'timer' => $timer,
            'description' => $description,
            'department' => $department_id
        ];

        if ($this->db->insert('quizzes', $data)) {
            redirect(site_url('admin/individual_quiz_create?success=1'), 'refresh');
            
            return;
        }
    }

    $page_data['page_name'] = 'individual_quiz_create';
    $page_data['page_title'] = 'Individual Quiz Create';
    $this->load->view('backend/index', $page_data);
}

public function individual_quiz_update($id = NULL) {
    $this->load->model('Quiz_model');
    
     $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;
    if ($id === NULL || !is_numeric($id)) {
        show_404();
        return;
    }

    if ($this->input->post()) {
        $title = trim($this->input->post('title'));  
	$timer = trim($this->input->post('timer'));

        $description = $this->input->post('description');
        if ($this->Quiz_model->is_title_unique($title, $id)) {
          $data = array(
            'title' => $title,
	    'timer' => $timer,
            'description' => $description,
	    'department' => $department_id
          );

          if ($this->Quiz_model->update_quiz($id, $data)) {
             $this->session->set_flashdata('flash_message', 'Quiz updated successfully!');
             redirect('admin/individual_quiz_index');
          } else {
               $this->load->view('backend/index', array(
                    'page_name' => 'individual_quiz_update',
                    'page_title' => 'Update Quiz',
                    'error' => 'Unable to update quiz',
                    'quiz' => array('id' => $id, 'title' => $title, 'description' => $description),
                    'show_error_modal' => true   
                ));
            }
        } else {
            $this->session->set_flashdata('error_message', 'A Quiz with this title already Exists. Please use a Different title');
	     redirect('admin/individual_quiz_update/' . $id);

            $this->load->view('backend/index', array(
                'page_name' => 'individual_quiz_update',
                'page_title' => 'Update Quiz',
                'error' => $this->session->flashdata('error_message'),
                'quiz' => array('id' => $id, 'title' => $title, 'description' => $description),
                'show_error_modal' => false   
            ));
        }
    } else {
        $quiz = $this->Quiz_model->get_quiz($id);
        if (!$quiz) {
            show_404();
        }
        
        $this->load->view('backend/index', array(
            'page_name' => 'individual_quiz_update',
            'page_title' => 'Update Quiz',
            'quiz' => $quiz,
            'show_error_modal' => false   
        ));
    }
}

public function individual_quiz_delete($id) {
    $this->load->model('Quiz_model');
    if ($this->Quiz_model->delete_quiz($id)) {
        redirect('admin/individual_quiz_index');
    } else {
        show_error('Unable to delete quiz');
    }
}


public function individual_question_delete($id) {
    $this->load->model('Question_model');
    if ($this->Question_model->delete_question($id)) {
      redirect($this->input->server('HTTP_REFERER'));
    } else {
        show_error('Unable to delete question');
    }
}

public function quiz_enrolment_delete($id) {
    $this->load->model('Quiz_model');
    if ($this->Quiz_model->delete_enrol_quiz_user($id)) {
      $this->session->set_flashdata('flash_message', 'User Un-Enrolled Successfully!');
      redirect($this->input->server('HTTP_REFERER'));
    } else {
        show_error('Unable to delete question');
    }
}

 public function quiz_reinitiate($id) {
   $this->load->model('Quiz_model');
    if ($this->Quiz_model->reinitiate_enrol_quiz_user($id)) {
      $this->session->set_flashdata('flash_message', 'Quiz Re-initiated Successfully!');
      redirect($this->input->server('HTTP_REFERER'));
    } else {
        show_error('Unable to Re-initiate Quiz');
    }
  }


    public function individual_quiz_view_old($quiz_id = "") {
        $quiz_id = intval($quiz_id);
    
        $this->load->database();
    
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
    
        check_permission('enrolment');
    
        $this->load->library('pagination');
        $this->load->model('Question_model');
        $this->load->model('Quiz_model');
    
        $config['base_url'] = site_url('admin/individual_quiz_view/' . $quiz_id); 
        $config['total_rows'] = $this->Question_model->get_total_questions($quiz_id); 
        $config['per_page'] = 10;  
        $config['uri_segment'] = 4; 
        $config['full_tag_open'] = '<div class="pagination">';
        $config['full_tag_close'] = '</div>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Previous';
        $config['num_tag_open'] = '<span>';
        $config['num_tag_close'] = '</span>';
        $config['cur_tag_open'] = '<span class="current">';
        $config['cur_tag_close'] = '</span>';
         
        $this->pagination->initialize($config);
    
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        $offset = ($current_page - 1) * $config['per_page'];
        
        $page_data['questions'] = $this->Question_model->get_questions($quiz_id, $config['per_page'], $page);
        $page_data['pagination'] = $this->pagination->create_links();
    
        $page_data['quiz'] = $this->Quiz_model->get_quiz($quiz_id);
     
    
        // Handle adding a new question
        if ($this->input->post() && !$this->input->post('question_id')) {
	      $question_text = $this->input->post('question_text');
            
              $data = array(
                'quiz_id' => $quiz_id,
                'question_text' => $question_text,
                'optiona' => $this->input->post('optiona'),
                'optionb' => $this->input->post('optionb'),
                'optionc' =>(($this->input->post('optionc')) ? ($this->input->post('optionc')) : '--'),
		'optiond' =>(($this->input->post('optiond')) ? ($this->input->post('optiond')) : '--'),
                'correct_ans' => $this->input->post('correct_ans'),
            );
    
            if ($this->db->insert('questions', $data)) {
                redirect(site_url('admin/individual_quiz_view/' . $quiz_id), 'refresh');
            }
          
        }
    
        if (empty($page_data['quiz'])) {
            show_404();
        }
    
        $page_data['page_name'] = 'individual_quiz_view';
        $page_data['page_title'] = 'Individual Quiz View';
        $this->load->view('backend/index', $page_data);
    }


  public function individual_quiz_view($quiz_id = "") {
    $quiz_id = intval($quiz_id);

    $this->load->database();

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');

    $this->load->library('pagination');
    $this->load->model('Question_model');
    $this->load->model('Quiz_model');

    $config['base_url'] = site_url('admin/individual_quiz_view/' . $quiz_id);
    $config['total_rows'] = $this->Question_model->get_total_questions($quiz_id);
    $config['per_page'] = 10;
    $config['uri_segment'] = 4;
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';

    $this->pagination->initialize($config);

    $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

    $page_data['questions'] = $this->Question_model->get_questions($quiz_id, $config['per_page'], $page);
    $page_data['pagination'] = $this->pagination->create_links();

    $page_data['quiz'] = $this->Quiz_model->get_quiz($quiz_id);

    // Handle adding or editing a question
    if ($this->input->post()) {
        // If the question_id is present, we're editing an existing question
        $question_id = $this->input->post('question_id');
        $question_text = trim($this->input->post('question_text'));
        $this->db->where('quiz_id', $quiz_id);
        $this->db->where('TRIM(question_text)', $question_text);
        $existing_question = $this->db->get('questions')->row();

        if ($existing_question && $existing_question->id != $question_id) {
            // Set flash data for the error message
            $this->session->set_flashdata('error_message', 'This question already exists in the quiz. Please use a different question.');
        } else {
            $data = array(
                'quiz_id' => $quiz_id,
                'question_type' => $this->input->post('question_type'),
		'question_text' => $question_text,
		
                'optiona' => $this->input->post('optiona'),
                'optionb' => $this->input->post('optionb'),
                'optionc' => (($this->input->post('optionc')) ? ($this->input->post('optionc')) : '--'),
                'optiond' => (($this->input->post('optiond')) ? ($this->input->post('optiond')) : '--'),
                'correct_ans' => $this->input->post('correct_ans'),
            );

            if ($question_id) {
                // Update the existing question
                $this->db->where('id', $question_id);
                $this->db->update('questions', $data);
                $this->session->set_flashdata('success_questions', 'Question Updated Successfully.');
            } else {
                // Insert a new question
                $this->db->insert('questions', $data);
                $this->session->set_flashdata('success_questions', 'Question Added Successfully.');
            }
            redirect(site_url('admin/individual_quiz_view/' . $quiz_id), 'refresh');
        }
    }

    if (empty($page_data['quiz'])) {
        show_404();
    }

    $page_data['page_name'] = 'individual_quiz_view';
    $page_data['page_title'] = 'Individual Quiz View';
    $this->load->view('backend/index', $page_data);
}

    
   
  public function quiz_user_enrolment($param1 = "") {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    // CHECK ACCESS PERMISSION 
    check_permission('enrolment');
     $this->load->database();
     $this->db->select('quizzes.id, quizzes.title');
     $this->db->from('quizzes');
     $this->db->join('questions', 'questions.quiz_id = quizzes.id', 'left');
     $this->db->group_by('quizzes.id');
     $this->db->having('COUNT(questions.id) >', 0);
     $query = $this->db->get();
     $quizzes = $query->result_array();


     $this->db->select('id, first_name as name');
     $this->db->from('users');
     $this->db->where('role_id', 2);   
     $users_query = $this->db->get();
     $users = $users_query->result_array();

     if ($param1 == 'enrol') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $quiz_id = $this->input->post('quiz_id');
            $user_ids = $this->input->post('user_ids');
           

            if (empty($quiz_id) || empty($user_ids)) {
                $this->session->set_flashdata('error', 'Quiz and Users are required.');
                redirect('admin/quiz_user_enrolment');
                return;
            }

            foreach ($user_ids as $user_id) {
                // Check if user exists
                 $user = $this->crud_model->get_user_by_id($user_id);
                if ($user) {
                    $pair_key = $quiz_id . '_' . $user_id;
                    $exists = $this->crud_model->quiz_check_if_exists($quiz_id, $user_id);

                    if (!$exists) {
                        $this->crud_model->quiz_enrol_bulk_student($quiz_id, $user_id);

                        // Fetch quiz title
                        $this->db->select('title');
                        $this->db->from('quizzes');
                        $this->db->where('id', $quiz_id);
                        $query = $this->db->get();
                        $quiz = $query->row();
                        $quiz_name = $quiz ? $quiz->title : 'Unknown Quiz';

                        $user_name = $user->first_name . ' ' . $user->last_name;
                        $message = "Dear $user_name,<br><br>";
                        $message .= "You have been successfully enrolled in the Quiz: <strong>$quiz_name</strong>.<br><br>";
                        $message .= "Please login in this link <strong>'http://192.168.12.113/academy-lms'</strong> with your credentials and do check on the same.<br><br>";
                        $message .= "<strong>Best regards,<strong><br>";
                        $message .= "Academy-LMS<br>";

                        // Send email
                        $this->load->library('email');
                        $this->email->from('mohamed.owais@apmosys.com', 'Academy-LMS');
                        $this->email->to($user->email);
                        $this->email->subject('Quiz Enrollment Confirmation');
                        $this->email->message($message);

                        if (!$this->email->send()) {
                            echo "Failed to send email to: " . $user->email . "<br />";
                            echo $this->email->print_debugger();
                        }
                    }
                } else {
                    echo "User not found: $user_id<br />";
                }
            }

            $this->session->set_flashdata('success_enrol', 'Users Enrolled Successfully.');
            redirect('admin/quiz_enrolment_data');
        } else {
            $this->session->set_flashdata('error', 'Invalid request method.');
            redirect('admin/quiz_user_enrolment');
        }
    }

    $page_data['quizzes'] = $quizzes;
    $page_data['users'] = $users;
    $page_data['page_name'] = 'quiz_user_enrolment';
    $page_data['page_title'] = get_phrase('Quiz User Enrolment');
    $this->load->view('backend/index', $page_data);
}

public function get_non_enrolled_users_quiz() {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

     $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

    $quiz_id = $this->input->get('quiz_id');
  
    log_message('debug', 'Quiz ID: ' . $quiz_id);

    if (empty($quiz_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Quiz ID is required']);
        return;
    }

    $this->db->select('user_id');
    $this->db->from('quiz_enrol');
    $this->db->where('quiz_id', $quiz_id);
    $enrolled_users_query = $this->db->get();

    $enrolled_user_ids = [];
    if ($enrolled_users_query->num_rows() > 0) {
        foreach ($enrolled_users_query->result_array() as $row) {
            $enrolled_user_ids[] = $row['user_id'];
        }
    }

    $this->db->select('id, CONCAT(first_name," ( ",(email), " )") as name');
    $this->db->from('users');
    $this->db->where('role_id', 2);  
    $this->db->where('department_id', $department_id);
    $this->db->like('email', '@apmosys.com');
    
    if (!empty($enrolled_user_ids)) {
        $this->db->where_not_in('id', $enrolled_user_ids);  
    }

    $users_query = $this->db->get();
    if ($users_query->num_rows() > 0) {
        $users = $users_query->result_array();
        echo json_encode(['status' => 'success', 'users' => $users]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No users found']);
    }
 }

 public function get_non_enrolled_users_course() {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;

    $course_id = $this->input->get('course_id');
  
    log_message('debug', 'Course ID: ' . $course_id);

    if (empty($course_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Course ID is required']);
        return;
    }

    $this->db->select('user_id');
    $this->db->from('enrol');
    $this->db->where('course_id', $course_id);
    $enrolled_users_query = $this->db->get();

    $enrolled_user_ids = [];
    if ($enrolled_users_query->num_rows() > 0) {
        foreach ($enrolled_users_query->result_array() as $row) {
            $enrolled_user_ids[] = $row['user_id'];
        }
    }

    $this->db->select('id, CONCAT(first_name," ( ",(email), " )") as name');
    $this->db->from('users');
    $this->db->where('role_id', 2);  
    $this->db->where('department_id', $department_id);
    $this->db->like('email', '@apmosys.com');
    
    if (!empty($enrolled_user_ids)) {
        $this->db->where_not_in('id', $enrolled_user_ids);  
    }

    $users_query = $this->db->get();
    if ($users_query->num_rows() > 0) {
        $users = $users_query->result_array();
        echo json_encode(['status' => 'success', 'users' => $users]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No users found']);
    }
}

 public function get_non_enrolled_users() {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;


    $survey_id = $this->input->get('survey_id');
  
    log_message('debug', 'Survey ID: ' . $survey_id);

    if (empty($survey_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Survey ID is required']);
        return;
    }

    $this->db->select('user_id');
    $this->db->from('survey_enrol');
    $this->db->where('survey_id', $survey_id);
    $enrolled_users_query = $this->db->get();

    $enrolled_user_ids = [];
    if ($enrolled_users_query->num_rows() > 0) {
        foreach ($enrolled_users_query->result_array() as $row) {
            $enrolled_user_ids[] = $row['user_id'];
        }
    }

    $this->db->select('id, CONCAT(first_name," ",last_name," ( ",(email), " )") as name');
    $this->db->from('users');
    $this->db->where('role_id', 2);  
    $this->db->where('department_id', $department_id);
    $this->db->like('email', '@apmosys.com');
    if (!empty($enrolled_user_ids)) {
        $this->db->where_not_in('id', $enrolled_user_ids);  
    }

    $users_query = $this->db->get();
    if ($users_query->num_rows() > 0) {
        $users = $users_query->result_array();
        echo json_encode(['status' => 'success', 'users' => $users]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No users found']);
    }
}

   

  public function survey_user_enrolment($param1 = "") {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    // CHECK ACCESS PERMISSION 
    check_permission('enrolment');

    $this->load->database();
    
    $this->db->select('surveys.id, surveys.title');
    $this->db->from('surveys');
    $this->db->join('survey_questions', 'survey_questions.survey_id = surveys.id', 'left');
    $this->db->group_by('surveys.id');
    $this->db->having('COUNT(survey_questions.id) >', 0);
    $query = $this->db->get();
    $surveys = $query->result_array();

  
    $this->db->select('id, CONCAT(first_name, " ", last_name) as name');
    $this->db->from('users');
    $this->db->where('role_id', 2);   
    $users_query = $this->db->get();
    $users = $users_query->result_array();

    if ($param1 == 'enrol') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $survey_id = $this->input->post('survey_id');
            $user_ids = $this->input->post('user_ids');
            
            if (empty($survey_id) || empty($user_ids)) {
                $this->session->set_flashdata('error', 'Survey and Users are required.');
                redirect('admin/survey_user_enrolment');
                return;
            }

            foreach ($user_ids as $user_id) {
                // Check if user exists
                 $user = $this->crud_model->get_user_by_id($user_id);
                if ($user) {
                    $pair_key = $survey_id . '_' . $user_id;
                     $exists = $this->crud_model->survey_check_if_exists($survey_id, $user_id);

                    if (!$exists) {
                        $this->crud_model->survey_enrol_bulk_student($survey_id, $user_id);

                        // Fetch quiz title
                        $this->db->select('title');
                        $this->db->from('surveys');
                        $this->db->where('id', $survey_id);
                        $query = $this->db->get();
                        $survey = $query->row();
                        $survey_name = $survey ? $survey->title : 'Unknown Survey';
                        $user_name = $user->first_name . ' ' . $user->last_name;
                        
                        $message = "Dear $user_name,<br><br>";
                        $message .= "You have been successfully enrolled in the Survey: <strong>$survey_name</strong>.<br><br>";
                        $message .= "Please login in this link <strong>'http://192.168.12.113/academy-lms'</strong> with your credentials and do check on the same.<br /><br />";
                        $message .= "<strong>Best regards,<strong><br>";
                        $message .= "Academy-LMS<br>";

                        // Send email
                        $this->load->library('email');
                        $this->email->from('mohamed.owais@apmosys.com', 'Academy-LMS');
                        $this->email->to($user->email);
                        $this->email->subject('Survey Enrollment Confirmation');
                        $this->email->message($message);

                        if (!$this->email->send()) {
                            echo "Failed to send email to: " . $user->email . "<br />";
                            echo $this->email->print_debugger();
                        }
                    }
                } else {
                    echo "User not found: $user_id<br />";
                }
            }

            $this->session->set_flashdata('success_enrol', 'Users Enrolled Successfully.');
            redirect('admin/survey_enrolment_data');
        } else {
            $this->session->set_flashdata('error', 'Invalid request method.');
            redirect('admin/survey_user_enrolment');
        }
    }

    $page_data['surveys'] = $surveys;
    $page_data['users'] = $users;   
    $page_data['page_name'] = 'survey_user_enrolment';
    $page_data['page_title'] = get_phrase('Survey User Enrolment');
    $this->load->view('backend/index', $page_data);
}


public function quiz_bulk_enrolment($param1 = "") {
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    check_permission('enrolment');
    if ($param1 == 'enrol') {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['bulk_file'])) {
            $file = $_FILES['bulk_file'];
            $processed_pairs = [];
            $processed_emails = [];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->session->set_flashdata('errors', 'File upload error.');
                redirect('admin/quiz_bulk_enrolment');
                return;
            }

            $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
            $allowedTypes = ['csv', 'xls', 'xlsx'];

            if (!in_array(strtolower($fileType), $allowedTypes)) {
                $this->session->set_flashdata('errors', 'Only CSV, XLS, and XLSX files are allowed.');
                redirect('admin/quiz_bulk_enrolment');
                return;
            }

            $quiz_id = $this->input->post('quiz_id');
            $emails = [];

            if ($fileType === 'csv') {
                if (($handle = fopen($file['tmp_name'], 'r')) !== FALSE) {
                    $headers = fgetcsv($handle);
                    if ($headers !== ['User Email']) {
                        $this->session->set_flashdata('errors', 'Unsupported CSV format. Please use the template.');
                        fclose($handle);
                        redirect('admin/quiz_bulk_enrolment');
                        return;
                    }

                    while (($data = fgetcsv($handle)) !== FALSE) {
                        if (!empty($data[0])) {
                            $emails[] = trim($data[0]);
                        }
                    }
                    fclose($handle);
                }
            } else {
                $spreadsheet = IOFactory::load($file['tmp_name']);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray();

                if (empty($rows) || strtolower(trim($rows[0][0])) !== 'user email') {
                    $this->session->set_flashdata('errors', 'Unsupported Excel format. Header must be "User Email".');
                    redirect('admin/quiz_bulk_enrolment');
                    return;
                }

                for ($i = 1; $i < count($rows); $i++) {
                    $email = trim($rows[$i][0]);
                    if (!empty($email)) {
                        $emails[] = $email;
                    }
                }
            }

            if (empty($emails)) {
                $this->session->set_flashdata('errors', 'The file contains no user emails.');
                redirect('admin/quiz_bulk_enrolment');
                return;
            }

            foreach ($emails as $email) {
                $user = $this->crud_model->get_user_by_email($email);
                if ($user) {
                    $user_id = $user->id;
                    $pair_key = $quiz_id . '_' . $user_id;

                    if (!isset($processed_pairs[$pair_key])) {
                        $exists = $this->crud_model->quiz_check_if_exists($quiz_id, $user_id);
                        if (!$exists) {
                            $this->crud_model->quiz_enrol_bulk_student($quiz_id, $user_id);

                            $this->db->select('title');
                            $this->db->from('quizzes');
                            $this->db->where('id', $quiz_id);
                            $quiz = $this->db->get()->row();
                            $quiz_name = $quiz ? $quiz->title : 'Unknown Quiz';

                            $user_name = $user->first_name . ' ' . $user->last_name;
                            $message = "Dear $user_name,<br><br>";
                            $message .= "You have been successfully enrolled in the Quiz: <strong>$quiz_name</strong>.<br><br>";
                            $message .= "Please login at <strong>http://192.168.12.113/academy-lms</strong> with your credentials.<br><br>";
                            $message .= "<strong>Best regards,<strong><br>Academy-LMS<br>";

                            if (!in_array($email, $processed_emails)) {
                                $this->load->library('email');
                                $this->email->from('mohamed.owais@apmosys.com', 'Academy-LMS');
                                $this->email->to($email);
                                $this->email->subject('Quiz Enrollment Confirmation');
                                $this->email->message($message);

                                if (!$this->email->send()) {
                                    echo "Failed to send email to: $email<br />";
                                    echo $this->email->print_debugger();
                                }

                                $processed_emails[] = $email;
                            }
                        }
                        $processed_pairs[$pair_key] = true;
                    }
                } else {
                    echo "Email not found: $email<br />";
                }
            }

            $this->session->set_flashdata('success_enrol', 'Users Enrolled Successfully.');
            redirect('admin/quiz_enrolment_data');
        } else {
            $this->session->set_flashdata('error', 'No file uploaded.');
            redirect('admin/quiz_bulk_enrolment');
        }
    }

    $page_data['page_name'] = 'quiz_bulk_enrolment';
    $page_data['page_title'] = get_phrase('Quiz Bulk Enrolment');
    $this->load->view('backend/index', $page_data);
}
    public function quiz_enrolment_history($quiz_id = null)
 {
    $this->load->model('Quiz_model');
    
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');
    
    if (!$quiz_id || !is_numeric($quiz_id)) {
        show_error('Invalid quiz ID');
    }

    $this->load->library('pagination');
     $search_term = $this->input->get('search') ? $this->input->get('search') : '';
    $config['base_url'] = site_url('admin/quiz_enrolment_history/' . $quiz_id);
    $config['total_rows'] = $this->Quiz_model->get_total_enrolments($quiz_id,$search_term);
    $config['per_page'] = 10;  
    $config['uri_segment'] = 4; 
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';

    $this->pagination->initialize($config);

    $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
    $data['search_term'] = $search_term;
    $data['enrolments'] = $this->Quiz_model->get_enrolments($quiz_id, $config['per_page'], $page, $search_term);
    $data['pagination'] = $this->pagination->create_links();
    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
    $data['page_name'] = 'quiz_enrolment_history';
    $data['page_title'] = get_phrase('Individual');
    $data['quiz_id'] = $quiz_id;
    $this->load->view('backend/index', $data);
}

public function quiz_enrolment_export($quiz_id) {
  
    $this->load->model('Quiz_model');

    if (!$quiz_id || !is_numeric($quiz_id)) {
        show_error('Invalid quiz ID');
    }

    $enrolments = $this->Quiz_model->get_enrolments($quiz_id,null,null);
    $filename = "Quiz_Enrollment_history_" . date('d-m-Y') . ".csv";
    ob_clean();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Quiz Title', 'Enrolled User', 'Enrolled Date', 'User Type', 'College ID', 'University', 'Score']);
    foreach ($enrolments as $enrolment) {
        $date = new DateTime($enrolment['date_added']);
        $formattedDate = $date->format('d-m-Y'); 
	$userType = (strpos($enrolment['email'], '@apmosys.com') !== false) ? 'ApMoSys user' : 'External user';
        fputcsv($output, [
            $enrolment['quiz_title'],
            $enrolment['user_name'],
            $formattedDate,
            $userType,
            $enrolment['college_id'] ?: 'NA',
            $enrolment['university'] ?: 'NA',
            $enrolment['comp_progress'] . '%'
        ]);
    }
    fclose($output);
    exit();
}

public function quiz_enrolment_data()
{
    $this->load->model('Quiz_model');
    
     $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;   
 
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('enrolment');
    
    $this->load->library('pagination');
     $quiz_id = (int)$this->input->get('quiz_id');
     
     // Log the quiz_id for debugging
    log_message('debug', 'Quiz ID: ' . $quiz_id);

    // Begin the query with quiz_enrol table
    $this->db->select('DISTINCT(quizzes.title) as title,quizzes.id');
    $this->db->from('quiz_enrol');
    $this->db->join('quizzes', 'quizzes.id = quiz_enrol.quiz_id', 'left');
    
    // If quiz_id is provided, apply the filter
    if ($quiz_id > 0) {
        $this->db->where('quiz_enrol.quiz_id', $quiz_id);
    }

    $this->db->where('quizzes.department', $department_id);

    // Search functionality for quiz title
    $search_term = $this->input->get('search') ? $this->input->get('search') : '';
    if ($search_term != '') {
        $this->db->like('quizzes.title', $search_term);
    }

    // Log the query for debugging
    log_message('debug', 'Last query: ' . $this->db->last_query());
    
    // Execute the query and get the result
    $query = $this->db->get();
    
    // Check if the query failed
    if (!$query) {
        log_message('error', 'Query failed: ' . $this->db->_error_message());
    }
    
    // Store the results into the $quizzes_filter variable
    $quizzes_filter = $query->result_array(); 
    $config['base_url'] = site_url('admin/quiz_enrolment_data');
    $config['total_rows'] = $this->Quiz_model->get_total_quizzes_new($search_term,$quiz_id);
    $config['per_page'] = 10;  
    $config['uri_segment'] = 3; 
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';

    $this->pagination->initialize($config);

    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    $data['search_term'] = $search_term;
    $data['quizzes'] = $this->Quiz_model->get_quizzes_new($config['per_page'], $page, $search_term,$quiz_id);
    $data['quizzes_filter'] = $quizzes_filter;
    $data['pagination'] = $this->pagination->create_links();
    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";
    $data['page_name'] = 'quiz_enrolment_data';
    $data['page_title'] = get_phrase('Quiz Enrolment Data');
    $data['offset'] = $page;
    $this->load->view('backend/index', $data);
}
        
       

   public function shortcut_enrol_student()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('enrolment');

        echo $this->crud_model->shortcut_enrol_a_student_manually();
    }

    public function admin_revenue($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('revenue');

        if ($param1 != "") {
            $date_range                   = $this->input->get('date_range');
            $date_range                   = explode(" - ", $date_range);
            $page_data['timestamp_start'] = strtotime($date_range[0] . ' 00:00:00');
            $page_data['timestamp_end']   = strtotime($date_range[1] . ' 23:59:59');
        } else {
            $page_data['timestamp_start'] = strtotime(date("m/01/Y 00:00:00"));
            $page_data['timestamp_end']   = strtotime(date("m/t/Y 23:59:59"));
        }

        $page_data['page_name'] = 'admin_revenue';
        $page_data['payment_history'] = $this->crud_model->get_revenue_by_user_type($page_data['timestamp_start'], $page_data['timestamp_end'], 'admin_revenue');
        $page_data['page_title'] = get_phrase('admin_revenue');



        $this->load->view('backend/index', $page_data);
    }

    public function instructor_revenue($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('revenue');

        $page_data['page_name'] = 'instructor_revenue';
        $page_data['payment_history'] = $this->crud_model->get_revenue_by_user_type("", "", 'instructor_revenue');
        $page_data['page_title'] = get_phrase('instructor_revenue');
        $this->load->view('backend/index', $page_data);
    }

    function invoice($payout_id = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $page_data['page_name'] = 'invoice';
        $page_data['payout_id'] = $payout_id;
        $page_data['page_title'] = get_phrase('invoice');
        $this->load->view('backend/index', $page_data);
    }

    public function enrol_history_delete($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('enrolment');

        $this->crud_model->delete_enrol_history($param1);
        $this->session->set_flashdata('flash_message', get_phrase('data_deleted_successfully'));
        redirect(site_url('admin/enrol_history'), 'refresh');
    }

  public function enrol_history($param1 = "",$param2="",$param3="")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('enrolment');

	if (($param1 != "") || ($param2 != "") || ($param3 != "")) {

            $date_range                   = $this->input->get('date_range');
            $date_range                   = explode(" - ", $date_range);
            $page_data['timestamp_start'] = strtotime($date_range[0]);
            $page_data['timestamp_end']   = strtotime($date_range[1]);

            $user_id_data                    = $this->input->get('user_id');
            $course_id_data                  = $this->input->get('course_id');
           /* $page_data['user_id']         = $this->input->get('user_id');
            $page_data['course_id']       = $this->input->get('course_id');*/
       } else {
            $first_day_of_month = "1 " . date("M") . " " . date("Y") . ' 00:00:00';
            $last_day_of_month = date("t") . " " . date("M") . " " . date("Y") . ' 23:59:59';
            $page_data['timestamp_start']   = strtotime($first_day_of_month);
            $page_data['timestamp_end']     = strtotime($last_day_of_month);
        }
        $page_data['page_name'] = 'enrol_history';
        $page_data['enrol_history'] = $this->crud_model->enrol_history_by_date_range_progress($page_data['timestamp_start'], $page_data['timestamp_end'],$user_id_data,$course_id_data);

        $page_data['page_title'] = get_phrase('enrol_history');
        $this->load->view('backend/index', $page_data);
    } 


    public function purchase_history()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $page_data['page_name'] = 'purchase_history';
        $page_data['purchase_history'] = $this->crud_model->purchase_history();
        $page_data['page_title'] = get_phrase('purchase_history');
        $this->load->view('backend/index', $page_data);
    }

    public function system_settings($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('settings');

        if ($param1 == 'system_update') {
            $this->crud_model->update_system_settings();
            $this->session->set_flashdata('flash_message', get_phrase('system_settings_updated'));
            redirect(site_url('admin/system_settings'), 'refresh');
        }

        if ($param1 == 'logo_upload') {
            move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/backend/logo.png');
            $this->session->set_flashdata('flash_message', get_phrase('backend_logo_updated'));
            redirect(site_url('admin/system_settings'), 'refresh');
        }

        if ($param1 == 'favicon_upload') {
            move_uploaded_file($_FILES['favicon']['tmp_name'], 'assets/favicon.png');
            $this->session->set_flashdata('flash_message', get_phrase('favicon_updated'));
            redirect(site_url('admin/system_settings'), 'refresh');
        }

        $page_data['languages']  = $this->crud_model->get_all_languages();
        $page_data['page_name'] = 'system_settings';
        $page_data['page_title'] = get_phrase('system_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function frontend_settings($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('settings');

        if ($param1 == 'frontend_update') {
            $this->crud_model->update_frontend_settings();
            $this->session->set_flashdata('flash_message', get_phrase('frontend_settings_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }

        if ($param1 == 'recaptcha_update') {
            $this->crud_model->update_recaptcha_settings();
            $this->session->set_flashdata('flash_message', get_phrase('recaptcha_settings_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }

        if ($param1 == 'banner_image_update') {
            $this->crud_model->update_frontend_banner();
            $this->session->set_flashdata('flash_message', get_phrase('banner_image_update'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }
        if ($param1 == 'light_logo') {
            $this->crud_model->update_light_logo();
            $this->session->set_flashdata('flash_message', get_phrase('logo_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }
        if ($param1 == 'dark_logo') {
            $this->crud_model->update_dark_logo();
            $this->session->set_flashdata('flash_message', get_phrase('logo_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }
        if ($param1 == 'small_logo') {
            $this->crud_model->update_small_logo();
            $this->session->set_flashdata('flash_message', get_phrase('logo_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }
        if ($param1 == 'favicon') {
            $this->crud_model->update_favicon();
            $this->session->set_flashdata('flash_message', get_phrase('favicon_updated'));
            redirect(site_url('admin/frontend_settings'), 'refresh');
        }

        $page_data['page_name'] = 'frontend_settings';
        $page_data['page_title'] = get_phrase('frontend_settings');
        $this->load->view('backend/index', $page_data);
    }
    public function payment_settings($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('settings');

        if ($param1 == 'system_currency') {
            $this->crud_model->update_system_currency();
            redirect(site_url('admin/payment_settings'), 'refresh');
        }
        if ($param1 == 'paypal_settings') {
            $this->crud_model->update_paypal_settings();
            redirect(site_url('admin/payment_settings'), 'refresh');
        }
        if ($param1 == 'stripe_settings') {
            $this->crud_model->update_stripe_settings();
            redirect(site_url('admin/payment_settings'), 'refresh');
        }

        $page_data['page_name'] = 'payment_settings';
        $page_data['page_title'] = get_phrase('payment_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function smtp_settings($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('settings');

        if ($param1 == 'update') {
            $this->crud_model->update_smtp_settings();
            $this->session->set_flashdata('flash_message', get_phrase('smtp_settings_updated_successfully'));
            redirect(site_url('admin/smtp_settings'), 'refresh');
        }

        $page_data['page_name'] = 'smtp_settings';
        $page_data['page_title'] = get_phrase('smtp_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function instructor_settings($param1 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('user');
        check_permission('instructor');

        if ($param1 == 'update') {
            $this->crud_model->update_instructor_settings();
            $this->session->set_flashdata('flash_message', get_phrase('instructor_settings_updated'));
            redirect(site_url('admin/instructor_settings'), 'refresh');
        }

        $page_data['page_name'] = 'instructor_settings';
        $page_data['page_title'] = get_phrase('instructor_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function theme_settings($action = '')
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('theme');

        $page_data['page_name']  = 'theme_settings';
        $page_data['page_title'] = get_phrase('theme_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function theme_actions($action = "", $theme = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('theme');

        if ($action == 'activate') {
            $theme_to_active  = $this->input->post('theme');
            $installed_themes = $this->crud_model->get_installed_themes();
            if (in_array($theme_to_active, $installed_themes)) {
                $this->crud_model->activate_theme($theme_to_active);
                echo true;
            } else {
                echo false;
            }
        } elseif ($action == 'remove') {
            if ($theme == get_frontend_settings('theme')) {
                $this->session->set_flashdata('error_message', get_phrase('activate_a_theme_first'));
            } else {
                $this->crud_model->remove_files_and_folders(APPPATH . '/views/frontend/' . $theme);
                $this->crud_model->remove_files_and_folders(FCPATH . '/assets/frontend/' . $theme);
                $this->session->set_flashdata('flash_message', $theme . ' ' . get_phrase('theme_removed_successfully'));
            }
            redirect(site_url('admin/theme_settings'), 'refresh');
        }
    }

    public function courses()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('course');

        $page_data['selected_category_id']   = isset($_GET['category_id']) ? $_GET['category_id'] : "all";
        $page_data['selected_instructor_id'] = isset($_GET['instructor_id']) ? $_GET['instructor_id'] : "all";
        $page_data['selected_price']         = isset($_GET['price']) ? $_GET['price'] : "all";
        $page_data['selected_status']        = isset($_GET['status']) ? $_GET['status'] : "all";

        // Courses query is used for deciding if there is any course or not. Check the view you will get it
        $page_data['courses']                = $this->crud_model->filter_course_for_backend($page_data['selected_category_id'], $page_data['selected_instructor_id'], $page_data['selected_price'], $page_data['selected_status']);
        $page_data['status_wise_courses']    = $this->crud_model->get_status_wise_courses();
        $page_data['instructors']            = $this->user_model->get_instructor()->result_array();
        $page_data['page_name']              = 'courses-server-side';
        $page_data['categories']             = $this->crud_model->get_categories();
        $page_data['page_title']             = get_phrase('active_courses');
        $this->load->view('backend/index', $page_data);
    }

    // This function is responsible for loading the course data from server side for datatable SILENTLY
    public function get_courses()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $courses = array();
        // Filter portion
        $filter_data['selected_category_id']   = $this->input->post('selected_category_id');
        $filter_data['selected_instructor_id'] = $this->input->post('selected_instructor_id');
        $filter_data['selected_price']         = $this->input->post('selected_price');
        $filter_data['selected_status']        = $this->input->post('selected_status');

        // Server side processing portion
        $columns = array(
            0 => '#',
            1 => 'title',
            2 => 'category',
            3 => 'lesson_and_section',
            4 => 'enrolled_student',
            5 => 'status',
            6 => 'price',
            7 => 'actions',
            8 => 'course_id'
        );

        // Coming from databale itself. Limit is the visible number of data
        $limit = html_escape($this->input->post('length'));
        $start = html_escape($this->input->post('start'));
        $order = "";
        $dir   = $this->input->post('order')[0]['dir'];

        $totalData = $this->lazyload->count_all_courses($filter_data);
        $totalFiltered = $totalData;

        // This block of code is handling the search event of datatable
        if (empty($this->input->post('search')['value'])) {
            $courses = $this->lazyload->courses($limit, $start, $order, $dir, $filter_data);
        } else {
            $search = $this->input->post('search')['value'];
            $courses =  $this->lazyload->course_search($limit, $start, $search, $order, $dir, $filter_data);
            $totalFiltered = $this->lazyload->course_search_count($search);
        }

        // Fetch the data and make it as JSON format and return it.
        $data = array();
        if (!empty($courses)) {
            foreach ($courses as $key => $row) {
                $instructor_details = $this->user_model->get_all_user($row->user_id)->row_array();
                $category_details = $this->crud_model->get_category_details_by_id($row->sub_category_id)->row_array();
                $sections = $this->crud_model->get_section('course', $row->id);
                $lessons = $this->crud_model->get_lessons('course', $row->id);
                $enroll_history = $this->crud_model->enrol_history($row->id);

                $status_badge = "badge-success-lighten";
                if ($row->status == 'pending') {
                    $status_badge = "badge-danger-lighten";
                } elseif ($row->status == 'draft') {
                    $status_badge = "badge-dark-lighten";
                }

                $price_badge = "badge-dark-lighten";
                $price = 0;
                if ($row->is_free_course == null) {
                    if ($row->discount_flag == 1) {
                        $price = currency($row->discounted_price);
                    } else {
                        $price = currency($row->price);
                    }
                } elseif ($row->is_free_course == 1) {
                    $price_badge = "badge-success-lighten";
                    $price = get_phrase('free');
                }

                $view_course_on_frontend_url = site_url('home/course/' . rawurlencode(slugify($row->title)) . '/' . $row->id);
                $edit_this_course_url = site_url('admin/course_form/course_edit/' . $row->id);
                $section_and_lesson_url = site_url('admin/course_form/course_edit/' . $row->id);

                if ($row->status == 'active') {
                    $course_status_changing_message = get_phrase('mark_as_pending');
                    if ($row->user_id != $this->session->userdata('user_id')) {
                        $course_status_changing_action = "showAjaxModal('" . site_url('modal/popup/mail_on_course_status_changing_modal/pending/' . $row->id . '/' . $filter_data['selected_category_id'] . '/' . $filter_data['selected_instructor_id'] . '/' . $filter_data['selected_price'] . '/' . $filter_data['selected_status']) . "', '" . $course_status_changing_message . "')";
                    } else {
                        $course_status_changing_action = "confirm_modal('" . site_url('admin/change_course_status_for_admin/pending/' . $row->id . '/' . $filter_data['selected_category_id'] . '/' . $filter_data['selected_instructor_id'] . '/' . $filter_data['selected_price'] . '/' . $filter_data['selected_status']) . "')";
                    }
                } else {
                    $course_status_changing_message = get_phrase('mark_as_active');
                    if ($row->user_id != $this->session->userdata('user_id')) {
                        $course_status_changing_action = "showAjaxModal('" . site_url('modal/popup/mail_on_course_status_changing_modal/active/' . $row->id . '/' . $filter_data['selected_category_id'] . '/' . $filter_data['selected_instructor_id'] . '/' . $filter_data['selected_price'] . '/' . $filter_data['selected_status']) . "', '" . $course_status_changing_message . "')";
                    } else {
                        $course_status_changing_action = "confirm_modal('" . site_url('admin/change_course_status_for_admin/active/' . $row->id . '/' . $filter_data['selected_category_id'] . '/' . $filter_data['selected_instructor_id'] . '/' . $filter_data['selected_price'] . '/' . $filter_data['selected_status']) . "')";
                    }
                }



                $delete_course_url = "confirm_modal('" . site_url('admin/course_actions/delete/' . $row->id) . "')";

              
          $share_course_url = "showSelectModal('" . addslashes($row->title) . "', '" . $row->id . "')";


                if ($row->course_type != 'scorm') {
                    $section_and_lesson_menu = '<li><a class="dropdown-item" href="' . $section_and_lesson_url . '">' . get_phrase("section_and_lesson") . '</a></li>';
                } else {
                    $section_and_lesson_menu = "";
                }

                $course_edit_menu = '<li><a class="dropdown-item" href="' . $edit_this_course_url . '">' . get_phrase("edit_this_course") . '</a></li>';

                $course_delete_menu = '<li><a class="dropdown-item" href="javascript::" onclick="' . $delete_course_url . '">' . get_phrase("delete") . '</a></li>';

                $course_share_menu = '<li><a class="dropdown-item" href="javascript::" onclick="' . $share_course_url . '">' . get_phrase("share") . '</a></li>';

                $action = '
                <div class="dropright dropright">
                <button type="button" class="btn btn-sm btn-outline-primary btn-rounded btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="mdi mdi-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="' . $view_course_on_frontend_url . '" target="_blank">' . get_phrase("view_course_on_frontend") . '</a></li>
                ' . $course_edit_menu . $section_and_lesson_menu . '
                <li><a class="dropdown-item" href="javascript::" onclick="' . $course_status_changing_action . '">' . $course_status_changing_message . '</a></li>
                ' . $course_delete_menu . '
                ' . $course_share_menu . '
                </ul>
                </div>
                ';

                $nestedData['#'] = $key + 1;

                $instructor_names = "";
                if ($row->multi_instructor) {
                    $instructors = $this->user_model->get_multi_instructor_details_with_csv($row->user_id);
                    foreach ($instructors as $counterForThis => $instructor) {
                        $instructor_names .= $instructor['first_name'] . ' ' . $instructor['last_name'];
                        $instructor_names .= $counterForThis + 1 == count($instructors) ? '' : ', ';
                    }
                } else {
                    $instructor_names = $instructor_details['first_name'] . ' ' . $instructor_details['last_name'];
                }

                $nestedData['title'] = '<strong><a href="' . site_url('admin/course_form/course_edit/' . $row->id) . '">' . $row->title . '</a></strong><br>
                <small class="text-muted">' . get_phrase('instructor') . ': <b>' . $instructor_names . '</b></small>';

                $nestedData['category'] = '<span class="badge badge-dark-lighten">' . $category_details['name'] . '</span>';

                if ($row->course_type == 'scorm') {
                    $nestedData['lesson_and_section'] = '<span class="badge badge-info-lighten">' . get_phrase('scorm_course') . '</span>';
                } elseif ($row->course_type == 'general') {
                    $nestedData['lesson_and_section'] = '
                    <small class="text-muted"><b>' . get_phrase('total_section') . '</b>: ' . $sections->num_rows() . '</small><br>
                    <small class="text-muted"><b>' . get_phrase('total_lesson') . '</b>: ' . $lessons->num_rows() . '</small>';
                }

                $nestedData['enrolled_student'] = '<small class="text-muted"><b>' . get_phrase('total_enrolment') . '</b>: ' . $enroll_history->num_rows() . '</small>';

                $nestedData['status'] = '<span class="badge ' . $status_badge . '">' . get_phrase($row->status) . '</span>';

                $nestedData['price'] = '<span class="badge ' . $price_badge . '">' . $price . '</span>';

                $nestedData['actions'] = $action;

                $nestedData['course_id'] = $row->id;

                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw"            => intval($this->input->post('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        echo json_encode($json_data);
    }

// public function share_course() {
//     $user_id = $this->input->post('user_id');
//     $course_id = $this->input->post('course_id');
//     $start_date = $this->input->post('start_date');
//     $end_date = $this->input->post('end_date');

//     if (!$user_id || !$course_id) {
//         echo json_encode(['status' => 'error', 'message' => 'Missing parameters.']);
//         return;
//     }
//     $data = [
//         'user_id'   => $user_id,
//         'course_id' => $course_id,
//         'shared_at' => date('Y-m-d H:i:s'),
//         'start_date' => $start_date,
//         'end_date'   => $end_date
//     ];

//     $this->db->insert('course_share', $data);

//     if ($this->db->affected_rows() > 0) {
//         echo json_encode(['status' => 'success', 'message' => 'Course shared successfully.']);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => 'Failed to share course.']);
//     }
// }

    public function pending_courses()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('course');

        $page_data['page_name'] = 'pending_courses';
        $page_data['page_title'] = get_phrase('pending_courses');
        $this->load->view('backend/index', $page_data);
    }

    public function course_actions($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        // CHECK ACCESS PERMISSION
        check_permission('course');

        if ($param1 == "add") {
            $course_id = $this->crud_model->add_course();
            redirect(site_url('admin/course_form/course_edit/' . $course_id), 'refresh');
        } elseif ($param1 == 'add_shortcut') {
            echo $this->crud_model->add_shortcut_course();
        } elseif ($param1 == "edit") {

            $this->crud_model->update_course($param2);

            // CHECK IF LIVE CLASS ADDON EXISTS, ADD OR UPDATE IT TO ADDON MODEL
            if (addon_status('live-class')) {
                $this->load->model('addons/Liveclass_model', 'liveclass_model');
                $this->liveclass_model->update_live_class($param2);
            }

            redirect(site_url('admin/course_form/course_edit/' . $param2));
        } elseif ($param1 == 'delete') {

            $this->is_drafted_course($param2);
            $this->crud_model->delete_course($param2);
                    $this->session->set_flashdata('flash_message', get_phrase('course_deleted_successfully'));
            redirect(site_url('admin/courses'), 'refresh');
        }
    }
public function delete_learning_item($mode = null, $id = null)
{
 
    $this->load->database();

    log_message('info', 'Delete Learning Item API called.');
    log_message('info', 'Mode: ' . $mode);
    log_message('info', 'ID (Unique_survey_id): ' . $id);

    if (!$mode || !$id) {
        $response = [
            'status' => 'error',
            'message' => 'Missing mode or id.'
        ];
    } else {
        if ($mode === 'Virtual') {
            $this->db->where('Unique_survey_id', $id);
            $deleted = $this->db->delete('course');

            if ($deleted) {
                log_message('info', "Deleted from 'course' where Unique_survey_id = $id");
                $response = [
                    'status' => 'success',
                    'message' => "Deleted from 'course' table.",
                    'data' => [
                        'mode' => $mode,
                        'id' => $id,
                        'redirect' => site_url('admin/training_index') 
                    ]
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => "Failed to delete from 'course'. Record may not exist.",
                    'data' => ['mode' => $mode, 'id' => $id]
                ];
            }
        } else {
            $this->db->where('Unique_survey_id', $id);
            $deleted = $this->db->delete('trainings');

            if ($deleted) {
                log_message('info', "Deleted from 'trainings' where Unique_survey_id = $id");
                $response = [
                    'status' => 'success',
                    'message' => "Deleted from 'trainings' table.",
                    'data' => [
                        'mode' => $mode,
                        'id' => $id,
                        'redirect' => site_url('admin/training_index') 
                    ]
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => "Failed to delete from 'trainings'. Record may not exist.",
                    'data' => ['mode' => $mode, 'id' => $id]
                ];
            }
        }
    }

    // Return JSON
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

    public function course_form($param1 = "", $param2 = "")
    {

        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('course');

        if ($param1 == 'add_course') {

            $page_data['languages'] = $this->crud_model->get_all_languages();
            $page_data['categories'] = $this->crud_model->get_categories();
            $page_data['page_name'] = 'course_add';
            $page_data['page_title'] = get_phrase('add_course');
            $this->load->view('backend/index', $page_data);

        } elseif ($param1 == 'add_course_shortcut') {
            $page_data['languages'] = $this->crud_model->get_all_languages();
            $page_data['categories'] = $this->crud_model->get_categories();
            $this->load->view('backend/admin/course_add_shortcut', $page_data);
        } elseif ($param1 == 'course_edit') {

            $this->is_drafted_course($param2);
            $page_data['page_name'] = 'course_edit';
            $page_data['course_id'] =  $param2;
            $page_data['page_title'] = get_phrase('edit_course');
            $page_data['languages'] = $this->crud_model->get_all_languages();
            $page_data['categories'] = $this->crud_model->get_categories();
            $this->load->view('backend/index', $page_data);

        }
    }

    private function is_drafted_course($course_id)
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();
        if ($course_details['status'] == 'draft') {
            $this->session->set_flashdata('error_message', get_phrase('you_do_not_have_right_to_access_this_course'));
            redirect(site_url('admin/courses'), 'refresh');
        }
    }

    public function change_course_status($updated_status = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        $course_id = $this->input->post('course_id');
        $category_id = $this->input->post('category_id');
        $instructor_id = $this->input->post('instructor_id');
        $price = $this->input->post('price');
        $status = $this->input->post('status');
        if (isset($_POST['mail_subject']) && isset($_POST['mail_body'])) {
            $mail_subject = $this->input->post('mail_subject');
            $mail_body = $this->input->post('mail_body');
            $this->email_model->send_mail_on_course_status_changing($course_id, $mail_subject, $mail_body);
        }
        $this->crud_model->change_course_status($updated_status, $course_id);
        $this->session->set_flashdata('flash_message', get_phrase('course_status_updated'));
        redirect(site_url('admin/courses?category_id=' . $category_id . '&status=' . $status . '&instructor_id=' . $instructor_id . '&price=' . $price), 'refresh');
    }

    public function change_course_status_for_admin($updated_status = "", $course_id = "", $category_id = "", $status = "", $instructor_id = "", $price = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $this->crud_model->change_course_status($updated_status, $course_id);
        $this->session->set_flashdata('flash_message', get_phrase('course_status_updated'));
        redirect(site_url('admin/courses?category_id=' . $category_id . '&status=' . $status . '&instructor_id=' . $instructor_id . '&price=' . $price), 'refresh');
    }

    public function sections($param1 = "", $param2 = "", $param3 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('course');

        if ($param2 == 'add') {
            $this->crud_model->add_section($param1);
            $this->session->set_flashdata('flash_message', get_phrase('section_has_been_added_successfully'));
        } elseif ($param2 == 'edit') {
            $this->crud_model->edit_section($param3);
            $this->session->set_flashdata('flash_message', get_phrase('section_has_been_updated_successfully'));
        } elseif ($param2 == 'delete') {
            $this->crud_model->delete_section($param1, $param3);
            $this->session->set_flashdata('flash_message', get_phrase('section_has_been_deleted_successfully'));
        }
        redirect(site_url('admin/course_form/course_edit/' . $param1));
    }

    public function lessons($course_id = "", $param1 = "", $param2 = "")
    {
        // CHECK ACCESS PERMISSION
        check_permission('course');

        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        if ($param1 == 'add') {
            $this->crud_model->add_lesson();
            $this->session->set_flashdata('flash_message', get_phrase('lesson_has_been_added_successfully'));
            redirect('admin/course_form/course_edit/' . $course_id);
        } elseif ($param1 == 'edit') {
            $this->crud_model->edit_lesson($param2);
            $this->session->set_flashdata('flash_message', get_phrase('lesson_has_been_updated_successfully'));
            redirect('admin/course_form/course_edit/' . $course_id);
        } elseif ($param1 == 'delete') {
            $this->crud_model->delete_lesson($param2);
            $this->session->set_flashdata('flash_message', get_phrase('lesson_has_been_deleted_successfully'));
            redirect('admin/course_form/course_edit/' . $course_id);
        } elseif ($param1 == 'filter') {
            redirect('admin/lessons/' . $this->input->post('course_id'));
        }
        $page_data['page_name'] = 'lessons';
        $page_data['lessons'] = $this->crud_model->get_lessons('course', $course_id);
        $page_data['course_id'] = $course_id;
        $page_data['page_title'] = get_phrase('lessons');
        $this->load->view('backend/index', $page_data);
    }

    public function watch_video($slugified_title = "", $lesson_id = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        $lesson_details          = $this->crud_model->get_lessons('lesson', $lesson_id)->row_array();
        $page_data['provider']   = $lesson_details['video_type'];
        $page_data['video_url']  = $lesson_details['video_url'];
        $page_data['lesson_id']  = $lesson_id;
        $page_data['page_name']  = 'video_player';
        $page_data['page_title'] = get_phrase('video_player');
        $this->load->view('backend/index', $page_data);
    }


    // Language Functions
    public function manage_language($param1 = '', $param2 = '', $param3 = '')
    {

        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('settings');


        if ($param1 == 'add_language') {
            $language = trimmer($this->input->post('language'));
            if ($language == 'n-a') {
                $this->session->set_flashdata('error_message', get_phrase('language_name_can_not_be_empty_or_can_not_have_special_characters'));
                redirect(site_url('admin/manage_language'), 'refresh');
            }
            saveDefaultJSONFile($language);
            $this->session->set_flashdata('flash_message', get_phrase('language_added_successfully'));
            redirect(site_url('admin/manage_language'), 'refresh');
        }
        if ($param1 == 'add_phrase') {
            $new_phrase = get_phrase($this->input->post('phrase'));
            $this->session->set_flashdata('flash_message', $new_phrase . ' ' . get_phrase('has_been_added_successfully'));
            redirect(site_url('admin/manage_language'), 'refresh');
        }

        if ($param1 == 'edit_phrase') {
            $page_data['edit_profile'] = $param2;
        }

        if ($param1 == 'delete_language') {
            if (file_exists('application/language/' . $param2 . '.json')) {
                unlink('application/language/' . $param2 . '.json');
                $this->session->set_flashdata('flash_message', get_phrase('language_deleted_successfully'));
                redirect(site_url('admin/manage_language'), 'refresh');
            }
        }
        $page_data['languages']             = $this->crud_model->get_all_languages();
        $page_data['page_name']             =   'manage_language';
        $page_data['page_title']            =   get_phrase('multi_language_settings');
        $this->load->view('backend/index', $page_data);
    }

    public function update_phrase_with_ajax()
    {
        $current_editing_language = $this->input->post('currentEditingLanguage');
        $updatedValue = $this->input->post('updatedValue');
        $key = $this->input->post('key');
        saveJSONFile($current_editing_language, $key, $updatedValue);
        echo $current_editing_language . ' ' . $key . ' ' . $updatedValue;
    }

    function message($param1 = 'message_home', $param2 = '', $param3 = '')
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        // CHECK ACCESS PERMISSION
        check_permission('messaging');

        if ($param1 == 'send_new') {
            $message_thread_code = $this->crud_model->send_new_private_message();
            $this->session->set_flashdata('flash_message', get_phrase('message_sent'));
            redirect(site_url('admin/message/message_read/' . $message_thread_code), 'refresh');
        }

        if ($param1 == 'send_reply') {
            $this->crud_model->send_reply_message($param2); //$param2 = message_thread_code
            $this->session->set_flashdata('flash_message', get_phrase('message_sent'));
            redirect(site_url('admin/message/message_read/' . $param2), 'refresh');
        }

        if ($param1 == 'message_read') {
            $page_data['current_message_thread_code'] = $param2; // $param2 = message_thread_code
            $this->crud_model->mark_thread_messages_read($param2);
        }

        $page_data['message_inner_page_name'] = $param1;
        $page_data['page_name']               = 'message';
        $page_data['page_title']              = get_phrase('private_messaging');
        $this->load->view('backend/index', $page_data);
    }

 // Feedbacks Section Controller started here
  public function feedbacks() {
     if ($this->session->userdata('admin_login') != true) {
         redirect(site_url('login'), 'refresh');
     }

     $this->db->query("SET @row_number = 0;");
     $this->db->query("
            UPDATE feedback
            SET id = (@row_number := @row_number + 1)
            WHERE id > 0
            ORDER BY id;
     ");

     // CHECK ACCESS PERMISSION
     // check_permission('feedbacks');
    
     $page_data['page_name'] = 'feedbacks';
     $page_data['page_title'] = get_phrase('feedbacks');
    
     $page_data['feedbacks'] = $this->crud_model->get_feedbacks();
     $this->load->view('backend/index', $page_data);
  }


   public function department_index($param1 = ""){
    
    $this->load->model('Survey_model');

    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    
    check_permission('enrolment');
     
    $this->load->library('pagination');

    $config['base_url'] = site_url('admin/department_index');
    $config['total_rows'] = $this->Survey_model->get_total_departments();
    $config['per_page'] = 10;
    $config['uri_segment'] = 3;
    $config['full_tag_open'] = '<div class="pagination">';
    $config['full_tag_close'] = '</div>';
    $config['first_link'] = 'First';
    $config['last_link'] = 'Last';
    $config['next_link'] = 'Next';
    $config['prev_link'] = 'Previous';
    $config['num_tag_open'] = '<span>';
    $config['num_tag_close'] = '</span>';
    $config['cur_tag_open'] = '<span class="current">';
    $config['cur_tag_close'] = '</span>';
     
    $this->pagination->initialize($config);
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    $data['departments'] = $this->Survey_model->get_departments($config['per_page'], $page);
    $data['pagination'] = $this->pagination->create_links();
    $start = $page + 1;
    $end = min($page + $config['per_page'], $config['total_rows']);
    $data['pagination_info'] = "Showing $start to $end of $config[total_rows] entries";

    $data['page_name'] = 'department_index';
    $data['page_title'] = get_phrase('Individual');
    $this->load->view('backend/index', $data);
 }


 /******MANAGE OWN PROFILE AND CHANGE PASSWORD***/
    function manage_profile($param1 = '', $param2 = '', $param3 = '')
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');
        if ($param1 == 'update_profile_info') {
            $this->user_model->edit_user($param2);
            redirect(site_url('admin/manage_profile'), 'refresh');
        }
        if ($param1 == 'change_password') {
            $this->user_model->change_password($param2);
            redirect(site_url('admin/manage_profile'), 'refresh');
        }
        $page_data['page_name']  = 'manage_profile';
        $page_data['page_title'] = get_phrase('manage_profile');
        $page_data['edit_data']  = $this->db->get_where('users', array(
            'id' => $this->session->userdata('user_id')
        ))->result_array();
        $this->load->view('backend/index', $page_data);
    }

    public function paypal_checkout_for_instructor_revenue()
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        $page_data['amount_to_pay']         = $this->input->post('amount_to_pay');
        $page_data['payout_id']            = $this->input->post('payout_id');
        $page_data['instructor_name']       = $this->input->post('instructor_name');
        $page_data['production_client_id']  = $this->input->post('production_client_id');

        // BEFORE, CHECK PAYOUT AMOUNTS ARE VALID
        $payout_details = $this->crud_model->get_payouts($page_data['payout_id'], 'payout')->row_array();
        if ($payout_details['amount'] == $page_data['amount_to_pay'] && $payout_details['status'] == 0) {
            $this->load->view('backend/admin/paypal_checkout_for_instructor_revenue', $page_data);
        } else {
            $this->session->set_flashdata('error_message', get_phrase('invalid_payout_data'));
            redirect(site_url('admin/instructor_payout'), 'refresh');
        }
    }


    // PAYPAL CHECKOUT ACTIONS
    public function paypal_payment($payout_id = "", $paypalPaymentID = "", $paypalPaymentToken = "", $paypalPayerID = "")
    {
        $payout_details = $this->crud_model->get_payouts($payout_id, 'payout')->row_array();
        $instructor_id = $payout_details['user_id'];
        $instructor_data = $this->db->get_where('users', array('id' => $instructor_id))->row_array();
        $paypal_keys = json_decode($instructor_data['paypal_keys'], true);
        $production_client_id = $paypal_keys[0]['production_client_id'];
        $production_secret_key = $paypal_keys[0]['production_secret_key'];
        // $production_client_id = 'AZDxjDScFpQtjWTOUtWKbyN_bDt4OgqaF4eYXlewfBP4-8aqX3PiV8e1GWU6liB2CUXlkA59kJXE7M6R';
        // $production_secret_key = 'EFI50pO1s1cV1cySQ85wg2Pncn4VOPxKvTLBhyeGtd1QHNac-OJFsQlS7GAwlXZSg2wtm-BOJ9Ar3XJy';

        //THIS IS HOW I CHECKED THE PAYPAL PAYMENT STATUS
        $status = $this->payment_model->paypal_payment($paypalPaymentID, $paypalPaymentToken, $paypalPayerID, $production_client_id, $production_secret_key);
        if (!$status) {
            $this->session->set_flashdata('error_message', get_phrase('an_error_occurred_during_payment'));
            redirect(site_url('admin/instructor_payout'), 'refresh');
        }
        $this->crud_model->update_payout_status($payout_id, 'paypal');
        $this->session->set_flashdata('flash_message', get_phrase('payout_updated_successfully'));
        redirect(site_url('admin/instructor_payout'), 'refresh');
    }

    public function stripe_checkout_for_instructor_revenue($payout_id)
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        // BEFORE, CHECK PAYOUT AMOUNTS ARE VALID
        $payout_details = $this->crud_model->get_payouts($payout_id, 'payout')->row_array();
        if ($payout_details['amount'] > 0 && $payout_details['status'] == 0) {
            $page_data['user_details']    = $this->user_model->get_user($payout_details['user_id'])->row_array();
            $page_data['amount_to_pay']   = $payout_details['amount'];
            $page_data['payout_id']       = $payout_details['id'];
            $this->load->view('backend/admin/stripe_checkout_for_instructor_revenue', $page_data);
        } else {
            $this->session->set_flashdata('error_message', get_phrase('invalid_payout_data'));
            redirect(site_url('admin/instructor_payout'), 'refresh');
        }
    }

    // STRIPE CHECKOUT ACTIONS
    public function stripe_payment($payout_id = "", $session_id = "")
    {
        $payout_details = $this->crud_model->get_payouts($payout_id, 'payout')->row_array();
        $instructor_id = $payout_details['user_id'];
        //THIS IS HOW I CHECKED THE STRIPE PAYMENT STATUS
        $response = $this->payment_model->stripe_payment($instructor_id, $session_id, true);

        if ($response['payment_status'] === 'succeeded') {
            $this->crud_model->update_payout_status($payout_id, 'stripe');
            $this->session->set_flashdata('flash_message', get_phrase('payout_updated_successfully'));
        } else {
            $this->session->set_flashdata('error_message', $response['status_msg']);
        }

        redirect(site_url('admin/instructor_payout'), 'refresh');
    }

    public function preview($course_id = '')
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        $this->is_drafted_course($course_id);
        if ($course_id > 0) {
            $courses = $this->crud_model->get_course_by_id($course_id);
            if ($courses->num_rows() > 0) {
                $course_details = $courses->row_array();
                redirect(site_url('home/lesson/' . rawurlencode(slugify($course_details['title'])) . '/' . $course_details['id']), 'refresh');
            }
        }
        redirect(site_url('admin/courses'), 'refresh');
    }

    // Manage Quizes
    public function quizes($course_id = "", $action = "", $quiz_id = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('course');

        if ($action == 'add') {
            $this->crud_model->add_quiz($course_id);
            $this->session->set_flashdata('flash_message', get_phrase('quiz_has_been_added_successfully'));
        } elseif ($action == 'edit') {
            $this->crud_model->edit_quiz($quiz_id);
            $this->session->set_flashdata('flash_message', get_phrase('quiz_has_been_updated_successfully'));
        } elseif ($action == 'delete') {
            $this->crud_model->delete_section($course_id, $quiz_id);
            $this->session->set_flashdata('flash_message', get_phrase('quiz_has_been_deleted_successfully'));
        }
        redirect(site_url('admin/course_form/course_edit/' . $course_id));
    }

    // Manage Quize Questions
   // public function quiz_questions($quiz_id = "", $action = "", $question_id = "")
   // {
     //   if ($this->session->userdata('admin_login') != true) {
       //     redirect(site_url('login'), 'refresh');
       // }
       // $quiz_details = $this->crud_model->get_lessons('lesson', $quiz_id)->row_array();

       // if ($action == 'add') {
         //   $response = $this->crud_model->add_quiz_questions($quiz_id);
          //  echo $response;
       // } elseif ($action == 'edit') {
         //   $response = $this->crud_model->update_quiz_questions($question_id);
          //  echo $response;
       // } elseif ($action == 'delete') {
         //   $response = $this->crud_model->delete_quiz_question($question_id);
          //  $this->session->set_flashdata('flash_message', get_phrase('question_has_been_deleted'));
          //  redirect(site_url('admin/course_form/course_edit/' . $quiz_details['course_id']));
       // }
   // }


    public function quiz_questions($quiz_id = "", $action = "", $question_id = "") {
      if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
      }
 
      $quiz_details = $this->crud_model->get_lessons('lesson', $quiz_id)->row_array();
      if (!$quiz_details) {
        echo "Quiz not found.";
        return;
      }
      
      if ($action == 'add') {
        $question_title = trim($this->input->post('title')); 
        $existing_question = $this->db->select('title')
                                      ->from('question')
                                      ->where('quiz_id', $quiz_id)
                                      ->where('TRIM(title)', $question_title)  
                                      ->get()
                                      ->row_array();
          if ($existing_question) {
            $this->session->set_flashdata('flash_message', get_phrase('Question Already Exists in Quiz'));
            redirect(site_url('admin/course_form/course_edit/' . $quiz_details['course_id']));
          } else {
           $response = $this->crud_model->add_quiz_questions($quiz_id);
           echo $response;
          }
    }
    
    elseif ($action == 'edit') {
        $question_title = trim($this->input->post('title')); 
        $existing_question = $this->db->select('title')
                                      ->from('question')
                                      ->where('quiz_id', $quiz_id)
                                      ->where('TRIM(title)', $question_title)  
                                      ->where('id !=', $question_id)
                                      ->get()
                                      ->row_array();
        if ($existing_question) {
            $this->session->set_flashdata('flash_message', get_phrase('Question Already Exists in Quiz'));
            redirect(site_url('admin/course_form/course_edit/' . $quiz_details['course_id']));
        } else {
           $response = $this->crud_model->update_quiz_questions($question_id);
           echo $response;
        }
    }
   
    elseif ($action == 'delete') {
        $response = $this->crud_model->delete_quiz_question($question_id);
        $this->session->set_flashdata('flash_message', get_phrase('question_has_been_deleted'));
        redirect(site_url('admin/course_form/course_edit/' . $quiz_details['course_id']));
    }
}


    // software about page
    function about()
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        $page_data['application_details'] = $this->crud_model->get_application_details();
        $page_data['page_name']  = 'about';
        $page_data['page_title'] = get_phrase('about');
        $this->load->view('backend/index', $page_data);
    }

    public function install_theme($theme_to_install = '')
    {

        if ($this->session->userdata('admin_login') != 1) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('theme');

        $uninstalled_themes = $this->crud_model->get_uninstalled_themes();
        if (!in_array($theme_to_install, $uninstalled_themes)) {
            $this->session->set_flashdata('error_message', get_phrase('this_theme_is_not_available'));
            redirect(site_url('admin/theme_settings'));
        }

        if (!class_exists('ZipArchive')) {
            $this->session->set_flashdata('error_message', get_phrase('your_server_is_unable_to_extract_the_zip_file') . '. ' . get_phrase('please_enable_the_zip_extension_on_your_server') . ', ' . get_phrase('then_try_again'));
            redirect(site_url('admin/theme_settings'));
        }

        $zipped_file_name = $theme_to_install;
        $unzipped_file_name = substr($zipped_file_name, 0, -4);
        // Create update directory.
        $views_directory  = 'application/views/frontend';
        $assets_directory = 'assets/frontend';

        //Unzip theme zip file and remove zip file.
        $theme_path = 'themes/' . $zipped_file_name;
        $theme_zip = new ZipArchive;
        $theme_result = $theme_zip->open($theme_path);
        if ($theme_result === TRUE) {
            $theme_zip->extractTo('themes');
            $theme_zip->close();
        }

        // unzip the views zip file to the application>views folder
        $views_path = 'themes/' . $unzipped_file_name . '/views/' . $zipped_file_name;
        $views_zip = new ZipArchive;
        $views_result = $views_zip->open($views_path);
        if ($views_result === TRUE) {
            $views_zip->extractTo($views_directory);
            $views_zip->close();
        }

        // unzip the assets zip file to the assets/frontend folder
        $assets_path = 'themes/' . $unzipped_file_name . '/assets/' . $zipped_file_name;
        $assets_zip = new ZipArchive;
        $assets_result = $assets_zip->open($assets_path);
        if ($assets_result === TRUE) {
            $assets_zip->extractTo($assets_directory);
            $assets_zip->close();
        }

        unlink($theme_path);
        $this->crud_model->remove_files_and_folders('themes/' . $unzipped_file_name);
        $this->session->set_flashdata('flash_message', get_phrase('theme_imported_successfully'));
        redirect(site_url('admin/theme_settings'));
    }

    //ADDON MANAGER PORTION STARTS HERE
    public function addon($param1 = "", $param2 = "", $param3 = "")
    {
        if ($this->session->userdata('admin_login') != 1) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('addon');

        // ADD NEW ADDON FORM
        if ($param1 == 'add') {

            // CHECK ACCESS PERMISSION
            check_permission('addon');
            $page_data['page_name'] = 'addon_add';
            $page_data['page_title'] = get_phrase('add_addon');
        }

        if ($param1 == 'update') {
            // CHECK ACCESS PERMISSION
            check_permission('addon');

            $page_data['page_name'] = 'addon_update';
            $page_data['page_title'] = get_phrase('add_update');
        }

        // INSTALLING AN ADDON
        if ($param1 == 'install' || $param1 == 'version_update') {
            // CHECK ACCESS PERMISSION
            check_permission('addon');

            $this->addon_model->install_addon($param1);
        }

        // ACTIVATING AN ADDON
        if ($param1 == 'activate') {

            $update_message = $this->addon_model->addon_activate($param2);
            $this->session->set_flashdata('flash_message', get_phrase($update_message));
            redirect(site_url('admin/addon'), 'refresh');
        }

        // DEACTIVATING AN ADDON
        if ($param1 == 'deactivate') {
            $update_message = $this->addon_model->addon_deactivate($param2);
            $this->session->set_flashdata('flash_message', get_phrase($update_message));
            redirect(site_url('admin/addon'), 'refresh');
        }

        // REMOVING AN ADDON
        if ($param1 == 'delete') {
            $this->addon_model->addon_delete($param2);
            $this->session->set_flashdata('flash_message', get_phrase('addon_is_deleted_successfully'));
            redirect(site_url('admin/addon'), 'refresh');
        }

        // SHOWING LIST OF INSTALLED ADDONS
        if (empty($param1)) {
            $page_data['page_name'] = 'addons';
            $page_data['addons'] = $this->addon_model->addon_list()->result_array();
            $page_data['page_title'] = get_phrase('addon_manager');
        }
        $this->load->view('backend/index', $page_data);
    }


    public function instructor_application($param1 = "", $param2 = "")
    { // param1 is the status and param2 is the application id
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        // CHECK ACCESS PERMISSION
        check_permission('instructor');

        if ($param1 == 'approve' || $param1 == 'delete') {
            $this->user_model->update_status_of_application($param1, $param2);
        }
        $page_data['page_name']  = 'application_list';
        $page_data['page_title'] = get_phrase('instructor_application');
        $page_data['approved_applications'] = $this->user_model->get_approved_applications();
        $page_data['pending_applications'] = $this->user_model->get_pending_applications();
        $this->load->view('backend/index', $page_data);
    }


    // INSTRUCTOR PAYOUT SECTION
    public function instructor_payout($param1 = "")
    {
        if ($this->session->userdata('admin_login') != 1)
            redirect(site_url('login'), 'refresh');

        // CHECK ACCESS PERMISSION
        check_permission('instructor');

        if ($param1 != "") {
            $date_range                   = $this->input->get('date_range');
            $date_range                   = explode(" - ", $date_range);
            $page_data['timestamp_start'] = strtotime($date_range[0]);
            $page_data['timestamp_end']   = strtotime($date_range[1]);
        } else {
            $page_data['timestamp_start'] = strtotime(date('m/01/Y'));
            $page_data['timestamp_end']   = strtotime(date('m/t/Y'));
        }

        $page_data['page_name']  = 'instructor_payout';
        $page_data['page_title'] = get_phrase('instructor_payout');
        $page_data['completed_payouts'] = $this->crud_model->get_completed_payouts_by_date_range($page_data['timestamp_start'], $page_data['timestamp_end']);
        $page_data['pending_payouts'] = $this->crud_model->get_pending_payouts();
        $this->load->view('backend/index', $page_data);
    }

    // ADMINS SECTION STARTS
    public function admins($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('admin');

        if ($param1 == "add") {
            // CHECK ACCESS PERMISSION
            check_permission('admin');

            $this->user_model->add_user(false, true); // PROVIDING TRUE FOR INSTRUCTOR
            redirect(site_url('admin/admins'), 'refresh');
        } elseif ($param1 == "edit") {
            // CHECK ACCESS PERMISSION
            check_permission('admin');

            $this->user_model->edit_user($param2);
            redirect(site_url('admin/admins'), 'refresh');
        } elseif ($param1 == "delete") {
            // CHECK ACCESS PERMISSION
            check_permission('admin');

            $this->user_model->delete_user($param2);
            redirect(site_url('admin/admins'), 'refresh');
        }

        $page_data['page_name'] = 'admins';
        $page_data['page_title'] = get_phrase('admins');
        $page_data['admins'] = $this->user_model->get_admins()->result_array();
        $this->load->view('backend/index', $page_data);
    }

    public function admin_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        if ($param1 == 'add_admin_form') {
            // CHECK ACCESS PERMISSION
            check_permission('admin');

            $page_data['page_name'] = 'admin_add';
            $page_data['page_title'] = get_phrase('admin_add');
            $this->load->view('backend/index', $page_data);
        } elseif ($param1 == 'edit_admin_form') {
            // CHECK ACCESS PERMISSION
            check_permission('admin');

            $page_data['page_name'] = 'admin_edit';
            $page_data['user_id'] = $param2;
            $page_data['page_title'] = get_phrase('admin_edit');
            $this->load->view('backend/index', $page_data);
        }
    }

    public function permissions()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }
        // CHECK ACCESS PERMISSION
        check_permission('admin');

        if (!isset($_GET['permission_assing_to']) || empty($_GET['permission_assing_to'])) {
            $this->session->set_flashdata('error_message', get_phrase('you_have_select_an_admin_first'));
            redirect(site_url('admin/admins'), 'refresh');
        }

        $page_data['permission_assing_to'] = $this->input->get('permission_assing_to');
        $user_details = $this->user_model->get_all_user($page_data['permission_assing_to']);
        if ($user_details->num_rows() == 0) {
            $this->session->set_flashdata('error_message', get_phrase('invalid_admin'));
            redirect(site_url('admin/admins'), 'refresh');
        } else {
            $user_details = $user_details->row_array();
            if ($user_details['role_id'] != 1) {
                $this->session->set_flashdata('error_message', get_phrase('invalid_admin'));
                redirect(site_url('admin/admins'), 'refresh');
            }
            if (is_root_admin($user_details['id'])) {
                $this->session->set_flashdata('error_message', get_phrase('you_can_not_set_permission_to_the_root_admin'));
                redirect(site_url('admin/admins'), 'refresh');
            }
        }

        $page_data['permission_assign_to'] = $user_details;
        $page_data['page_name'] = 'admin_permission';
        $page_data['page_title'] = get_phrase('assign_permission');
        $this->load->view('backend/index', $page_data);
    }

    // ASSIGN PERMISSION TO ADMIN
    public function assign_permission()
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('admin');

        echo $this->user_model->assign_permission();
    }

    // REMOVING INSTRUCTOR FROM COURSE
    public function remove_an_instructor($course_id, $instructor_id)
    {
        // CHECK ACCESS PERMISSION
        check_permission('course');

        $course_details = $this->crud_model->get_course_by_id($course_id)->row_array();

        if ($course_details['creator'] == $instructor_id) {
            $this->session->set_flashdata('error_message', get_phrase('course_creator_can_be_removed'));
            redirect('admin/course_form/course_edit/' . $course_id);
        }

        if ($course_details['multi_instructor']) {
            $instructor_ids = explode(',', $course_details['user_id']);

            if (in_array($instructor_id, $instructor_ids)) {
                if (count($instructor_ids) > 1) {
                    if (($key = array_search($instructor_id, $instructor_ids)) !== false) {
                        unset($instructor_ids[$key]);

                        $data['user_id'] = implode(",", $instructor_ids);
                        $this->db->where('id', $course_id);
                        $this->db->update('course', $data);

                        $this->session->set_flashdata('flash_message', get_phrase('instructor_has_been_removed'));
                        if ($this->session->userdata('user_id') == $instructor_id) {
                            redirect('admin/courses/');
                        } else {
                            redirect('admin/course_form/course_edit/' . $course_id);
                        }
                    }
                } else {
                    $this->session->set_flashdata('error_message', get_phrase('a_course_should_have_at_least_one_instructor'));
                    redirect('admin/course_form/course_edit/' . $course_id);
                }
            } else {
                $this->session->set_flashdata('error_message', get_phrase('invalid_instructor_id'));
                redirect('admin/course_form/course_edit/' . $course_id);
            }
        } else {
            $this->session->set_flashdata('error_message', get_phrase('a_course_should_have_at_least_one_instructor'));
            redirect('admin/course_form/course_edit/' . $course_id);
        }
    }


    /** Coupons functionality starts */
    public function coupons($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('coupon');

        if ($param1 == "add") {
            // CHECK ACCESS PERMISSION
            check_permission('coupon');

            $response = $this->crud_model->add_coupon(); // PROVIDING TRUE FOR INSTRUCTOR
            $response ? $this->session->set_flashdata('flash_message', get_phrase('coupon_added_successfully')) : $this->session->set_flashdata('error_message', get_phrase('coupon_code_already_exists'));
            redirect(site_url('admin/coupons'), 'refresh');
        } elseif ($param1 == "edit") {
            // CHECK ACCESS PERMISSION
            check_permission('coupon');

            $response = $this->crud_model->edit_coupon($param2);
            $response ? $this->session->set_flashdata('flash_message', get_phrase('coupon_updated_successfully')) : $this->session->set_flashdata('error_message', get_phrase('coupon_code_already_exists'));
            redirect(site_url('admin/coupons'), 'refresh');
        } elseif ($param1 == "delete") {
            // CHECK ACCESS PERMISSION
            check_permission('coupon');

            $response = $this->crud_model->delete_coupon($param2);
            $response ? $this->session->set_flashdata('flash_message', get_phrase('coupon_deleted_successfully')) : $this->session->set_flashdata('error_message', get_phrase('coupon_code_already_exists'));
            redirect(site_url('admin/coupons'), 'refresh');
        }

        $page_data['page_name'] = 'coupons';
        $page_data['page_title'] = get_phrase('coupons');
        $page_data['coupons'] = $this->crud_model->get_coupons()->result_array();
        $this->load->view('backend/index', $page_data);
    }

    public function coupon_form($param1 = "", $param2 = "")
    {
        if ($this->session->userdata('admin_login') != true) {
            redirect(site_url('login'), 'refresh');
        }

        // CHECK ACCESS PERMISSION
        check_permission('coupon');

        if ($param1 == 'add_coupon_form') {

            $page_data['page_name'] = 'coupon_add';
            $page_data['page_title'] = get_phrase('add_coupons');
            $this->load->view('backend/index', $page_data);
        } elseif ($param1 == 'edit_coupon_form') {

            $page_data['page_name'] = 'coupon_edit';
            $page_data['coupon'] = $this->crud_model->get_coupons($param2)->row_array();
            $page_data['page_title'] = get_phrase('coupon_edit');
            $this->load->view('backend/index', $page_data);
        }
    }
    
    // ADMINS SECTION ENDS



    // AJAX PORTION
    // this function is responsible for managing multiple choice question
    function manage_multiple_choices_options()
    {
        $page_data['number_of_options'] = $this->input->post('number_of_options');
        $this->load->view('backend/admin/manage_multiple_choices_options', $page_data);
    }

    public function ajax_get_sub_category($category_id)
    {
        $page_data['sub_categories'] = $this->crud_model->get_sub_categories($category_id);

        return $this->load->view('backend/admin/ajax_get_sub_category', $page_data);
    }

    public function ajax_get_section($course_id)
    {
        $page_data['sections'] = $this->crud_model->get_section('course', $course_id)->result_array();
        return $this->load->view('backend/admin/ajax_get_section', $page_data);
    }

    public function ajax_get_video_details()
    {
        $video_details = $this->video_model->getVideoDetails($_POST['video_url']);
        echo $video_details['duration'];
    }
    public function ajax_sort_section()
    {
        $section_json = $this->input->post('itemJSON');
        $this->crud_model->sort_section($section_json);
    }
    public function ajax_sort_lesson()
    {
        $lesson_json = $this->input->post('itemJSON');
        $this->crud_model->sort_lesson($lesson_json);
    }
    public function ajax_sort_question()
    {
        $question_json = $this->input->post('itemJSON');
        $this->crud_model->sort_question($question_json);
    }


    //TAG DATA
    public function save_tag() {
    $tag_name = $this->input->post('tag_name', true);
    $tagable_id = $this->input->post('tagable_id', true);
    $tagable_type = $this->input->post('tagable_type', true);

    if (!empty($tag_name) && !empty($tagable_id) && !empty($tagable_type)) {
        $this->load->model('crud_model');

        // Check for duplicate
        $this->db->where('tag', $tag_name);
        $this->db->where('tagable_id', $tagable_id);
        $this->db->where('tagable_type', $tagable_type);
        $query = $this->db->get('tag');

        if ($query->num_rows() > 0) {
            echo json_encode(['success' => false, 'message' => 'Tag Already Present']);
            return;
        }

        // Insert new tag
        $data = array(
            'tag' => $tag_name,
            'tagable_id' => $tagable_id,
            'tagable_type' => $tagable_type,
            'date_added' => date('Y-m-d H:i:s'),
            'last_modified' => date('Y-m-d H:i:s')
        );

        $insert_id = $this->crud_model->add_tag($data);

        if ($insert_id) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to insert tag']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    }
}



public function get_all_tags() {
    $this->load->model('crud_model');
    $tags = $this->crud_model->get_all_tags();

    echo json_encode(['success' => true, 'tags' => $tags]);
}

public function progression()
{
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    check_permission('progression');

    $page_data['page_name']  = 'progression';
    $page_data['page_title'] = get_phrase('Progression');
    $page_data['progression_data'] = $this->crud_model->get_growth_plans(); 
    $this->load->view('backend/index', $page_data);
}


public function add_growth_plan() {
    log_message('debug', '[CONTROLLER] add_growth_plan() triggered');

    $this->load->model('Crud_model');

    // Load validation rules
    $this->form_validation->set_rules('goal_title', 'Goal Title', 'required');
    $this->form_validation->set_rules('goal_description', 'Goal Description', 'required');
    $this->form_validation->set_rules('performance_metric', 'Performance Metric', 'required');
    $this->form_validation->set_rules('target_value', 'Target Value', 'required|numeric');
    $this->form_validation->set_rules('current_value', 'Current Value', 'required|numeric');
    $this->form_validation->set_rules('status', 'Status', 'required');
    $this->form_validation->set_rules('start_date', 'Start Date', 'required');
    $this->form_validation->set_rules('end_date', 'End Date', 'required');

    // Validation check
    if ($this->form_validation->run() == FALSE) {
        log_message('error', '[CONTROLLER] Validation failed: ' . validation_errors());
        $this->session->set_flashdata('error', validation_errors());
        redirect('admin/progression');
        return;
    }

    log_message('debug', '[CONTROLLER] Validation passed.');

    // Check for session user ID
    $user_id = $this->session->userdata('user_id');
    log_message('debug', '[CONTROLLER] Session user_id: ' . $user_id);

    if (!$user_id) {
        log_message('error', '[CONTROLLER] User ID not found in session.');
        $this->session->set_flashdata('error', 'User ID not found in session.');
        redirect('admin/progression');
        return;
    }

    // Prepare form data
    $data = array(
        'user_id' => $user_id,
        'goal_title' => $this->input->post('goal_title', TRUE),
        'goal_description' => $this->input->post('goal_description', TRUE),
        'performance_metric' => $this->input->post('performance_metric', TRUE),
        'target_value' => $this->input->post('target_value', TRUE),
        'current_value' => $this->input->post('current_value', TRUE),
        'status' => $this->input->post('status', TRUE),
        'start_date' => $this->input->post('start_date', TRUE),
        'end_date' => $this->input->post('end_date', TRUE),
    );

    log_message('debug', '[CONTROLLER] Final data prepared: ' . print_r($data, true));

    // Insert into database
    $inserted = $this->crud_model->insert_growth_plan($data);

    if ($inserted) {
        log_message('debug', '[CONTROLLER] Insert successful.');
        $this->session->set_flashdata('success', 'Growth plan added successfully.');
    } else {
        log_message('error', '[CONTROLLER] Insert failed. Check model logs.');
        $this->session->set_flashdata('error', 'Failed to add growth plan.');
    }

    redirect('admin/progression');
}

public function get_users_not_in_my_department()
{
    $user_id = $this->session->userdata('user_id');

    // Get the current user's department ID
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();

    if (!$department) {
        echo json_encode([]); // Return empty array if not found
        return;
    }

    $department_id = $department->department_id;

    // Fetch users not in the same department
    $this->db->select('id, name, email'); // include only needed fields
    $this->db->where('department_id !=', $department_id);
    $users = $this->db->get('users')->result_array();

    header('Content-Type: application/json');
    echo json_encode($users);
}

public function requests()
{
    $page_data['page_title'] = 'Requests List';
    $page_data['users'] = $this->crud_model->get_all_requests();
    $page_data['page_name'] = 'requests'; // Add this line
    $this->load->view('backend/index', $page_data); // Use the main layout
}
//

public function approve_request() {
    $id = $this->input->post('id');      
    $start_date = $this->input->post('start_date');
    $end_date = $this->input->post('end_date');
    


    // Optional: echo for debug
    // echo $date_added;

    $date_added_unix = strtotime(date('Y-m-d H:i:s')); // Get current date and time in Unix timestamp format

    $data = [
        'start_date'  => $start_date,
        'end_date'    => $end_date,
        'date_added'  => $date_added_unix,
        'is_approved' => 1,
    ];

    $this->db->where('id', $id);
    $this->db->update('enrol', $data);

    $this->session->set_flashdata('flash_message', 'Request approved successfully!');
    redirect('admin/requests');
}


public function reject_request($id) {
    echo "Rejecting request with ID: $id"; // Debugging line
    $data = [
        'start_date'  => date('Y-m-d'),
        'end_date'    => date('Y-m-d'),
        'is_approved' => 0
    ];

    $this->db->where('id', $id);
    $this->db->update('enrol', $data);

    $this->session->set_flashdata('flash_message', 'Request rejected.');
    redirect('admin/requests');
}

//scheduler functions
public function scheduler() {
  
   
    $this->load->model('Scheduler_model');

    // Initialize an empty array for users data
    // Check if any rows were returned and get the results as an array of objects
    // ----------------------------------------------------------------------------------

    // --- Log the fetched users data ---
    // Or for direct browser output during development:
    // echo '<pre>'; print_r($all_users_data); echo '</pre>'; die('All users fetched directly!');
    // ------------------------------------

    $page_data['page_name'] = 'scheduler/index';
    $page_data['page_title'] = 'Scheduler';
    $page_data['base_url'] = base_url();
    $page_data['all_events_data'] = $this->Scheduler_model->get_all_events(); // Fetch all events from the model
    $page_data['all_departments'] = $this->Scheduler_model->get_all_departments(); // Fetch all events from the model
    $page_data['all_instructors'] = $this->Scheduler_model->get_instructors(); // Fetch all events from the model
    
    $this->load->view('backend/index', $page_data);
}

/**
 * Create new event (AJAX endpoint)
 */ 
public function scheduler_create_event() {
    // Load model
    $this->load->model('Scheduler_model');
    
    // Set JSON response header
    // $this->output->set_content_type('application/json');
    
        // Get raw JSON input
        $inputJSON = file_get_contents('php://input');
        $input = json_decode($inputJSON, true);  // Convert JSON string to associative array
    
       
    
      
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            echo json_encode([
                'success' => false, 
                'message' => 'Unauthorized access'
            ]);
            return;
        }
    
    
    // Validate input
    if (!$input || !isset($input['title']) || !isset($input['start_datetime']) || !isset($input['end_datetime'])||!isset($input['description'])||!isset($input['department_name'])||!isset($input['instructor_id'])) {
        echo json_encode([
            'success' => false, 
            'message' => 'Missing required fields: title, start_datetime, end_datetime'
        ]);
        return;
    }
    
   
    // Prepare data for insertion
    $event_data = [
        'title' => trim($input['title']),
        'description' => isset($input['description']) ? trim($input['description']) : '',
        'start_datetime' => $input['start_datetime'],
        'end_datetime' => $input['end_datetime'],
        'all_day' => $input['all_day'] ?? 0, // Default to 0 if not provided
        'department_name' => trim($input['department_name']),
        'instructor_id' => intval($input['instructor_id']),
   ];
    
    // Insert into database
    $result = $this->Scheduler_model->add_event($event_data);
    
    if ($result) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true, 
                'message' => 'Event created successfully',
                'event_id' => $this->db->insert_id()
            ]));
        return;
    }else {
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'success' => false,
            'message' => 'Failed to create event. Please try again.',
            
        ]));
    return;
    }

}

/**
 * Get all events (AJAX endpoint for FullCalendar)
 */
public function scheduler_get_events() {
    $this->load->model('Scheduler_model');
    $events = $this->Scheduler_model->get_all_events();

    // Set response header and return JSON
    header('Content-Type: application/json');
    echo json_encode($events);
}

/**
 * Update event (AJAX endpoint)
 */
public function scheduler_update_event() {
    $this->load->model('Scheduler_model');
    $this->output->set_content_type('application/json');

    // Check for login
    if (!$this->session->userdata('user_id')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        return;
    }

    // Only accept PATCH
    if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        return;
    }

    // Parse incoming JSON
    $input = json_decode(file_get_contents('php://input'), true);

    if (
        !$input ||  
        !isset($input['id']) ||
        !isset($input['start_datetime']) ||
        !isset($input['end_datetime'])
    ) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        return;
    }

    $event_id = (int)$input['id'];
    $start_datetime = $input['start_datetime'];
    $end_datetime = $input['end_datetime'];
    $all_day = isset($input['all_day']) ? (int)$input['all_day'] : 0;

    // Fetch existing event
    $event = $this->Scheduler_model->get_event_by_id($event_id);
    if (!$event) {
        echo json_encode(['success' => false, 'message' => 'Event not found']);
        return;
    }

    // Update only start, end, all_day
    $update_data = [
        'start_datetime' => $start_datetime,
        'end_datetime'   => $end_datetime,
        'all_day'        => $all_day
    ];
    log_message('debug', '[CONTROLLER] Update data prepared: ' .  $start_datetime . ' to ' . $end_datetime . ', all_day: ' . $all_day);
    $result = $this->Scheduler_model->update_event_fields($event_id, $update_data);

    echo json_encode([
        'success' => $result,
        'message' => $result ? 'Event timing updated' : 'Failed to update event'
    ]);
}


/**
 * Delete event (AJAX endpoint)
 */
public function scheduler_delete_event($id = null) {
    // Load model
    // Check if method is DELETE
    log_message('debug', '[CONTROLLER] scheduler_delete_event() triggered with ID: ' . $id);
    if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
        http_response_code(405); // Method Not Allowed
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        return;
    }

    if (empty($id) || !is_numeric($id)) {
        http_response_code(400); 
        echo json_encode(['success' => false, 'message' => 'Invalid event ID']);
        return;
    }

    $this->load->model('Scheduler_model');

    $deleted = $this->Scheduler_model->delete_event_by_id($id);

    if ($deleted) {
        echo json_encode(['success' => true, 'message' => 'Event deleted successfully']);
    } else {
        http_response_code(500); 
        echo json_encode(['success' => false, 'message' => 'Failed to delete event']);
    }
}


/**
 * Private helper function to validate datetime format
 */
private function _validate_datetime($datetime) {
    // Check for various datetime formats
    $formats = [
        'Y-m-d H:i:s',  // 2023-12-25 15:30:00
        'Y-m-d H:i',    // 2023-12-25 15:30
        'Y-m-d\TH:i:s', // 2023-12-25T15:30:00 (ISO format)
        'Y-m-d\TH:i',   // 2023-12-25T15:30
        'Y-m-d'         // 2023-12-25 (date only)
    ];
    
    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $datetime);
        if ($date && $date->format($format) === $datetime) {
            return true;
        }
    }
    
    return false;
}

   public function create_new_survey()
{
    $data['page_name'] = 'create_survey';
    $data['page_title'] = get_phrase('Create Survey');
    $this->load->view('backend/index', $data);
}

public function insert_form()
{
    // Authentication check
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $this->load->model('Form_model');

    // Start debug logging
    error_log("\n\n========== NEW FORM SUBMISSION ==========");
    error_log('Starting form submission processing at ' . date('Y-m-d H:i:s'));
    
    // Validate form submission
    $this->load->library('form_validation');
    $this->form_validation->set_rules('form_name', 'Form Name', 'required|max_length[255]');
    $this->form_validation->set_rules('form_des', 'Form Description', 'required');
    $this->form_validation->set_rules('trainer_name', 'Trainer Name', 'required|max_length[255]');

    if ($this->form_validation->run() == FALSE) {
        $error_msg = validation_errors();
        error_log('Form validation failed: ' . $error_msg);
        $this->session->set_flashdata('error', $error_msg);
        redirect('admin/create_new_survey');
    }

    // Prepare form data
    $form_data = array(
        'title'        => htmlspecialchars($this->input->post('form_name', true)),
        'description'  => htmlspecialchars($this->input->post('form_des', true)),
        'trainer_name' => htmlspecialchars($this->input->post('trainer_name', true)),
        'created_at'   => date('Y-m-d H:i:s'),
        'created_by'   => (int)$this->session->userdata('user_id')
    );

    // Insert form and get form ID
    try {
        $form_id = $this->Form_model->create_form($form_data);
        
        if (!$form_id) {
            throw new Exception('Failed to create form - no ID returned');
        }
        
        // Process questions
        $questions = $this->input->post('question') ?: [];
        $question_types = $this->input->post('question_type') ?: [];
        $required_fields = $this->input->post('required') ?: [];
        $all_options = $this->input->post('option') ?: []; // Options grouped by question index
        
        error_log('Questions: ' . print_r($questions, true));
        error_log('Question types: ' . print_r($question_types, true));
        error_log('Required fields: ' . print_r($required_fields, true));
        error_log('All options: ' . print_r($all_options, true));

        $question_data = [];
        
        foreach ($questions as $index => $question_text) {
            $question_text = trim($question_text);
            if (empty($question_text)) {
                error_log("Skipping empty question at index $index");
                continue;
            }

            $question_type = $question_types[$index] ?? 'short';
            $is_required = isset($required_fields[$index]) ? 1 : 0;
            $options_serialized = '';

            // Process options based on question type
            if (in_array($question_type, ['multiple', 'checkbox', 'dropdown'])) {
                $question_options = $all_options[$index] ?? [];
                $valid_options = array_filter(array_map('trim', $question_options), 'strlen');
                
                if (!empty($valid_options)) {
                    $options_serialized = serialize($valid_options);
                    error_log("Question $index options: " . print_r($valid_options, true));
                }
            } elseif ($question_type === 'rating') {
                $options_serialized = serialize(['scale' => 5]);
            }

            $question_data[] = [
                'form_id' => $form_id,
                'question_type' => $question_type,
                'question_text' => htmlspecialchars($question_text),
                'is_required' => $is_required,
                'options' => $options_serialized
            ];
        }

        error_log('Final question data: ' . print_r($question_data, true));

        // Insert questions if we have any
        if (!empty($question_data)) {
            $questions_inserted = $this->Form_model->insert_questions($question_data);
            
            if ($questions_inserted) {
                $msg = 'Form and ' . count($question_data) . ' questions created successfully';
                error_log($msg);
                $this->session->set_flashdata('success', $msg);
            } else {
                $db_error = $this->db->error();
                $error_msg = 'Form created but questions failed to save. DB Error: ' . $db_error['message'];
                error_log($error_msg);
                $this->session->set_flashdata('error', $error_msg);
            }
        } else {
            $msg = 'Form created successfully but no valid questions were provided';
            error_log($msg);
            $this->session->set_flashdata('success', $msg);
        }

    } catch (Exception $e) {
        $error_msg = 'Error creating form: ' . $e->getMessage();
        error_log($error_msg);
        $this->session->set_flashdata('error', $error_msg);
    }

    $this->session->set_flashdata('flash_message', get_phrase('Survey created successfully'));
    redirect('admin/create_new_survey');
}


   public function assign_new_survey()
{
     if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    $data['page_name'] = 'assign_survey';
    $data['page_title'] = get_phrase('Assign Survey');
    $this->load->view('backend/index', $data);
}

public function response_new_survey()
{
     if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    
    $data['page_name'] = 'response_survey';
    $data['page_title'] = get_phrase('Response Survey');
    $this->load->model('Form_model');

    // Get all forms
    $forms = $this->Form_model->get_all_forms();

    $surveys = [];

    foreach ($forms as $form) {
        $form_id = $form['id'];

        $surveys[] = [
            'id' => $form_id,
            'title' => $form['title'],
            'description' => $form['description'],
            'total_allocations' => $this->Form_model->get_form_allocations($form_id),
            'total_responses' => $this->Form_model->get_form_responses($form_id),
            'total_not_submitted' => $this->Form_model->get_form_not_submitted($form_id),
            'total_questions' => $this->Form_model->get_form_questions_count($form_id)
        ];
    }

    $data['surveys'] = $surveys;

    // Overall stats
    $data['survey_count'] = $this->Form_model->get_survey_count();
    $data['total_allocations'] = $this->Form_model->get_form_allocation_count();
    $data['total_completed'] = $this->Form_model->get_form_completed_count();
    $data['total_not_completed'] = $this->Form_model->get_form_not_completed_count();
    $data['submission_change'] = 12; // Example

    $this->load->view('backend/index', $data);
}



public function submissions($form_id)
{
    
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }


    $this->load->model('Form_model');


    $data['form_enrols'] = $this->Form_model->get_form_enrol_details($form_id);
    $data['avg_rating'] = $this->Form_model->get_average_trainer_rating($form_id);
    

    $data['form_questions'] = $this->Form_model->get_questions_by_form_id($form_id);

    // echo "inside submissions function";

    $form_stats = $this->Form_model->get_form_stats($form_id);
    // print_r($data['form_questions']);
    $data['total_allocations'] = $form_stats['total_allocations'];
    $data['total_completed'] = $form_stats['total_completed'];
    $data['total_not_completed'] = $form_stats['total_not_completed'];

    $data['stats']['submission_change'] = 12;
    $data['stats']['user_change'] = 5;
    $data['stats']['completion_change'] = -3;

    $data['page_name'] = 'view_submission';
    $data['page_title'] = get_phrase('View Submission');

    $this->load->view('backend/index', $data);
}


public function my_forms(): void {

    
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $this->load->model('Form_model');

    $page_data['forms'] = $this->Form_model->get_all_form_enrols(); // <-- You missed this!
    $page_data['page_name'] = "my_forms";
    $page_data['page_title'] = site_phrase("my_forms");
    $this->load->view('backend/index', $page_data);
}


    public function form_fill($form_id = null) {
        
    if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $this->load->model('Form_model');
    $form = $this->Form_model->get_form_by_id($form_id);
    // print(json_encode($form));
    $page_data['form'] = $form;
    $page_data['form_id'] = $form_id;
    $page_data['page_name'] = "fill_form";
    $page_data['page_title'] = "Fill Form";
    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}

// TRAINING PATH
public function trainingpaths() {
     if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $this->load->model('Training_paths_model');

    $this->load->model('user_model');
    $page_data['training_paths'] = $this->Training_paths_model->get_all_training_paths();

    
    $page_data['page_name'] = 'trainingpaths/index';

    $page_data['page_title'] = 'Training Paths';
    $page_data['base_url'] = base_url();
    $page_data['users'] = $this->user_model->get_all_users_basic();

    $this->load->view('backend/index', $page_data);
}

public function viewTrainingPath($id) {
    $this->load->model('Training_paths_model');
    $data['path'] = $this->Training_paths_model->get_training_path_by_id($id);

    if (!$data['path']) {
        show_404();
    }

    $data['page_name'] = 'trainingpaths/view_training_path';  
    $data['page_title'] = 'View Training Path';

    $this->load->view('backend/index', $data);
}


public function createtrainingpathview() {
    $this->load->model('crud_model');

    $courses = $this->crud_model->getAllActiveCourses();
    
    $page_data['page_name'] = 'trainingpaths/create';
    $page_data['page_title'] = 'Create Training Path';
    $page_data['base_url'] = base_url();
    $page_data['all_courses'] = $courses; // Pass the courses to the view

    $this->load->view('backend/index', $page_data);
}
public function createtrainingpath() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        show_error('Invalid request method.', 405);
        return;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!$input || !isset($input['title'], $input['courses']) || empty($input['courses'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid input. Title and courses are required.'
        ]);
        return;
    }

    $this->load->model('Training_paths_model');
    $result = $this->Training_paths_model->create_training_path($input);

    if (is_array($result) && isset($result['error']) && $result['error'] === 'duplicate_slug') {
        echo json_encode([
            'status' => 'error',
            'message' => 'A training path with this title already exists. Please choose a different title.'
        ]);
        return;
    }

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Training path created.',
            'data' => array_merge($input, ['id' => $result])
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to create training path. Please try again.'
        ]);
    }
}

public function deletetrainingpath($id) {


    $this->load->model('Training_paths_model');

    if ($this->Training_paths_model->delete_training_path($id)) {
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => true, 'message' => 'Training path deleted successfully']));
    } else {
        return $this->output
            ->set_status_header(500)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'message' => 'Failed to delete training path']));
    }
}


public function edittrainingpath($id = null)
{
   
    $this->load->model('Training_paths_model');
    $this->load->model('crud_model');
    $training_path = $this->Training_paths_model->get_training_path_by_id($id);

    if (!$training_path) {
        show_404(); 
    }

    $data['training_path'] = $training_path;
    $data['all_courses'] = $this->crud_model->getAllActiveCourses(); 
    $data['page_name'] = 'trainingpaths/edit_training_path';
    $data['page_title'] = 'Edit Training Path';
    $data['base_url'] = base_url();
    $this->load->view('backend/index', $data);
}

public function updatetrainingPath() {
     if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }
    $data = json_decode(file_get_contents("php://input"), true);

    $trainingPathId = (int)$data['id'];
    $newCourseIds = $data['course_ids']; 
    $updatedAt = time();

    $this->db->where('id', $trainingPathId)->update('training_paths', [
        'updated_at' => $updatedAt
    ]);

    $existingRows = $this->db
        ->select('course_id, sequence_order')
        ->from('training_path_courses')
        ->where('training_path_id', $trainingPathId)
        ->get()
        ->result_array();

    $existingMap = [];
    foreach ($existingRows as $row) {
        $existingMap[$row['course_id']] = $row['sequence_order'];
    }

    foreach ($newCourseIds as $order => $courseId) {
        $courseId = (int)$courseId;

        if (array_key_exists($courseId, $existingMap)) {
            // Only update if order has changed
            if ($existingMap[$courseId] != $order) {
                $this->db->where([
                    'training_path_id' => $trainingPathId,
                    'course_id' => $courseId
                ])->update('training_path_courses', [
                    'sequence_order' => $order
                ]);
            }

            unset($existingMap[$courseId]);
        } else {

            $this->db->insert('training_path_courses', [
                'training_path_id' => $trainingPathId,
                'course_id' => $courseId,
                'sequence_order' => $order,
                'created_at' => $updatedAt,
                'is_optional' => 0
            ]);
        }
    }

    foreach ($existingMap as $courseId => $unused) {
        $this->db->where([
            'training_path_id' => $trainingPathId,
            'course_id' => $courseId
        ])->delete('training_path_courses');
    }

    echo json_encode(['status' => 'success']);
}

public function assigntrainingpath()
{
     if ($this->session->userdata('admin_login') != true) {
        redirect(site_url('login'), 'refresh');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    $training_path_id = $data['training_path_id'] ?? 0;
    $user_id = $data['user_id'] ?? 0;
    $user_email = $data['user_email'] ?? null;
    $user_name = $data['user_name'] ?? 'User';


    if (!$training_path_id || !$user_id||!$user_name||!$user_email) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing training_path_id or user_id']);
        return;
    }

    $exists = $this->db
        ->where('training_path_id', $training_path_id)
        ->where('user_id', $user_id)
        ->get('training_path_user_assignments')
        ->row();

    if ($exists) {
        echo json_encode(['status' => 'exists', 'message' => 'User is already assigned to this training path.']);
        return;
    }

    $this->db->insert('training_path_user_assignments', [
        'training_path_id' => $training_path_id,
        'user_id' => $user_id,
        'assigned_at' => time()
    ]);

    $this->load->model('Email_model');
    $training = $this->db->get_where('training_paths', ['id' => $training_path_id])->row();
    $training_title = $training ? $training->title : 'a training path';

    $subject = 'You have been assigned a new training path';
    $link = base_url("index.php/home/login");

$message = "
    <div style=\"font-family: Arial, sans-serif; color: #333; font-size: 16px; line-height: 1.6;\">
        <p>Hi <strong>" . htmlspecialchars($user_name) . "</strong>,</p>

        <p>We're excited to let you know that you've been assigned a new training path:</p>

        <p style=\"font-size: 18px; font-weight: bold;\">
            <a href=\"" . htmlspecialchars($link) . "\" style=\"color: #007BFF; text-decoration: none;\">" . htmlspecialchars($training_title) . "</a>
        </p>

        <p>You can click the training name above or go to your dashboard to start.</p>

        <p>If you have any questions, feel free to reach out to the support team.</p>

        <p>Best regards,<br>
        <strong>The Training Team</strong></p>
    </div>
";




    $this->load->model('Email_model');
    $emailSent = $this->Email_model->send_smtp_mail($message, $subject, $user_email);

    if (!$emailSent) {
        $email_debug = $this->email->print_debugger(['headers', 'subject', 'body']);
        log_message('error', "Failed to send assignment email to {$user_email}. Debug info: {$email_debug}");
    } else {
        log_message('debug', 'Email sent successfully to ' . $user_email);
    }
    


    echo json_encode(['status' => 'success',
    'message' => 'Training path assigned successfully.',]);
    
}

public function getAssignedTrainingPaths() {

    $user_id = $this->session->userdata('user_id');

    if (!$user_id) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid user ID']);
        return;
    }

    $this->load->model('Training_paths_model');
    $assigned_paths = $this->Training_paths_model->get_assigned_training_paths($user_id);

    if (empty($assigned_paths)) {
        echo json_encode(['status' => 'empty', 'message' => 'No training paths assigned to this user.']);
        return;
    }

    echo json_encode(['status' => 'success', 'data' => $assigned_paths]);

}
}

