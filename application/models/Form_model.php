<?php
class Form_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    // Insert a new form
public function create_form($data) {
    if (empty($data)) {
        log_message('error', 'Empty data provided to create_form');
        return false;
    }

    // Show raw input data
    print('debug' . 'Raw input data: ' . print_r($data, true));

    $form_data = array(
        'title'        => isset($data['title']) ? $data['title'] : null,
        'description'  => isset($data['description']) ? $data['description'] : null,
        'created_by'   => isset($data['created_by']) ? $data['created_by'] : null,
        'trainer_name' => isset($data['trainer_name']) ? $data['trainer_name'] : null,
        'created_at'   => isset($data['created_at']) ? $data['created_at'] : date('Y-m-d H:i:s'),
        'updated_at'   => null
    );

    // Log prepared insert data
    print('debug' .  'Prepared form data: ' . print_r($form_data, true));

    $insert_result = $this->db->insert('survey_forms', $form_data);

    // Log last executed query for full context
    print('debug'. 'Last query: ' . $this->db->last_query());

    if ($insert_result) {
        $insert_id = $this->db->insert_id();
        print('debug'
                . 'Insert success. Insert ID: ' . $insert_id);
        return $insert_id;
    } else {
        // Log full DB error details
        $db_error = $this->db->error();
        print('error' .  'Failed to insert form.');
        print('error'. 'DB Error Code: ' . $db_error['code']);
        print('error'. 'DB Error Message: ' . $db_error['message']);
        print('error'. 'Failed Query: ' . $this->db->last_query());
        return false;
    }
}


