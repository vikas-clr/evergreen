<?php $this->view('Includes/header') ?>

<?php $roll_id = $this->session->userdata('roll_id');
$logged_user_type = $this->session->userdata('user_type'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h3><?= $pagename ?></h3>
				</div>
			</div>
		</div><!-- /.container-fluid -->
	</section>

	<!-- Main content -->
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-8">
					<div class="card">
						<!-- /.card-header -->
						<div class="card-body">
							<table id="commission_tbl" class="table table-bordered datatable">
								<thead>
									<tr>
										<th style="width: 5%">#</th>
										<th>Rank Name</th>
										<th>Sale Qty</th>
										<th>Comm Amount</th>
										<th>Is Salary</th>
										<th>Start Date</th>
										<th>Status</th>
										<th style="width: 15%">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									if (!empty($all_value)) {
										foreach ($all_value as $value) {
											$edit_link = site_url('HrDept/commission_list?id=') . $value->m_comm_id;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php echo $value->rank_name; ?></td>
												<td><?php echo $value->m_comm_salefrom .'-'. $value->m_comm_saleto; ?></td>
												<td><?php echo $value->m_comm_amt; ?></td>
												<td><?php echo $value->m_comm_issalary == 1?'Yes':'No'; ?></td>
												<td><?php echo date('d-m-Y',strtotime($value->m_comm_date)); ?></td>
												<td>
													<?php
													if (!empty($value->m_comm_status == 1)) {
													?>
														<a class="btn btn-success btn-sm" title="Active" data-toggle="Active">Active</a>
													<?php
													} else {
													?>
														<a class="btn btn-danger btn-sm" title="In-Active" data-toggle="In-Active">In-Active</a>
													<?php
													}
													?>
												</td>
												<td title="Action" style="white-space: nowrap;">
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'CMSN', 'Edit')) { ?>
														<a href="<?php echo $edit_link; ?>" class="btn btn-success btn-sm" title="Edit" data-toggle="tooltip"><i class="fa fa-edit"></i></a>
													<?PHP } ?>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'CMSN', 'Delete')) { ?>
														<button class="btn btn-danger btn-sm delete-commission" data-value="<?php echo $value->m_comm_id; ?>" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
													<?PHP } ?>
												</td>
											</tr>
									<?php
											$i++;
										}
									}

									?>
								</tbody>
							</table>
						</div>
						<!-- /.card-body -->

					</div>

				</div>
				<!-- /.col -->
				<?php $fild = !empty($id) ? "Edit" : "Add";
				if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'CMSN', $fild)) { ?>
					<div class="col-md-4">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><?php if (!empty($id)) {
															echo 'Edit Value';
														} else {
															echo 'Add New';
														} ?></h3>
							</div>
							<!-- /.card-header -->
							<div class="card-body">
								<form method="post" action="#" id="frm-add-commission">
									<?php if (!empty($edit_value)) {
										$comm_id = $edit_value->m_comm_id;
										$comm_rank = $edit_value->m_comm_rank;
										$comm_salefrom = $edit_value->m_comm_salefrom;
										$comm_saleto = $edit_value->m_comm_saleto;
										$comm_amt = $edit_value->m_comm_amt;
										$comm_issalary = $edit_value->m_comm_issalary;
										$comm_date = $edit_value->m_comm_date;
										$comm_status = $edit_value->m_comm_status;
									} else {
										$comm_id = '';
										$comm_rank = '';
										$comm_salefrom = '';
										$comm_saleto = '';
										$comm_amt = '';
										$comm_issalary = '';
										$comm_date = '';
										$comm_status = 1;
									} ?>

									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<input type="hidden" name="m_comm_id" id="m_comm_id" value="<?= $id ?>">
												<label>Rank <span class="text-danger">*</span></label>
												<select name="m_comm_rank" id="m_comm_rank" class="form-control select2" required>
													<?php if (!empty($rank_value)) {
														foreach ($rank_value as $key) {
															if ($comm_rank == $key->m_dept_id) {
																$op = 'selected';
															} else {
																$op = '';
															}
															echo '<option value="' . $key->m_dept_id . '" ' . $op . '>' . $key->m_dept_name . '</option>';
														}
													} ?>

												</select>
											</div>
										</div>
									</div>
									<label>Sale Qty Range <span class="text-danger">*</span></label>
									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<input type="number" name="m_comm_salefrom" id="m_comm_salefrom" class="form-control" placeholder="Enter Quantity From" required="" value="<?= $comm_salefrom ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<input type="number" name="m_comm_saleto" id="m_comm_saleto" class="form-control" placeholder="Enter Quantity to" required="" value="<?= $comm_saleto ?>">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Incentive Amount <span class="text-danger">*</span></label>
												<input type="number" name="m_comm_amt" id="m_comm_amt" class="form-control" placeholder="Enter Incentive Amount" required="" value="<?= $comm_amt ?>">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Impliment From <span class="text-danger">*</span></label>
												<input type="date" name="m_comm_date" id="m_comm_date" class="form-control" required="" value="<?= $comm_date ?>">
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label>Is Salary Include <span class="text-danger">*</span></label>
												<select name="m_comm_issalary" id="m_comm_issalary" class="form-control" required>
													<option value="1" <?php if ($comm_issalary == 1) echo 'selected' ?>>Yes</option>
													<option value="0" <?php if ($comm_issalary == 0) echo 'selected' ?>>No</option>
												</select>
											</div>
										</div>
									
										<div class="col-md-6">
											<div class="form-group">
												<label>Status <span class="text-danger">*</span></label>
												<select name="m_comm_status" id="m_comm_status" class="form-control" title="Select Status">
													<option value="1" <?php if ($comm_status == 1) echo 'selected' ?>>Active</option>
													<option value="0" <?php if ($comm_status == 0) echo 'selected' ?>>In-Active</option>
												</select>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="form-layout-submit">
												<button type="submit" id="btn-add-commission" class="btn btn-block btn-info">Submit</button>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-layout-submit">
												<a href="<?php echo site_url('HrDept/commission_list') ?>" class="btn btn-block btn-danger">Cancel </a>

											</div>
										</div>
									</div>
								</form>
							</div>
							<!-- /.card-body -->
						</div>
						<!-- /.card -->

					</div>
				<?php } ?>
				<!-- /.col -->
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