<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Invoice_model extends CI_Model
{

    /* -------- Invoice working ---------- */
    public function get_edit_invoice($id)
    {
        $this->db->select('invoice_items_tbl.*,m_pro_name,m_pro_mrp,m_pro_price,m_pro_gst,m_pro_hsn,m_pro_qtypunit,m_pro_comapp,m_pro_commission,m_pro_stock,cate.m_cat_name as category_name,unit.m_cat_name as unit_name')->join('master_product_tbl as prod', 'prod.m_pro_id = inv_item_product', 'left')
            ->join('master_cate_tbl as cate', 'prod.m_pro_cate = cate.m_cat_id', 'left')
            ->join('master_cate_tbl as unit', 'prod.m_pro_unit = unit.m_cat_id', 'left')
            ->where('inv_item_invoice', $id);
        $resitem = $this->db->get('invoice_items_tbl')->result();

        $this->db->select('invoice_tbl.*,farmer.m_farmer_name,m_farmer_mobile,m_farmer_address,m_farmer_state,assigned.m_emp_name as officer_assigned');
        $this->db->join('master_farmer_tbl farmer', 'farmer.m_farmer_id = m_inv_farmer', 'left');
        $this->db->join('master_employee_tbl assigned', 'assigned.m_emp_id = m_inv_assigned', 'left');
        $this->db->where('m_inv_id', $id);
        $res = $this->db->get('invoice_tbl')->row();
        if (!empty($resitem)) {
            $res->item_data = $resitem;
        }
        return $res;
    }

    public function invoice_group($from_date = '', $todate = '',$field_officer='',$farmer='')
    {
        $loged_id = $this->session->userdata('user_id');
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

        $query = $this->db->query($sql, [$loged_id]);
        $result = $query->result_array();
        $empids = array_column($result, 'm_emp_id');

        $this->db->select('m_inv_id,m_inv_no,m_inv_farmer,m_inv_date,m_inv_amount,m_inv_discount,m_inv_taxamt,m_inv_totalamt,m_inv_remarks,m_inv_assigned,m_inv_method,m_inv_amtpaid,farmer.m_farmer_name,m_farmer_mobile,assigned.m_emp_name as officer_assigned');
        $this->db->from('invoice_tbl');
        $this->db->join('master_farmer_tbl farmer', 'farmer.m_farmer_id = m_inv_farmer', 'left');
        $this->db->join('master_employee_tbl assigned', 'assigned.m_emp_id = m_inv_assigned', 'left');
        if ($loged_id != 1) {
             $this->db->where_in('m_inv_assigned', $empids);
        }
        if (!empty($from_date)) {
            $this->db->where('DATE_FORMAT(m_inv_date, "%Y-%m-%d") >=', $from_date);
        }
        if (!empty($farmer)) {
            $this->db->where('m_inv_farmer', $farmer);
        }
        if (!empty($field_officer)) {
            $this->db->where('m_inv_assigned', $field_officer);
        }
        if (!empty($todate)) {
            $this->db->where('DATE_FORMAT(m_inv_date, "%Y-%m-%d") <=', $todate);
        }
        $this->db->order_by('m_inv_id', 'desc');
        return $this->db->get()->result();
    }


    public function insert_invoice()
    {
        $m_inv_id  = $this->input->post('m_inv_id');
        $m_inv_farmer = $this->input->post('m_inv_farmer');
        // $m_farmer_mobile = $this->input->post('m_farmer_mobile');
        // $m_farmer_name = $this->input->post('m_farmer_name');
        // $m_farmer_type = $this->input->post('m_farmer_type');

        // $checkCust = $this->db->where('m_farmer_mobile', $m_farmer_mobile)->get('master_farmer_tbl')->row();
        // if (!empty($checkCust) && $checkCust->m_farmer_id == $m_inv_farmer) {
        //     $farmer_id = $m_inv_farmer;
        // } else if (!empty($checkCust)) {
        //     $farmer_id = $checkCust->m_farmer_id;
        // } else {
        //     $ct_data = array(
        //         "m_farmer_name" => $m_farmer_name,
        //         "m_farmer_type" => $m_farmer_type ?: 1,
        //         "m_farmer_mobile" => $m_farmer_mobile,
        //         "m_farmer_status" => 1,
        //         "m_farmer_addedon" => date('Y-m-d H:i'),
        //     );
        //     $this->db->insert('master_farmer_tbl', $ct_data);
        //     $farmer_id = $this->db->insert_id();
        // }
        $m_inv_date = $this->input->post('m_inv_date');
        $date_part = date('dm', strtotime($m_inv_date));
        $inv_dtl = $this->db->select('m_inv_no')->order_by('m_inv_id', 'desc')->get('invoice_tbl')->row();
        if (!empty($inv_dtl)) {
            preg_match('/Inv\d{4}(\d+)/', $inv_dtl->m_inv_no, $matches);
            $last_number = isset($matches[1]) ? intval($matches[1]) : 0;
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        $inv_spo = 'Inv' . $date_part . str_pad($new_number, 3, '0', STR_PAD_LEFT);

        $s_data = array(
            'm_inv_farmer' => $m_inv_farmer,
            'm_inv_date' => $m_inv_date,
            'm_inv_amount' => $this->input->post('m_inv_amount'),
            'm_inv_dispr' => $this->input->post('m_inv_dispr'),
            'm_inv_discount' => $this->input->post('m_inv_discount'),
            'm_inv_taxamt' => $this->input->post('m_inv_taxamt'),
            'm_inv_totalamt' => $this->input->post('m_inv_totalamt'),
            'm_inv_remarks' => $this->input->post('m_inv_remarks'),
            'm_inv_assigned' => $this->input->post('m_inv_assigned'),
            'm_inv_method' => $this->input->post('m_inv_method'),
            // 'm_inv_amtpaid' => $this->input->post('m_inv_amtpaid'),
            // 'm_inv_dueamt' => $this->input->post('m_inv_dueamt'),
            'm_inv_status' => 1,
        );
        if (!empty($m_inv_id)) {
            $s_data['m_inv_updatedby'] = $this->session->userdata('user_id');
            $s_data['m_inv_updatedon'] = date('Y-m-d H:i');
            $this->db->where('m_inv_id', $m_inv_id)->update('invoice_tbl', $s_data);
            $invoice_id = $m_inv_id;
        } else {
            $s_data['m_inv_no'] = $inv_spo;
            $s_data['m_inv_addedby'] = $this->session->userdata('user_id');
            $s_data['m_inv_addedon'] = date('Y-m-d H:i');
            $this->db->insert('invoice_tbl', $s_data);
            $invoice_id = $this->db->insert_id();
        }

        $inv_item_id = $this->input->post('inv_item_id');
        $inv_item_product = $this->input->post('inv_item_product');
        $inv_item_qty = $this->input->post('inv_item_qty');
        $pre_item_qty = $this->input->post('pre_item_qty');
        $inv_item_rate = $this->input->post('inv_item_rate');
        $inv_item_subtotal = $this->input->post('inv_item_subtotal');
        $inv_item_gst = $this->input->post('inv_item_gst');
        $inv_item_foc = $this->input->post('inv_item_foc');
        $inv_item_tmc = $this->input->post('inv_item_tmc');
        $inv_item_tlc = $this->input->post('inv_item_tlc');
        $inv_item_zoc = $this->input->post('inv_item_zoc');
        $inv_item_discom = $this->input->post('inv_item_discom');
        $inv_item_taxamt = $this->input->post('inv_item_taxamt');
        $inv_item_netamt = $this->input->post('inv_item_netamt');

        foreach ($inv_item_product as $key => $cau) {
            if (!empty($inv_item_qty[$key])) {
                $si_data = array(
                    "inv_item_invoice" => $invoice_id,
                    "inv_item_product" => $cau,
                    "inv_item_qty" => $inv_item_qty[$key],
                    "inv_item_date" => $m_inv_date,
                    "inv_item_rate"    => $inv_item_rate[$key],
                    "inv_item_subtotal"    => $inv_item_subtotal[$key],
                    "inv_item_gst"    => $inv_item_gst[$key],
                    "inv_item_taxamt"    => $inv_item_taxamt[$key],
                    "inv_item_netamt"    => $inv_item_netamt[$key],
                    "inv_item_foc"    => ($inv_item_foc[$key] * $inv_item_qty[$key]),
                    "inv_item_tmc"    => ($inv_item_tmc[$key] * $inv_item_qty[$key]),
                    "inv_item_tlc"    => ($inv_item_tlc[$key] * $inv_item_qty[$key]),
                    "inv_item_zoc"    => ($inv_item_zoc[$key] * $inv_item_qty[$key]),
                    "inv_item_discom"    => ($inv_item_discom[$key] * $inv_item_qty[$key]),
                    "inv_item_status"    => 1,
                );

                if (!empty($inv_item_id[$key])) {
                    $new_qty = ((int)$inv_item_qty[$key] - (int)$pre_item_qty[$key]);
                    $s_data['inv_item_updatedon'] = date('Y-m-d H:i');
                    $this->db->where('inv_item_id', $inv_item_id[$key])->update('invoice_items_tbl', $si_data);
                    $this->update_stck_qty($cau, $new_qty);
                    $res = 2;
                } else {
                    $s_data['inv_item_addedon'] = date('Y-m-d H:i');
                    $this->db->insert('invoice_items_tbl', $si_data);
                    $this->update_stck_qty($cau,$inv_item_qty[$key]);
                    $res = 1;
                }
            }
        }
        return $res;
    }

    public function delete_invoice()
    {
        $dtype = $this->input->post('delete_type');
        if ($dtype == 1) {
            $stck_datil = $this->db->select('inv_item_product,inv_item_qty')->where('inv_item_invoice', $this->input->post('delete_id'))->get('invoice_items_tbl')->result();

            foreach ($stck_datil as $kry) {
              $this->update_stck_qty($kry->inv_item_product, ($kry->inv_item_qty  * (-1)));
            }
            $this->db->where('m_inv_id', $this->input->post('delete_id'));
            $this->db->delete('invoice_tbl');
            $this->db->where('inv_item_invoice', $this->input->post('delete_id'));
            return $this->db->delete('invoice_items_tbl');
        } else {
            $stck_datil = $this->db->select('inv_item_product,inv_item_qty')->where('inv_item_id', $this->input->post('delete_id'))->get('invoice_items_tbl')->row();
            $this->update_stck_qty($stck_datil->inv_item_product, ($stck_datil->inv_item_qty  * (-1)));
            $this->db->where('inv_item_id', $this->input->post('delete_id'));
            return $this->db->delete('invoice_items_tbl');
        }
    }

      public function update_stck_qty($prodid, $qty)
    {
        return $this->db->set('m_pro_stock', 'm_pro_stock - ' . (int)$qty, FALSE)
            ->where('m_pro_id', $prodid)->update('master_product_tbl');
    }
    /* ---------------- INvoice working ------------------ */
}