public function insert_questions($questions) {
    // Start debug container
    // echo '<div style="background:#f7f7f7; padding:20px; border:1px solid #ddd; font-family:monospace; margin:20px;">';
    // echo '<h2 style="color:#333; border-bottom:1px solid #ccc; padding-bottom:10px;">Question Insertion Debug</h2>';
    
    // Start logging
    // error_log("\n\n===== QUESTION INSERTION STARTED =====");
    // error_log("Timestamp: " . date('Y-m-d H:i:s'));
    // echo '<pre style="color:#0066cc;">[START] Process started at ' . date('Y-m-d H:i:s') . '</pre>';

    // Validate input
    if (empty($questions) || !is_array($questions)) {
        $error_msg = 'Invalid questions data - empty or not an array';
        // echo '<pre style="color:red;">[ERROR] ' . $error_msg . '</pre>';
        // error_log("[ERROR] $error_msg");
        // echo '</div>';
        return false;
    }

    // echo '<pre style="color:#009900;">[INFO] Received ' . count($questions) . ' questions to process</pre>';
    // error_log("[INFO] Question count: " . count($questions));

    // Start transaction
    $this->db->trans_start();
    // echo '<pre style="color:#660066;">[TRANSACTION] Database transaction started</pre>';
    // error_log("[TRANSACTION] Started");

    $inserted_count = 0;
    $skipped_count = 0;
    $errors = [];

    foreach ($questions as $index => $question) {
        // echo '<div style="margin:15px 0; padding:15px; border:1px solid #eee; background:#fff;">';
        // echo '<h3 style="color:#444;">Processing Question #' . ($index + 1) . '</h3>';
        // error_log("\n[PROCESSING] Question index: $index");

        // Debug raw input
        // echo '<pre style="color:#3366ff;">[RAW DATA] ' . print_r($question, true) . '</pre>';
        // error_log("[RAW DATA] " . print_r($question, true));

        // Validate required fields
        if (empty($question['form_id']) || empty($question['question_text'])) {
            $error_msg = "Skipping question #$index - Missing form_id or question_text";
            // echo '<pre style="color:orange;">[WARNING] ' . $error_msg . '</pre>';
            // error_log("[WARNING] $error_msg");
            $skipped_count++;
            // echo '</div>';
            continue;
        }

        // Prepare base data
        $question_type = $question['question_type'] ?? 'short';
        $is_required = isset($question['is_required']) ? (int)$question['is_required'] : 0;
        
        // echo '<pre style="color:#006600;">[METADATA] Type: ' . $question_type . ' | Required: ' . ($is_required ? 'Yes' : 'No') . '</pre>';
        // error_log("[METADATA] Type: $question_type, Required: $is_required");

        // Process options
        $options = $this->process_question_options($question_type, $question['options'] ?? null);
        // echo '<pre style="color:#009900;">[OPTIONS] Final: ' . $options . '</pre>';
        // error_log("[OPTIONS] Final: $options");

        // Prepare insert data
        $insert_data = [
            'form_id' => (int)$question['form_id'],
            'question_type' => $this->db->escape_str($question_type),
            'question_text' => $this->db->escape_str($question['question_text']),
            'is_required' => $is_required,
            'options' => $options
        ];

        // echo '<pre style="color:#660066;">[INSERT DATA] ' . print_r($insert_data, true) . '</pre>';
        // error_log("[INSERT DATA] " . print_r($insert_data, true));

        // Execute insert
        $result = $this->db->insert('form_questions', $insert_data);

        if (!$result) {
            $db_error = $this->db->error();
            $error_msg = "Insert failed for question #$index: " . $db_error['message'];
            $errors[] = $error_msg;
            
            // echo '<pre style="color:red;">[ERROR] ' . $error_msg . '</pre>';
            // echo '<pre style="color:#cc0066;">[FAILED QUERY] ' . $this->db->last_query() . '</pre>';
            
            // error_log("[ERROR] $error_msg");
            // error_log("[QUERY] " . $this->db->last_query());
        } else {
            $inserted_count++;
            // echo '<pre style="color:green;">[SUCCESS] Inserted successfully</pre>';
            // echo '<pre style="color:#009900;">[QUERY] ' . $this->db->last_query() . '</pre>';
            
            // error_log("[SUCCESS] Inserted");
            // error_log("[QUERY] " . $this->db->last_query());
        }

        // echo '</div>'; // Close question block
    }

    // Complete transaction
    $this->db->trans_complete();
    
    if ($this->db->trans_status() === FALSE) {
        // $error_msg = 'Transaction failed. Errors: ' . implode('; ', $errors);
        // echo '<pre style="color:red;">[TRANSACTION FAILED] ' . $error_msg . '</pre>';
        // error_log("[TRANSACTION] Failed: $error_msg");
    } else {
        // echo '<pre style="color:green;">[TRANSACTION] Completed successfully</pre>';
        // error_log("[TRANSACTION] Completed");
    }

    // Final summary
    // echo '<div style="margin-top:20px; padding:15px; background:#eef; border:1px solid #ccd;">';
    // echo '<h3 style="color:#336;">Process Summary</h3>';
    // echo '<pre style="color:#0066cc;">Total questions received: ' . count($questions) . '</pre>';
    // echo '<pre style="color:green;">Successfully inserted: ' . $inserted_count . '</pre>';
    // echo '<pre style="color:orange;">Skipped: ' . $skipped_count . '</pre>';
    
    // if (!empty($errors)) {
    //     echo '<pre style="color:red;">Errors encountered: ' . count($errors) . '</pre>';
    //     echo '<pre style="color:#cc0066;">' . implode("\n", $errors) . '</pre>';
    // }
    
    // echo '</div>';

    // echo '<pre style="color:#0066cc;">[END] Process completed at ' . date('Y-m-d H:i:s') . '</pre>';
    // error_log("[END] Completed at " . date('Y-m-d H:i:s'));
    // echo '</div>'; // Close debug container

    return $inserted_count > 0;
}

protected function process_question_options($question_type, $options_input) {

    if (in_array($question_type, ['short', 'long'])) {
        return '';
    }

    if ($question_type === 'rating') {
        return null;
    }

    // For multiple choice types
    if (empty($options_input)) {
        return '[]';
    }

    // Case 1: Already an array
    if (is_array($options_input)) {
        return json_encode(array_values($options_input));
    }

    // Case 2: JSON string
    if (is_string($options_input)) {
        $decoded = json_decode($options_input, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return json_encode($decoded);
        }

        // Case 3: Serialized data
        $unserialized = @unserialize($options_input);
        if ($unserialized !== false) {
            return json_encode($unserialized);
        }

        // Case 4: Plain string (treat as single option)
        return json_encode([$options_input]);
    }

    // Fallback for unexpected formats
    return '[]';
}

