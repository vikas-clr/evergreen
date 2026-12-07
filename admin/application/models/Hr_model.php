<?php date_default_timezone_set('Asia/Kolkata');
class Hr_model extends CI_model
{

	//========================== dept  =============================//

	public function get_dept($type, $status = '')
	{
		$this->db->select('*');
		if (!empty($status)) {
			$this->db->where('m_dept_status', $status);
		}
		$this->db->order_by('m_dept_id', 'desc');
		$res = $this->db->where('m_dept_type', $type)->get('master_department_tbl')->result();
		return $res;
	}
	public function get_dept_dtl($edid)
	{
		$this->db->select('*');
		$this->db->where('m_dept_id', $edid);
		$res = $this->db->get('master_department_tbl')->row();
		return $res;
	}
	public function insert_dept()
	{
		$id = $this->input->post('m_dept_id');
		$dept_name = $this->input->post('m_dept_name');
		$dept_fixsal = $this->input->post('m_dept_fixsal') ?: 0;
		$dept_additional = $this->input->post('m_dept_additional') ?: 0;
		$dept_type = $this->input->post('m_dept_type');
		$check = $this->db->where('m_dept_name', $dept_name)->where('m_dept_type', $dept_type)->where('m_dept_id !=', $id)->get('master_department_tbl')->num_rows();
		if ($check > 0) {
			return 3;
		}
		$s_data = array(
			"m_dept_name" => $dept_name,
			"m_dept_code" => $this->input->post('m_dept_code') ?: '',
			"m_dept_fixsal" => $dept_fixsal,
			"m_dept_additional" => $dept_additional,
			"m_dept_status" => $this->input->post('m_dept_status'),
			"m_dept_type " => $dept_type,
			"m_dept_added_on" => date('Y-m-d H:i'),
		);
		if (!empty($id)) {
			$this->db->where('m_dept_id', $id)->update('master_department_tbl', $s_data);
			return 2;
		} else {
			$this->db->insert('master_department_tbl', $s_data);
			return 1;
		}
	}


	public function delete_dept()
	{
		$this->db->where('m_dept_id', $this->input->post('delete_id'));
		return $this->db->delete('master_department_tbl');
	}

	public function get_active_dept()
	{
		$this->db->select('dept.m_dept_name,dept.m_dept_id');
		$this->db->where('m_dept_type', 1);
		$this->db->where('m_dept_status', 1);
		$this->db->order_by('m_dept_name');
		$res = $this->db->get('master_department_tbl dept')->result();
		return $res;
	}

	public function get_active_salarybk()
	{
		$this->db->select('dept.m_dept_name,dept.m_dept_id');
		$this->db->where('m_dept_type', 3);
		$this->db->where('m_dept_status', 1);
		$this->db->order_by('m_dept_name');
		$res = $this->db->get('master_department_tbl dept')->result();
		return $res;
	}

	public function get_active_design()
	{
		$this->db->select('dept.m_dept_name,dept.m_dept_id');
		$this->db->where('m_dept_type', 2);
		$this->db->where('m_dept_status', 1);
		$this->db->order_by('m_dept_name');
		$res = $this->db->get('master_department_tbl dept')->result();
		return $res;
	}

	public function get_active_shiftroster()
	{
		$this->db->select('dept.m_dept_name,dept.m_dept_id');
		$this->db->where('m_dept_type', 4);
		$this->db->where('m_dept_status', 1);
		$this->db->order_by('m_dept_name');
		$res = $this->db->get('master_department_tbl dept')->result();
		return $res;
	}
	public function get_active_rank()
	{
		$this->db->select('dept.m_dept_name,dept.m_dept_id,m_dept_fixsal,m_dept_additional');
		$this->db->where('m_dept_type', 5);
		$this->db->where('m_dept_status', 1);
		$this->db->order_by('m_dept_code');
		$res = $this->db->get('master_department_tbl dept')->result();
		return $res;
	}
	//=========================================== dept ===============================================//


	//========================== commission  =============================//

