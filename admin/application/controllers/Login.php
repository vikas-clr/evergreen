<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

  public function index()
  {
    $data['pagename'] = "Log-in";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

      $rules = array(
        array('field' => 'login_email', 'label' => 'Email or mobile number', 'rules' => 'trim|required|callback_valid_login_identifier'),
        array('field' => 'login_pass', 'label' => 'Password', 'rules' => 'required')
      );
      $this->form_validation->set_rules($rules);
      if ($this->form_validation->run() == FALSE) {
      } else {
        $account = $this->Login_model->validate_user();
        if ($account === 'invalid') {
          $data['login_error'] = 'Invalid email or mobile number or password.';
        } else if(!empty($account)) {
          $usrdata = array(
            'is_user_in' => true,
            'user_id' => $account[0]->m_emp_id,
            'roll_id' => $account[0]->m_emp_roll,
            'user_type' => $account[0]->m_login_type,
          );
          // print_r($usrdata); die(); 
          $this->session->set_userdata($usrdata);
          redirect('Welcome');
        }else {
          $this->session->set_flashdata('status', '<div class="alert alert-danger"> <strong><i class="fa fa-warning"></i> &nbsp; Some Problem Occurred !...</strong> Please Try Again. </div>');

        }
      }
    }

    $this->load->view('login', $data);
  }

  public function valid_login_identifier($value)
  {
    if (filter_var($value, FILTER_VALIDATE_EMAIL) || preg_match('/^[0-9]{10}$/D', $value)) {
      return true;
    }
    $this->form_validation->set_message('valid_login_identifier', 'Enter a valid email address or a 10-digit mobile number.');
    return false;
  }
}
