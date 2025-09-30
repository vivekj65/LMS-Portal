<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TrainingTracker_model extends CI_Model
{

    // public function get_all_learning_items($start_date = null, $end_date = null, $search_term = null)
    // {
    //     $today = date('Y-m-d');

    //     // Courses query (unchanged)
    //     $this->db->select("
    //         c.title AS name,
    //         c.department,
    //         u.first_name AS instructor,
    //         COUNT(e.id) AS enrolled_count,
    //         c.status,
    //         'NA' AS duration,
    //         MIN(e.start_date) AS start_date,
    //         MAX(e.start_date) AS end_date,
    //         'Virtual' AS mode,
    //         c.unique_survey_id as uid,
    //         c.id as id
    //     ");
    //     $this->db->from('course c');
    //     $this->db->join('users u', 'u.id = c.creator', 'left');
    //     $this->db->join('enrol e', 'e.course_id = c.id', 'inner');

    //     // Apply all filters
    //     if (!empty($search_term)) {
    //         $this->db->group_start();
    //         $this->db->like('c.title', $search_term);
    //         $this->db->or_like('u.first_name', $search_term);
    //         $this->db->group_end();
    //     }

    //     if (!empty($start_date)) {
    //         $this->db->where('e.start_date >=', $start_date);
    //     }
    //     if (!empty($end_date)) {
    //         $this->db->where('e.start_date <=', $end_date);
    //     }

    //     $this->db->group_by('c.id');
    //     $this->db->having('enrolled_count >', 0);
    //     $course_data = $this->db->get()->result_array();

    //     // Trainings query with improved enrollment count
    //     $this->db->select("
    //         t.training_name AS name,
    //         '-' AS department,
    //         t.trainer_name AS instructor,
    //         t.emp_ids,
    //         CASE
    //             WHEN '$today' < t.start_date THEN 'Pending'
    //             WHEN '$today' BETWEEN t.start_date AND t.end_date THEN 'Active'
    //             ELSE 'Complete'
    //         END AS status,
    //         t.duration,
    //         t.start_date,
    //         t.end_date,
    //         'In-person' AS mode,
    //         t.unique_survey_id as uid,
    //         t.id as id
    //     ");
    //     $this->db->from('trainings t');

    //     // Apply all filters
    //     if (!empty($search_term)) {
    //         $this->db->group_start();
    //         $this->db->like('t.training_name', $search_term);
    //         $this->db->or_like('t.trainer_name', $search_term);
    //         $this->db->group_end();
    //     }

    //     if (!empty($start_date)) {
    //         $this->db->where('t.start_date >=', $start_date);
    //     }
    //     if (!empty($end_date)) {
    //         $this->db->where('t.end_date <=', $end_date);
    //     }

    //     $training_data = $this->db->get()->result_array();

    //     // Process training data t o calculate accurate enrollment count
    //     foreach ($training_data as &$training) {
    //         if (empty($training['emp_ids'])) {
    //             $training['enrolled_count'] = 0;
    //         } else {
    //             $ids = array_filter(explode(',', $training['emp_ids']));
    //             $training['enrolled_count'] = count($ids);
    //         }
    //         unset($training['emp_ids']);
    //     }

    //     return array_merge($course_data, $training_data);
    // }


    public function get_all_learning_items($start_date = null, $end_date = null, $search_term = null)
{
    $today = date('Y-m-d');

    
    // --- Fetch Courses ---
    $this->db->select("
        c.id AS course_id,
        c.title AS name,
        c.department,
        u_instructor.first_name AS instructor,
        c.status,
        'NA' AS duration,
        c.unique_survey_id as uid,
        'Virtual' AS mode,
        e.start_date,
        e.end_date,
        u_enrol.id AS user_id,
        u_enrol.first_name AS user_first_name,
        u_enrol.last_name AS user_last_name
    ");
    $this->db->from('course c');
    $this->db->join('users u_instructor', 'u_instructor.id = c.creator', 'left');
    $this->db->join('enrol e', 'e.course_id = c.id', 'inner');
    $this->db->join('users u_enrol', 'u_enrol.id = e.user_id', 'inner');

    if (!empty($search_term)) {
        $this->db->group_start();
        $this->db->like('c.title', $search_term);
        $this->db->or_like('u_instructor.first_name', $search_term);
        $this->db->or_like('u_enrol.first_name', $search_term);
        $this->db->group_end();
    }

    if (!empty($start_date)) {
        $this->db->where('e.start_date >=', $start_date);
    }

    if (!empty($end_date)) {
        $this->db->where('e.start_date <=', $end_date);
    }

    $course_result = $this->db->get()->result_array();

    // Group courses
    $courses = [];
    foreach ($course_result as $row) {
        $cid = $row['course_id'];
        if (!isset($courses[$cid])) {
            $courses[$cid] = [
                'id' => $cid,
                'name' => $row['name'],
                'department' => $row['department'],
                'instructor' => $row['instructor'],
                'status' => $row['status'],
                'duration' => $row['duration'],
                'uid' => $row['uid'],
                'mode' => $row['mode'],
                'enrolled_count' => 0,
                'users' => []
            ];
        }

        $courses[$cid]['enrolled_count']++;
        $courses[$cid]['users'][] = [
            'user_id' => $row['user_id'],
            'first_name' => $row['user_first_name'],
            'last_name' => $row['user_last_name'],
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date']
        ];
    }

    $course_data = array_values($courses);

    // --- Fetch Trainings ---
    $this->db->select("
        id,
        training_name AS name,
        '-' AS department,
        trainer_name AS instructor,
        start_date,
        end_date,
        duration,
        emp_names,
        CASE
            WHEN '$today' < start_date THEN 'Pending'
            WHEN '$today' BETWEEN start_date AND end_date THEN 'Active'
            ELSE 'Complete'
        END AS status,
        'In-person' AS mode,
        Unique_survey_id as uid
    ");
    $this->db->from('trainings');

    if (!empty($search_term)) {
        $this->db->group_start();
        $this->db->like('training_name', $search_term);
        $this->db->or_like('trainer_name', $search_term);
        $this->db->group_end();
    }

    if (!empty($start_date)) {
        $this->db->where('start_date >=', $start_date);
    }

    if (!empty($end_date)) {
        $this->db->where('end_date <=', $end_date);
    }

    $training_data = $this->db->get()->result_array();

    // Process training users from emp_names
    foreach ($training_data as &$training) {
        $names = array_filter(array_map('trim', explode(',', $training['emp_names'])));
        $training['enrolled_count'] = count($names);
        $training['users'] = [];

        foreach ($names as $name) {
            $training['users'][] = [
                'name' => $name,
                'start_date' => $training['start_date'],
                'end_date' => $training['end_date']
            ];
        }

        unset($training['emp_names']);
    }

    return array_merge($course_data, $training_data);
}

        public function getTrainingTrackerAnalytics(){
            $total_courses= $this->db->count_all('course');
            $total_trainings = $this->db->count_all('trainings');
            $total_learning_items = $total_courses + $total_trainings;

            $this->db->from('enrol');
            $this->db->where('end_date IS NOT NULL');
            $this->db->where('end_date < NOW()', null, false);
            $completed = $this->db->count_all_results();
        
            $total_enrolments = $this->db->count_all('enrol');
        
            

            $completion_rate = $total_enrolments > 0
                ? round(($completed / $total_enrolments) * 100, 2)
                : 0;
        
                $this->db->from('enrol');
                $this->db->where('start_date > NOW()', null, false);
                $upcoming_courses = $this->db->count_all_results();
            

                
                $this->db->from('trainings');
                $this->db->where('start_date > CURDATE()', null, false);
                $upcoming_trainings = $this->db->count_all_results();
            
                $upcoming_sessions_count = $upcoming_courses + $upcoming_trainings;
           

               
                return [
                    'total_learning_items' => $total_learning_items,
                    'total_courses' => $total_courses,
                    'total_trainings' => $total_trainings,
                    'completion_rate' => $completion_rate,
                    'upcoming_sessions' => $upcoming_sessions_count,    
                   
                ];


            
        }

        public function getUpcomingSessions(){
                  // Fetch upcoming courses
                  $this->db->select('course.id, course.title, enrol.start_date');
                  $this->db->from('enrol');
                  $this->db->join('course', 'enrol.course_id = course.id', 'left');
                  $this->db->where('enrol.start_date > NOW()', null, false);
                  $this->db->order_by('enrol.start_date', 'ASC');
                  $upcoming_courses_session = $this->db->get()->result_array();
  
                  // Fetch upcoming trainings
                  $this->db->select('id, training_name, start_date, trainer_name');
                  $this->db->from('trainings');
                  $this->db->where('start_date > CURDATE()', null, false);
                  $this->db->order_by('start_date', 'ASC');
                  $upcoming_trainings_sessions = $this->db->get()->result_array();

                  return [
                    'upcoming_courses_session' => $upcoming_courses_session,   
                    'upcoming_trainings_session'=>$upcoming_trainings_sessions
                  ];
        }
    public function delete_trainings_by_unique_survey_id($unique_id)
    {
        return $this->db->where('Unique_survey_id', $unique_id)->delete('trainings');
    }
    
}