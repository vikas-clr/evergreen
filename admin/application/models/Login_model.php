<?php date_default_timezone_set('Asia/Kolkata');
class Login_model extends CI_model
{

	public function validate_user()
	{
		$pass = $this->input->post('login_pass');
		$identifier = trim($this->input->post('login_email'));
		$field = strpos($identifier, '@') !== false ? 'm_emp_email' : 'm_emp_mobile';
		$matches = $this->db->select('m_emp_id,m_login_type,m_emp_roll,m_emp_password')
			->where($field, $identifier)->limit(2)->get('master_employee_tbl')->result();
		// An identifier must belong to exactly one account, even if passwords differ.
		if (count($matches) !== 1 || !hash_equals((string)$matches[0]->m_emp_password, (string)$pass)) {
			return 'invalid';
		}
		unset($matches[0]->m_emp_password);
		return $matches;
	}

	public function user_details()
	{

		// $this->db->select('m_admin_id, m_admin_name, m_admin_img');

		return $this->db->select('emp.*, role.m_dept_name AS login_role_name')
			->join('master_department_tbl role', 'role.m_dept_id = emp.m_emp_roll', 'left')
			->where('emp.m_emp_id', $this->session->userdata('user_id'))
			->get('master_employee_tbl emp')->result();
	}



	public function get_user_profile_details()
	{

		// $this->db->select('m_admin_id, m_admin_name, m_admin_login_id, m_admin_email, m_admin_pass, m_admin_contact, m_admin_img');

		$this->db->where('m_emp_id', $this->session->userdata('user_id'));

		return $this->db->get('master_employee_tbl')->result();
	}

	//===========================/Login===========================//

}
