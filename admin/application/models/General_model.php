<?php date_default_timezone_set('Asia/Kolkata');
class General_model extends CI_model
{
	//========================== Farmer  =============================//

	public function get_all_farmer($status = "")
	{
		$this->db->select('master_farmer_tbl.*');

		if (!empty($status)) {
			$this->db->where('m_farmer_status', $status);
		}
		$this->db->order_by('m_farmer_id', 'desc');
		$res = $this->db->get('master_farmer_tbl')->result();
		return $res;
	}
	public function get_edit_farmer($edid)
	{
		$this->db->select('*');
		$this->db->where('m_farmer_id', $edid);
		$res = $this->db->get('master_farmer_tbl')->row();
		return $res;
	}

	public function get_farmer_details($id)
	{
		return $this->db->select("master_farmer_tbl.*,state.m_state_name as state_name,city.m_city_name as city_name,(SELECT GROUP_CONCAT(m_cat_name) FROM master_cate_tbl WHERE FIND_IN_SET(m_cat_id, master_farmer_tbl.m_farmer_crop)) as crop_name,(SELECT GROUP_CONCAT(m_cat_name) FROM master_cate_tbl WHERE FIND_IN_SET(m_cat_id, master_farmer_tbl.m_farmer_crtcrop)) as curcrop_name")
			->join('master_state_tbl state', 'state.m_state_id = master_farmer_tbl.m_farmer_state', 'left')
			->join('master_city_tbl city', 'city.m_city_id = master_farmer_tbl.m_farmer_district', 'left')
			->where('m_farmer_id', $id)
			->get('master_farmer_tbl')
			->row();
	}

	public function insert_farmer()
	{
		$id = $this->input->post('m_farmer_id');
		$check = $this->db->where('m_farmer_mobile', $this->input->post('m_farmer_mobile'))
			->where('m_farmer_id !=', $id)->get('master_farmer_tbl')->num_rows();
		if ($check > 0) {
			return 3;
		}
		$s_data = array(
			"m_farmer_name" => $this->input->post('m_farmer_name'),
			"m_farmer_mobile" => $this->input->post('m_farmer_mobile'),
			"m_farmer_state" => $this->input->post('m_farmer_state'),
			"m_farmer_address" => $this->input->post('m_farmer_address'),
			"m_farmer_status" => $this->input->post('m_farmer_status'),
			"m_farmer_email" => $this->input->post('m_farmer_email'),
			"m_farmer_altmobile" => $this->input->post('m_farmer_altmobile'),
			"m_farmer_fname" => $this->input->post('m_farmer_fname'),
			"m_farmer_gender" => $this->input->post('m_farmer_gender'),
			"m_farmer_dob" => $this->input->post('m_farmer_dob'),
			"m_farmer_village" => $this->input->post('m_farmer_village'),
			"m_farmer_block" => $this->input->post('m_farmer_block'),
			"m_farmer_district" => $this->input->post('m_farmer_district'),
			"m_farmer_pincode" => $this->input->post('m_farmer_pincode'),
			"m_farmer_adhrno" => $this->input->post('m_farmer_adhrno'),
			"m_farmer_landholding" => $this->input->post('m_farmer_landholding'),
			"m_farmer_khasra" => $this->input->post('m_farmer_khasra'),
			"m_farmer_crop" => !empty($this->input->post('m_farmer_crop')) ? implode(',', $this->input->post('m_farmer_crop')) : 0,
			"m_farmer_crtcrop" => !empty($this->input->post('m_farmer_crtcrop')) ? implode(',', $this->input->post('m_farmer_crtcrop')) : 0,
			"m_farmer_accno" => $this->input->post('m_farmer_accno'),
			"m_farmer_ifsc" => $this->input->post('m_farmer_ifsc'),
			"m_farmer_bank" => $this->input->post('m_farmer_bank'),
			"m_farmer_inspro" => $this->input->post('m_farmer_inspro'),
			"m_farmer_insno" => $this->input->post('m_farmer_insno'),
			"m_farmer_insexp" => $this->input->post('m_farmer_insexp'),
			"m_farmer_distributer" => $this->input->post('m_farmer_distributer'),
		);
		// print_r($s_data); die();

		if (!empty($id)) {
			$this->db->where('m_farmer_id', $id)->update('master_farmer_tbl', $s_data);
			return 2;
		} else {
			$s_data["m_farmer_aadedby"] = $this->session->userdata('user_id');
			$s_data["m_farmer_addedon"] = date('Y-m-d H:i');
			$this->db->insert('master_farmer_tbl', $s_data);
			return 1;
		}
	}

	public function delete_farmer()
	{
		$this->db->where('m_farmer_id', $this->input->post('delete_id'));
		return $this->db->delete('master_farmer_tbl');
	}
	//========================== Farmer  =============================//


	//========================== Dashboard counts  =============================//

