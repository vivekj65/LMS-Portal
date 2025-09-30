<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scheduler_model extends CI_Model {
    
    private $table = 'events';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Add new event
     */
    public function add_event($data) {
        // Prepare data for insertion
        $insert_data = array(
            'title' => $data['title'],
            'description' => isset($data['description']) ? $data['description'] : null,
            'start_datetime' => $data['start_datetime'],
            'end_datetime' => $data['end_datetime'],
            'all_day' => isset($data['all_day']) ? (int)$data['all_day'] : 0,
            'created_by' => $this->session->userdata('user_id'), // Add this
            'department_name' => isset($data['department_name']) ? $data['department_name'] : null, // Add this
            'instructor_id' => isset($data['instructor_id']) ? $data['instructor_id'] : null // Add this
        );
        return $this->db->insert($this->table, $insert_data);
    }
    
    /**
     * Get all events (formatted for FullCalendar)
     */
    public function get_all_events() {
        $this->db->select('e.id, e.title, e.description, e.start_datetime as start, e.end_datetime as end, e.all_day, e.department_name, e.instructor_id, u.first_name, u.last_name');
        $this->db->from($this->table . ' e');
        $this->db->join('users u', 'u.id = e.instructor_id', 'left');
        $this->db->order_by('e.start_datetime', 'ASC');
        $query = $this->db->get();
        
        $events = $query->result_array();
    
        foreach ($events as &$event) {
            $event['allDay'] = (bool)$event['all_day'];
    
           
    
            // Add instructor name
            $event['instructor_name'] = trim($event['first_name'] . ' ' . $event['last_name']);
    
            // Clean up
            unset($event['all_day'], $event['first_name'], $event['last_name']);
        }
    
        return $events;
    }
    
    public function get_all_events_users() {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            log_message('error', 'No user ID in session');
            return []; 
        }
    
        // Get user's department
        $user = $this->db->select('department_id')
                        ->from('users')
                        ->where('id', $user_id)
                        ->get()
                        ->row();
    
        if (!$user || !$user->department_id) {
            log_message('error', "User $user_id has no department assigned");
            return []; 
        }
    
        // Get ALL events (reusing the first method)
        $all_events = $this->get_all_events();
        
        // Filter by department
        $filtered_events = array_filter($all_events, function($event) use ($user) {
            return $event['department_name'] === $user->department_id;
        });
        log_message('debug', 'Raw event data from DB: ' . json_encode($filtered_events));
        
        // Re-index array and return
        return array_values($filtered_events);
    }

    public function delete_event_by_id($id){
    $this->db->where('id', $id);
    return $this->db->delete('events'); // Replace 'events' with your actual table name
}

 
    public function get_all_departments(){
        $this->db->select('deptName');
        $this->db->from('department');

        $query = $this->db->get();
        return $query->result_array(); 

    }
    
    /**
     * Get single event by ID
     */
    public function get_event($id) {
        $this->db->where('id', $id);
        return $this->db->get($this->table)->row_array();
    }
    
    /**
     * Update event
     */
    public function update_event_fields($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    
    public function get_event_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }
    
    /**
     * Delete event
     */
    public function delete_event($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    /**
     * Get events within date range (useful for calendar view optimization)
     */
    public function get_events_by_range($start_date, $end_date) {
        $this->db->select('id, title, description, start_datetime as start, end_datetime as end, all_day');
        $this->db->from($this->table);
        $this->db->where('start_datetime >=', $start_date);
        $this->db->where('end_datetime <=', $end_date);
        $this->db->order_by('start_datetime', 'ASC');
        
        $query = $this->db->get();
        $events = $query->result_array();
        
        // Format for FullCalendar (same as get_all_events)
        foreach ($events as &$event) {
            $event['allDay'] = (bool)$event['all_day'];
            
            if ($event['allDay']) {
                $event['start'] = date('Y-m-d', strtotime($event['start']));
                $event['end'] = date('Y-m-d', strtotime($event['end']));
            } else {
                $event['start'] = date('c', strtotime($event['start']));
                $event['end'] = date('c', strtotime($event['end']));
            }
            
            unset($event['all_day']);
        }
        
        return $events;
    }

    public function get_instructors() {
        $this->db->select('id, first_name, last_name');
        $this->db->from('users');
        $this->db->where('is_instructor', 1);
        $query = $this->db->get();

        return $query->result_array(); // Returns an array of instructors
    }

}