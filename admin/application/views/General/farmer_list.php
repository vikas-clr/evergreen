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
				<div class="col-sm-6 text-right">
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'Add')) { ?>
						<a href="<?php echo site_url('General/farmer_add') ?>" class="btn btn-sm btn-info btn-vsm"><i class="fa fa-plus-circle"></i> Add New Farmer</a>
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
							<table id="farmer_tbl" class="table table-bordered datatable">
								<thead>
									<tr>
										<th style="width: 5%">#</th>
										<th>Farmer Name</th>
										<th>Mobile</th>
										<th>Gender</th>
										<th>Village</th>
										<th>Address</th>
										<th>Status</th>
										<th style="width: 15%">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									if (!empty($all_value)) {
										foreach ($all_value as $value) {
											$edit_link = site_url('General/farmer_add?id=') . $value->m_farmer_id;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php echo $value->m_farmer_name; ?></td>
												<td><?php echo $value->m_farmer_mobile; ?></td>
												<td><?php echo $value->m_farmer_gender; ?></td>
												<td><?php echo $value->m_farmer_village; ?></td>
												<td><?php echo $value->m_farmer_address; ?></td>

												<td>
													<?php
													if (!empty($value->m_farmer_status == 1)) {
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
													<button type="button" onclick="farviewdetailmodal('<?= $value->m_farmer_id ?>')" title="View" class="btn btn-info btn-sm "> <i class="fa fa-eye"></i></button>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'Edit')) { ?>
														<a href="<?php echo $edit_link; ?>" class="btn btn-success btn-sm" title="Edit" data-toggle="tooltip"><i class="fa fa-edit"></i></a>
													<?PHP } ?>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'Delete')) { ?>
														<button class="btn btn-danger btn-sm delete-farmer" data-value="<?php echo $value->m_farmer_id; ?>" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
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

			</div>
			<!-- /.row -->

		</div><!-- /.container-fluid -->
	</section>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Modal Structure -->
<div class="modal fade" id="farmer_detail_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Farmer Details</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal Body -->
			<div class="modal-body">
				<h5>Personal Details</h5>
				<div class="row g-4" id="personaldetaildiv">
				</div>
				<hr>
				<h5>Official Details</h5>
				<div class="row g-4" id="officialdtldiv">
				</div>
				
			</div>

			<!-- Modal Footer -->
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
			</div>

		</div>
	</div>
</div>

<?php $this->view('Includes/footer')  ?>
<?php $this->view('js/js_custom') ?>
<?php $this->view('js/js_billing') ?>

<script>
	function farviewdetailmodal(farmerid) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('General/get_farmer_details'); ?>",
			data: {
				farmerid
			},
			dataType: "JSON",
			success: function(data) {
				if (data) {

					$('#personaldetaildiv').html(`
						
								<div class="col-sm-3">
									<strong>Name:</strong> <span id="farname">${data.m_farmer_name || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Father/Husband:</strong> <span id="farname">${data.m_farmer_fname || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Mobile:</strong> <span id="faraltemail">${data.m_farmer_mobile || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Alt Mobile:</strong> <span id="faraltemail">${data.m_farmer_altmobile || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Email:</strong> <span id="farmail">${data.m_farmer_email || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>DOB:</strong> <span id="fardob">${data.m_farmer_dob || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Gender:</strong> <span id="fargen">${data.m_farmer_gender || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Village:</strong> <span id="farvill">${data.m_farmer_village || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Block:</strong> <span id="farblok">${data.m_farmer_block || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>District:</strong> <span id="fardis">${data.city_name || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>State:</strong> <span id="farsts">${data.state_name || 'N/A'}</span>
								</div>
								<div class="col-sm-3">
									<strong>Pincode:</strong> <span id="farpin">${data.m_farmer_pincode || 'N/A'}</span>
								</div>
								
								<div class="col-sm-12">
									<strong>Complete Address:</strong> <span id="faraddress">${data.m_farmer_address || 'N/A'}</span>
								</div>
							
					`);

					$('#officialdtldiv').html(`
						<div class="col-sm-4">
							<strong>Adhar Number :</strong> <span id="faradhr">${data.m_farmer_adhrno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Bank Name :</strong> <span id="farbank">${data.m_farmer_bank || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Bank Account No. :</strong> <span id="faraccno">${data.m_farmer_accno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>IFSC Code. :</strong> <span id="farifsc">${data.m_farmer_ifsc || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Landholding Size :</strong> <span id="farlh">${data.m_farmer_landholding || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Land Survey/Khasra No. :</strong> <span id="farkn">${data.m_farmer_khasra || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Crop Types Cultivated :</strong> <span id="farcrp">${data.crop_name || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Current Season Crop :</strong> <span id="farcrtcrp">${data.curcrop_name || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Insurance Provider :</strong> <span id="farip">${data.m_farmer_inspro || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Insurance Policy No. :</strong> <span id="farinsn">${data.m_farmer_insno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Insurance Expiry Date :</strong> <span id="farinsex">${data.m_farmer_insexp || 'N/A'}</span>
						</div>
						
						<div class="col-sm-4">
							<strong>Status :</strong> <span id="farsts">${data.m_farmer_status == 1?'Active':'In-Active'}</span>
						</div>
					`);

					$('#farmer_detail_modal').modal('show');
				} else {
					swal("Data Not Found! Please Try Again", {
						icon: "error",
						timer: 5000,
					});
				}
			}
		});
	}
</script>