public function get_all_surveys() {
    $query = $this->db->get('survey_forms');
    return $query->result_array();
  }

public function get_all_users(){
    $query = $this->db->get('users');
    if ($query->num_rows() > 0) {
        return $query->result_array();
    } else {
        echo '<div class="alert alert-warning">No users found.</div>';
        return [];
    }
}

// Insert enrolment into form_enrol table
public function insert_form_enrol($data) {
    if (empty($data) || !isset($data['form_id']) || !isset($data['user_id'])) {
        log_message('error', 'Invalid data for form enrolment');
        return false;
    }
    $insert_data = [
        'form_id'      => $data['form_id'],
        'user_id'      => $data['user_id'],
        'date_added'   => isset($data['date_added']) ? $data['date_added'] : date('Y-m-d H:i:s'),
        'start_date'   => isset($data['start_date']) ? $data['start_date'] : null,
        'end_date'     => isset($data['end_date']) ? $data['end_date'] : null,
        'res'          => null,
        'is_completed' => 0,
        'completed_at' =>  null
    ];
    $result = $this->db->insert('form_enrol', $insert_data);
    if ($result) {
        return $this->db->insert_id();
    } else {
        log_message('error', 'Failed to insert form enrolment: ' . $this->db->last_query());
        return false;
    }
}


    /**
     * Bulk enrol users from an array of user IDs or from a CSV file.
     * $data = [
     *   'form_id' => ..., 'user_ids' => [...], 'start_date' => ..., 'end_date' => ...
     *   // OR 'csv_file' => $_FILES['csv_file']
     * ]
     */
    public function form_enrol_bulk_student($data) {
        $this->load->database();
        $form_id = isset($data['form_id']) ? $data['form_id'] : null;
        $start_date = isset($data['start_date']) ? $data['start_date'] : null;
        $end_date = isset($data['end_date']) ? $data['end_date'] : null;
        $enrolled = 0;
        $errors = [];

        // If CSV file is provided, parse and extract user_ids
        if (isset($data['csv_file']) && is_array($data['csv_file']) && isset($data['csv_file']['tmp_name'])) {
            $csv = $data['csv_file']['tmp_name'];
            if (($handle = fopen($csv, 'r')) !== false) {
                while (($row = fgetcsv($handle)) !== false) {
                    // Assume first column is email or user_id
                    $identifier = trim($row[0]);
                    if (is_numeric($identifier)) {
                        $user = $this->db->get_where('users', ['id' => $identifier])->row_array();
                    } else {
                        $user = $this->db->get_where('users', ['email' => $identifier])->row_array();
                    }
                    if ($user) {
                        $insert_data = [
                            'form_id' => $form_id,
                            'user_id' => $user['id'],
                            'date_added' => date('Y-m-d H:i:s'),
                            'start_date' => $start_date,
                            'end_date' => $end_date,
                            'is_completed' => 0,
                        ];
                        $this->db->insert('form_enrol', $insert_data);
                        $enrolled++;
                    } else {
                        $errors[] = $identifier;
                    }
                }
                fclose($handle);
            }
        } elseif (isset($data['user_ids']) && is_array($data['user_ids'])) {
            // Bulk enrol from user_ids array
            foreach ($data['user_ids'] as $user_id) {
                $user = $this->db->get_where('users', ['id' => $user_id])->row_array();
                if ($user) {
                    $insert_data = [
                        'form_id' => $form_id,
                        'user_id' => $user_id,
                        'date_added' => date('Y-m-d H:i:s'),
                        'start_date' => $start_date,
                        'end_date' => $end_date
                    ];
                    $this->db->insert('form_enrol', $insert_data);
                    $enrolled++;
                } else {
                    $errors[] = $user_id;
                }
            }
        }
        return ['enrolled' => $enrolled, 'errors' => $errors];
    }


    public function enrol_form_by_department($data) {
        // echo '<div style="background:#f7f7f7; padding:20px; border:1px solid #ddd; font-family:monospace; margin:20px;">';
        // echo '<h2 style="color:#333; border-bottom:1px solid #ccc; padding-bottom:10px;">Enrolment by Department Debug</h2>';
        $this->load->database();
        $form_id = isset($data['form_id']) ? $data['form_id'] : null;
        $department_id = isset($data['department_id']) ? $data['department_id'] : null;
        $start_date = isset($data['start_date']) ? $data['start_date'] : null;
        $end_date = isset($data['end_date']) ? $data['end_date'] : null;
        $enrolled = 0;
        $errors = [];

        echo '<pre style="color:#0066cc;">[INFO] Enrolling form ID: ' . $form_id . ' for department ID: ' . $department_id . '</pre>';
        echo '<br>';
        echo '<pre style="color:#009900;">[INFO] Start date: ' . $start_date . ' | End date: ' . $end_date . '</pre>';

        if ($department_id) {
            // Get all users in the department
            $this->db->select('id');
            $this->db->from('users');
            $this->db->where('department_id', $department_id);
            $query = $this->db->get();
            echo '<pre style="color:#660066;">[QUERY] ' . $this->db->last_query() . '</pre>';
            $user_ids = $query->result_array();

            foreach ($user_ids as $user) {
                $insert_data = [
                    'form_id' => $form_id,
                    'user_id' => $user['id'],
                    'date_added' => date('Y-m-d H:i:s'),
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'is_completed' => 0,
                ];
                $this->db->insert('form_enrol', $insert_data);
                $enrolled++;
            }
        }

        return ['enrolled' => $enrolled, 'errors' => $errors];
    }


    
    public function get_form_surveys($user_id, $start = null, $limit = null) {
        $this->db->select('sf.*, fe.start_date, fe.end_date, fe.is_completed');
        $this->db->from('survey_forms sf');
        $this->db->join('form_enrol fe', 'sf.id = fe.form_id');
        $this->db->where('fe.user_id', $user_id);
        if ($start !== null && $limit !== null) {
            $this->db->limit($limit, $start);
        }
        $query = $this->db->get();
        return $query->result_array();
    }

