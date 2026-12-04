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
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'List')) { ?>
						<a href="<?php echo site_url('General/farmer_list') ?>" class="btn btn-sm btn-info">Farmer List </a>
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
							<?php if ($logged_user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'Add')) { ?>

								<form method="post" action="#" id="frm-add-farmer">
									<?php if (!empty($edit_value)) {
										$id = $edit_value->m_farmer_id;
										$farmer_name = $edit_value->m_farmer_name;
										$farmer_mobile = $edit_value->m_farmer_mobile;
										$farmer_state = $edit_value->m_farmer_state;
										$farmer_address = $edit_value->m_farmer_address;
										$farmer_status = $edit_value->m_farmer_status;
										$farmer_email = $edit_value->m_farmer_email;
										$farmer_altmobile = $edit_value->m_farmer_altmobile;
										$farmer_fname = $edit_value->m_farmer_fname;
										$farmer_gender = $edit_value->m_farmer_gender;
										$farmer_dob = $edit_value->m_farmer_dob;
										$farmer_village = $edit_value->m_farmer_village;
										$farmer_block = $edit_value->m_farmer_block;
										$farmer_district = $edit_value->m_farmer_district;
										$farmer_pincode = $edit_value->m_farmer_pincode;
										$farmer_adhrno = $edit_value->m_farmer_adhrno;
										$farmer_landholding = $edit_value->m_farmer_landholding;
										$farmer_khasra = $edit_value->m_farmer_khasra;
										$farmer_crop = explode(',',$edit_value->m_farmer_crop);
										$farmer_crtcrop = explode(',',$edit_value->m_farmer_crtcrop);
										$farmer_accno = $edit_value->m_farmer_accno;
										$farmer_ifsc = $edit_value->m_farmer_ifsc;
										$farmer_bank = $edit_value->m_farmer_bank;
										$farmer_inspro = $edit_value->m_farmer_inspro;
										$farmer_insno = $edit_value->m_farmer_insno;
										$farmer_insexp = $edit_value->m_farmer_insexp;
										$farmer_distributer = $edit_value->m_farmer_distributer;
									} else {
										$id = '';
										$farmer_name = '';
										$farmer_mobile = '';
										$farmer_state = '';
										$farmer_address = '';
										$farmer_status = 1;
										$farmer_email = '';
										$farmer_altmobile = '';
										$farmer_fname = '';
										$farmer_gender = '';
										$farmer_dob = '';
										$farmer_village = '';
										$farmer_block = '';
										$farmer_district = '';
										$farmer_pincode = '';
										$farmer_adhrno = '';
										$farmer_landholding = '';
										$farmer_khasra = '';
										$farmer_crop = array();
										$farmer_crtcrop = array();
										$farmer_accno = '';
										$farmer_ifsc = '';
										$farmer_bank = '';
										$farmer_inspro = '';
										$farmer_insno = '';
										$farmer_insexp = '';
										$farmer_distributer = '';
									} ?>

									<input type="hidden" name="m_farmer_id" id="m_farmer_id" value="<?= $id ?>">

									<div class="row">
										<div class="col-md-12">
											<h4>Personal Details</h4>
											<div class="row">
												<div class="col-sm-3">
													<div class="form-group">
														<label>Farmer Name<span class="text-danger">*</span></label>
														<input type="text" name="m_farmer_name" placeholder="Farmer Name" value="<?= $farmer_name ?>" required class="form-control">
													</div>
												</div>
												<div class="col-sm-3">
													<div class="form-group">
														<label>Father/Husband Name</label>
														<input type="text" name="m_farmer_fname" placeholder="Father/Husband Name" value="<?= $farmer_fname ?>" class="form-control">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Mobile Number <span class="text-danger">*</span></label>
														<input type="tel" maxlength="10" minlength="10" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_farmer_mobile" id="m_farmer_mobile" class="form-control mobilevali" placeholder="Enter Mobile Number" required="" value="<?= $farmer_mobile; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Alt Mobile </label>
														<input type="tel" maxlength="10" minlength="10" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_farmer_altmobile" id="m_farmer_altmobile" class="form-control mobilevali" placeholder="Enter Phone Number" value="<?= $farmer_altmobile; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Email id</label>
														<input type="email" name="m_farmer_email" id="m_farmer_email" class="form-control" placeholder="Enter Email id" value="<?= $farmer_email; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Date Of Birth </label>
														<input type="date" name="m_farmer_dob" id="m_farmer_dob" max="<?= date('Y-m-d', strtotime(date('Y-m-d') . '- 15 years')) ?>" class="form-control" value="<?= $farmer_dob ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Gender</label>
														<select name="m_farmer_gender" class="form-control" id="m_farmer_gender">
															<option value="Male" <?= $farmer_gender == 'Male' ? 'selected' : '' ?>>Male</option>
															<option value="Female" <?= $farmer_gender == 'Female' ? 'selected' : '' ?>>Female</option>
															<option value="Other" <?= $farmer_gender == 'Other' ? 'selected' : '' ?>>Other</option>
														</select>
													</div>
												</div>


												<div class="col-md-3">
													<div class="form-group">
														<label>Village</label>
														<input type="text" name="m_farmer_village" id="m_farmer_village" class="form-control" value="<?= $farmer_village ?>" placeholder="Enter Village">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Taluka / Block</label>
														<input type="text" name="m_farmer_block" id="m_farmer_block" class="form-control" value="<?= $farmer_block ?>" placeholder="Enter Block">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Pincode</label>
														<input type="number" name="m_farmer_pincode" id="m_farmer_pincode" class="form-control" value="<?= $farmer_pincode ?>" placeholder="Enter Pincode">
													</div>
												</div>

												<div class="col-sm-3">
													<div class="form-group">
														<label>State </label>
														<select name="m_farmer_state" id="m_statee" class="form-control select2" title="Select State">
															<option value="">Select State</option>
															<?php
															if (!empty($state_list)) {
																foreach ($state_list as $ste) {
															?>
																	<option value="<?php echo $ste->m_state_id; ?>" <?php if ($farmer_state == $ste->m_state_id) echo 'selected'; ?>><?php echo $ste->m_state_name; ?></option>
															<?php
																}
															}
															?>
														</select>
													</div>
												</div>

												<div class="col-sm-3">
													<div class="form-group">
														<label>Location</label>
														<input type="text" name="m_farmer_district" id="m_cityy" class="form-control" placeholder="Enter Location" value="<?= $farmer_district?>">
													</div>
												</div>
												<!-- <div class="col-sm-3">
													<div class="form-group">
														<label>District</label>
														<select name="m_farmer_district" id="m_city" class="form-control select2" title="Select District">
															<option value="">Select District</option>
															<?php
															// if (!empty($city_list)) {
															// 	foreach ($city_list as $cty) {
															// ?>
															// 		<option value="<?php // echo $cty->m_city_id; ?>" data-state="<? //= $cty->m_city_state ?>" <?php //if ($farmer_district == $cty->m_city_id) echo 'selected'; ?>><?php //echo $cty->m_city_name; ?></option>
															// <?php
															// 	}
															// }
															?>
														</select>
													</div>
												</div> -->

												<div class="col-md-6">
													<div class="form-group">
														<label>Address</label>
														<textarea name="m_farmer_address" id="m_farmer_address" class="form-control" placeholder="Enter Address"><?= $farmer_address ?></textarea>
													</div>
												</div>


											</div>

											<h4>Official Details</h4>
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label>Distributer </label>
														<select name="m_farmer_distributer" id="m_farmer_distributer" class="form-control select2">
															<option value="">Select Distributer</option>
															<?php
															foreach ($emp_value as $ekey) {
																if ($ekey->m_emp_id != $id) {
																	$op = $farmer_distributer == $ekey->m_emp_id ? 'selected' : '';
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
												<div class="col-md-3">
													<div class="form-group">
														<label>Adhar Number</label>
														<input type="text" minlength="12" maxlength="16" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_farmer_adhrno" id="m_farmer_adhrno" class="form-control" placeholder="Enter Adhar number" value="<?= $farmer_adhrno; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Bank Name </label>
														<input type="text" name="m_farmer_bank" id="m_farmer_bank" class="form-control" placeholder="Enter Bank Name" value="<?= $farmer_bank ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Bank Account No.</label>
														<input type="number" name="m_farmer_accno" id="m_farmer_accno" class="form-control" placeholder="Enter Account Number" value="<?= $farmer_accno ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>IFSC Code</label>
														<input type="text" name="m_farmer_ifsc" id="m_farmer_ifsc" class="form-control" placeholder="Enter IFSC Code" value="<?= $farmer_ifsc ?>">
													</div>
												</div>


												<div class="col-md-3">
													<div class="form-group">
														<label>Landholding Size</label>
														<input type="number" name="m_farmer_landholding" id="m_farmer_landholding" class="form-control" placeholder="Enter Landholding Size" value="<?= $farmer_landholding; ?>" required>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Land Survey/Khasra No.</label>
														<input type="number" name="m_farmer_khasra" id="m_farmer_khasra" class="form-control" value="<?= $farmer_khasra ?>" placeholder="Enter Land Survey/Khasra No">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Crop Types Cultivated</label>
														<select name="m_farmer_crop[]" class="form-control select2" multiple>
															<option value="">Select Crops</option>
															<?php
															foreach ($crop_list as $crp) {
																	// $op = $farmer_crop == $crp->m_cat_id ? 'selected' : '';
																	$op = in_array($crp->m_cat_id, $farmer_crop) ? 'selected' : '';
															?>
																	<option value="<?php echo $crp->m_cat_id; ?>" <?= $op ?>><?php echo $crp->m_cat_name; ?>
																	</option>
															<?php
																}
															?>
														</select>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Current Season Crop</label>
														<select name="m_farmer_crtcrop[]" class="form-control select2" multiple>
															<option value="">Select Crops</option>
															<?php
															foreach ($crop_list as $crp) {
																	$op = in_array($crp->m_cat_id, $farmer_crtcrop) ? 'selected' : '';
															?>
																	<option value="<?php echo $crp->m_cat_id; ?>" <?= $op ?>><?php echo $crp->m_cat_name; ?>
																	</option>
															<?php
																}
															?>
														</select>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Insurance Provider</label>
														<input type="text" name="m_farmer_inspro" id="m_farmer_inspro" class="form-control" placeholder="Enter Insurance Provider" value="<?= $farmer_inspro; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Insurance Policy No.</label>
														<input type="text" name="m_farmer_insno" id="m_farmer_insno" class="form-control" placeholder="Enter Insurance Policy No" value="<?= $farmer_insno ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Insurance Expiry Date</label>
														<input type="date" name="m_farmer_insexp" id="m_farmer_insexp" class="form-control" value="<?= $farmer_insexp ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Status <span class="text-danger">*</span></label>
														<select name="m_farmer_status" class="form-control">
															<option value="1" <?= $farmer_status == '1' ? 'selected' : '' ?>>Active</option>
															<option value="2" <?= $farmer_status == '2' ? 'selected' : '' ?>>IN-Active</option>
														</select>
													</div>
												</div>
											</div>

										</div>

									</div>

									<div class="row">
										<div class="col-md-3">
											<div class="form-layout-submit">
												<button type="submit" id="btn-add-farmer" class="btn btn-block btn-info">Submit</button>
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-layout-submit">
												<a href="<?php echo site_url('General/farmer_add') ?>" class="btn btn-block btn-danger">Cancel </a>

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
<?php $this->view('js/js_billing') ?>