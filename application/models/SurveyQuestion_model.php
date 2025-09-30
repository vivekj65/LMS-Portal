<?php
class SurveyQuestion_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_questions($survey_id, $limit, $start) {
        $this->db->where('survey_id', $survey_id);
        $this->db->limit($limit, $start);
        $query = $this->db->get('survey_questions');
        return $query->result_array();
    }

    public function get_total_questions($survey_id = null) {
        if ($survey_id !== null) {
          $this->db->where('survey_id', $survey_id);
        }
        return $this->db->count_all_results('survey_questions');
    }
    
    public function insert_question($data) {
        return $this->db->insert('questions', $data);
    }

    public function delete_questions_by_quiz($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        return $this->db->delete('questions');
    }

    public function delete_question($id) {
        return $this->db->delete('survey_questions', array('id' => $id));
    }
}
?>