	public function get_all_commission($status = '')
	{
		$this->db->select('master_commission_tbl.*,m_dept_name as rank_name');
		$this->db->join('master_department_tbl', 'master_department_tbl.m_dept_id = master_commission_tbl.m_comm_rank', 'left');
		$this->db->where('master_department_tbl.m_dept_status', 1);
		if (!empty($status)) {
			$this->db->where('m_comm_status', $status);
		}
		$this->db->order_by('m_comm_rank', 'desc');
		$res = $this->db->get('master_commission_tbl')->result();
		return $res;
	}
	public function get_edit_commission($edid)
	{
		$this->db->select('*');
		$this->db->where('m_comm_id', $edid);
		$res = $this->db->get('master_commission_tbl')->row();
		return $res;
	}


	public function insert_commission()
	{
		$s_data = array(
			"m_comm_rank" => $this->input->post('m_comm_rank'),
			"m_comm_salefrom" => $this->input->post('m_comm_salefrom'),
			"m_comm_saleto" => $this->input->post('m_comm_saleto'),
			"m_comm_amt" => $this->input->post('m_comm_amt'),
			"m_comm_issalary" => $this->input->post('m_comm_issalary'),
			"m_comm_date" => $this->input->post('m_comm_date'),
			"m_comm_status" => $this->input->post('m_comm_status'),
		);
		$id = $this->input->post('m_comm_id');
		if (!empty($id)) {
			$s_data["m_comm_updatedon"] = date('Y-m-d H:i');
			$this->db->where('m_comm_id', $id)->update('master_commission_tbl', $s_data);
			return 2;
		} else {
			$s_data["m_comm_addedon"] = date('Y-m-d H:i');
			$this->db->insert('master_commission_tbl', $s_data);
			return 1;
		}
	}

	public function delete_commission()
	{
		$this->db->where('m_comm_id', $this->input->post('delete_id'));
		return $this->db->delete('master_commission_tbl');
	}
	//========================== commission  =============================//
	//========================== holidaye  =============================//

	public function get_all_holiday()
	{
		$this->db->select('*');
		$this->db->order_by('m_hol_id', 'desc');
		$res = $this->db->get('master_holiday_tbl')->result();
		return $res;
	}
	public function get_edit_holiday($edid)
	{
		$this->db->select('*');
		$this->db->where('m_hol_id', $edid);
		$res = $this->db->get('master_holiday_tbl')->row();
		return $res;
	}

	public function insert_holiday()
	{
		$s_data = array(
			"m_hol_date" => $this->input->post('m_hol_date'),
			"m_hol_name" => $this->input->post('m_hol_name'),
			"m_hol_status" => $this->input->post('m_hol_status'),
			"m_hol_addedon" => date('Y-m-d H:i'),
		);
		$id = $this->input->post('m_hol_id');
		if (!empty($id)) {
			$this->db->where('m_hol_id', $id)->update('master_holiday_tbl', $s_data);
			return 2;
		} else {
			$this->db->insert('master_holiday_tbl', $s_data);
			return 1;
		}
	}

	public function delete_holiday()
	{
		$this->db->where('m_hol_id', $this->input->post('delete_id'));
		return $this->db->delete('master_holiday_tbl');
	}
	//========================== holidaye  =============================//
	//========================== leave  =============================//

	public function get_all_leave()
	{
		$this->db->select('*');
		$this->db->order_by('m_leav_id', 'desc');
		$this->db->join('master_employee_tbl', 'master_employee_tbl.m_emp_id = master_leaves_tbl.m_leav_empname', 'left');
		$res = $this->db->get('master_leaves_tbl')->result();
		return $res;
	}
	public function get_edit_leave($edid)
	{
		$this->db->select('*');
		$this->db->where('m_leav_id', $edid);
		$res = $this->db->get('master_leaves_tbl')->row();
		return $res;
	}

