<?php
class Question_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_questions($quiz_id, $limit, $start) {
        $this->db->where('quiz_id', $quiz_id);
        $this->db->limit($limit, $start);
        $query = $this->db->get('questions');
        return $query->result_array();
    }

    public function get_total_questions($quiz_id = null) {
        if ($quiz_id !== null) {
          $this->db->where('quiz_id', $quiz_id);
        }
        return $this->db->count_all_results('questions');
    }
    
    public function insert_question($data) {
        return $this->db->insert('questions', $data);
    }

    public function delete_questions_by_quiz($quiz_id) {
        $this->db->where('quiz_id', $quiz_id);
        return $this->db->delete('questions');
    }

    public function delete_question($id) {
        return $this->db->delete('questions', array('id' => $id));
    }
}
?>

