<?php date_default_timezone_set('Asia/Kolkata');
class Product_model extends CI_model
{


	//========================== Category  =============================//

	public function get_cate_list($type, $status = '')
	{
		$this->db->select('*');
		if (!empty($status)) {
			$this->db->where('m_cat_status', $status);
		}
		$this->db->order_by('m_cat_id', 'desc');
		$res = $this->db->where('m_cat_type', $type)->get('master_cate_tbl')->result();
		return $res;
	}

	public function get_cate_dtl($edid)
	{
		$this->db->select('*');
		$this->db->where('m_cat_id', $edid);
		$res = $this->db->get('master_cate_tbl')->row();
		return $res;
	}
	public function insert_cate()
	{
		if (!empty($_FILES['m_cat_img']['name'])) {

			$name1 = $_FILES['m_cat_img']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_cat_img']['name'];
			$config['upload_path'] = 'uploads/cate/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_cat_img']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_cat_img')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_cat_img'])) {
					if (file_exists($config['m_cat_img'] . $update_data['m_cat_img'])) {
						unlink($config['upload_path'] . $update_data['m_cat_img']); /* deleting Image */
					}
				}
				$m_cat_img = $uploadData['file_name'];
			}
		} else {
			$m_cat_img = $this->input->post('catimg') ?: '';
		}

		$id = $this->input->post('m_cat_id');
		$cate_name = $this->input->post('m_cat_name');
		$cate_type = $this->input->post('m_cat_type');


		// Check if category already exists
		$check = $this->db->where('m_cat_name', $cate_name)
			->where('m_cat_type', $cate_type)
			->where('m_cat_id !=', $id)
			->get('master_cate_tbl')
			->num_rows();

		if ($check > 0) {
			return 3;
		}

		$s_data = array(
			"m_cat_name" => $cate_name,
			"m_cat_status" => $this->input->post('m_cat_status'),
			"m_catsub_id" => $this->input->post('m_catsub_id') ?: '',
			"m_cat_img" => $m_cat_img ?: '',
			"m_cat_type" => $cate_type,
			"m_cat_addedon" => date('Y-m-d H:i'),
		);

		if (!empty($id)) {
			$this->db->where('m_cat_id', $id)->update('master_cate_tbl', $s_data);
			return 2;
		} else {
			$this->db->insert('master_cate_tbl', $s_data);
			return 1;
		}
	}


	public function delete_cate()
	{
		$this->db->where('m_cat_id', $this->input->post('delete_id'));
		return $this->db->delete('master_cate_tbl');
	}

	//========================== Category  =============================//


	//========================== Product  =============================//

	public function get_all_product($status = '')
	{
		if (!empty($status)) {
			$this->db->where('m_pro_status', $status);
		}
		$this->db->select('master_product_tbl.*,cate.m_cat_name as category_name,unit.m_cat_name as unit_name');
		$this->db->join('master_cate_tbl as cate', 'master_product_tbl.m_pro_cate = cate.m_cat_id', 'left');
		$this->db->join('master_cate_tbl as unit', 'master_product_tbl.m_pro_unit = unit.m_cat_id', 'left');
		$this->db->order_by('m_pro_id', 'desc');
		$res = $this->db->get('master_product_tbl')->result();
		return $res;
	}
	public function get_active_product()
	{
		return $this->db->select('m_pro_id,m_pro_name,m_pro_mrp,m_pro_price,m_pro_gst,m_pro_qtypunit,m_pro_hsn,m_pro_foc,m_pro_tmc,m_pro_tlc,m_pro_zoc,m_pro_discom,m_pro_stock,cate.m_cat_name as category_name,unit.m_cat_name as unit_name')
			->join('master_cate_tbl as cate', 'master_product_tbl.m_pro_cate = cate.m_cat_id', 'left')
			->join('master_cate_tbl as unit', 'master_product_tbl.m_pro_unit = unit.m_cat_id', 'left')
			->where('m_pro_status', 1)->order_by('m_pro_name')->get('master_product_tbl')->result();
	}
	public function get_edit_product($edid)
	{
		$this->db->select('*');
		$this->db->where('m_pro_id', $edid);
		$res = $this->db->get('master_product_tbl')->row();
		return $res;
	}

	public function get_product_details($id)
	{
		return $this->db->select('master_product_tbl.*,cate.m_cat_name as category_name,unit.m_cat_name as unit_name')
			->join('master_cate_tbl as cate', 'master_product_tbl.m_pro_cate = cate.m_cat_id', 'left')
			->join('master_cate_tbl as unit', 'master_product_tbl.m_pro_unit = unit.m_cat_id', 'left')
			->where('m_pro_id', $id)->get('master_product_tbl')->row();
	}

	public function insert_product()
	{
		if (!empty($_FILES['m_pro_pic']['name'])) {

			$name1 = $_FILES['m_pro_pic']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_pro_pic']['name'];
			$config['upload_path'] = 'uploads/productimg/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_pro_pic']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_pro_pic')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_pro_pic'])) {
					if (file_exists($config['m_pro_pic'] . $update_data['m_pro_pic'])) {
						unlink($config['upload_path'] . $update_data['m_pro_pic']); /* deleting Image */
					}
				}
				$m_pro_pic = $uploadData['file_name'];
			}
		} else {
			$m_pro_pic = $this->input->post('m_pro_pic1');
		}
		if (!empty($_FILES['m_pro_brochure']['name'])) {

			$name1 = $_FILES['m_pro_brochure']['name'];
			$fileNameParts = explode(".", $name1); // explode file name to two part
			$fileExtension = end($fileNameParts); // give extension
			$fileExtension = strtolower($fileExtension);
			$encripted_pic_name = md5(microtime() . $name1) . '.' . $fileExtension;
			$config['file_name'] = $encripted_pic_name;
			$config['file_name'] = $_FILES['m_pro_brochure']['name'];
			$config['upload_path'] = 'uploads/productimg/';
			$config['allowed_types'] = 'jpg|jpeg|pdf';
			$config['remove_spaces'] = TRUE;
			$config['file_name'] = $_FILES['m_pro_brochure']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ($this->upload->do_upload('m_pro_brochure')) {
				$uploadData = $this->upload->data();
				if (!empty($update_data['m_pro_brochure'])) {
					if (file_exists($config['m_pro_brochure'] . $update_data['m_pro_brochure'])) {
						unlink($config['upload_path'] . $update_data['m_pro_brochure']); /* deleting Image */
					}
				}
				$m_pro_brochure = $uploadData['file_name'];
			}
		} else {
			$m_pro_brochure = $this->input->post('m_pro_brochure1');
		}
		$s_data = array(
			"m_pro_name" => $this->input->post('m_pro_name'),
			"m_pro_cate" => $this->input->post('m_pro_cate'),
			"m_pro_unit" => $this->input->post('m_pro_unit'),
			"m_pro_code" => $this->input->post('m_pro_code'),
			"m_pro_mrp" => $this->input->post('m_pro_mrp'),
			"m_pro_price" => $this->input->post('m_pro_price'),
			"m_pro_pic" => $m_pro_pic,
			"m_pro_brochure" => $m_pro_brochure,
			"m_pro_gst" => $this->input->post('m_pro_gst'),
			"m_pro_qtypunit" => $this->input->post('m_pro_qtypunit'),
			"m_pro_comapp" => $this->input->post('m_pro_comapp'),
			// "m_pro_commission" => $this->input->post('m_pro_commission'),
			"m_pro_foc" => $this->input->post('m_pro_foc'),
			"m_pro_tmc" => $this->input->post('m_pro_tmc'),
			"m_pro_tlc" => $this->input->post('m_pro_tlc'),
			"m_pro_zoc" => $this->input->post('m_pro_zoc'),
			"m_pro_discom" => $this->input->post('m_pro_discom'),
			"m_pro_stock" => $this->input->post('m_pro_stock'),
			"m_pro_hsn" => $this->input->post('m_pro_hsn'),
			"m_pro_desc" => $this->input->post('m_pro_desc'),
			"m_pro_status" => $this->input->post('m_pro_status'),
		);
		$id = $this->input->post('m_pro_id');
		if (!empty($id)) {
			$this->db->where('m_pro_id', $id)->update('master_product_tbl', $s_data);
			return 2;
		} else {
			$s_data["m_pro_addedby"] = $this->session->userdata('user_id');
			$s_data["m_pro_addedon"] = date('Y-m-d H:i');
			$this->db->insert('master_product_tbl', $s_data);
			return 1;
		}
	}

	public function delete_product()
	{
		$this->db->where('m_pro_id', $this->input->post('delete_id'));
		return $this->db->delete('master_product_tbl');
	}



	//========================== product  =============================//

	//========================== Stock  =============================//

	public function get_stock_list()
	{
		$this->db->select('*,prod.m_pro_name as prod_name')
		// if (!empty($status)) {
		// 	$this->db->where('m_stock_status', $status);
		// }
		->join('master_product_tbl prod', 'prod.m_pro_id = master_stock_tbl.m_stock_proid');
		$this->db->order_by('m_stock_id', 'desc');
		$res = $this->db->get('master_stock_tbl')->result();
		return $res;
	}

	public function get_stock_dtl($edid)
	{
		$this->db->select('*');
		$this->db->where('m_stock_id', $edid);
		$res = $this->db->get('master_stock_tbl')->row();
		return $res;
	}
	public function insert_stock()
	{

		$id = $this->input->post('m_stock_id');
		$stock_qty = $this->input->post('m_stock_qty');
		$stock_pro =  $this->input->post('m_stock_proid');
		$pre_stock_qty =  $this->input->post('pre_stock_qty');

		$prod_dtl = $this->db->select('m_pro_stock')->where('m_pro_id', $stock_pro)->get('master_product_tbl')->row();
		$stock_currqty = $prod_dtl->m_pro_stock - $pre_stock_qty;
		$stock_newqty = ($stock_currqty + $stock_qty);

		$s_data = array(
			"m_stock_proid" => $stock_pro,
			"m_stock_qty" => $stock_qty,
			"m_stock_currqty" => $stock_currqty,
			"m_stock_remarks" => $this->input->post('m_stock_remarks'),
			"m_stock_newqty" => $stock_newqty,
		);
		$this->db->set('m_pro_stock', $stock_newqty)->where('m_pro_id', $stock_pro)->update('master_product_tbl');
		if (!empty($id)) {
			$s_data["m_stock_updatedon"] = date('Y-m-d H:i');
			$this->db->where('m_stock_id', $id)->update('master_stock_tbl', $s_data);
			return 2;
		} else {
			$s_data["m_stock_addedon"] = date('Y-m-d H:i');

			$s_data["m_stock_addedby"] = $this->session->userdata('user_id');
			$this->db->insert('master_stock_tbl', $s_data);
			return 1;
		}
	}


	public function delete_stock()
	{
		$this->db->where('m_stock_id', $this->input->post('delete_id'));
		return $this->db->delete('master_stock_tbl');
	}

	//========================== Stock  =============================//

}
