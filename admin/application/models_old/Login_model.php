<?php date_default_timezone_set('Asia/Kolkata');
class Login_model extends CI_model
{

	public function validate_user()
	{
		$pass = $this->input->post('login_pass');
		$login_email = $this->input->post('login_email');
		$sql1 = $this->db->where('m_emp_email', $this->input->post('login_email'))
			->get('master_employee_tbl')->num_rows();
		if ($sql1 == 0) {
			return 'not_found';
		}
		
		$sql2 = $this->db->select('m_emp_id,m_login_type,m_emp_roll')
		->where('m_emp_email', $this->input->post('login_email'))
		->where('m_emp_password', $pass)
		->get('master_employee_tbl');
		if ($sql2->num_rows() == 1) {
			return $sql2->result();
		} else {
			return 'pass_worng';
		}
	}

	public function user_details()
	{

		// $this->db->select('m_admin_id, m_admin_name, m_admin_img');

		$this->db->where('m_emp_id', $this->session->userdata('user_id'));

		return $this->db->get('master_employee_tbl')->result();
	}



	public function get_user_profile_details()
	{

		// $this->db->select('m_admin_id, m_admin_name, m_admin_login_id, m_admin_email, m_admin_pass, m_admin_contact, m_admin_img');

		$this->db->where('m_emp_id', $this->session->userdata('user_id'));

		return $this->db->get('master_employee_tbl')->result();
	}

	//===========================/Login===========================//

}
