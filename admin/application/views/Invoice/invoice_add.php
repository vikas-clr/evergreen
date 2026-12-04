<?php $this->view('Includes/header') ?>
<?php $roll_id = $this->session->userdata('roll_id');
$logged_user_type = $this->session->userdata('user_type');
// $user_store = $this->session->userdata('user_store'); 
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-10">
                    <h3><?= $pagename ?></h3>
                </div>
                <div class="col-sm-2 text-right">
                    <?php if ($logged_user_type == 1 || has_perm($roll_id, 'INV', 'INV', 'List')) { ?>
                        <a href="<?php echo site_url('Invoice/invoice_list') ?>" class="btn btn-sm btn-info">Invoice List </a>
                    <?php } ?>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-body">
                            <?php if (!empty($edit_value)) {
                                $m_inv_id = $edit_value->m_inv_id;
                                $m_inv_farmer = $edit_value->m_inv_farmer;
                                $m_farmer_address = $edit_value->m_farmer_address;
                                $m_inv_date = $edit_value->m_inv_date;
                                $m_inv_amount = $edit_value->m_inv_amount;
                                $m_inv_dispr = $edit_value->m_inv_dispr;
                                $m_inv_discount = $edit_value->m_inv_discount;
                                $m_inv_taxamt = $edit_value->m_inv_taxamt;
                                $m_inv_totalamt = $edit_value->m_inv_totalamt;
                                $m_inv_remarks = $edit_value->m_inv_remarks;
                                $m_inv_assigned = $edit_value->m_inv_assigned;
                                $m_inv_method = $edit_value->m_inv_method;
                                // $m_inv_amtpaid = $edit_value->m_inv_amtpaid;
                                // $m_inv_dueamt = $edit_value->m_inv_dueamt;
                                $item_data = $edit_value->item_data;
                                $fild = "Edit";
                            } else {
                                $m_inv_id = "";
                                $m_inv_farmer = "";
                                $m_farmer_address = "";
                                $m_inv_date = date('Y-m-d');
                                $m_inv_amount = 0;
                                $m_inv_dispr = 0;
                                $m_inv_discount = 0;
                                $m_inv_taxamt = 0;
                                $m_inv_totalamt = 0;
                                $m_inv_remarks = "";
                                $m_inv_assigned = '';
                                $m_inv_method = '';
                                // $m_inv_amtpaid = 0;
                                // $m_inv_dueamt = 0;
                                $item_data = array();
                                $fild = "Add";
                            } ?>
                            <?php if ($logged_user_type == 1 || has_perm($roll_id, 'INV', 'INV', $fild)) { ?>

                                <form method="post" action="#" id="frm-add-invoice">

                                    <div class="row mb-1 g-3">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Date <span class="text-danger">*</span></label>
                                                <!-- <input type="hidden" name="m_inv_taxper" id="m_inv_taxper" value="<? //= $taxper 
                                                                                                                        ?>"> -->
                                                <input type="hidden" name="m_inv_id" id="m_inv_id" value="<?= $m_inv_id ?>">
                                                <input type="date" max="<?= date('Y-m-d') ?>" name="m_inv_date" id="m_inv_date" class="form-control" required="" value="<?= $m_inv_date ?>">
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Farmer <span class="text-danger">*</span></label>
                                                <select id="m_inv_farmer" name="m_inv_farmer" class="form-control" required>
                                                    <option value="">Select farmer</option>
                                                    <?php
                                                    if (!empty($farmer_value)) {
                                                        foreach ($farmer_value as $Vcust) {
                                                            $op = $m_inv_farmer == $Vcust->m_farmer_id ? 'selected' : '';
                                                    ?>
                                                            <option value="<?= $Vcust->m_farmer_id; ?>" data-address="<?= $Vcust->m_farmer_address ?>" data-custstate="<?= $Vcust->m_farmer_state ?>" <?= $op ?>><?= $Vcust->m_farmer_name; ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Farmer Address</label>
                                                <input id="m_farmer_address" class="form-control" value="<?= $m_farmer_address ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-2">

                                            <div class="table-responsive">

                                                <table class="table table-striped table-bordered dt-responsive nowra">
                                                    <thead>
                                                        <th>Sn</th>
                                                        <th>Product Name</th>
                                                        <th>Category</th>
                                                        <th>Unit</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Total</th>
                                                        <th>GST</th>
                                                        <th>Net Total</th>
                                                        <th></th>
                                                    </thead>
                                                    <tbody id="tableblock">
                                                        <?php
                                                        if (!empty($id)) {
                                                            $cou = 0;
                                                            foreach ($item_data as $kry) {
                                                                $cou++;
                                                        ?>
                                                                <tr id="rowcot<?= $cou ?>">
                                                                    <td id="rowcount<?= $cou ?>"><?= $cou ?></td>
                                                                    <td id="item_name<?= $cou ?>"><?= $kry->m_pro_name ?></td>
                                                                    <td id="item_cate<?= $cou ?>"><?= $kry->category_name ?></td>
                                                                    <td id="item_unit<?= $cou ?>"><?= $kry->unit_name ?></td>
                                                                    <td>
                                                                        <input type="hidden" name="inv_item_id[]" id="inv_item_id<?= $cou ?>" value="<?= $kry->inv_item_id ?>">
                                                                        <input type="hidden" name="inv_item_product[]" id="inv_item_product<?= $cou ?>" value="<?= $kry->inv_item_product ?>">
                                                                        <input type="number" id="inv_item_qty<?= $cou ?>" name="inv_item_qty[]" class="prodqty checkqty calclss" data-count="<?= $cou ?>" style="width:80px" value="<?= $kry->inv_item_qty ?>">
                                                                        <input type="hidden" name="pre_item_qty[]" value="<?= $kry->inv_item_qty ?>">
                                                                    </td>
                                                                    <td><input type="number" id="inv_item_rate<?= $cou ?>" name="inv_item_rate[]" class="prodrate calclss " data-count="<?= $cou ?>" style="width:80px" value="<?= $kry->inv_item_rate ?>">
                                                                        <input type="hidden" id="inv_item_subtotal<?= $cou ?>" name="inv_item_subtotal[]" value="<?= $kry->inv_item_subtotal ?>" class="prodsubtotal">
                                                                        <input type="hidden" id="inv_item_taxamt<?= $cou ?>" name="inv_item_taxamt[]" value="<?= $kry->inv_item_taxamt ?>" class="prodtaxamt">
                                                                        <input type="hidden" id="inv_item_gst<?= $cou ?>" name="inv_item_gst[]" value="<?= $kry->inv_item_gst ?>" class="prodgst">
                                                                        <input type="hidden" id="inv_item_foc<?= $cou ?>" name="inv_item_foc[]" value="<?= $kry->inv_item_foc?>">
                                                                        <input type="hidden" id="inv_item_tmc<?= $cou ?>" name="inv_item_tmc[]" value="<?= $kry->inv_item_tmc?>">
                                                                        <input type="hidden" id="inv_item_tlc<?= $cou ?>" name="inv_item_tlc[]" value="<?= $kry->inv_item_tlc?>">
                                                                        <input type="hidden" id="inv_item_zoc<?= $cou ?>" name="inv_item_zoc[]" value="<?= $kry->inv_item_zoc?>">
                                                                        <input type="hidden" id="inv_item_discom<?= $cou ?>" name="inv_item_discom[]" value="<?= $kry->inv_item_discom?>">
                                                                        <input type="hidden" id="inv_item_netamt<?= $cou ?>" name="inv_item_netamt[]" value="<?= $kry->inv_item_netamt ?>" class="prodntotal">
                                                                    </td>
                                                                    <td id="item_pretaxamt<?= $cou ?>"><?= $kry->inv_item_subtotal ?></td>
                                                                    <td id="item_gst<?= $cou ?>"><?= $kry->inv_item_gst ?></td>
                                                                    <td id="item_netamt<?= $cou ?>"><?= $kry->inv_item_netamt ?></td>
                                                                    <td> <button type="button" class="btn btn-danger px-1 py-0 delete-invoice" data-dtype="2" data-value="<?= $kry->inv_item_id ?>" title="Delete"><i class="fa fa-trash"></i></button></td>
                                                                </tr>

                                                        <?php
                                                            }
                                                            echo '<input type="hidden" id="rowunt" value="' . $cou . '">';
                                                        }
                                                        ?>

                                                        <input type="hidden" id="rowunt" value="0">
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="4">Total </td>
                                                            <td id="qty_total"></td>
                                                            <td></td>
                                                            <td id="Tsub_total"></td>
                                                            <td id="gst_total"></td>
                                                            <td id="grand_total"></td>
                                                            <td></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>

                                                <input list="items_datalist" id="item_serch_inp" placeholder="Add Product" class="form-control" style="width: 50%; margin-bottom:5px;">

                                                <datalist id="items_datalist">
                                                    <?php
                                                    if (!empty($prod_value)) {
                                                        foreach ($prod_value as $Vitem) {
                                                    ?>
                                                            <option value="<?= $Vitem->m_pro_id ?>" data-prodname="<?= $Vitem->m_pro_name ?>" data-avlbal="<?= $Vitem->m_pro_stock ?>" data-unitname="<?= $Vitem->unit_name ?>" data-catname="<?= $Vitem->category_name ?>" data-gst="<?= $Vitem->m_pro_gst ?>" data-foc="<?= $Vitem->m_pro_foc ?>" data-tmc="<?= $Vitem->m_pro_tmc ?>" data-tlc="<?= $Vitem->m_pro_tlc ?>" data-zoc="<?= $Vitem->m_pro_zoc ?>" data-discom="<?= $Vitem->m_pro_discom ?>" data-price="<?= $Vitem->m_pro_mrp ?>"><?= $Vitem->m_pro_name ?></option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </datalist>

                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group row">
                                                <label for="amount" class="col-sm-4 col-form-label">Sub Total</label>
                                                <div class="col-sm-8">
                                                    <input type="text" name="m_inv_amount" id="m_inv_amount" class="form-control" readonly value="<?= $m_inv_amount ?>">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amount" class="col-sm-4 col-form-label">Total Tax</label>
                                                <div class="col-sm-8">
                                                    <input type="text" name="m_inv_taxamt" id="m_inv_taxamt" class="form-control" readonly value="<?= $m_inv_taxamt ?>">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amount" class="col-sm-4 col-form-label">Discount</label>
                                                <div class="col-sm-3">
                                                    <input type="text" name="m_inv_dispr" id="m_inv_dispr" class="form-control" value="<?= $m_inv_dispr ?>" placeholder="Eg. 8%">
                                                </div>
                                                <div class="col-sm-5">
                                                    <input type="text" name="m_inv_discount" id="m_inv_discount" class="form-control" readonly value="<?= $m_inv_discount ?>">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="amount" class="col-sm-4 col-form-label">Grand Total</label>
                                                <div class="col-sm-8">
                                                    <input type="text" name="m_inv_totalamt" id="m_inv_totalamt" class="form-control" readonly value="<?= $m_inv_totalamt ?>">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group row">
                                                <label for="m_inv_assigned" class="col-sm-4 col-form-label">Field Officer</label>
                                                <div class="col-sm-8">
                                                    <select name="m_inv_assigned" id="m_inv_assigned" class="form-control select2">
                                                        <option value="">Select Field Officer</option>
                                                        <?php
                                                        foreach ($emp_value as $ekey) {
                                                            if ($ekey->m_emp_id != $id) {
                                                                $op = $m_inv_assigned == $ekey->m_emp_id ? 'selected' : '';
                                                        ?>
                                                                <option value="<?php echo $ekey->m_emp_id; ?>" <?= $op ?>><?php echo $ekey->m_emp_name; ?>
                                                                </option>
                                                        <?php
                                                            }
                                                        }

                                                        ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="m_inv_method" class="col-sm-4 col-form-label">Payment Method</label>
                                                <div class="col-sm-8">
                                                    <select name="m_inv_method" id="m_inv_method" class="form-control">
                                                        <option value="Cash" <?php if ($m_inv_method == 'Cash') echo 'selected'; ?>>Cash</option>
                                                        <option value="Upi" <?php if ($m_inv_method == 'Upi') echo 'selected'; ?>>Upi</option>
                                                        <option value="Card" <?php if ($m_inv_method == 'Card') echo 'selected'; ?>>Card</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- <div class="form-group row">
                                                <label for="m_inv_amtpaid" class="col-sm-4 col-form-label">Paid Amount</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="m_inv_amtpaid" id="m_inv_amtpaid" class="form-control" value="<? //= $m_inv_amtpaid ?>">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="m_inv_dueamt" class="col-sm-4 col-form-label">Due Amount</label>
                                                <div class="col-sm-8">
                                                    <input type="text" name="m_inv_dueamt" id="m_inv_dueamt" class="form-control" readonly value="<? //= $m_inv_dueamt ?>">
                                                </div>
                                            </div> -->

                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="remark">Remark</label>
                                                <textarea name="m_inv_remarks" id="remark" rows="4" class="form-control" placeholder="Enter Remark"><?= $m_inv_remarks ?></textarea>
                                            </div>
                                            <div class="d-flex">
                                                <button type="submit" id="btn-add-invoice" class="btn btn-info mr-2">Save</button>
                                                <a href="<?php echo site_url('Invoice/invoice_list') ?>" class="btn btn-danger">Cancel</a>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            <?php } ?>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->view('Includes/footer')  ?>
<?php $this->view('js/js_custom') ?>
<?php $this->view('Invoice/js/invoice_js') ?>