	public function insert_leave()
	{
		if (!empty($_FILES['m_leav_imgfile']['name'])) {

			$name1 = $_FILES['m_leav_imgfile']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_leav_imgfile']['name'];
			$config['upload_path'] = 'uploads/leavefile/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_leav_imgfile']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_leav_imgfile')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_leav_imgfile'])) {
					if (file_exists($config['m_leav_imgfile'] . $update_data['m_leav_imgfile'])) {
						unlink($config['upload_path'] . $update_data['m_leav_imgfile']); /* deleting Image */
					}
				}
				$m_leav_imgfile = $uploadData['file_name'];
			}
		} else {
			$m_leav_imgfile = $this->input->post('leaveimg');
		}
		$s_data = array(
			"m_leav_empname" => $this->input->post('m_leav_empname'),
			"m_leav_type" => $this->input->post('m_leav_type'),
			"m_leav_duration" => $this->input->post('m_leav_duration'),
			"m_leav_absence" => $this->input->post('m_leav_absence'),
			"m_leav_fromdate" => $this->input->post('m_leav_fromdate'),
			"m_leav_todate" => $this->input->post('m_leav_todate'),
			"m_leav_imgfile" => $m_leav_imgfile,
			"m_leav_status" => 1,
			"m_leav_date" => date('Y-m-d'),
			"m_leav_addedon" => date('Y-m-d H:i'),
		);
		$id = $this->input->post('m_leav_id');
		if (!empty($id)) {
			$this->db->where('m_leav_id', $id)->update('master_leaves_tbl', $s_data);
			return 2;
		} else {
			$this->db->insert('master_leaves_tbl', $s_data);
			return 1;
		}
	}

	public function delete_leave()
	{
		$this->db->where('m_leav_id', $this->input->post('delete_id'));
		return $this->db->delete('master_leaves_tbl');
	}
	//========================== leave  =============================//


	//=======================================================employee=================================================//


	public function get_emp_list($roll = '', $reporting = '')
	{
		if (!empty($roll)) {
			$this->db->where('emp.m_emp_roll', $roll);
		}
		if (!empty($reporting)) {
			$this->db->where('emp.m_emp_reporting', $reporting);
		}
		$this->db->select('emp.*,roll.m_dept_name as roll_name,reporting.m_emp_name as reported_to')
			->join('master_department_tbl roll', 'roll.m_dept_id  = emp.m_emp_roll', 'left')
			->join('master_employee_tbl reporting', 'reporting.m_emp_id = emp.m_emp_reporting', 'left')
			->where('emp.m_login_type !=', 1);
		$res = $this->db->get('master_employee_tbl emp')->result();
		return $res;
	}

	public function get_Active_emp($roll = '', $rolltype = '')
	{
		if (!empty($roll)) {
			$op = $rolltype == 1 ? '!=' : '=';
			$this->db->where('roll.m_dept_code' . $op, $roll);
		}
		$res = $this->db->select('m_emp_name,m_emp_mobile,m_emp_code,m_emp_id,m_emp_roll')
			->join('master_department_tbl roll', 'roll.m_dept_id  = m_emp_roll', 'left')
			->where('m_login_type !=', 1)->where('m_emp_status', 1)
			->get('master_employee_tbl')->result();
		return $res;
	}
	public function get_Officers_by_roll($roll = '')
	{
		$user_type = $this->session->userdata('user_type');
		if ($user_type != 1) {
			$loged_id = $this->session->userdata('user_id');

			$params = [$loged_id];
			$sql = "WITH RECURSIVE employee_hierarchy AS (
                SELECT e.m_emp_name, e.m_emp_mobile, e.m_emp_code, e.m_emp_id, rnk.m_dept_name, rnk.m_dept_code
                FROM master_employee_tbl e
                INNER JOIN master_department_tbl rnk ON e.m_emp_roll = rnk.m_dept_id
                WHERE e.m_emp_status = 1 AND e.m_login_type != 1 AND e.m_emp_id = ?
                UNION ALL
                SELECT e.m_emp_name, e.m_emp_mobile, e.m_emp_code, e.m_emp_id, rnk.m_dept_name, rnk.m_dept_code
                FROM master_employee_tbl e
                INNER JOIN master_department_tbl rnk ON e.m_emp_roll = rnk.m_dept_id
                INNER JOIN employee_hierarchy eh ON e.m_emp_reporting = eh.m_emp_id
                WHERE e.m_emp_status = 1 AND e.m_login_type != 1
           )
           SELECT m_emp_id,m_emp_name,m_emp_mobile,m_emp_code,m_dept_name FROM employee_hierarchy";

			// Add condition if roll is passed
			if (!empty($roll)) {
				$sql .= " WHERE m_dept_code = ?";
				$params[] = $roll;
			}
			$query = $this->db->query($sql, $params);
		}else{
			$sql = "SELECT e.m_emp_name, e.m_emp_mobile, e.m_emp_code, e.m_emp_id, rnk.m_dept_name, rnk.m_dept_code
                FROM master_employee_tbl e INNER JOIN master_department_tbl rnk ON e.m_emp_roll = rnk.m_dept_id
                WHERE e.m_emp_status = 1 AND e.m_login_type != 1";
				if (!empty($roll)) {
				$sql .= " AND m_emp_roll = ?";
			   }
				$query = $this->db->query($sql, $roll);
		}
		$result = $query->result();
		return $result;
	}


	public function get_emp_dtl($id)
	{
		$this->db->select('*');
		$this->db->where('m_emp_id', $id);
		$res = $this->db->get('master_employee_tbl')->row();
		return $res;
	}

	public function get_direct_reports($id)
	{
		return $this->db->select('emp.m_emp_id, emp.m_emp_name, emp.m_emp_roll, role.m_dept_name AS role_name')
			->join('master_department_tbl role', 'role.m_dept_id = emp.m_emp_roll', 'left')
			->where('emp.m_emp_reporting', $id)->where('emp.m_login_type !=', 1)
			->order_by('emp.m_emp_name')->get('master_employee_tbl emp')->result();
	}

	public function get_team_sales_amounts($id, $today, $month)
	{
		$sql = "WITH RECURSIVE employee_hierarchy AS (
			SELECT m_emp_id FROM master_employee_tbl WHERE m_emp_id = ?
			UNION DISTINCT
			SELECT e.m_emp_id FROM master_employee_tbl e
			INNER JOIN employee_hierarchy h ON e.m_emp_reporting = h.m_emp_id
		)
		SELECT COALESCE(SUM(CASE WHEN DATE(i.m_inv_date) = ? THEN i.m_inv_totalamt ELSE 0 END), 0) AS today_amount,
			COALESCE(SUM(CASE WHEN DATE_FORMAT(i.m_inv_date, '%Y-%m') = ? THEN i.m_inv_totalamt ELSE 0 END), 0) AS monthly_amount
		FROM invoice_tbl i INNER JOIN employee_hierarchy h ON h.m_emp_id = i.m_inv_assigned
		WHERE i.m_inv_status = 1";
		return $this->db->query($sql, [$id, $today, $month])->row();
	}

	public function get_emp_detail($id)
	{
		// return $this->db->select('emp.*,depart.m_dept_name as depart_name,design.m_dept_name as design_name,shift.m_dept_name as shift_name,roll.m_dept_name as roll_name,reporting.m_emp_name as reported_to,(case when emp.m_emp_rest = 1 then "Monday" when emp.m_emp_rest = 2 then "Tuesday" when emp.m_emp_rest = 3 then "Wednesday" when emp.m_emp_rest = 4 then "Thursday" when emp.m_emp_rest = 5 then "Friday" when emp.m_emp_rest = 6 then "Saturday" when emp.m_emp_rest = 7 then "Sunday" Else "None" End) as rest_day')
		return $this->db->select('emp.*,roll.m_dept_name as roll_name,reporting.m_emp_name as reported_to')
			// ->join('master_department_tbl depart', 'depart.m_dept_id  = emp.m_emp_dept', 'left')
			// ->join('master_department_tbl design', 'design.m_dept_id  = emp.m_emp_design', 'left')
			// ->join('master_department_tbl shift', 'shift.m_dept_id  = emp.m_emp_dshift', 'left')
			->join('master_department_tbl roll', 'roll.m_dept_id  = emp.m_emp_roll', 'left')
			->join('master_employee_tbl reporting', 'reporting.m_emp_id = emp.m_emp_reporting', 'left')
			->where('emp.m_emp_id', $id)->get('master_employee_tbl emp')->row();
	}

	public function get_salarybk($id)
	{
		$this->db->select('*');
		$this->db->where('m_empid', $id);
		$res = $this->db->get('master_emp_salary_breakup')->result();
		return $res;
	}

	public function insert_emp()
	{

		$emp_id = $this->input->post('m_emp_id');

		if (!empty($_FILES['m_emp_pic']['name'])) {

			$name1 = $_FILES['m_emp_pic']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_emp_pic']['name'];
			$config['upload_path'] = 'uploads/emp/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_emp_pic']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_emp_pic')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_emp_pic'])) {
					if (file_exists($config['m_emp_pic'] . $update_data['m_emp_pic'])) {
						unlink($config['upload_path'] . $update_data['m_emp_pic']); /* deleting Image */
					}
				}
				$m_emp_pic = $uploadData['file_name'];
			}
		} else {
			$m_emp_pic = $this->input->post('m_emp_pic1');
		}

		if (!empty($_FILES['m_emp_docs']['name'])) {

			$name1 = $_FILES['m_emp_docs']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_emp_docs']['name'];
			$config['upload_path'] = 'uploads/emp/';
			$config['allowed_types'] = 'jpg|jpeg|pdf';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_emp_docs']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_emp_docs')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_emp_docs'])) {
					if (file_exists($config['m_emp_docs'] . $update_data['m_emp_docs'])) {
						unlink($config['upload_path'] . $update_data['m_emp_docs']); /* deleting Image */
					}
				}
				$m_emp_docs = $uploadData['file_name'];
			}
		} else {
			$m_emp_docs = $this->input->post('m_emp_docs1');
		}

		$data = array(
			"m_emp_name" => 		$this->input->post('m_emp_name'),
			"m_emp_doj" => 			$this->input->post('m_emp_doj'),
			"m_emp_dob" => 			$this->input->post('m_emp_dob'),
			"m_emp_mobile" => 		$this->input->post('m_emp_mobile'),
			"m_emp_roll" => 		$this->input->post('m_emp_roll'),
			// "m_emp_monthly" => 		$this->input->post('m_emp_monthly') ?: '',
			// "m_emp_yearly" => 		$this->input->post('m_emp_yearly') ?: '',
			"m_emp_altmobile" =>	$this->input->post('m_emp_altmobile'),
			"m_emp_email" => 		$this->input->post('m_emp_email') ?: '',
			"m_emp_salary" => 		$this->input->post('m_emp_salary'),
			"m_emp_accno" => 		$this->input->post('m_emp_accno') ?: '',
			// "m_emp_panno" => 		$this->input->post('m_emp_panno') ?: '',
			"m_emp_bankname" => 	$this->input->post('m_emp_bankname') ?: '',
			"m_emp_adharno" => 		$this->input->post('m_emp_adharno') ?: '',
			"m_emp_ifsc" => 		$this->input->post('m_emp_ifsc') ?: '',
			"m_emp_paddress" => 	$this->input->post('m_emp_paddress') ?: '',
			"m_emp_password" => 	$this->input->post('m_emp_password') ?: '',
			"m_emp_salmode" => 			$this->input->post('m_emp_salmode') ?: '',
			"m_emp_reporting"       => $this->input->post('m_emp_reporting'),
			"m_emp_pic"       => $m_emp_pic,
			"m_emp_docs"       => $m_emp_docs,
			"m_emp_deptamt"       => $this->input->post('m_emp_deptamt') ?: '',
			"m_emp_cheque"       => $this->input->post('m_emp_cheque') ?: '',
			"m_emp_pdc"       => $this->input->post('m_emp_pdc') ?: '',
			"m_emp_status"       => $this->input->post('m_emp_status') ?: '',
			"m_login_type" => 2,
			"m_emp_convenience" => 		$this->input->post('m_emp_convenience'),
			// "m_emp_code" => 		$this->input->post('m_emp_code'),
			// "m_emp_gross" => 		$this->input->post('m_emp_gross') ?: '',
			"m_emp_laddress" => 	$this->input->post('m_emp_latitude') . ',' . $this->input->post('m_emp_longitude'),
			// "m_emp_dept" => 		$this->input->post('m_emp_dept') ?: '',
			// "m_emp_design" => 		$this->input->post('m_emp_design') ?: '',


		);

		if (!empty($emp_id)) {
			$this->db->where('m_emp_id', $emp_id)->update('master_employee_tbl', $data);
			$last_id = $emp_id;
			$res = 2;
		} else {
			$data['m_emp_added_on'] = date('Y-m-d H:i');
			$this->db->insert('master_employee_tbl', $data);
			$last_id = $this->db->insert_id();
			$res = 1;
		}


		// $esalary_id = $this->input->post('m_esalary_id');
		// $key_feature = $this->input->post('m_sbreakup_id');
		// $m_amounttype = $this->input->post('m_amounttype');
		// $m_amount = $this->input->post('m_amount');
		// print_r($data); die(); 

		// if (!empty($key_feature)) {
		// 	foreach ($key_feature  as $i => $key) {
		// 		if (!empty($m_amount[$i])) {
		// 			$upddata = array(
		// 				"m_empid" => $last_id,
		// 				"m_sbreakup_id" => $key,
		// 				"m_amounttype" => $m_amounttype[$i],
		// 				"m_amount" => $m_amount[$i],
		// 				"m_status" => 1,
		// 				"m_addedon" => date('Y-m-d H:i'),
		// 			);
		// 			if (!empty($esalary_id[$i])) {
		// 				$this->db->where('m_esalary_id', $esalary_id[$i])->update('master_emp_salary_breakup', $upddata);
		// 			} else {
		// 				$this->db->insert('master_emp_salary_breakup', $upddata);
		// 			}
		// 		}
		// 	}
		// }

		return $res;
	}

	public function delete_emp()
	{
		$this->db->where('m_emp_id', $this->input->post('delete_id'));
		$this->db->delete('master_employee_tbl');
		return true;
	}

	public function delete_slarybk()
	{
		$this->db->where('m_esalary_id', $this->input->post('delete_id'));
		$this->db->delete('master_emp_salary_breakup');
		return true;
	}
	//=======================================================employee=================================================//

	//======================================================= salary employee =================================================//

	public function get_emp_salary($emp_id = '', $from_month = '')
	{
		if ($this->session->userdata('user_type') != 1) {
			$this->db->where('ep_sal_empid', $this->session->userdata('user_id'));
		}
		if (!empty($emp_id)) {
			$this->db->where('ep_sal_empid', $emp_id);
		}
		if (!empty($from_month)) {
			$this->db->like('ep_sal_date', $from_month, 'after'); // Matches 'YYYY-MM%'
		}
		return $this->db->select('employee_salary_tbl.*,emp.m_emp_id,emp.m_emp_name,emp.m_emp_pic,emp.m_emp_mobile,roll.m_dept_name as roll_name')
			->join('master_employee_tbl emp', 'emp.m_emp_id = employee_salary_tbl.ep_sal_empid')
			->join('master_department_tbl roll', 'roll.m_dept_id  = emp.m_emp_roll', 'left')
			->get('employee_salary_tbl')->result();
	}

	public function get_salary_by_emp_id($emp_id, $date)
	{
		$this->db->where('ep_sal_empid', $emp_id);
		$this->db->where('ep_sal_date', $date);
		$query = $this->db->get('employee_salary_tbl');
		return $query->row();
	}

	public function insert_salary($data)
	{
		return $this->db->insert('employee_salary_tbl', $data);
	}

	public function update_salary($emp_id, $data)
	{
		$this->db->where('ep_sal_id', $emp_id);
		return $this->db->update('employee_salary_tbl', $data);
	}


	public function get_emp_salecount($empid, $roll, $from_month = '')
	{
		if ($roll != 5) {
			$sql = "WITH RECURSIVE employee_hierarchy AS (
			SELECT e.m_emp_id, rnk.m_dept_code FROM master_employee_tbl e
			INNER JOIN master_department_tbl rnk ON e.m_emp_roll = rnk.m_dept_id
			WHERE e.m_emp_id = ?
			UNION ALL
			SELECT e.m_emp_id, rnk.m_dept_code FROM master_employee_tbl e
			INNER JOIN master_department_tbl rnk ON e.m_emp_roll = rnk.m_dept_id
			INNER JOIN employee_hierarchy eh ON e.m_emp_reporting = eh.m_emp_id
		) 
		SELECT m_emp_id FROM employee_hierarchy WHERE m_dept_code = 4;";

			$emps_query = $this->db->query($sql, [$empid])->result_array();
			$empids = array_column($emps_query, 'm_emp_id');
			$total_salecount = 0;
			$total_sum_foc = 0;
			$total_sum_tmc = 0;
			$total_sum_tlc = 0;
			$total_sum_zoc = 0;
			$total_kit_sale = 0;
			if (!empty($empids)) {
				foreach ($empids as $eid) {
					if (!empty($from_month)) {
						$this->db->where("DATE_FORMAT(m_inv_date, '%Y-%m') =", $from_month);
					}
					$sale_count = $this->db->select("SUM(inv_item_qty) AS sale_count,SUM(inv_item_foc) as sum_foc,SUM(inv_item_tmc) as sum_tmc,sum(inv_item_tlc) as sum_tlc,sum(inv_item_zoc) as sum_zoc,sum(inv_item_discom) as sum_dis")
						->join("invoice_tbl", "invoice_tbl.m_inv_id = invoice_items_tbl.inv_item_invoice")
						->join("master_employee_tbl", "master_employee_tbl.m_emp_id = invoice_tbl.m_inv_assigned")
						->where("m_inv_assigned", $eid)
						->get("invoice_items_tbl")->row();

					if (!empty($from_month)) {
						$this->db->where("DATE_FORMAT(m_inv_date, '%Y-%m') =", $from_month);
					}
					$kit_sale_count = $this->db->select("SUM(inv_item_qty) AS sale_countt")
						->join("master_product_tbl", "master_product_tbl.m_pro_id = invoice_items_tbl.inv_item_product")
						->join("invoice_tbl", "invoice_tbl.m_inv_id = invoice_items_tbl.inv_item_invoice")
						->join("master_employee_tbl", "master_employee_tbl.m_emp_id = invoice_tbl.m_inv_assigned")
						->where("m_pro_comapp", 1)->where("m_inv_assigned", $eid)->get("invoice_items_tbl")->row();
					$total_salecount += $sale_count->sale_count;
					$total_sum_foc += $sale_count->sum_foc;
					$total_sum_tmc += $sale_count->sum_tmc;
					$total_sum_tlc += $sale_count->sum_tlc;
					$total_sum_zoc += $sale_count->sum_zoc;
					$total_kit_sale += $kit_sale_count->sale_countt;
				}
			}
			$result["total_sale"] = $total_salecount;
			$result["total_kit_sale"] = $total_kit_sale;
			$incentive = $this->get_comm_saleQty($roll, $total_kit_sale);
			$total_incentive = ($incentive->m_comm_amt ?? 0) * $total_kit_sale;
			$result["total_incentive"] = $total_incentive;
			if ($roll == 1) {
				$result["comm_amt"] = $total_sum_zoc;
			} else if ($roll == 2) {
				$result["comm_amt"] = $total_sum_tlc;
			} else if ($roll == 3) {
				$result["comm_amt"] = $total_sum_tmc;
			} else if ($roll == 4) {
				$result["comm_amt"] = $total_sum_foc;
			}
		} else {
			if (!empty($from_month)) {
				$this->db->where("DATE_FORMAT(m_inv_date, '%Y-%m') =", $from_month);
			}
			$sale_count = $this->db->select("SUM(inv_item_qty) AS sale_count,sum(inv_item_discom) as sum_dis")
				->join("invoice_tbl", "invoice_tbl.m_inv_id = invoice_items_tbl.inv_item_invoice")
				->join("master_farmer_tbl", "master_farmer_tbl.m_farmer_id = invoice_tbl.m_inv_farmer")
				->where("m_farmer_distributer", $empid)
				->get("invoice_items_tbl")->row();
			$result["total_incentive"] = 0;
			$result["total_sale"] = $sale_count->sale_count;
			$result["total_kit_sale"] = 0;
			$result["comm_amt"] = $sale_count->sum_dis;
		}
		return $result;
	}
	public function get_emp_add_salary($from_month)
	{
		$result = [];

		// Get the list of active employees
		$emp_list = $this->db->select('m_emp_id, m_emp_name, m_emp_roll, m_emp_mobile, m_emp_monthly, m_emp_salary, m_emp_gross,roll.m_dept_name as roll_name,m_emp_convenience')
			->join('master_department_tbl roll', 'roll.m_dept_id  = m_emp_roll', 'left')
			->where('m_login_type !=', 1)->where('m_emp_status', 1)->get('master_employee_tbl')->result();

		if (empty($emp_list)) return $result;

		foreach ($emp_list as $emp) {
			// Salary already paid this month
			$salary_given = $this->db->select('ep_sal_id,ep_sal_amount')
				->where('ep_sal_empid', $emp->m_emp_id)
				->like('ep_sal_date', $from_month, 'after')  // e.g., '2024-05'
				->order_by('ep_sal_id', 'desc')
				->get('employee_salary_tbl')
				->row();

			// Get total sale quantity
			$sale_result = $this->get_emp_salecount($emp->m_emp_id, $emp->m_emp_roll, $from_month);
			// print_r($sale_result);
			// Get commission info based on sale count
			// $commq = $this->get_comm_saleQty($emp->m_emp_roll, $sale_count);

			// Calculate salary
			$fixed_salary = $sale_result['total_kit_sale'] >= 100 ? $emp->m_emp_salary : 0;
			$convenience_amt = $sale_result['total_kit_sale'] >= 80 ? $emp->m_emp_convenience : 0;
			$comm_per_sale = $sale_result['comm_amt'];
			$incentive_sale = $sale_result['total_incentive'];
			$total_salary = ($comm_per_sale + $incentive_sale + $fixed_salary + $convenience_amt);

			// Append computed values
			$emp->fixed_salary = $fixed_salary;
			$emp->convenience_amt = $convenience_amt;
			$emp->kit_sale = $sale_result['total_kit_sale'];
			$emp->other_sale = ($sale_result['total_sale'] - $sale_result['total_kit_sale']);
			$emp->total_comm = $comm_per_sale;
			$emp->total_incentive = $sale_result['total_incentive'];
			$emp->total_salary = $total_salary;
			$emp->salary_given = $salary_given->ep_sal_amount ?? 0;
			$emp->uep_sal_id = $salary_given->ep_sal_id ?? 0;

			$result[] = $emp;
		}
		// die;
		return $result;
	}

	public function get_comm_saleQty($rank, $saleQty)
	{
		$resqueary = $this->db->select('m_comm_id,m_comm_salefrom,m_comm_saleto,m_comm_amt,m_comm_issalary,m_comm_date')
			->where('m_comm_rank', $rank)
			->where('m_comm_salefrom <=', $saleQty)
			->where('m_comm_saleto >=', $saleQty)
			->get('master_commission_tbl')->row();
		$resqueary2 = $this->db->select('m_comm_id,m_comm_salefrom,m_comm_saleto,m_comm_amt,m_comm_issalary,m_comm_date')
			->where('m_comm_rank', $rank)->order_by("abs(m_comm_saleto - '$saleQty')", 'asc')->get('master_commission_tbl')->row();
		if (!empty($resqueary)) {
			return $resqueary;
		} else 
		if ($saleQty > 0 && !empty($resqueary2)) {
			return $resqueary2;
		}
	}
	//======================================================= salary employee =================================================//

}