public function get_all_form_enrols() {
    $user_id = $this->session->userdata('user_id');

    $this->db->select('
        form_enrol.*,
        survey_forms.id as form_id,
        survey_forms.title,
        survey_forms.description,
        survey_forms.trainer_name,
        survey_forms.created_by,
        survey_forms.created_at,
        survey_forms.updated_at,
        users.first_name as creator_first_name,
        users.last_name as creator_last_name
    ');
    $this->db->from('form_enrol');
    $this->db->join('survey_forms', 'form_enrol.form_id = survey_forms.id', 'left');
    $this->db->join('users', 'survey_forms.created_by = users.id', 'left'); // Join to get creator info
    $this->db->where('form_enrol.user_id', $user_id);

    $query = $this->db->get();
    return $query->result_array();
}

public function get_form_by_id($form_id) {
    $form_id = (int)$form_id;

    // Get current user_id (adjust if you pass it instead)
    $user_id = $this->session->userdata('user_id');

    $this->db->select('
        form_questions.*,
        survey_forms.title as form_title,
        survey_forms.description as form_description,
        form_enrol.is_completed
    ');
    $this->db->from('form_questions');
    $this->db->join('survey_forms', 'form_questions.form_id = survey_forms.id', 'inner');
    $this->db->join('form_enrol', 'form_questions.form_id = form_enrol.form_id AND form_enrol.user_id = ' . $this->db->escape($user_id), 'left');
    $this->db->where('form_questions.form_id', $form_id);

    $query = $this->db->get();
    return $query->result_array();
}


public function update_form_enrol($form_id, $response) {
    echo "IN update_form_enrol";
    
    $user_id = $this->session->userdata('user_id');
    echo "User ID: " . $user_id;
    echo "Form ID: " . $form_id;
    echo "Response: " . print_r($response, true);

    $data = [
        'res'          => json_encode($response), // store response as JSON
        'is_completed' => 1,
        'completed_at' => date('Y-m-d H:i:s')
    ];

    $this->db->where('form_id', $form_id);
    $this->db->where('user_id', $user_id);

    $this->db->update('form_enrol', $data);

    return $this->db->affected_rows();
}
  public function get_all_forms()
    {
        return $this->db->get('survey_forms')->result_array();
    }

    // Count all forms
    public function get_survey_count(){
        return $this->db->count_all('survey_forms');
    }

    // Total allocations (all rows in form_enrol)
    public function get_form_allocation_count(){
        return $this->db->count_all('form_enrol');
    }

    // Total completed
    public function get_form_completed_count()
    {
        $this->db->where('is_completed', 1);
        return $this->db->count_all_results('form_enrol');
    }

    // Total not completed
    public function get_form_not_completed_count()
    {
        $this->db->where('is_completed', 0);
        return $this->db->count_all_results('form_enrol');
    }

    //  NEW: Get allocation count for a specific form
    public function get_form_allocations($form_id)
    {
        $this->db->where('form_id', $form_id);
        return $this->db->count_all_results('form_enrol');
    }

    //  NEW: Get completed count for a specific form
    public function get_form_responses($form_id)
    {
        $this->db->where('form_id', $form_id);
        $this->db->where('is_completed', 1);
        return $this->db->count_all_results('form_enrol');
    }

    //  NEW: Get not completed count for a specific form
    public function get_form_not_submitted($form_id)
    {
        $this->db->where('form_id', $form_id);
        $this->db->where('is_completed', 0);
        return $this->db->count_all_results('form_enrol');
    }

    //  NEW: Get total questions for a specific form
    public function get_form_questions_count($form_id)
    {
        $this->db->where('form_id', $form_id);
        return $this->db->count_all_results('form_questions');
    }
public function get_form_enrol_details($form_id)
{
    $form_id = (int) $form_id;

    $this->db->select('
        form_enrol.*,
        users.first_name,
        users.last_name,
        users.email
    ');
    $this->db->from('form_enrol');
    $this->db->join('users', 'users.id = form_enrol.user_id', 'inner');
    $this->db->where('form_enrol.form_id', $form_id);

    $query = $this->db->get();
    return $query->result_array();
}

public function get_form_stats($form_id)
{
    $form_id = (int) $form_id;

    // Total allocations
    $this->db->where('form_id', $form_id);
    $total_allocations = $this->db->count_all_results('form_enrol');

    // Total completed
    $this->db->where('form_id', $form_id);
    $this->db->where('is_completed', 1);
    $total_completed = $this->db->count_all_results('form_enrol');

    // Total not completed
    $this->db->where('form_id', $form_id);
    $this->db->where('is_completed', 0);
    $total_not_completed = $this->db->count_all_results('form_enrol');

    return [
        'total_allocations' => $total_allocations,
        'total_completed' => $total_completed,
        'total_not_completed' => $total_not_completed
    ];
}

public function get_questions_by_form_id($form_id)
{
    $form_id = (int) $form_id;

    $this->db->select('id, question_text, question_type');
    $this->db->from('form_questions');
    $this->db->where('form_id', $form_id);
    // print($this->db->last_query());
    $query = $this->db->get();
    return $query->result_array();
}


public function get_average_trainer_rating($form_id )
{
    
if (!empty($form_id)) {
    } else {
        return 0;
    }
    
    $this->db->select('id, question_text');
    $this->db->from('form_questions');
    $this->db->where_in('form_id', $form_id);
    $this->db->where('question_type', 'rating');
    $query = $this->db->get();
    $questions = $query->result_array();

    if (empty($questions)) {
        return 0;
    }

    $rating_question_ids = array_column($questions, 'id');
    $this->db->select('res');
    $this->db->from('form_enrol');
    $this->db->where_in('form_id', $form_id);
    $this->db->where('is_completed', 1);
    $query = $this->db->get();
    $responses = $query->result_array();
    
    $total = 0;
    $count = 0;

    foreach ($responses as $row) {
        $res = json_decode($row['res'], true);

        if ($res && is_array($res)) {
            foreach ($rating_question_ids as $qid) {
                $key = 'question_' . $qid;

                if (isset($res[$key]) && is_numeric($res[$key])) {
                    $total += (int)$res[$key];
                    $count++;
                }
            }
        }
    }


    if ($count > 0) {
        $average = round($total / $count, 2);
        return $average;
    } else {
        return 0;
    }
}



}