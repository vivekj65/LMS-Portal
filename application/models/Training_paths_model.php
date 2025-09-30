<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_paths_model extends CI_Model {
    
    private $table = 'training_paths';
    private $training_path_courses_table = 'training_path_courses';
    private $training_path_users_table = 'training_path_user_assignments';

    public function __construct() {
        parent::__construct();
    }

  
    public function create_training_path($data) {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            return false;
        }
    
        $timestamp = time();
        $slug = url_title($data['title'], 'dash', true);
    
        $path_data = [
            'title'         => $data['title'],
            'slug'          => $slug,
            'description'   => $data['description'] ?? null,
            'created_by'    => $user_id,
            'created_at'    => $timestamp,
            'is_mandatory'  => isset($data['is_mandatory']) ? (int)$data['is_mandatory'] : 0
        ];
    
        try {
            $this->db->insert($this->table, $path_data);
            $training_path_id = $this->db->insert_id();
    
            if (!empty($data['courses'])) {
                foreach ($data['courses'] as $index => $course_id) {
                    $course_data = [
                        'training_path_id' => $training_path_id,
                        'course_id'        => $course_id,
                        'sequence_order'   => $index,
                        'created_at'       => $timestamp,
                        'is_optional'      => 0
                    ];
                    $this->db->insert($this->training_path_courses_table, $course_data);
                }
            }
    
            return $training_path_id;
    
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return ['error' => 'duplicate_slug'];
            }
    
            return false;
        }
    }
    

    
    public function get_all_training_paths() {
        return $this->db->get($this->table)->result();
    }


    
    public function get_training_path_by_id($id, $user_id = null) {
        $this->db->where('id', $id);
        $path = $this->db->get($this->table)->row_array();  
    
        if (!$path) {
            return false;
        }
    
        if ($user_id !== null) {
            $this->db->select('role_id'); 
            $this->db->where('id', $user_id);
            $user = $this->db->get('users')->row_array();
    
            if (!$user) return false;
    
            if ((int)$user['role_id'] === 2) {

                if ((int)$path['is_mandatory'] === 0) {
                    $this->db->from('training_path_user_assignments');
                    $this->db->where('user_id', $user_id);
                    $this->db->where('training_path_id', $id);
                    $assignment = $this->db->get()->row();
    
                    if (!$assignment) {
                        return false; 
                    }
                }
            }
        }
    
        $this->db->select('c.*, tpc.sequence_order, tpc.is_optional');
        $this->db->from($this->training_path_courses_table . ' as tpc');
        $this->db->join('course as c', 'c.id = tpc.course_id');
        $this->db->where('tpc.training_path_id', $id);
        $this->db->order_by('tpc.sequence_order', 'ASC');
    
        $path['courses'] = $this->db->get()->result_array();
    
        return $path;
    }
    
    

    public function get_all_mandatory_training_paths() {
        $this->db->where('is_mandatory', 1);
        return $this->db->get($this->table)->result();
    }
    public function get_user_training_paths($user_id) {
        $this->db->select('tp.*');
        $this->db->from('training_paths tp');
        $this->db->join('training_path_user_assignments tua', 'tp.id = tua.training_path_id AND tua.user_id = ' . (int)$user_id, 'left');
        $this->db->where('tp.is_mandatory', 1);
        $this->db->or_where('tua.user_id', $user_id);
        $this->db->group_by('tp.id');
        return $this->db->get()->result_array();
    }

    public function delete_training_path($id) {
        $this->db->where('training_path_id', $id);
        $this->db->delete('training_path_courses');     
    
        $this->db->where('id', $id);
        return $this->db->delete('training_paths');
    }
 
    public function get_assigned_training_paths($user_id) {
        return $this->db
            ->select('tp.*')
            ->from('training_paths tp')
            ->join('training_path_user_assignments tua', 'tp.id = tua.training_path_id')
            ->where('tua.user_id', (int)$user_id)
            ->get()
            ->result();
    }
    
    

}