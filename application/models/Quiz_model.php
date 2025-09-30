<?php
class Quiz_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

     public function get_quizzes($limit, $start, $search_term = "",$quiz_id = null) {
      
        $user_id = $this->session->userdata('user_id');
        $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
        $department = $department_query->row();
        $department_id = $department->department_id;
	if ($quiz_id) {
            $this->db->where('id', $quiz_id); 
        }
        if (!empty($search_term)) {
          $this->db->where('title', $search_term);
        }
	$this->db->where('department',$department_id);
        $this->db->limit($limit, $start);   
        $query = $this->db->get('quizzes');  
        return $query->result_array();  
    }
    
      public function get_questions_by_quiz_id($user_id, $quiz_id) {
        
        $this->db->select('email');
        $this->db->from('users');
        $this->db->where('id', $user_id);
        $user_query = $this->db->get();
        $user = $user_query->row();
        
        $this->db->select('q.id AS id, q.question_text, q.optiona, q.optionb, q.optionc, q.optiond, q.correct_ans, qu.title, qu.instruction, qu.timer, e.comp_progress');
        $this->db->from('quiz_enrol e');
        $this->db->join('questions q', 'e.quiz_id = q.quiz_id');
        $this->db->join('quizzes qu', 'q.quiz_id = qu.id');
        $this->db->where('e.user_id', $user_id);
        $this->db->where('e.quiz_id', $quiz_id);
        
        if ($user && strpos($user->email, '@apmosys.com') === false) {
            $this->db->order_by('RAND()'); 
        }
    
        $query = $this->db->get();
        return $query->result_array();
    }
    
     public function get_response_by_quiz_id($user_id, $quiz_id) {
        $this->db->select('q.id AS id, q.question_text, q.optiona, q.optionb, q.optionc, q.optiond, q.correct_ans, e.comp_progress, e.user_response');
        $this->db->from('quiz_enrol e');
        $this->db->join('questions q', 'e.quiz_id = q.quiz_id');
        $this->db->where('e.user_id', $user_id);
        $this->db->where('e.quiz_id', $quiz_id);
        
        $query = $this->db->get();
       return $query->result_array();
        
    }
    
    public function update_completion_progress($quiz_id, $user_id, $comp_progress,$csv_answers) {
        $data = array(
            'comp_progress' => $comp_progress,
	    'user_response' => $csv_answers,
	    'user_attempt'  => 1 
        );

        $this->db->where('quiz_id', $quiz_id);
        $this->db->where('user_id', $user_id);
        return $this->db->update('quiz_enrol', $data);
    }

    public function get_total_quizzes($search_term = "",$quiz_id) {
        $user_id = $this->session->userdata('user_id');
        $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
        $department = $department_query->row();
        $department_id = $department->department_id;
	if ($quiz_id) {
            $this->db->where('id', $quiz_id);
        }
        if (!empty($search_term)) {
         $this->db->where('title', $search_term);
        }
	 $this->db->where('department', $department_id);
        $query = $this->db->get('quizzes');  
        return $query->num_rows(); 
    }

    public function get_quiz($id) {
        $query = $this->db->get_where('quizzes', array('id' => $id));
        return $query->row_array();
    }

     public function get_total_quizzes_new($search_term = "",$quiz_id = null) {
        $user_id = $this->session->userdata('user_id');
        $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
        $department = $department_query->row();
       $department_id = $department->department_id;

      $this->db->distinct();
      $this->db->select('quiz_id');
      $this->db->from('quiz_enrol');
      $this->db->join('quizzes', 'quizzes.id = quiz_enrol.quiz_id');
      $this->db->where('quizzes.department', $department_id);
      if ($quiz_id) {
            $this->db->where('quiz_enrol.quiz_id', $quiz_id); 
      }
        
      if (!empty($search_term)) {
          $this->db->where('quizzes.title', $search_term);
      }
      $query = $this->db->get();
      return $query->num_rows(); 
   }

  public function get_quizzes_new($limit, $start, $search_term = "",$quiz_id = null) {
   
    $user_id = $this->session->userdata('user_id');
    $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
    $department = $department_query->row();
    $department_id = $department->department_id;


    $this->db->select('quiz_id, title, COUNT(*) as enrolment_count');
    $this->db->from('quiz_enrol');
    $this->db->join('quizzes', 'quizzes.id = quiz_enrol.quiz_id');
    $this->db->where('quizzes.department', $department_id);
    if ($quiz_id) {
         $this->db->where('quiz_enrol.quiz_id', $quiz_id); 
    }
        
    if (!empty($search_term)) {
        $this->db->where('quizzes.title', $search_term);
    }
    $this->db->group_by('quiz_id');
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    return $query->result_array();
}


    public function get_total_trainings($start_date = '', $end_date = '', $training_id = '')
    {
        if ($start_date && $end_date) {
            $this->db->where('start_date >=', $start_date);
            $this->db->where('end_date <=', $end_date);
        }
	if ($training_id) {
            $this->db->like('TRIM(training_name)', trim($training_id));
        }
        return $this->db->count_all_results('trainings');
    }

    public function get_trainings($limit, $start, $start_date = '', $end_date = '', $training_id = '')
    {
        if ($start_date && $end_date) {
            $this->db->where('start_date >=', $start_date);
            $this->db->where('end_date <=', $end_date);
        }

        if ($training_id) {
            $this->db->where('TRIM(training_name)', trim($training_id));
        }
        $this->db->limit($limit, $start);
        $query = $this->db->get('trainings');
        return $query->result_array();
    }

    public function get_training($id) {
        $query = $this->db->get_where('trainings',array('id' => $id));
        return $query->row_array();
    }

    
    public function delete_trainings($id) {
        return $this->db->delete('trainings', array('id' => $id));
    }
    
     public function get_total_enrolments($quiz_id, $search_term = "") {
        
        $this->db->select('quiz_enrol.user_id');
        $this->db->from('quiz_enrol');
        $this->db->join('users', 'users.id = quiz_enrol.user_id');
        $this->db->where('quiz_enrol.quiz_id', $quiz_id);
        if (!empty($search_term)) {
            $this->db->where('users.email', $search_term);
        }
        $query = $this->db->get();
        return $query->num_rows();
    }

    
    public function get_enrolments($quiz_id, $limit, $start, $search_term = "") {
        
        $this->db->select("quiz_enrol.*, quizzes.title AS quiz_title, CONCAT(users.first_name,' ',users.last_name) AS user_name, users.email AS email, users.college_id AS college_id, users.university AS university");
        $this->db->from('quiz_enrol');
        $this->db->join('quizzes', 'quiz_enrol.quiz_id = quizzes.id', 'left'); 
        $this->db->join('users', 'quiz_enrol.user_id = users.id', 'left');   
        $this->db->where('quiz_enrol.quiz_id IS NOT NULL', null, false);  
        $this->db->where('quiz_enrol.quiz_id', $quiz_id);
        if (!empty($search_term)) {
            $this->db->where('users.email', $search_term);
        }
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_quiz($data) {
        return $this->db->insert('quizzes', $data);
    }

    public function update_quiz($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('quizzes', $data);
    }

    public function update_training($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('trainings', $data);
    }
    
    public function get_user_quizzes($user_id, $start = null, $limit = null) {
        $this->db->select('quizzes.*,quiz_enrol.comp_progress,quiz_enrol.user_attempt');
        $this->db->from('quiz_enrol');
        $this->db->join('quizzes', 'quiz_enrol.quiz_id = quizzes.id');
        $this->db->where('quiz_enrol.user_id', $user_id);
        $this->db->order_by('quiz_enrol.user_attempt', 'ASC');
        $this->db->limit($limit, $start); 
        $query = $this->db->get();
        return $query->result_array();
    }

     public function get_unenrolled_quizzes($user_id, $start = null, $limit = null) {
        $this->db->select('quizzes.*');
        $this->db->from('quizzes');
        $this->db->join('quiz_enrol', 'quiz_enrol.quiz_id = quizzes.id AND quiz_enrol.user_id = ' . $user_id, 'left');
        $this->db->where('quiz_enrol.user_id IS NULL');
        $this->db->limit($limit, $start); 
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function enroll_user($userId, $quizId) {
        $data = [
            'user_id' => $userId,
            'quiz_id' => $quizId,
        ];
        
        if ($this->db->insert('quiz_enrol', $data)) {
            return true;
        } else {
            log_message('error', 'Enrollment failed: ' . $this->db->last_query());
            return false; 
        }
    }
    
    public function get_user_enrolments($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->from('quiz_enrol');
        return $this->db->count_all_results();  
    }
    
    public function delete_questions($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        return $this->db->delete('questions');
    }

    public function delete_enrol_quiz($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        return $this->db->delete('quiz_enrol');
    }

    public function delete_enrol_quiz_user($id){
        return $this->db->delete('quiz_enrol', array('id' => $id));
    }

    public function reinitiate_enrol_quiz_user($id){
         return $this->db->update('quiz_enrol', array('user_attempt' => 0, 'comp_progress' => 0), array('id' => $id));
    }

   public function delete_quiz($id) {
        $this->delete_questions($id);
        $this->delete_enrol_quiz($id);
        return $this->db->delete('quizzes', array('id' => $id));
    }

     public function get_user_id_by_email($email) {
        $this->db->select('id'); 
        $this->db->from('users');
        $this->db->where('email', $email);
        $query = $this->db->get();
        return $query->row_array();
    }
    
    public function get_quiz_progress($user_id) {
        $this->db->select('quizzes.title AS Quiz Name, quiz_enrol.comp_progress AS Completion Progress');
        $this->db->from('quiz_enrol');
        $this->db->join('quizzes', 'quiz_enrol.quiz_id = quizzes.id');  
        $this->db->where('quiz_enrol.user_id', $user_id);
        $query = $this->db->get();
        return $query->result_array();
    }
 
    public function get_survey_progress($user_id) {
        $this->db->select('surveys.title AS Survey Name, survey_enrol.response AS Survey Status');
        $this->db->from('survey_enrol');
        $this->db->join('surveys', 'survey_enrol.survey_id = surveys.id');  
        $this->db->where('survey_enrol.user_id', $user_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_course_progress($user_id) {
        $this->db->select('course.id AS courseid, course.title AS Course Name, enrol.last_modified AS Completion Progress');
        $this->db->from('enrol');
        $this->db->join('course', 'enrol.course_id = course.id');  
        $this->db->where('enrol.user_id', $user_id);
        $query = $this->db->get();
        return $query->result_array();
    }

     public function is_title_unique($title, $id) {
        $user_id = $this->session->userdata('user_id');
        $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
        $department = $department_query->row();
        $department_id = $department->department_id;
        $title = trim($title);
        $this->db->where('TRIM(title)', $title); 
        $this->db->where('id !=', $id); 
	$this->db->where('department', $department_id);
        $query = $this->db->get('quizzes');
        return $query->num_rows() == 0;  
    }

     public function has_questions($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        $this->db->from('questions');
        return $this->db->count_all_results() > 0; 
    }

     public function get_question_count($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        return $this->db->count_all_results('questions'); 
    }

     public function get_quiz_name_by_id($quiz_id) {
        $this->db->select('title');  
        $this->db->from('quizzes');      
        $this->db->where('id', $quiz_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row();
            return $result->title;  
        }
        return null; 
    }

    public function get_quiz_instruction($quiz_id) {
        $this->db->select('instruction');
        $this->db->from('quizzes');
        $this->db->where('id', $quiz_id);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row()->instruction;
        }
        
        return null;
    }

    public function update_quiz_instruction($quiz_id, $instruction) {
        $data = ['instruction' => $instruction];
        $this->db->where('id', $quiz_id);
        return $this->db->update('quizzes', $data);
    }

  
  }

?>

