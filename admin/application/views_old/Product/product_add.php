<?php $this->view('Includes/header') ?>
<?php $roll_id = $this->session->userdata('roll_id');
$logged_user_type = $this->session->userdata('user_type'); ?>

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
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', 'List')) { ?>
						<a href="<?php echo site_url('Product/product_list') ?>" class="btn btn-sm btn-info">Product List </a>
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
								$id = $edit_value->m_pro_id;
								$pro_name = $edit_value->m_pro_name;
								$pro_cate = $edit_value->m_pro_cate;
								$pro_unit = $edit_value->m_pro_unit;
								$pro_code = $edit_value->m_pro_code;
								$pro_mrp = $edit_value->m_pro_mrp;
								$pro_price = $edit_value->m_pro_price;
								$pro_pic = $edit_value->m_pro_pic;
								$pro_brochure = $edit_value->m_pro_brochure;
								$pro_gst = $edit_value->m_pro_gst;
								$pro_qtypunit = $edit_value->m_pro_qtypunit;
								$pro_comapp = $edit_value->m_pro_comapp;
								// $pro_commission = $edit_value->m_pro_commission;
								$pro_foc = $edit_value->m_pro_foc;
								$pro_tmc = $edit_value->m_pro_tmc;
								$pro_tlc = $edit_value->m_pro_tlc;
								$pro_zoc = $edit_value->m_pro_zoc;
								$pro_discom = $edit_value->m_pro_discom;
								$pro_stock = $edit_value->m_pro_stock;
								$pro_desc = $edit_value->m_pro_desc;
								$pro_hsn = $edit_value->m_pro_hsn;
								$pro_status = $edit_value->m_pro_status;
								$fild = "Edit";
							} else {
								$id = '';
								$pro_name = '';
								$pro_cate = '';
								$pro_unit = '';
								$pro_code = '';
								$pro_mrp = '';
								$pro_price = '';
								$pro_pic = '';
								$pro_brochure = '';
								$pro_gst = '';
								$pro_qtypunit = '';
								$pro_comapp = 0;
								// $pro_commission = '';
								$pro_foc = 0;
								$pro_tmc = 0;
								$pro_tlc = 0;
								$pro_zoc = 0;
								$pro_discom = 0;
								$pro_stock = '';
								$pro_hsn = '';
								$pro_desc = '';
								$pro_status = 1;
								$fild = "Add";
							} ?>
							<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', $fild)) { ?>

								<form method="post" action="#" id="frm-add-product">

									<div class="row">
										<input type="hidden" name="m_pro_id" id="m_pro_id" value="<?= $id ?>">
										<div class="col-sm-3">
											<div class="form-group">
												<label>Product Name<span class="text-danger">*</span></label>
												<input type="text" name="m_pro_name" placeholder="Product Name" value="<?= $pro_name ?>" required class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Product SKU/Code</label>
												<input type="text" name="m_pro_code" id="m_pro_code" placeholder="Product SKU/Code" value="<?= $pro_code ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Category <span class="text-danger">*</span></label>
												<select name="m_pro_cate" id="m_pro_cate" class="form-control select2" required>
													<?php if (!empty($cate_value)) {
														foreach ($cate_value as $key) {
															if ($pro_cate == $key->m_cat_id) {
																$op = 'selected';
															} else {
																$op = '';
															}
															echo '<option value="' . $key->m_cat_id . '" ' . $op . '>' . $key->m_cat_name . '</option>';
														}
													} ?>

												</select>
											</div>
										</div>

										<div class="col-sm-3">
											<div class="form-group">
												<label>Unit <span class="text-danger">*</span></label>
												<select name="m_pro_unit" id="m_pro_unit" class="form-control select2" required>
													<?php if (!empty($unit_value)) {
														foreach ($unit_value as $key) {
															if ($pro_unit == $key->m_cat_id) {
																$op = 'selected';
															} else {
																$op = '';
															}
															echo '<option value="' . $key->m_cat_id . '" ' . $op . '>' . $key->m_cat_name . '</option>';
														}
													} ?>

												</select>
											</div>
										</div>

										<div class="col-sm-3">
											<div class="form-group">
												<label>MRP <span class="text-danger">*</span></label>
												<input type="number" name="m_pro_mrp" id="m_pro_mrp" placeholder="Product MRP" value="<?= $pro_mrp ?>" required class="form-control">
											</div>
										</div>

										<div class="col-sm-3">
											<div class="form-group">
												<label>Price <span class="text-danger">*</span></label>
												<input type="number" name="m_pro_price" id="m_pro_price" placeholder="Product Price" value="<?= $pro_price ?>" required class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>HSN Code</label>
												<input type="text" name="m_pro_hsn" id="m_pro_hsn" placeholder="Product HSN Code" value="<?= $pro_hsn ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>GST (%) <span class="text-danger">*</span></label>
												<input type="number" name="m_pro_gst" id="m_pro_gst" placeholder="GST in %" value="<?= $pro_gst ?>" required class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Quantity per Unit</label>
												<input type="number" name="m_pro_qtypunit" id="m_pro_qtypunit" placeholder="Quantity per Unit" value="<?= $pro_qtypunit ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Incentive Applicable </label>
												<select name="m_pro_comapp" id="m_pro_comapp" class="form-control" title="Is Incentive Allow">
													<option value="0" <?php if ($pro_comapp == 0) echo 'selected'; ?>>No</option>
													<option value="1" <?php if ($pro_comapp == 1) echo 'selected'; ?>>Yes</option>
												</select>
											</div>
										</div>
										<!-- <div class="col-sm-3">
											<div class="form-group">
												<label>Base Commission (%)</label>
												<input type="number" name="m_pro_commission" id="m_pro_commission" placeholder="Base Commission in %" value="<?= $pro_commission ?>" class="form-control">
											</div>
										</div> -->
										<div class="col-sm-3">
											<div class="form-group">
												<label>Field Officer Com.(Rs)</label>
												<input type="number" name="m_pro_foc" id="m_pro_foc" placeholder="Field Officer Com. in Rs" value="<?= $pro_foc ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Team Monitor Com.(Rs)</label>
												<input type="number" name="m_pro_tmc" id="m_pro_tmc" placeholder="Team Monitor Com. in Rs" value="<?= $pro_tmc ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Team Leader Com.(Rs)</label>
												<input type="number" name="m_pro_tlc" id="m_pro_tlc" placeholder="Team Leader Com. in Rs" value="<?= $pro_tlc ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Zonal Officer Com.(Rs)</label>
												<input type="number" name="m_pro_zoc" id="m_pro_zoc" placeholder="Zonal Officer Com. in Rs" value="<?= $pro_zoc ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Distributer Com.(Rs)</label>
												<input type="number" name="m_pro_discom" id="m_pro_discom" placeholder="Base Commission in %" value="<?= $pro_discom ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label>Stock Available</label>
												<input type="number" name="m_pro_stock" id="m_pro_stock" placeholder="Stock Available" value="<?= $pro_stock ?>" class="form-control">
											</div>
										</div>

										<div class="col-sm-3">
											<div class="form-group">
												<label>Status</label>
												<select name="m_pro_status" id="m_pro_status" class="form-control" title="Select Status">
													<option value="1" <?php if ($pro_status == 1) echo 'selected'; ?>>Active</option>
													<option value="0" <?php if ($pro_status == 0) echo 'selected'; ?>>In-Active</option>
												</select>
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<?php
												// if (!empty($pro_pic) && file_exists('uploads/productimg/' . $pro_pic)) {
												// 	$catepic = base_url('uploads/productimg/' . $pro_pic);
												// } else {
												// 	$catepic = base_url('uploads/productimg/default.png');
												// }
												?>
												<label class="control-label">Product Image</label>
												<input type="hidden" name="m_pro_pic1" id="m_pro_pic1" value="<?php echo $pro_pic ?>">
												<input type="file" name="m_pro_pic" id="m_pro_pic" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<?php
												// if (!empty($pro_brochure) && file_exists('uploads/productimg/' . $pro_brochure)) {
												// 	$catepic = base_url('uploads/productimg/' . $pro_brochure);
												// } else {
												// 	$catepic = base_url('uploads/productimg/default.png');
												// }
												?>
												<label class="control-label">Product Brochure</label>
												<input type="hidden" name="m_pro_brochure1" id="m_pro_brochure1" value="<?php echo $pro_brochure ?>">
												<input type="file" name="m_pro_brochure" id="m_pro_brochure" class="form-control">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="form-group">
												<label>Description </label>
												<textarea name="m_pro_desc" id="m_pro_desc" class="form-control" placeholder="Description"><?= $pro_desc ?></textarea>
											</div>
										</div>


									</div>
									<div class="row">
										<div class="col-md-3">
											<div class="form-layout-submit">
												<button type="submit" id="btn-add-product" class="btn btn-block btn-info">Submit</button>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-layout-submit">
												<a href="<?php echo site_url('Product/product_add') ?>" class="btn btn-block btn-danger">Cancel </a>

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
<?php $this->view('js/js_hr') ?>