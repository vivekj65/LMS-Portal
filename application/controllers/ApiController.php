<?php
require APPPATH . '/libraries/TokenHandler.php';
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true"); 

class ApiController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Quiz_model');
	$this->load->database();
        $this->load->library('session');
        $this->tokenHandler = new TokenHandler();
    }
 
    public function get_quiz_progress_by_email() {
        
        $email = $this->input->get('email');

        if (!$email) {
            $response = [
                'status' => 'error',
                'message' => 'email is required.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $user = $this->Quiz_model->get_user_id_by_email($email);
        
        if (!$user) {
            $response = [
                'status' => 'error',
                'message' => 'No user have been Created with this email.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $result = $this->Quiz_model->get_quiz_progress($user['id']);
          
        foreach ($result as &$item) {
           $item['Completion Progress'] .= '%';  
        }

        if (empty($result)) {
            $response = [
                'status' => 'error',
                'message' => 'No Quiz have been enrolled.'
            ];
        } else {
            $response = [
                'status' => 'success',
                'data' => $result
            ];
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }


       
    public function check_user_email_old(){
        $data = json_decode($this->input->raw_input_stream, true);
        $email = isset($data['email']) ? $data['email'] : null;
        $credential = array('email' => $email, 'status' => 1);

        // Query the database to check if the user exists
        $query = $this->db->get_where('users', $credential);
    
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $token=$this->tokenHandler->GenerateToken($email);
             $update_data = array(
                'token' => $token, // Assuming 'token' is the column in the user table
            );
        
            // Update the user's token in the database
            $this->db->where('email', $email); // Ensuring that the right user is updated
            $this->db->update('users', $update_data);
            // // Set session data based on the role_id
            $login_status = '';
            if ($row->role_id == 1) {
                // Admin role logic
                $this->session->set_userdata('admin_login', '1');
                $message = 'admin_login';
                $status=true;
                $url="http://192.168.12.113/academy-lms/index.php/login?token=".$token;
            } else if ($row->role_id == 2) {
                // User role logic
                $this->session->set_userdata('user_login', '1');
                $message = 'user_login';
                $status=true;
             $url="http://192.168.12.113/academy-lms/index.php/login?token=".$token;
            }
        }
            $response=[
                'status'=>$status,
                'message'=>$message,
                'url'=>$url
            ];
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
    return;
    }


    public function check_user_emailssssss(){
        $data = json_decode($this->input->raw_input_stream, true);
        $email = isset($data['email']) ? $data['email'] : null;
        $credential = array('email' => $email, 'status' => 1);
        $name = isset($data['name']) ? $data['name'] : null;
        $roleId = isset($data['role_id']) ? $data['role_id'] : null;
        $managerName = isset($data['managerName']) ? $data['managerName'] : null;
        $departmentName = isset($data['departmentName']) ? $data['departmentName'] : null;
     
        $token=$this->tokenHandler->GenerateToken($email);
        $url="http://192.168.12.113/academy-lms/index.php/login?token=".$token;
        
        $insert_data = array(
            'email' => $email, 
            'first_name'=>$name,
            'role_id'=>$roleId,
            'manager'=>$managerName,
            'department_id'=>$departmentName,
            'token'=>$token,
            'status'=>1

         );
        // Query the database to check if the user exists
        $query = $this->db->get_where('users', $credential);

        if ($query->num_rows() > 0) {
            $row = $query->row();
             $update_data = array(
                'token' => $token,
                'first_name'=>$name,
                'role_id'=>$roleId,
                'manager'=>$managerName,
                'department_id'=>$departmentName,
               
             // Assuming 'token' is the column in the user table
            );

            // Update the user's token in the database
            $this->db->where('email', $email); // Ensuring that the right user is updated
            $this->db->update('users', $update_data);
            // // Set session data based on the role_id
            $login_status = '';
            if ($row->role_id == 1) {
                // Admin role logic
                $this->session->set_userdata('admin_login', '1');
                $message = 'admin_login';
                $status=true;
                $data=$insert_data;
            } else if ($row->role_id == 2) {
                // User role logic
                $this->session->set_userdata('user_login', '1');
                $message = 'user_login';
                $status=true;
                $data=$insert_data;
            }
        }else{
            $message="Register";
            $data=$insert_data;
            $status=true;
            $this->db->insert('users',$insert_data);
          
        }
         $response=[
                'status'=>$status,
                'message'=>$message,
                'url'=>$url,
                
            ];
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
    return;
    }

      public function check_user_email(){
        $data = json_decode($this->input->raw_input_stream, true);
        $email = isset($data['email']) ? $data['email'] : null;
        $credential = array('email' => $email, 'status' => 1);
        $token = isset($data['token']) ? $data['token'] : null;


        // Query the database to check if the user exists
        $query = $this->db->get_where('users', $credential);
    
        if ($query->num_rows() > 0) {
            $row = $query->row();
             $update_data = array(
                'token' => $token, // Assuming 'token' is the column in the user table
            );
        
            // Update the user's token in the database
            $this->db->where('email', $email); // Ensuring that the right user is updated
            $this->db->update('users', $update_data);
            // // Set session data based on the role_id
            $login_status = '';
            if ($row->role_id == 1) {
                // Admin role logic
                $this->session->set_userdata('admin_login', '1');
                $message = 'admin_login';
                $status=true;
                $url="http://192.168.12.113/academy-lms/index.php/login?token=".$token;
            } else if ($row->role_id == 2) {
                // User role logic
                $this->session->set_userdata('user_login', '1');
                $message = 'user_login';
                $status=true;
             $url="http://192.168.12.113/academy-lms/index.php/login?token=".$token;
            }
        }
            $response=[
                'status'=>$status,
                'message'=>$email,
                'url'=>$url
            ];
        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
    return;
    }

    public function get_survey_progress_by_email() {
        
        $email = $this->input->get('email');
        
        if (!$email) {
            $response = [
                'status' => 'error',
                'message' => 'email is required.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $user = $this->Quiz_model->get_user_id_by_email($email);
        
        if (!$user) {
            $response = [
                'status' => 'error',
                'message' => 'No user have been Created with this email.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $result = $this->Quiz_model->get_survey_progress($user['id']);
        foreach ($result as &$item) {

            if($item['Survey Status'] != NULL){
                $item['Survey Status'] = 'Submitted';
            } else {
                $item['Survey Status'] = 'Not Submitted';
            }
         }
          
        if (empty($result)) {
            $response = [
                'status' => 'error',
                'message' => 'No Survey have been enrolled.'
            ];
        } else {
            $response = [
                'status' => 'success',
                'data' => $result
            ];
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }


    public function get_course_progress_by_email() {
        
        $email = $this->input->get('email');
        
        if (!$email) {
            $response = [
                'status' => 'error',
                'message' => 'email is required.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $user = $this->Quiz_model->get_user_id_by_email($email);
        
        if (!$user) {
            $response = [
                'status' => 'error',
                'message' => 'No user have been Created with this email.'
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
            return;
        }

        $result = $this->Quiz_model->get_course_progress($user['id']);
        foreach ($result as &$item) {
            $item['Completion Progress'] = course_progress($item['courseid'], $user['id']).'%';
        }
        
        if (empty($result)) {
            $response = [
                'status' => 'error',
                'message' => 'No Course have been enrolled.'
            ];
        } else {
            $response = [
                'status' => 'success',
                'data' => $result
            ];
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }


    public function get_user_enrolled_quizs_count() {

    // Extract the token from the URL (query parameter)
    $token = $this->input->get('token');

    if (empty($token)) {
        $response = [
            'status' => false,
            'message' => 'Token is required'
        ];

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
        return;
    }

    // Validate the token by checking the users table
    $this->db->select('id');
    $this->db->from('users');
    $this->db->where('token', $token);
    $user = $this->db->get()->row();

    if (!$user) {
        // If the token is invalid or expired
        $response = [
            'status' => false,
            'message' => 'Invalid or expired token'
        ];

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
        return;
    }

    // Now that we have validated the token, let's process the input data
    $input_data = json_decode($this->input->raw_input_stream, true);
    
    if (!isset($input_data['email']) || empty($input_data['email'])) {
        $response = [
            'status' => false,
            'message' => 'Email parameter is required'
        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
        return;
    }

    $email = $input_data['email'];

    // Fetch user ID based on the email
    $this->db->select('id');
    $this->db->from('users');
    $this->db->where('email', $email);
    $user = $this->db->get()->row();

    if (!$user) {
        $response = [
            'status' => false,
            'message' => 'User not found with the provided email'
        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
        return;
    }

    // Count the pending quizzes for the user
    $this->db->select('COUNT(*) as pending_quiz_count');
    $this->db->from('quiz_enrol');
    $this->db->where('user_id', $user->id);
    $this->db->group_start()
                ->where('user_attempt IS NULL')
                ->or_where('user_attempt', 0)
                ->or_where('user_attempt', '');
    $this->db->group_end();
    $quiz_pending_result = $this->db->get()->row();

    // Count the completed quizzes for the user
    $this->db->select('COUNT(*) as completed_quiz_count');
    $this->db->from('quiz_enrol');
    $this->db->where('user_id', $user->id);
    $this->db->where('user_attempt', 1);
    $quiz_completed_result = $this->db->get()->row();

    // Prepare the response with quiz count and URL
    $response = [
        'status' => true,
        'message' => 'Pending / Completed Enrolled Quiz',
        'pending_quiz_count' => $quiz_pending_result->pending_quiz_count,
        'completed_quiz_count' => $quiz_completed_result->completed_quiz_count,
        'quiz_url' => 'http://192.168.12.113/academy-lms/index.php/home/my_quizzes?token=' . $token // Append the token in the URL
    ];

    // Return the response as JSON
    $this->output->set_content_type('application/json')->set_output(json_encode($response));
}


function get_user_enrolled_details() {
  
      /* $auth_header = $this->input->get_request_header('Authorization');
        if (empty($auth_header)) {
            $response = [
                'status' => false,
                'message' => 'Authorization token is required'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }
    
        $token = str_replace('Bearer ', '', $auth_header);
        $valid_token = 'Nguif3kxwSDzmojAtj6M93aJlfJqsAWj9blFug4JWkHsoQ2LYgWiApqDe1GZqmpV';  
        if ($token !== $valid_token) {
            $response = [
                'status' => false,
                'message' => 'Invalid or expired token'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        } */
    
        $input_data = json_decode($this->input->raw_input_stream, true);
        if (!isset($input_data['email']) || empty($input_data['email'])) {
            $response = [
                'status' => false,
                'message' => 'Email parameter is required'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }
    
        $email = $input_data['email'];
    
       
        $this->db->select('id');
        $this->db->from('users');
        $this->db->where('email', $email);
        $user = $this->db->get()->row();
    
        if (!$user) {
            $response = [
                'status' => false,
                'message' => 'User not found with the provided email'
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($response));
            return;
        }
    
        $this->db->select('q.id, q.title, qe.user_attempt, qe.comp_progress');
        $this->db->from('quiz_enrol qe');
        $this->db->join('quizzes q', 'q.id = qe.quiz_id');
        $this->db->where('qe.user_id', $user->id);
        
        $this->db->group_by('q.id');
        $quiz_result = $this->db->get()->result();

        $this->db->select('s.id, s.title, 
                   CASE 
                       WHEN (se.response IS NOT NULL AND TRIM(se.response) != "") THEN "Submitted"
                       ELSE "Not-Submitted"
                   END as submission_status');
        $this->db->from('survey_enrol se');
        $this->db->join('surveys s', 's.id = se.survey_id');
        $this->db->where('se.user_id', $user->id);
	$this->db->group_by('s.id');
        $survey_result = $this->db->get()->result(); 
        
        $this->db->select('c.id, c.title');
        $this->db->from('enrol e');
        $this->db->join('course c', 'c.id = e.course_id');
        $this->db->where('e.user_id', $user->id);

        $this->db->group_by('c.id');
        $course_result = $this->db->get()->result();

	$quizzes = [];
        $surveys = [];   
        $courses = [];
        
	foreach ($quiz_result as $quiz) {
          
            $quizzes[] = [
                'Name' => $quiz->title,
                'No_Of_Attempts' => $quiz->user_attempt ? $quiz->user_attempt : '0',
                'Score' => $quiz->comp_progress .'%',
                
            ];
        }

        foreach ($survey_result as $survey){
            $surveys[] = [
	       'Name' => $survey->title,
	       'Status' => $survey->submission_status,
	       ];
         }

	foreach ($course_result as $course) {
	   $courses[] = [
	      'Name' => $course->title,
	      'Completion_Progress' => ceil(course_progress($course->id, $user->id)) . '%',
	   ];
	} 
    
       
        $response = [
            'status' => true,
            'message' => 'User Enrolled Courses / Quizzes / Surveys and their Completion Status',
            'Courses' => $courses,
	    'Quizzes' => $quizzes,
	    'Surveys' => $surveys,
	    
        ];
    
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }              
}

