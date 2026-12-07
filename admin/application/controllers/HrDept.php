<?php defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Kolkata');
class HrDept extends CI_Controller
{

	//-------------------------- dept ------------------------//
	public function department_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Department List";
		$data['pgtype'] = 1;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Hr_model->get_dept($data['pgtype']);
		$data['edit_value'] = $this->Hr_model->get_dept_dtl($data['id']);

		$this->load->view('Hr/dept_list', $data);
	}

	public function designation_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Designation List";
		$data['pgtype'] = 2;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Hr_model->get_dept($data['pgtype']);
		$data['edit_value'] = $this->Hr_model->get_dept_dtl($data['id']);

		$this->load->view('Hr/dept_list', $data);
	}

	public function salaryBreakup_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Salary Breakup List";
		$data['pgtype'] = 3;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Hr_model->get_dept($data['pgtype']);
		$data['edit_value'] = $this->Hr_model->get_dept_dtl($data['id']);

		$this->load->view('Hr/dept_list', $data);
	}

	public function rank_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Ranks List";
		$data['pgtype'] = 5;
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Hr_model->get_dept($data['pgtype'], 1);
		$data['edit_value'] = $this->Hr_model->get_dept_dtl($data['id']);
		$this->load->view('Hr/dept_list', $data);
	}

	public function insert_dept()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {

			$dept_type = $this->input->post('m_dept_type');
			switch ($dept_type) {
				case 1:
					$headname = "Department";
					break;
				case 2:
					$headname = "Desgination";
					break;
				case 3:
					$headname = "Breakup";
					break;
				case 4:
					$headname = "Shift Roster";
					break;
				case 5:
					$headname = "Rank";
					break;

				default:
					$headname = "Data";
					break;
			}

			if ($data = $this->Hr_model->insert_dept()) {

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

	public function delete_dept()
	{

		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->delete_dept()) {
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
	//-------------------------- dept ------------------------//

	//-------------- Commision ---------------------//
	public function commission_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Incentive List";
		$data['id'] = $this->input->get('id');
		$data['rank_value'] = $this->Hr_model->get_active_rank();
		$data['all_value'] = $this->Hr_model->get_all_commission();
		$data['edit_value'] = $this->Hr_model->get_edit_commission($data['id']);
		$this->load->view('Hr/commission_list', $data);
	}


	public function insert_commission()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->insert_commission()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Incentive has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Incentive Updated Successfully'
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

	public function delete_commission()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->delete_commission()) {

				$info = array(
					'status' => 'success',
					'message' => 'Incentive has been Deleted successfully!'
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

	//-------------- commission ---------------------//
	//--------------holiday---------------------//
	public function holiday_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Holidays List";
		$data['id'] = $this->input->get('id');
		$data['all_value'] = $this->Hr_model->get_all_holiday();
		$data['edit_value'] = $this->Hr_model->get_edit_holiday($data['id']);
		$this->load->view('Hr/holiday_list', $data);
	}


	public function insert_holiday()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->insert_holiday()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Holiday has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Holiday Updated Successfully'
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

	public function delete_holiday()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->delete_holiday()) {

				$info = array(
					'status' => 'success',
					'message' => 'Holiday has been Deleted successfully!'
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

	//--------------holiday---------------------//

	//--------------Leaves---------------------//
	public function leave_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "Leaves List";
		$data['all_value'] = $this->Hr_model->get_all_leave();
		$this->load->view('Hr/leave_list', $data);
	}
	public function leave_add()
	{
		$data = $this->login_details();

		$data['id'] = $this->input->get('id');
		if (!empty($data['id'])) {
			$data['pagename'] = "Edit Leave Detail";
		} else {
			$data['pagename'] = "Add New Leave";
		}
		$data['emp_value'] = $this->Hr_model->get_emp_list();
		$data['edit_value'] = $this->Hr_model->get_edit_leave($data['id']);
		$this->load->view('Hr/leave_add', $data);
	}

	public function insert_leave()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->insert_leave()) {

				if ($data == 1) {
					$info = array(
						'status' => 'success',
						'message' => 'Leaves has been Added successfully!'
					);
				} else if ($data == 2) {
					$info = array(
						'status' => 'success',
						'message' => 'Leaves Updated Successfully'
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

	public function delete_leave()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->delete_leave()) {

				$info = array(
					'status' => 'success',
					'message' => 'Leaves has been Deleted successfully!'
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

	//-----------------leaves------------------------------//


	//-----------------employee------------------------------------//
	public function employe_list()
	{
		$data = $this->login_details();
		$data['pagename'] = "All Employee List";
		$data['emp_roll'] = $this->input->post('emp_roll') ?:$this->input->get('roll');
		$data['emp_reporting'] = $this->input->post('emp_reporting');
		// if (!empty($this->input->post('Excel'))) {
		// 	$this->excelForemp($data['from_date'], $data['to_date']);
		// }
		$data['Remp_list'] = $this->Hr_model->get_Active_emp(4,1);
		$data['rank_value'] = $this->Hr_model->get_active_rank();
		$data['emp_value'] = $this->Hr_model->get_emp_list($data['emp_roll'],$data['emp_reporting']);
		$this->load->view('Hr/employe_list', $data);
	}

	public function employee_sales_summary()
	{
		$this->output->set_content_type('application/json');
		if (!$this->session->userdata('is_user_in') || $this->session->userdata('user_type') != 1) {
			return $this->output->set_status_header(403)->set_output(json_encode(['error' => 'Access denied.']));
		}
		$id = $this->input->get('id');
		if (!is_string($id) || !ctype_digit($id) || (int)$id < 1) {
			return $this->output->set_status_header(400)->set_output(json_encode(['error' => 'Invalid employee.']));
		}
		$employee = $this->Hr_model->get_emp_dtl((int)$id);
		if (!$employee || $employee->m_login_type == 1) {
			return $this->output->set_status_header(404)->set_output(json_encode(['error' => 'Employee not found.']));
		}
		$month = date('Y-m');
		$today = date('Y-m-d');
		$amounts = $this->Hr_model->get_team_sales_amounts($employee->m_emp_id, $today, $month);
		$reports = [];
		foreach ($this->Hr_model->get_direct_reports($employee->m_emp_id) as $report) {
			$report_amounts = $this->Hr_model->get_team_sales_amounts($report->m_emp_id, $today, $month);
			$reports[] = ['name' => $report->m_emp_name,
				'today_amount' => (float)$report_amounts->today_amount,
				'monthly_amount' => (float)$report_amounts->monthly_amount];
		}
		return $this->output->set_header('Cache-Control: no-store')->set_output(json_encode([
			'month' => $month, 'today' => $today, 'today_amount' => (float)$amounts->today_amount,
			'monthly_amount' => (float)$amounts->monthly_amount, 'reports' => $reports
		]));
	}

	public function add_employe()
	{
		$data = $this->login_details();
		$data['id'] = $this->input->get('id');
		if (!empty($data['id'])) {
			$data['pagename'] = "Edit Employee Details";
		} else {
			$data['pagename'] = "Add New Employee";
		}
		// $data['dept_value'] = $this->Hr_model->get_active_dept();
		// $data['design_value'] = $this->Hr_model->get_active_design();
		$data['shift_value'] = $this->Hr_model->get_active_shiftroster();
		$data['salarybk_value'] = $this->Hr_model->get_active_salarybk();
		$data['emp_value'] = $this->Hr_model->get_Active_emp(4,1);
		$data['edit_value'] = $this->Hr_model->get_emp_dtl($data['id']);
		$data['slbk_value'] = $this->Hr_model->get_salarybk($data['id']);
		$data['rank_value'] = $this->Hr_model->get_active_rank();
		//   print_r($data['slbk_value']); die();
		$this->load->view('Hr/add_employe', $data);
	}

	public function insert_emp()
	{
		if ($this->ajax_login() === false) {
			return;
		}
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			$data = $this->Hr_model->insert_emp();
			if ($data == 1) {
				$info = array(
					'status' => 'success',
					'message' => 'Employee has been added successfully!'
				);
			} else if ($data == 2) {
				$info = array(
					'status' => 'success',
					'message' => 'Employee Detail has been Updated successfully!'
				);
			} else {
				$info = array(
					'status' => 'error',
					'message' => 'Some problem occurred! Please try again'
				);
			}

			echo json_encode($info);
		}
	}

	public function delete_slarybk()
	{
		$data = $this->login_details();
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($data = $this->Hr_model->delete_slarybk()) {
				$info = array(
					'status' => 'success',
					'message' => 'Salary has been Deleted successfully!'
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

	public function get_emp_details()
	{
		$id = $this->input->post('empid');
		$data = $this->Hr_model->get_emp_detail($id);
		echo json_encode($data);
	}

	public function delete_emp()
	{
		if ($this->ajax_login() === false) {
			return;
		}
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			if ($this->Hr_model->delete_emp()) {
				$info = array(
					'status' => 'success',
					'message' => 'Data has been Deleted Successfully!'
				);
			} else {
				$info = array(
					'status' => 'error',
					'message' => 'Some Problem Occured'
				);
			}
			echo json_encode($info);
		}
	}

	public function excelForemp($from_date, $to_date)
	{

		$allreportdata  = $this->Hr_model->get_emp_list($from_date, $to_date);

		$count = 0;
		$data = array();
		foreach ($allreportdata as $key) {
			$count++;
			$subArray = array();

			$subArray[] = $count;
			$subArray[] = $key->m_emp_code;
			$subArray[] = $key->m_emp_id;
			$subArray[] = $key->m_emp_name;
			$subArray[] = date('d-m-Y h:i', strtotime($key->m_emp_doj));
			$subArray[] = $key->m_emp_gross_salary;
			$subArray[] = $key->m_emp_epfno;
			$subArray[] = $key->m_emp_esicno;
			$subArray[] = $key->m_emp_panno;
			$subArray[] = $key->m_emp_mobile;
			$subArray[] = $key->m_emp_accno;
			$subArray[] = $key->m_emp_company;
			$subArray[] = $key->m_dept_name;
			$subArray[] = $key->m_design_name;

			$data[] = $subArray;
		}

		//  echo "<pre>" ;   print_r($data) ; die ;
		$fileName = 'emp_list' . date('Y_m_d_h_i_s') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$fileName");
		header("Content-Type: application/csv; ");
		$report = $data;
		$file = fopen('php://output', 'w');

		$header = array(
			"Sno.",
			"EmpCode",
			"Login ID",
			"EmpName",
			"DOJ",
			"GSalary",
			"EPF No",
			"ESIC No",
			"Pan No",
			"Mobile No",
			"BankAccNo",
			"Company",
			"Dept",
			"Desig",


		);
		fputcsv($file, $header);
		foreach ($report as $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		// echo json_encode(array(
		//   'status' => 'success',
		//   'message' => 'Data Export successfully!'
		// ));
		exit;
	}

	//    --------------------emp salary----------------------------------   
	public function emp_add_salary()
	{
		$data = $this->login_details();
		$data['pagename'] = 'Add Salary';

		$data['from_month'] = $this->input->post('from_month') ?: date('Y-m');
		$data['emp_att'] = $this->Hr_model->get_emp_add_salary($data['from_month']);
		// $data['emp_att'] = $this->Hr_model->get_emp_salecount(8,'2025-05');
		// echo "<pre>";print_r($data['emp_att']);
		$this->load->view('Hr/emp_add_salary', $data);
	}
	public function insert_salary()
	{
		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$ep_sal_id = $this->input->post('ep_sal_id');
			$salinst_empid = $this->input->post('ep_sal_empid');
			$sal_fixsal = $this->input->post('ep_sal_fixsal');
			$sal_salecount = $this->input->post('ep_sal_salecount');
			$sal_comm = $this->input->post('ep_sal_comm');
			$sal_cnvns = $this->input->post('ep_sal_cnvns');
			$sal_kitsale = $this->input->post('ep_sal_kitsale');
			$sal_incentive = $this->input->post('ep_sal_incentive');
			$sal_amount = $this->input->post('ep_sal_amount');
			$sal_given = $this->input->post('ep_sal_given');
			$sal_payable = $this->input->post('ep_sal_payable');

			if (empty($salinst_empid)) {
				echo json_encode(['status' => 'error', 'message' => 'No modified data found!']);
				return;
			}
			$success = true;

			foreach ($salinst_empid as $key => $emp_id) {
				// Check if record already exists
			
				$data = [
					'ep_sal_empid' => $emp_id,
					'ep_sal_fixsal' => $sal_fixsal[$key],
					'ep_sal_salecount' => $sal_salecount[$key],
					'ep_sal_comm' => $sal_comm[$key],
					'ep_sal_cnvns' => $sal_cnvns[$key],
					'ep_sal_kitsale' => $sal_kitsale[$key],
					'ep_sal_incentive' => $sal_incentive[$key],
					'ep_sal_amount' => $sal_amount[$key],
					'ep_sal_given' => $sal_given[$key],
					'ep_sal_payable' => $sal_payable[$key],
					'ep_sal_date' => date('Y-m-d', strtotime($this->input->post('ep_sal_date'))),
					'ep_sal_status' => 1,
				];

				if ($ep_sal_id[$key]) {
					// If employee salary exists, update it
					$data['ep_sal_updatedon'] = date('Y-m-d');
					$update_status = $this->Hr_model->update_salary($ep_sal_id[$key], $data);
					if (!$update_status) {
						$success = false;
					}
				} else {
					// If employee salary does not exist, insert new record
					$data['ep_sal_addedon'] = date('Y-m-d');
					$insert_status = $this->Hr_model->insert_salary($data);
					if (!$insert_status) {
						$success = false;
					}
				}
			}

			if ($success) {
				echo json_encode(['status' => 'success', 'message' => 'Salary data processed successfully!']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Failed to process some salary data.']);
			}
		}
	}

	public function emp_salary_list()
	{
		$data = $this->login_details();
		$data['pagename'] = 'Employee Salary';
		$data['from_month'] = $this->input->post('from_month') ?: date('Y-m');
		$data['emp_id'] = $this->input->post('emp_id') ?: '';

		$data['emp_list'] = $this->Hr_model->get_Active_emp();
		$data['emp_att'] = $this->Hr_model->get_emp_salary($data['emp_id'], $data['from_month']);
		// echo "<pre>";print_r($data['emp_att']);die();
		$this->load->view('Hr/emp_salary_list', $data);
	}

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
