<?php $this->view('Includes/header'); ?>

<?php $logged_user_id = $this->session->userdata('user_design');
$logged_user_type = $this->session->userdata('user_type');
$roll_id = $this->session->userdata('roll_id');
?>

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
							<table id="stock_tbl" class="table table-bordered datatable">
								<thead>
									<tr>
										<th style="width: 5%">#</th>
										<th>Date</th>
										<th>Product Name</th>
										<th>Qty Add</th>
										<th>New Qty</th>
										<th>Remark</th>
										<th style="width: 15%">Action</th>
									</tr>

								</thead>
								<tbody>
									<?php
									$i = 1;
									if (!empty($all_value)) {
										foreach ($all_value as $value) {
											$edit_link = site_url('Product/stock_list?id=') . $value->m_stock_id;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php echo date('d-m-y', strtotime($value->m_stock_addedon)); ?></td>
												<td><?php echo $value->prod_name ?></td>
												<td><?php echo $value->m_stock_qty ?></td>
												<td><?php echo $value->m_stock_newqty ?></td>
												<td><?php echo $value->m_stock_remarks ?></td>

												<td title="Action" style="white-space: nowrap;">
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'STK', 'Edit')) { ?>
														<a href="<?php echo $edit_link; ?>" class="btn btn-success btn-sm" title="Edit" data-toggle="tooltip"><i class="fa fa-edit"></i></a>
													<?php } ?>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'STK',  'Delete')) { ?>
														<button class="btn btn-danger btn-sm delete-stock" data-value="<?php echo $value->m_stock_id; ?>" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
													<?php } ?>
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
				if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'STK', $fild)) { ?>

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
								<form method="post" action="#" id="frm-add-stock">

									<?php if (!empty($edit_value)) {
										$id = $edit_value->m_stock_id;
										$stock_proid = $edit_value->m_stock_proid;
										$stock_qty = $edit_value->m_stock_qty;
										$pre_stock_qty = $edit_value->m_stock_qty;
										$stock_remarks = $edit_value->m_stock_remarks;
									} else {
										$id = '';
										$stock_proid = '';
										$stock_qty = '';
										$pre_stock_qty = 0;
										$stock_remarks = '';
									} ?>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Product<span class="text-danger">*</span></label>
												<input type="hidden" name="m_stock_id" id="m_stock_id" value="<?= $id ?>">
												<select name="m_stock_proid" id="m_stock_proid" required class="form-control" title="Select Product">
													<?php
													if (!empty($prod_value)) {
														foreach ($prod_value as $Vitem) {
                                                            $op = $stock_proid == $Vitem->m_pro_id ? 'selected':'';
													?>
															<option value="<?= $Vitem->m_pro_id ?>" <?= $op ?>><?= $Vitem->m_pro_name ?> - (<?= $Vitem->m_pro_stock ?>)</option>
													<?php
														}
													}
													?>
												</select>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Quantity <span class="text-danger">*</span></label>
												<input type="hidden" name="pre_stock_qty" id="pre_stock_qty" value="<?= $pre_stock_qty ?>">
												<input type="number" name="m_stock_qty" id="m_stock_qty" class="form-control" placeholder="Enter Quantity" required="" value="<?= $stock_qty ?>">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Remark</label>
												<textarea name="m_stock_remarks" id="m_stock_remarks" class="form-control" placeholder="Enter Remark"><?= $stock_remarks ?></textarea>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6">
											<div class="form-layout-submit">
												<button type="submit" id="btn-add-stock" class="btn btn-block btn-info">Submit</button>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-layout-submit">
												<a href="<?php echo site_url('Product/stock_list') ?>" class="btn btn-block btn-danger">Cancel </a>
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