	public function get_dashboard_counts($for_month)
	{
		$logged_type = $this->session->userdata('user_type');
		$logged_id   = $this->session->userdata('user_id');
		$logged_role = $this->session->userdata('roll_id');

		$emp_ids = [];
		$earning = (object)[];
		$member_query = [];

		if ($logged_type != 1) {
			// Non-admin: get hierarchy members
			$member_sql = "
			WITH RECURSIVE employee_hierarchy AS (
				SELECT 
					e.m_emp_id, e.m_emp_roll, d.m_dept_name, d.m_dept_id
				FROM master_employee_tbl e
				INNER JOIN master_department_tbl d ON e.m_emp_roll = d.m_dept_id
				WHERE e.m_emp_status = 1 AND e.m_login_type != 1 AND e.m_emp_id = ?
				
				UNION ALL
				
				SELECT 
					e.m_emp_id, e.m_emp_roll, d.m_dept_name, d.m_dept_id
				FROM master_employee_tbl e
				INNER JOIN master_department_tbl d ON e.m_emp_roll = d.m_dept_id
				INNER JOIN employee_hierarchy eh ON e.m_emp_reporting = eh.m_emp_id
				WHERE e.m_emp_status = 1 AND e.m_login_type != 1
			)
			SELECT 
				COUNT(*) AS emp_count,
				m_dept_name,
				m_dept_id,
				GROUP_CONCAT(CASE WHEN m_emp_roll = 4 THEN m_emp_id END) AS emp_ids
			FROM employee_hierarchy
			WHERE m_emp_id != ?
			GROUP BY m_dept_id, m_dept_name
		";
			$params = [$logged_id, $logged_id];
			$member_query = $this->db->query($member_sql, $params)->result();

			// Gather emp_ids (only roll=4)
			$emp_ids = ($logged_role == 4)
				? [$logged_id]
				: array_filter(array_merge(...array_map(
					fn($r) => !empty($r->emp_ids) ? explode(',', $r->emp_ids) : [],
					$member_query
				)));

			// Earning summary
			$total_earning   = $this->Hr_model->get_emp_salecount($logged_id, $logged_role);
			$monthly_earning = $this->Hr_model->get_emp_salecount($logged_id, $logged_role, $for_month);

			$earning = (object)[
				'total_sale'         => $total_earning['total_sale'] ?? 0,
				'total_kit_sale'     => $total_earning['total_kit_sale'] ?? 0,
				'total_comm_amt'     => $total_earning['comm_amt'] ?? 0,
				'monthly_sale'       => $monthly_earning['total_sale'] ?? 0,
				'monthly_kit_sale'   => $monthly_earning['total_kit_sale'] ?? 0,
				'monthly_comm_amt'   => $monthly_earning['comm_amt'] ?? 0,
			];
		} else {
			// Admin user: no filters
			$member_query = $this->db->query("
			SELECT 
				COUNT(e.m_emp_id) AS emp_count,
				d.m_dept_name,
				d.m_dept_id
			FROM master_employee_tbl e
			INNER JOIN master_department_tbl d ON e.m_emp_roll = d.m_dept_id
			WHERE e.m_emp_status = 1 AND e.m_login_type != 1
			GROUP BY d.m_dept_id, d.m_dept_name
		")->result();

		}

		// Get product sales data (total and monthly)
		$product_query         = $this->build_product_query($for_month, '<=', $emp_ids);
		$monthly_product_query = $this->build_product_query($for_month, '=', $emp_ids);
		$product_stock = $logged_type == 1
			? $this->db->select('m_pro_name,m_pro_stock')->from('master_product_tbl')->get()->result()
			: [];
		
		// Prepare chart data
		$product_labels         = array_column($product_query, 'm_pro_name');
		$product_data           = array_column($product_query, 'sale_count');
		$monthly_product_labels = array_column($monthly_product_query, 'm_pro_name');
		$monthly_product_data   = array_column($monthly_product_query, 'sale_count');
		$product_stock_labels = array_column($product_stock, 'm_pro_name');
		$product_stock_data   = array_column($product_stock, 'm_pro_stock');

		return (object)[
			'Members'                     => $member_query,
			'Earning'                     => $earning,
			'product_chart_labels'        => json_encode($product_labels),
			'product_chart_data'          => json_encode($product_data),
			'monthly_product_chart_labels' => json_encode($monthly_product_labels),
			'monthly_product_chart_data'  => json_encode($monthly_product_data),
			'product_stock_labels' => json_encode($product_stock_labels),
			'product_stock_data'  => json_encode($product_stock_data),
		];
	}
	public function build_product_query($month, $operator, $emp_ids = [])
	{
		$this->db->select('SUM(e.inv_item_qty) AS sale_count, d.m_pro_name')
			->from('master_product_tbl d')
			->join('invoice_items_tbl e', "e.inv_item_product = d.m_pro_id AND e.inv_item_status = 1 AND DATE_FORMAT(e.inv_item_date, '%Y-%m') $operator '$month'", 'left');

		if (!empty($emp_ids)) {
			$this->db->join('invoice_tbl inv', 'inv.m_inv_id = e.inv_item_invoice')
				->where_in('inv.m_inv_assigned', $emp_ids);
		}

		return $this->db->group_by('d.m_pro_name')->get()->result();
	}

	//========================== Dashboard counts  =============================//




}
