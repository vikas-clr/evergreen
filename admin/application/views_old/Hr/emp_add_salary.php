<?php $this->view('Includes/header'); ?>

<?php $roll_id = $this->session->userdata('roll_id');
	$logged_user_type = $this->session->userdata('user_type');

?>

<style>
	.table td, .table th{
		padding: 0.25rem;
	 }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h3><?= $pagename ?></h3>
				</div>
				<div class="col-sm-6">
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'FNC', 'ASLR', 'Filter')) { ?>
						<form method="post" action="<?php echo site_url('HrDept/emp_add_salary') ?>">
							<div class="row">
								<div class="col-sm-6">
									<label class="form-check-label">Month</label>
									<input type="month" name="from_month" value="<?php echo $from_month; ?>">
								</div>

								<div class="col-sm-4">
									<div class="form-group">
										<button class="btn btn-info" type="submit"><i class="fa fa-search"></i></button>
										<a href="<?php echo site_url('HrDept/emp_add_salary') ?>">
											<button class="btn btn-danger" type="button"><i class="fa fa-rotate"></i></button>
										</a>
										<!-- <button class="btn btn-success" type="submit" name="Excel" value="2">Export</button>  -->
									</div>
								</div>
							</div>
						</form>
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
						<!-- /.card-header -->
						<div class="card-body">
							<?php if ($logged_user_type == 1 || has_perm($roll_id, 'FNC', 'ASLR', 'Add')) { ?>
								<form id="emp_salary_form" method="post">
									<table id="empsly_tbl" class="table table-bordered">
										<thead>
											<tr>
												<th>#</th>
												<th>Employee</th>
												<th>Rank</th>
												<th>Fixed Salary</th>
												<th>Additional Amt</th>
												<th>Kit Sale</th>
												<th>Others Sale</th>
												<th>Retail Margin</th>
												<th>Total Incentive</th>
												<th>Total Salary</th>
												<th>Amount Given</th>
												<th>Payable</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$i = 1;
											if (!empty($emp_att)) {
												foreach ($emp_att as $key => $value) {
													$payable_amt = ($value->total_salary - $value->salary_given);
											?>
													<tr >
														<td><?php echo $i; ?></td>
														<td>
															<?php echo htmlspecialchars($value->m_emp_name); ?>
															<input type="hidden" name="ep_sal_id[]" value="<?= $value->uep_sal_id; ?>">
															<input type="hidden" name="ep_sal_empid[]" value="<?= $value->m_emp_id; ?>">
															<input type="hidden" name="ep_sal_date" value="<?= $from_month; ?>">
														</td>
														<td>
															<?= $value->roll_name; ?>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_fixsal" name="ep_sal_fixsal[]" value="<?= $value->fixed_salary; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_cnvns" name="ep_sal_cnvns[]" value="<?= $value->convenience_amt; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_kitsale" name="ep_sal_kitsale[]" value="<?= $value->kit_sale;  ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_salecount" name="ep_sal_salecount[]" value="<?= $value->other_sale;  ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_comm" name="ep_sal_comm[]" value="<?= $value->total_comm; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_incentive" name="ep_sal_incentive[]" value="<?= $value->total_incentive; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_amount" name="ep_sal_amount[]" value="<?= $value->total_salary; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_given" name="ep_sal_given[]" value="<?= $value->salary_given; ?>" readonly>
														</td>
														<td>
															<input type="number" class="form-control ep_sal_payable" name="ep_sal_payable[]" value="<?= $payable_amt ?>">
														</td>
													</tr>
											<?php
													$i++;
												}
											}
											?>
										</tbody>

									</table>
									<button type="submit" class="btn btn-primary" id="submit_salary">Submit</button>
								</form>
							<?PHP } ?>


						</div>
						<!-- /.card-body -->

					</div>

				</div>

			</div>
			<!-- /.row -->

		</div><!-- /.container-fluid -->
	</section>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->


<?php $this->view('Includes/footer')  ?>
<?php $this->view('js/js_custom') ?>
<?php $this->view('js/js_hr') ?>
