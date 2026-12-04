<?php defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class Product extends CI_Controller
{

	//-------------------------- category ------------------------//
	public function category_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Category List";
		$data['cattype'] = 1;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Product_model->get_cate_list($data['cattype']);
		$data['edit_value'] = $this->Product_model->get_cate_dtl($data['id']);
		$this->load->view('Product/cate_list', $data);
	}

	public function unit_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Unit List";
		$data['cattype'] = 2;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Product_model->get_cate_list($data['cattype']);
		$data['edit_value'] = $this->Product_model->get_cate_dtl($data['id']);
		$this->load->view('Product/cate_list', $data);
	}
	public function crop_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Crops List";
		$data['cattype'] = 3;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Product_model->get_cate_list($data['cattype']);
		$data['edit_value'] = $this->Product_model->get_cate_dtl($data['id']);
		$this->load->view('Product/cate_list', $data);
	}


	public function insert_cate()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {

			$dept_type = $this->input->post('m_dept_type');
			switch ($dept_type) {
				case 1:
					$headname = "Category";
					break;
				case 2:
					$headname = "Sub Category";
					break;
				case 3:
					$headname = "Product Package";
					break;
				case 4:
					$headname = "Product Size";
					break;
				case 5:
					$headname = "Product Brand";
					break;
				default:
					$headname = "Data";
					break;
			}

			if ($data = $this->Product_model->insert_cate()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => $headname . ' has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => $headname . ' Updated Successfully'
					);
				} else if ($data == 3) {
					$info = array(
						'status' => 'error',
						'message' => $headname . ' with same name already exist'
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

	public function delete_cate()
	{

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Product_model->delete_cate()) {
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
	//-----------------category------------------------------------//

	//-----------------product------------------------------------//
	public function product_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Product List";
		$data['all_value'] = $this->Product_model->get_all_product();
		$this->load->view('Product/product_list', $data);
	}
	public function product_add()
	{
		$data = $this->login_details();
		$data['id'] = $this->input->get('id');
		if (!empty($data['id'])) {
			$data['pagename'] = "Edit Product Detail";
		} else {
			$data['pagename'] = "Add New Product";
		}
		$data['cate_value'] = $this->Product_model->get_cate_list(1, 1);
		$data['unit_value'] = $this->Product_model->get_cate_list(2, 1);
		$data['edit_value'] = $this->Product_model->get_edit_product($data['id']);
		$this->load->view('Product/product_add', $data);
	}

	public function insert_product()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Product_model->insert_product()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Product has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Product Updated Successfully'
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

	public function delete_product()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Product_model->delete_product()) {

				$info = array(
					'status' => 'success',
					'message' => 'Product has been Deleted successfully!'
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

	public function get_product_details()
	{
		$id = $this->input->post('productid');
		$data = $this->Product_model->get_product_details($id);
		echo json_encode($data);
	}
	//-----------------product------------------------------------//

	//----------------- Stock------------------------------------//
	public function stock_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Stocks Enteries List";
		$data['id'] = $this->input->get('id');
		$data['prod_value'] = $this->Product_model->get_all_product();
		$data['all_value'] = $this->Product_model->get_stock_list();
		$data['edit_value'] = $this->Product_model->get_stock_dtl($data['id']);
		$this->load->view('Product/stocks_list', $data);
	}


	public function insert_stock()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {

			if ($data = $this->Product_model->insert_stock()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Stock has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Stock Updated Successfully'
					);
				} else {
					$info = array(
						'status' => 'error',
						'message' => 'Some problem Occurred!! please try again'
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

	public function delete_stock()
	{

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Product_model->delete_stock()) {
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
	//----------------- Stock------------------------------------//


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
