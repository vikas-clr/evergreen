<?php $this->view('Includes/header'); ?>
<?php $roll_id = $this->session->userdata('roll_id');
$user_type = $this->session->userdata('user_type'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-6">
					<h3><?= $pagename ?></h3>
				</div>
				<div class="col-sm-6 text-right">
					<div class="seipkon-breadcromb-right">
						<?php if ($user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'List')) { ?>
							<a href="<?= site_url('HrDept/employe_list'); ?>" class="btn btn-info btn-vsm">
								<i class="fa fa-list-alt"></i> All Employees
							</a>
						<?php } ?>
					</div>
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
						<?php if (!empty($edit_value)) {
							$id               = $edit_value->m_emp_id;
							$name               = $edit_value->m_emp_name;
							$mobile           = $edit_value->m_emp_mobile;
							$altmobile              = $edit_value->m_emp_altmobile;
							$email              = $edit_value->m_emp_email;
							$dob          = $edit_value->m_emp_dob;
							$emp_status  =  $edit_value->m_emp_status;
							// $panno            = $edit_value->m_emp_panno;
							$adharno            = $edit_value->m_emp_adharno;
							$emp_pic            = $edit_value->m_emp_pic;
							$docs            = $edit_value->m_emp_docs;
							$paddress            = $edit_value->m_emp_paddress;

							$doj          = $edit_value->m_emp_doj;
							$roll              = $edit_value->m_emp_roll;
							$emp_reporting    = $edit_value->m_emp_reporting;
							$salmode            = $edit_value->m_emp_salmode;
							$salary        = $edit_value->m_emp_salary;
							// $monthly    = $edit_value->m_emp_monthly;
							// $yearly    = $edit_value->m_emp_yearly;
							$password            = $edit_value->m_emp_password;

							$deptamt            = $edit_value->m_emp_deptamt;
							$cheque          = $edit_value->m_emp_cheque;
							$pdc            = $edit_value->m_emp_pdc;
							$bankname            = $edit_value->m_emp_bankname;
							$accno           = $edit_value->m_emp_accno;
							$ifsc            = $edit_value->m_emp_ifsc;
							$emp_convenience        = $edit_value->m_emp_convenience;
							// $dept              = $edit_value->m_emp_dept;
							$addressParts = explode(',', $edit_value->m_emp_laddress);
							$emp_latitude = isset($addressParts[0]) ? trim($addressParts[0]) : '';
							$emp_longitude = isset($addressParts[1]) ? trim($addressParts[1]) : '';
							// $design              = $edit_value->m_emp_design;
						} else {
							$id = '';
							$name = '';
							$mobile = '';
							$altmobile = '';
							$email = '';
							$paddress = '';
							$dob = '';
							$emp_status = '';
							$doj = date('Y-m-d');
							$emp_reporting = '';
							$roll = '';
							$salary = '';
							$deptamt = '';
							$cheque = '';
							// $panno = '';
							$bankname = '';
							$accno = '';
							$ifsc = '';
							$adharno = '';
							$emp_pic = '';
							$password = '';
							$pdc = '';
							$salmode = '';
							// $monthly = '';
							// $yearly = '';
							$docs = '';
							$emp_convenience = '';
							$emp_latitude = '';
							$emp_longitude = '';
							// $dept = '';
							// $design = '';
						}
						?>
						<div class="card-body">
							<?php if ($user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'Add')) { ?>
								<form method="post" action="#" id="frm-emp-create" enctype="mutipart/form-data">
									<input type="hidden" name="m_emp_id" id="m_emp_id" class="form-control" value="<?= $id ?>">
									<div class="row">
										<div class="col-md-12">
											<h4>Personal Details</h4>
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label>Roles <span class="text-danger">*</span></label>
														<select name="m_emp_roll" id="m_emp_roll" class="form-control select2" required>
															<option value="">Select Role</option>
															<?php if (!empty($rank_value)) {
																foreach ($rank_value as $key) {
																	if ($roll == $key->m_dept_id) {
																		$op = 'selected';
																	} else {
																		$op = '';
																	}
																	echo '<option value="' . $key->m_dept_id . '" ' . $op . ' data-fixsal="'.$key->m_dept_fixsal.'" data-additional="'.$key->m_dept_additional.'">' . $key->m_dept_name . '</option>';
																}
															} ?>

														</select>

													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Employee Name <span class="text-danger">*</span></label>
														<input type="text" name="m_emp_name" id="m_emp_name" class="form-control" required="" placeholder="Enter Name" value="<?= $name; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Mobile Number <span class="text-danger">*</span></label>
														<input type="tel" maxlength="10" minlength="10" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_emp_mobile" id="m_emp_mobile" class="form-control mobilevali" placeholder="Enter Mobile Number" required="" value="<?= $mobile; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Alt Mobile </label>
														<input type="tel" maxlength="10" minlength="10" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_emp_altmobile" id="m_emp_altmobile" class="form-control mobilevali" placeholder="Enter Phone Number" value="<?= $altmobile; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Email id</label>
														<input type="email" name="m_emp_email" id="m_emp_email" class="form-control" placeholder="Enter Your Email id" value="<?= $email; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Date Of Birth </label>
														<input type="date" name="m_emp_dob" id="m_emp_dob" max="<?= date('Y-m-d', strtotime(date('Y-m-d') . '- 15 years')) ?>" class="form-control" value="<?= $dob ?>">
													</div>
												</div>

												<!-- <div class="col-md-3">
													<div class="form-group">
														<label>Pan Number</label>
														<input type="text" minlength="10" maxlength="10" name="m_emp_panno" id="m_emp_panno" class="form-control" placeholder="Enter Pan number" value="<? //= $panno; ?>">
													</div>
												</div> -->
												<div class="col-md-3">
													<div class="form-group">
														<label>Adhar Number <span class="text-danger">*</span></label>
														<input type="text" minlength="12" maxlength="16" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" name="m_emp_adharno" required id="m_emp_adharno" class="form-control" placeholder="Enter Adhar number" value="<?= $adharno; ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Profile Picture</label>
														<input type="hidden" name="m_emp_pic1" id="m_emp_pic1" value="<?= $emp_pic; ?>">
														<input type="file" name="m_emp_pic" id="m_emp_pic" class="form-control">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Id Proof Document</label>
														<input type="hidden" name="m_emp_docs1" id="m_emp_docs1" value="<?= $docs; ?>">
														<input type="file" name="m_emp_docs" id="m_emp_docs" class="form-control">
													</div>
												</div>
												<div class="col-md-3 disbt_ptcls <?= $roll == 5 ?: 'd-none' ?>">
													<div class="form-group">
														<label>Latitude</label>
														<input type="text" name="m_emp_latitude" id="m_emp_latitude" class="form-control" placeholder="Enter Latitude" value="<?= $emp_latitude; ?>">
													</div>
												</div>
												<div class="col-md-3 disbt_ptcls <?= $roll == 5 ?: 'd-none' ?>">
													<div class="form-group">
														<label>Longitude</label>
														<input type="text" name="m_emp_longitude" id="m_emp_longitude" class="form-control" placeholder="Enter Longitude" value="<?= $emp_longitude; ?>">
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label>Permanent Address</label>
														<textarea name="m_emp_paddress" id="m_emp_paddress" class="form-control" placeholder="Enter Address"><?= $paddress ?></textarea>
													</div>
												</div>

											</div>

											<h4>Official Details</h4>
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label>Date Of Joining <span class="text-danger">*</span></label>
														<input type="date" name="m_emp_doj" id="m_emp_doj" max="<?= date('Y-m-d') ?>" class="form-control" required value="<?= $doj ?>">
													</div>
												</div>
												<!-- <div class="col-md-3">
													<div class="form-group">
														<label>Department <span class="text-danger">*</span></label>
														<select name="m_emp_dept" id="m_emp_dept" class="form-control select2" required>
															<?php
															// foreach ($dept_value as $dkey) {
															// 	if ($dept == $dkey->m_dept_id) {
															// 		$op = 'selected';
															// 	} else {
															// 		$op = '';
															// 	}
															?>
																<option value="<?php //echo $dkey->m_dept_id; 
																				?>" <? //= $op 
																					?>><?php // echo $dkey->m_dept_name; 
																						?>
																</option>
															<?php
															//}

															?>

														</select>
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Designation <span class="text-danger">*</span></label>
														<select name="m_emp_design" id="m_emp_design" class="form-control select2" required>
															<?php
															// foreach ($design_value as $dekey) {
															// 	if ($design == $dekey->m_dept_id) {
															// 		$op = 'selected';
															// 	} else {
															// 		$op = '';
															// 	}
															?>
																<option value="<?php //echo $dekey->m_dept_id; 
																				?>" <? //= $op 
																					?>><?php //echo $dekey->m_dept_name; 
																						?>
																</option>
															<?php
															//}

															?>

														</select>
													</div>
												</div> -->

												<div class="col-md-3">
													<div class="form-group">
														<label>Reporting Manager </label>
														<select name="m_emp_reporting" id="m_emp_reporting" class="form-control select2">
															<option value="">Select Reporting Manager</option>
															<?php
															foreach ($emp_value as $ekey) {
																if ($ekey->m_emp_id != $id) {
																	$op = $emp_reporting == $ekey->m_emp_id ? 'selected' : '';
															?>
																	<option value="<?php echo $ekey->m_emp_id; ?>" data-role="<?= $ekey->m_emp_roll?>" <?= $op ?>><?php echo $ekey->m_emp_name; ?>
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
														<label>Salary Mode</label>
														<select name="m_emp_salmode" class="form-control">
															<option value="1" <?= $salmode == '1' ? 'selected' : '' ?>>Cash</option>
															<option value="2" <?= $salmode == '2' ? 'selected' : '' ?>>Bank Account</option>
														</select>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Fixed Salary <span class="text-danger">*</span></label>
														<input type="number" name="m_emp_salary" id="m_emp_salary" class="form-control" placeholder="Enter Fixed Salary" value="<?= $salary; ?>" required>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Additional <span class="text-danger">*</span></label>
														<input type="number" name="m_emp_convenience" id="m_emp_convenience" class="form-control" placeholder="Enter Additional" value="<?= $emp_convenience; ?>" required>
													</div>
												</div>
												<!-- <div class="col-md-3">
													<div class="form-group">
														<label>No.Of Leaves Monthly</label>
														<input type="number" name="m_emp_monthly" id="m_emp_monthly" class="form-control" value="<? //= $monthly ?>" placeholder="Enter No of paid leave Monthly">
													</div>
												</div> -->
												<!-- <div class="col-md-3">
													<div class="form-group">
														<label>No.Of Leaves yearly</label>
														<input type="number" name="m_emp_yearly" id="m_emp_yearly" class="form-control" value="<? //= $yearly ?>" placeholder="Enter No of paid leave Yearly">
													</div>
												</div> -->
												<div class="col-md-3">
													<div class="form-group">
														<label>Password</label>
														<input type="text" name="m_emp_password" id="m_emp_password" class="form-control" placeholder="Enter Password" value="<?= $password ?>">
													</div>

												</div>

											</div>

											<h4>Banking Details</h4>
											<div class="row mb-3">
												<div class="col-md-3">
													<div class="form-group">
														<label>Security Deposit Amount </label>
														<input type="number" name="m_emp_deptamt" id="m_emp_deptamt" class="form-control" placeholder="Enter Deposit Amount" value="<?= $deptamt ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>PDC Cheque Number</label>
														<input type="text" name="m_emp_cheque" id="m_emp_cheque" class="form-control" placeholder="Enter PDC Cheque Number" value="<?= $cheque; ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>PDC Submission Date</label>
														<input type="date" name="m_emp_pdc" id="m_emp_pdc" class="form-control" value="<?= $pdc ?>">
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Bank Name (for PDC)</label>
														<input type="text" name="m_emp_bankname" id="m_emp_bankname" class="form-control" placeholder="Enter Bank Name" value="<?= $bankname ?>">
													</div>
												</div>

												<div class="col-md-3">
													<div class="form-group">
														<label>Bank Account No.</label>
														<input type="text" name="m_emp_accno" id="m_emp_accno" class="form-control" placeholder="Enter Bank Account Number" value="<?= $accno ?>">
													</div>

												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>IFSC Code</label>
														<input type="text" name="m_emp_ifsc" id="m_emp_ifsc" class="form-control" placeholder="Enter IFSC Code" value="<?= $ifsc ?>">
													</div>

												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label>Status <span class="text-danger">*</span></label>
														<select name="m_emp_status" class="form-control">
															<option value="1" <?= $emp_status == '1' ? 'selected' : '' ?>>Active</option>
															<option value="2" <?= $emp_status == '2' ? 'selected' : '' ?>>IN-Active</option>
														</select>
													</div>
												</div>
											</div>

										</div>

									</div>

									<!-- <h3>Salary Mode</h3> -->
									<!-- <div id="repeat_div"></div> -->
									<div class="row">
										<div class="col-md-3">
											<div class="form-layout-submit">
												<button type="submit" id="btn-emp-create" class="btn btn-block btn-info"> Submit</button>
											</div>
										</div>
										<div class="col-md-3">
											<?php if (!empty($id)) { ?>
												<div class="form-layout-submit"><a href="<?php echo site_url('HrDept/employe_list'); ?>" class="btn btn-block btn-danger">Cancel</a>
												<?php } else { ?>
													<div class="form-layout-submit"><a href="<?php echo site_url('HrDept/add_employe'); ?>" class="btn btn-block btn-danger">Reset</a>
													<?php } ?>
													</div>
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
				<!-- /.col -->
			</div>
			<!-- /.row -->

		</div><!-- /.container-fluid -->
	</section>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->view('Includes/footer')  ?>
<?php $this->view('js/js_hr') ?>
<?php $this->view('js/js_custom') ?>

<script>
	/* $(document).ready(function() {
		let incount = $('#rowunt').val();
		// Handle Add Row button click
		$(document).on('click', '#addRowButton', function() {
			$(`#buttondiv${incount}`).empty().html(`<button type="button" class="btn btn-danger removeRowButton" data-id="${incount}" title="Remove">-</button>`);
			incount++;
			var newRow = `<div class="row sbk_delt mb-3 dynamic-row" id="row${incount}">
            <div class="col-md-2">
                <div class="form-group"> 
                    <select name="m_sbreakup_id[]" class="form-control select2 category" required>
                        <?php foreach ($salarybk_value as $dkey) { ?>
                            <option value="<?php echo $dkey->m_dept_id; ?>"><?php echo $dkey->m_dept_name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group"> 
                    <select name="m_amounttype[]" class="form-control amountType">
                        <option value="1">Add On</option>
                        <option value="2">Deduction</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group"> 
                    <input type="number" name="m_amount[]" class="form-control amount" value="0">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group" id="buttondiv${incount}">
					<button type="button" name="addRowButton" id="addRowButton" class="btn btn-success add_more" title="Add More">+</button>
                 </div>
            </div>
        </div>`;

			$("#repeat_div").append(newRow);
			calculateSalary();
		}); */

	/* 		$(document).on('click', '.removeRowButton', function() {
				calculateSalary();
				$(this).closest('.row').remove();
			});

			$(document).on('input blur', '.amount', function() {
				calculateSalary();
			});

			$(document).on('change', '.amountType', function() {
				calculateSalary();
			});

			calculateSalary();

			function calculateSalary() {
				let grossSalary = 0;
				let totalDeductions = 0;

				$('.row.sbk_delt').each(function() {
					let amount = parseFloat($(this).find('.amount').val()) || 0;
					let type = $(this).find('.amountType').val();

					if (type == "1" || type == "2") {
						grossSalary += amount;
					}

					if (type == "2") {
						totalDeductions += amount;
					}
				});

				let actualSalary = grossSalary - totalDeductions;

				$('#m_emp_gross').val(grossSalary.toFixed(2));
				$('#m_emp_salary').val(actualSalary.toFixed(2));
			}

		}); */
</script>