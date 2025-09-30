<?php
class Survey_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_surveys($limit, $start,$survey_id = null) {
        
         $user_id = $this->session->userdata('user_id');
         $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
         $department = $department_query->row();
         $department_id = $department->department_id;

        if ($survey_id) {
            $this->db->where('id', $survey_id); 
        }
        $this->db->where('department', $department_id);
        $this->db->limit($limit, $start);   
        $query = $this->db->get('surveys');  
        return $query->result_array();  
    }

     public function get_departments($limit, $start) {
        $this->db->limit($limit, $start);
        $query = $this->db->get('department');
        return $query->result_array();
    }

    public function get_total_departments() {
        return $this->db->count_all('department');
    }

    public function get_questions_by_survey_id($user_id, $survey_id) {
        $this->db->select('q.id AS id, q.question_text, q.optiona, q.optionb, q.optionc, su.title,e.response');
        $this->db->from('survey_enrol e');
        $this->db->join('survey_questions q', 'e.survey_id = q.survey_id');
        $this->db->join('surveys su', 'q.survey_id = su.id');
        $this->db->where('e.user_id', $user_id);
        $this->db->where('e.survey_id', $survey_id);
        $this->db->where('e.response IS NULL');
       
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
	$this->db->where('department', $department_id);
        $this->db->where('id !=', $id); 
        $query = $this->db->get('surveys');
        return $query->num_rows() == 0;  
    }
 
   public function update_completion_progress($survey_id, $user_id, $user_response, $question_ids) {
        $data = array(
            'response' => $user_response,  
            'question_id' => $question_ids  
        );
    
        $this->db->where('survey_id', $survey_id);
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('survey_enrol');
    
        if ($query->num_rows() > 0) {
            $this->db->where('survey_id', $survey_id);
            $this->db->where('user_id', $user_id);
            return $this->db->update('survey_enrol', $data);
        } else {
            $data['survey_id'] = $survey_id;
            $data['user_id'] = $user_id;
            return $this->db->insert('survey_enrol', $data);
        }
    }
    
    public function get_total_surveys($survey_id = null) {
        
       $user_id = $this->session->userdata('user_id');
       $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
       $department = $department_query->row();
       $department_id = $department->department_id;

        if ($survey_id) {
            $this->db->where('id', $survey_id);
        }
        $this->db->where('department', $department_id);    
        $query = $this->db->get('surveys');  
        return $query->num_rows(); 
    }

    public function get_survey($id) {
        $query = $this->db->get_where('surveys', array('id' => $id));
        return $query->row_array();
    }

    public function get_total_enrolments($survey_id) {
        $this->db->where('survey_id', $survey_id);
        $query = $this->db->get('survey_enrol'); 
        return $query->num_rows();
    }

    public function get_total_enrolments_user($survey_id = null) {
        $this->db->where('survey_id IS NOT NULL', null, false);
        if ($survey_id) {
            $this->db->where('survey_enrol.id', $survey_id);
        }
        $query = $this->db->get('survey_enrol');
        return $query->num_rows();
    }
    
    public function get_enrolments_user($limit, $start, $survey_id = null) {
       $sql = "
        WITH RECURSIVE num_cte AS (
            SELECT 1 AS num
            UNION ALL
            SELECT num + 1
            FROM num_cte
            WHERE num < (
                SELECT CHAR_LENGTH(question_id) - CHAR_LENGTH(REPLACE(question_id, '/', '')) + 1
                FROM survey_enrol
                WHERE id = $survey_id
            )
        )
        SELECT
            sq.question_text,
            SUBSTRING_INDEX(SUBSTRING_INDEX(se.response, '/', num_cte.num), '/', -1) AS response
        FROM
            survey_enrol se
        JOIN
            num_cte ON CHAR_LENGTH(se.question_id) - CHAR_LENGTH(REPLACE(se.question_id, '/', '')) >= num_cte.num - 1
        JOIN
            survey_questions sq ON SUBSTRING_INDEX(SUBSTRING_INDEX(se.question_id, '/', num_cte.num), '/', -1) = sq.id
         
        ";
        if ($survey_id) {
            $sql .= " WHERE se.id = $survey_id ";
        }
        $sql .= " LIMIT $limit OFFSET $start";
        $query = $this->db->query($sql);
        if (!$query) {
            log_message('error', 'Database Query Error: ' . $this->db->error()['message']);
            return [];
        }
        return $query->result_array();
    }
    
    public function get_enrolments($survey_id, $limit, $start,$status = null) {
        $this->db->select("survey_enrol.*, surveys.title AS survey_title, CONCAT(users.first_name,' ',users.last_name) AS user_name");
        $this->db->from('survey_enrol');
        $this->db->join('surveys', 'survey_enrol.survey_id = surveys.id', 'left'); 
        $this->db->join('users', 'survey_enrol.user_id = users.id', 'left');   
        $this->db->where('survey_enrol.survey_id IS NOT NULL', null, false);  
        $this->db->where('survey_enrol.survey_id', $survey_id);
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }
     
    public function insert_quiz($data) {
        return $this->db->insert('quizzes', $data);
    }

    public function update_survey($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('surveys', $data);
    }

    public function get_user_surveys($user_id, $start = null, $limit = null) {
        $this->db->select('surveys.*,survey_enrol.response');
        $this->db->from('survey_enrol');
        $this->db->join('surveys', 'survey_enrol.survey_id = surveys.id');
        $this->db->where('survey_enrol.user_id', $user_id);
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_user_enrolments($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->from('quiz_enrol');
        return $this->db->count_all_results();
    }
    
    public function delete_questions($survey_id) {
        $this->db->where('survey_id', $survey_id);
        return $this->db->delete('survey_questions');
    }
 
    public function delete_enrol_survey($survey_id) {
        $this->db->where('survey_id', $survey_id);
        return $this->db->delete('survey_enrol');
    }
 
    public function delete_enrol_survey_user($id){
        return $this->db->delete('survey_enrol', array('id' => $id));
    }
   
    public function delete_survey($id) {
        $this->delete_questions($id);
        $this->delete_enrol_survey($id);
        return $this->db->delete('surveys', array('id' => $id));
    }

     public function get_total_surveys_new($survey_id=null) {
        
       $user_id = $this->session->userdata('user_id');
       $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
       $department = $department_query->row();
       $department_id = $department->department_id;

	$this->db->distinct();
        $this->db->select('survey_id');
        $this->db->from('survey_enrol');
        $this->db->join('surveys', 'surveys.id = survey_enrol.survey_id');
        if($survey_id){
           $this->db->where('survey_id',$survey_id); 
        }
        $this->db->where('department', $department_id);
        $query = $this->db->get();
        return $query->num_rows(); 
     }
    
    public function get_surveys_new($limit, $start, $survey_id = null){
       
       $user_id = $this->session->userdata('user_id');
       $department_query = $this->db->query("SELECT department_id FROM users WHERE id = ?", array($user_id));
       $department = $department_query->row();
       $department_id = $department->department_id;

	$this->db->select('survey_id,title, COUNT(*) as enrolment_count');
        $this->db->from('survey_enrol');
        $this->db->join('surveys', 'surveys.id = survey_enrol.survey_id');
        if($survey_id){
            $this->db->where('survey_id',$survey_id); 
         }
        $this->db->where('department', $department_id);
        $this->db->group_by('survey_id');
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

     public function get_survey_name_by_id($survey_id) {
        $this->db->select('title');  
        $this->db->from('surveys');      
        $this->db->where('id', $survey_id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $result = $query->row();
            return $result->title;  
        }
        return null; 
    }

      public function get_question_count($survey_id) {
        $this->db->where('survey_id', $survey_id);
        return $this->db->count_all_results('survey_questions'); 
    }
}
?>

