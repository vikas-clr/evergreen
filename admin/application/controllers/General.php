<?php defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class General extends CI_Controller
{


	//--------------Farmer---------------------//
	public function farmer_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Farmer List";
		$data['all_value'] = $this->General_model->get_all_farmer();
		$this->load->view('General/farmer_list', $data);
	}
	public function farmer_add()
	{
		$data = $this->login_details();
		$data['id'] = $this->input->get('id');
		if (!empty($data['id'])) {
			$data['pagename'] = "Edit Farmer Detail";
		} else {
			$data['pagename'] = "Add New Farmer";
		}
		$data['state_list'] = $this->Master_model->get_active_state();
		$data['city_list'] = $this->Master_model->get_active_city();
		$data['emp_value'] = $this->Hr_model->get_Active_emp(5);
		$data['crop_list'] = $this->Product_model->get_cate_list(3,1);
		$data['edit_value'] = $this->General_model->get_edit_farmer($data['id']);
		$this->load->view('General/farmer_add', $data);
	}

	public function insert_farmer()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->General_model->insert_farmer()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Farmer has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Farmer Updated Successfully'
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

	public function delete_farmer()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->General_model->delete_farmer()) {

				$info = array(
					'status' => 'success',
					'message' => 'Farmer has been Deleted successfully!'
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

	public function get_farmer_details()
	{
		$id = $this->input->post('farmerid');
		$data = $this->General_model->get_farmer_details($id);
		echo json_encode($data);
	}
	//--------------Farmer---------------------//

	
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
