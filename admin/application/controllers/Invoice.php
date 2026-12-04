<?php defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class Invoice extends CI_Controller
{

//-------------------- Invoice -------------------//

public function invoice_list()
{
    $data = $this->login_details();
    $data['pagename'] = "Invoice List";
    $data['from_date'] = $this->input->post('from_date');
    $data['to_date'] = $this->input->post('to_date');
    $data['fieldemp_id'] = $this->input->post('fieldemp_id');
    $data['farmer_id'] = $this->input->post('farmer_id');
    $data['emp_value'] = $this->Hr_model->get_Officers_by_roll(4);
    $data['farmer_value'] = $this->General_model->get_all_farmer(null,1);
    $data['all_value'] = $this->Invoice_model->invoice_group($data['from_date'],$data['to_date'],$data['fieldemp_id'],$data['farmer_id']);
    // echo '<pre>'; print_r($data['all_value']); die ;
    $this->load->view('Invoice/invoice_list', $data);
}
public function invoice_add()
{
    $data = $this->login_details();
    $loged_type = $this->session->userdata('user_type');
    $data['id'] = $this->input->get('id');
    if (!empty($data['id'])) {
        $data['pagename'] = "Edit Invoice Detail";
    } else {
        $data['pagename'] = "Add New Invoice";
    }
    
    $data['emp_value'] = $this->Hr_model->get_Officers_by_roll(4);
    $data['prod_value'] = $this->Product_model->get_active_product();
    $data['farmer_value'] = $this->General_model->get_all_farmer(null,1);
    $data['edit_value'] = $this->Invoice_model->get_edit_invoice($data['id']);
    //  echo '<pre>'; print_r($data['batch_value']); die ;
    //  echo '<pre>'; print_r($data['emp_value']); die ;
    $this->load->view('Invoice/invoice_add', $data);
}

public function insert_invoice()
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($data = $this->Invoice_model->insert_invoice()) {

            if ($data == 1) {
                $info = array(
                    'status' => 'success',
                    'message' => 'Invoice has been Created successfully!'
                );
            } else if ($data == 2) {
                $info = array(
                    'status' => 'success',
                    'message' => 'Invoice Detail Updated Successfully'
                );
            }
        } else {
            $info = array(
                'status' => 'error',
                'message' => 'Some problem Occurred!! please try again'
            );
        }
        echo json_encode($info);
    }
}

public function delete_invoice()
{
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($data = $this->Invoice_model->delete_invoice()) {

            $info = array(
                'status' => 'success',
                'message' => 'Data has been Deleted successfully!'
            );
        } else {
            $info = array(
                'status' => 'error',
                'message' => 'Some problem Occurred!! please try again'
            );
        }
        echo json_encode($info);
    }
}

public function invoice_print()
{
    $data['id'] = $this->input->get('id');
    $data['printtype'] = $this->input->get('type');
    $data['edit_value'] = $this->Invoice_model->get_edit_invoice($data['id']);
    $data['fileName'] = $data['edit_value']->m_inv_no;
    //  echo '<pre>'; print_r($data['edit_value']); die ;
    $this->load->view('Invoice/invoice_bil_print', $data);
}

//-------------------- Invoice -------------------//

	//==========================Details===========================//
	protected function login_details()
	{
		$this->require_login();
		$data['log_user_dtl'] = $this->Login_model->user_details();
		return $data;
	}
	//=========================/Details===========================//

	//======================Login Validation======================//
	protected function require_login()
	{
		$is_user_in = $this->session->userdata('is_user_in');
		if (isset($is_user_in) || $is_user_in == true) {
			return;
		} else {
			redirect('Login');
		}
	}

	protected function ajax_login()
	{
		$is_user_in = $this->session->userdata('is_user_in');
		if (isset($is_user_in) || $is_user_in == true) {
			return true;
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'You are not Logged in Now!! Please login again.'));
			return false;
		}
	}
}
