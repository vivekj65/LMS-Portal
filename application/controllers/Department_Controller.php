<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Department_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database(); 
        $this->load->helper('url');
    }

    public function fetchAndInsert() {

	$this->db->query('TRUNCATE table department');
        $api_url = 'http://192.168.21.175:8081/employeeportal/api/getAllDepartmentInfo';
        $token = 'Bearer Nguif3kxwSDzmojAtj6M93aJlfJqsAWj9blFug4JWkHsoQ2LYgWiApqDe1GZqmpV';
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: ' . $token,
            'Content-Type: application/json'
        ));
    
        $response = curl_exec($ch);
        curl_close($ch);
     
        if ($response === false) {
            echo 'Error fetching data';
        }
    
        $data = json_decode($response, true);
    
        if (isset($data['serviceResponse']) && is_array($data['serviceResponse'])) {
            foreach ($data['serviceResponse'] as $department) {
                $insert_data = array(
                    'deptId' => $department['deptId'],
                    'deptName' => $department['deptName'],
                    'deptAbbreviation' => isset($department['deptAbbreviation']) ? $department['deptAbbreviation'] : ''
                );
    
                $this->db->where('deptId', $insert_data['deptId']);
                $query = $this->db->get('department');
    
                if ($query->num_rows() === 0) {
                    $this->db->insert('department', $insert_data);
                } 

            }
    
            redirect('admin/department_index');
        } else {
            echo 'No valid department data found.';
        }         
    }

      public function fetchAndInsert_users() {

        $api_url = 'http://192.168.21.175:8081/employeeportal/api/getAllEmployees';
        $token = 'Bearer Nguif3kxwSDzmojAtj6M93aJlfJqsAWj9blFug4JWkHsoQ2LYgWiApqDe1GZqmpV';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: ' . $token,
            'Content-Type: application/json'
        ));
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response === false) {
            echo 'Error fetching data';
            return;
        }
        
        $data = json_decode($response, true);
        
        if (isset($data['serviceResponse']) && is_array($data['serviceResponse'])) {
          
            $emails_from_api = array();
            foreach ($data['serviceResponse'] as $user) {
                
                $emails_from_api[$user['email']] = $user['employmentstatus'];
            }
    
          
            $this->db->select('id, email');
            $db_users = $this->db->get('users')->result_array();
            
            foreach ($db_users as $db_user) {
              if ($db_user['id'] == 1 || strpos($db_user['email'], '@apmosys.com') === false) {
                 continue;
              }
    
              if (isset($emails_from_api[$db_user['email']])) {
                 if ($emails_from_api[$db_user['email']] == 'InActive') {
                        $this->db->where('id', $db_user['id']);
                        $this->db->delete('users');
                 }
              } else {
                  $this->db->where('id', $db_user['id']);
                  $this->db->delete('users');
              }
            }
    
            foreach ($data['serviceResponse'] as $users) {
                if ($users['employmentstatus'] == 'InActive') {
                    continue;
                }
    
               	if ($users['id'] == 1 || strpos($users['email'], '@apmosys.com') === false) {
                    continue;
                }
    
               	$this->db->where('email', $users['email']);
                $query = $this->db->get('users');
    		if ($query->num_rows() === 0) {
                   $role_id = ($users['employeeRole'] === 'Employee') ? 2 : 1;
                   $insert_data = array(
                        'email' => $users['email'],
                        'password' => sha1('abcd1234'),
                        'first_name' => $users['name'],
                        'department_id' => $users['departmentName'],
                        'manager' => $users['managerName'],
                        'reporting_manager' => $users['reportingManagerName'] ? $users['reportingManagerName'] : ' ',
                        'status' => 1,
                        'role_id' => $role_id,
                        'wishlist' => "[]",
                        'watch_history' => "[]",

                    );
                    $this->db->insert('users', $insert_data);
                } else {
                    $role_id = ($users['employeeRole'] === 'Employee') ? 2 : 1;
                    $update_data = array(
                        'password' => sha1('abcd1234'),
                        'department_id' => $users['departmentName'],
                        'first_name' => $users['name'],
                        'manager' => $users['managerName'],
                        'reporting_manager' => $users['reportingManagerName'] ? $users['reportingManagerName'] : ' ',
                        'status' => 1,
		        'role_id' => $role_id,
                        'wishlist' => "[]",
                        'watch_history' => "[]",

                    );
                    $this->db->where('email', $users['email']);
                    $this->db->update('users', $update_data);
                }
            }
    	   redirect('admin/users');
        } else {
            echo 'No valid user data found.';
        }
    }

}

