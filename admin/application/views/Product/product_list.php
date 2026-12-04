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
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', 'Add')) { ?>
						<a href="<?php echo site_url('Product/product_add') ?>" class="btn btn-sm btn-info btn-vsm"><i class="fa fa-plus-circle"></i> Add New Product</a>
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
							<table id="product_tbl" class="table table-bordered datatable">
								<thead>
									<tr>
										<th style="width: 5%">#</th>
										<th>Product Name</th>
										<th>SKU/Code</th>
										<th>Category</th>
										<th>Unit</th>
										<th>MRP</th>
										<th>HSN Code</th>
										<th>GST (%)</th>
										<th>Status</th>
										<th style="width: 15%">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									if (!empty($all_value)) {
										foreach ($all_value as $value) {
											$edit_link = site_url('Product/product_add?id=') . $value->m_pro_id;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php echo $value->m_pro_name; ?></td>
												<td><?php echo $value->m_pro_code; ?></td>
												<td><?php echo $value->category_name; ?></td>
												<td><?php echo $value->unit_name; ?></td>
												<td><?php echo $value->m_pro_mrp; ?></td>
												<td><?php echo $value->m_pro_hsn ?></td>
												<td><?php echo $value->m_pro_gst; ?></td>

												<td>
													<?php
													if (!empty($value->m_pro_status == 1)) {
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
													<button type="button" onclick="productviewdetailmodal('<?= $value->m_pro_id ?>')" title="View" class="btn btn-info btn-sm "> <i class="fa fa-eye"></i></button>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', 'Edit')) { ?>
														<a href="<?php echo $edit_link; ?>" class="btn btn-success btn-sm" title="Edit" data-toggle="tooltip"><i class="fa fa-edit"></i></a>
													<?PHP } ?>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', 'Delete')) { ?>
														<button class="btn btn-danger btn-sm delete-product" data-value="<?php echo $value->m_pro_id; ?>" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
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
<div class="modal fade" id="product_detail_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Product Details</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal Body -->
			<div class="modal-body">

				<div class="row g-4" id="personaldetaildiv">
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
<?php $this->view('js/js_hr') ?>

<script>
	function productviewdetailmodal(productid) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('Product/get_product_details'); ?>",
			data: {
				productid
			},
			dataType: "JSON",
			success: function(data) {
				if (data) {

					$('#personaldetaildiv').html(`
						<div class="col-sm-3">
							<img class="w-100" src="<?= base_url('uploads/productimg/'); ?>${data.m_pro_pic || 'default.png'}" alt="Product Image">
						</div>
						<div class="col-sm-9">
							<h5>Basic Details</h5>
							<div class="row">
								<div class="col-sm-4">
									<strong>Name:</strong> <span id="proname">${data.m_pro_name || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>SKU/Code:</strong> <span id="procode">${data.m_pro_code || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Category:</strong> <span id="procat">${data.category_name || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Unit:</strong> <span id="prounit">${data.unit_name || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Product MRP:</strong> <span id="promrp">${data.m_pro_mrp || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Price:</strong> <span id="proprice">${data.m_pro_price || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>HSN Code:</strong> <span id="prohsn">${data.m_pro_hsn || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>GST (%):</strong> <span id="progst">${data.m_pro_gst || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Quantity per Unit:</strong> <span id="proqpu">${data.m_pro_qtypunit || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Field Officer Comm:</strong> <span id="proqpu">${data.m_pro_foc || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Team Monitor Comm:</strong> <span id="proqpu">${data.m_pro_tmc || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Team Leader Comm:</strong> <span id="proqpu">${data.m_pro_tlc || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Zonal Leadger Comm:</strong> <span id="proqpu">${data.m_pro_zoc || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Distribution Point Comm:</strong> <span id="proqpu">${data.m_pro_discom || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Stock Available:</strong> <span id="prostk">${data.m_pro_stock || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Brochure :</strong> ${data.m_pro_brochure != ''?`<a class="btn btn-sm btn-info" id="probrochure" target="_blank" href="<?= base_url('uploads/productimg/'); ?>${data.m_pro_brochure}">View</a>`:`<span>N/A<span>`}
								</div>
								<div class="col-sm-4">
									<strong>Status :</strong> <span id="prosts">${data.m_pro_status == 1?'Active':'In-Active'}</span>
								</div>
								<div class="col-sm-12">
									<strong>Description:</strong> <span id="prodesc">${data.m_pro_desc || 'N/A'}</span>
								</div>
							</div>
						</div>
					`);


					$('#product_detail_modal').modal('show');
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