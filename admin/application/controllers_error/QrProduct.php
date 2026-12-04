<?php defined('BASEPATH') or exit('No direct script access allowed');

date_default_timezone_set('Asia/Kolkata');

class QrProduct extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('QrProduct_model');
	}

	public function index()
	{
		$this->product_list();
	}

	public function product_list()
	{
		$data = $this->login_details();
		$data['pagename'] = 'QR Products';
		$data['all_value'] = $this->QrProduct_model->get_all();
		$this->load->view('QrProduct/product_list', $data);
	}

	public function product_add()
	{
		$data = $this->login_details();
		$data['id'] = $this->input->get('id');
		$data['edit_value'] = $this->QrProduct_model->get_by_id($data['id']);
		$data['pagename'] = !empty($data['edit_value']) ? 'Edit QR Product' : 'Add QR Product';
		$this->load->view('QrProduct/product_add', $data);
	}

	public function save_product()
	{
		$this->require_login();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			redirect('QrProduct/product_list');
		}

		$result = $this->QrProduct_model->save_from_post();
		$message = $result == 2 ? 'QR Product updated successfully.' : 'QR Product added successfully.';
		$this->session->set_flashdata('qr_success', $message);
		redirect('QrProduct/product_list');
	}

	public function delete_product()
	{
		$this->require_login();

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			show_404();
		}

		$deleted = $this->QrProduct_model->delete($this->input->post('delete_id'));
		echo json_encode(array(
			'status' => $deleted ? 'success' : 'error',
			'message' => $deleted ? 'QR Product deleted successfully.' : 'Some problem occurred. Please try again.',
		));
	}

	public function seed_excel()
	{
		$this->require_login();

		$result = $this->QrProduct_model->seed_default_products();
		$this->session->set_flashdata(
			'qr_success',
			'Excel sample data synced. Inserted: ' . $result['inserted'] . ', Updated: ' . $result['updated'] . '.'
		);
		redirect('QrProduct/product_list');
	}

// 	public function public_view($slug = '')
// 	{
// 		$product = $this->QrProduct_model->get_by_slug_or_token($slug);

// 		if (empty($product)) {
// 			$this->output->set_status_header(404);
// 			$this->load->view('QrProduct/public_not_found');
// 			return;
// 		}

// 		$data['product'] = $product;
// 		$data['qr_url'] = $this->QrProduct_model->qr_url($product);
// 		$this->load->view('QrProduct/public_view', $data);
// 	}


public function public_view($slug = '')
{
    echo $slug;
    echo "<pre>";

    $product = $this->QrProduct_model->get_by_slug_or_token($slug);

    var_dump($product);
    die;
}

	public function qr_image($id)
	{
		$this->require_login();
		$product = $this->QrProduct_model->get_by_id($id);

		if (empty($product)) {
			show_404();
		}

		redirect($this->QrProduct_model->qr_image_url($product, 600));
	}

	protected function login_details()
	{
		$this->require_login();
		$data['log_user_dtl'] = $this->Login_model->user_details();
		return $data;
	}

	protected function require_login()
	{
		$is_user_in = $this->session->userdata('is_user_in');
		if (isset($is_user_in) || $is_user_in == true) {
			return;
		}

		redirect('Login');
	}
}
