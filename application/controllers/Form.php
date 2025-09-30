<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('form_model');
    }

    // Preview survey by ID (AJAX)
    public function preview_survey($id = 0) {
        $survey = $this->db->get_where('survey_forms', ['id' => $id])->row_array();
        if (!$survey) {
            echo '<div class="alert alert-danger">Survey not found.</div>';
            return;
        }
        $questions = $this->db->get_where('form_questions', ['form_id' => $id])->result_array();
        echo '<div class="container-fluid">';
        echo '<h3>' . htmlspecialchars($survey['title']) . '</h3>';
        if (!empty($survey['description'])) {
            echo '<p>' . nl2br(htmlspecialchars($survey['description'])) . '</p>';
        }
        if ($questions) {
            foreach ($questions as $q) {
                echo '<div class="mb-3">';
                echo '<strong>' . htmlspecialchars($q['question_text']) . '</strong><br>';
                if ($q['question_type'] == 'multiple' || $q['question_type'] == 'checkbox' || $q['question_type'] == 'dropdown') {
                    $opts = json_decode($q['options'], true);
                    if ($opts && is_array($opts)) {
                        if ($q['question_type'] == 'multiple') {
                            foreach ($opts as $i => $opt) {
                                echo '<div class="form-check"><input type="radio" class="form-check-input"> <label class="form-check-label">' . htmlspecialchars($opt) . '</label></div>';
                            }
                        } elseif ($q['question_type'] == 'checkbox') {
                            foreach ($opts as $i => $opt) {
                                echo '<div class="form-check"><input type="checkbox" class="form-check-input"> <label class="form-check-label">' . htmlspecialchars($opt) . '</label></div>';
                            }
                        } elseif ($q['question_type'] == 'dropdown') {
                            echo '<select class="form-select">';
                            foreach ($opts as $opt) {
                                echo '<option>' . htmlspecialchars($opt) . '</option>';
                            }
                            echo '</select>';
                        }
                    }
                } elseif ($q['question_type'] == 'rating') {
                    echo '<div>'; for ($i=1; $i<=5; $i++) echo '<span class="fa fa-star "></span> '; echo '</div>';
                } elseif ($q['question_type'] == 'short') {
                    echo '<input type="text" class="form-control" placeholder="Short answer">';
                }
                echo '</div>';
            }
        } else {
            echo '<div class="alert alert-warning">No questions found for this survey.</div>';
        }
        echo '</div>';
    }

    // AJAX: Get users by department (returns JSON)
 

    // Assign survey enrolment to user(s)
    public function assign_survey_enrolment() {
        // Use $this for CI_Controller properties
        $form_id = $this->input->post('form_id');
        $user_ids = $this->input->post('user_ids'); // array
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        if (!$form_id || empty($user_ids) || !is_array($user_ids)) {
            return $this->output->set_status_header(400)->set_output(json_encode(['status' => 'error', 'message' => 'Invalid input']));
        }
        $success = 0;
        foreach ($user_ids as $user_id) {
            $data = [
                'form_id' => $form_id,
                'user_id' => $user_id,
                'date_added' => date('Y-m-d H:i:s'),
                'start_date' => $start_date,
                'end_date' => $end_date
            ];
            $insert_id = $this->form_model->insert_form_enrol($data);
            if ($insert_id) $success++;
        }
        if ($success) {
            $this->session->set_flashdata('flash_message', get_phrase('Training Form  successfully'));

            
            redirect('admin/assign_new_survey'); // Redirect to surveys page after success
            return $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success', 'count' => $success]));
        } else {
            return $this->output->set_status_header(500)->set_output(json_encode(['status' => 'error', 'message' => 'Failed to assign survey']));
        }
    }

    // Bulk enrolment for survey (users via CSV or user_ids)
    public function bulk_enrol_students() {
        $form_id = $this->input->post('form_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $data = [
            'form_id' => $form_id,
            'start_date' => $start_date,
            'end_date' => $end_date
        ];
        if (!empty($_FILES['csv_file']['tmp_name'])) {
            $data['csv_file'] = $_FILES['csv_file'];
        } elseif ($this->input->post('user_ids')) {
            $data['user_ids'] = $this->input->post('user_ids');
        }
        $result = $this->form_model->form_enrol_bulk_student($data);
        if ($result['enrolled'] > 0) {
            redirect('admin/assign_new_survey'); // Redirect to surveys page after success
            $response = [
                'status' => 'success',
                'enrolled' => $result['enrolled'],
                'errors' => $result['errors']
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'No users enrolled',
                'errors' => $result['errors']
            ];
        }
        return $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    // Assign survey to all users in selected departments
    public function assign_survey_to_departments() {
        $form_id = $this->input->post('form_id');
        
        $departments = $this->input->post('dep');    
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        if (!$form_id || empty($departments) || !is_array($departments)) {
            return $this->output->set_status_header(400)->set_output(json_encode(['status' => 'error', 'message' => 'Invalid input']));
        }
        $total_enrolled = 0;
        $all_errors = [];
        foreach ($departments as $deptName) {
            $dept = $this->db->get_where('department', ['deptName' => $deptName])->row_array();
            // print_r($dept);
            if (!$dept) {
                $all_errors[] = 'Department not found: ' . $deptName;
                continue;
            }
            // echo "Enrolling in department: " . $dept['deptName'] . "<br>";
            $result = $this->form_model->enrol_form_by_department([
                'form_id' => $form_id,
                'department_id' => $dept['deptName'],
                'start_date' => $start_date,
                'end_date' => $end_date
            ]);
            print_r($result);
            $total_enrolled += $result['enrolled'];
            if (!empty($result['errors'])) {
                $all_errors = array_merge($all_errors, $result['errors']);
            }
        }
        if ($total_enrolled > 0) {
            redirect('admin/assign_new_survey'); 
            $response = [
                'status' => 'success',
                'enrolled' => $total_enrolled,
                'errors' => $all_errors
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'No users enrolledddddd',
                'errors' => $all_errors
            ];
        }
        return $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }

    // Handle form submission from frontend
 public function submit() {
    // echo "in submit";
    $form_id = $this->input->post('form_id');
    $response = ['form_id' => $form_id];

    

    foreach ($_POST as $key => $value) {
        if ($key === 'form_id') continue;
        $response[$key] = $value;
    }

    // Load your model
    $this->load->model('Form_model');
    $this->Form_model->update_form_enrol($form_id, $response);

    header('Content-Type: application/json');
    redirect('home/my_forms');
}

public function my_forms(): void {
    $this->load->model('Form_model');

    $page_data['forms'] = $this->Form_model->get_all_form_enrols(); // <-- You missed this!
    $page_data['page_name'] = "my_forms";
    $page_data['page_title'] = site_phrase("my_forms");
    $this->load->view('frontend/' . get_frontend_settings('theme') . '/index', $page_data);
}

 public function get_all_forms()
    {
        $data['surveys'] = $this->Form_model->get_all_forms();

        // Show in JSON
        header('Content-Type: application/json');
        echo json_encode($data);
    }
 
}