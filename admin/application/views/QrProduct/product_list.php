<?php $this->view('Includes/header') ?>
<?php
$roll_id = $this->session->userdata('roll_id');
$logged_user_type = $this->session->userdata('user_type');
?>

<div class="content-wrapper">
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h3><?= html_escape($pagename) ?></h3>
				</div>
				<div class="col-sm-6 text-right">
					<a href="<?= site_url('QrProduct/seed_excel') ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Sync the 18 QR product records from the approved Excel data?')">
						<i class="fa fa-file-import"></i> Seed Excel Data
					</a>
					<a href="<?= site_url('QrProduct/product_add') ?>" class="btn btn-sm btn-info">
						<i class="fa fa-plus-circle"></i> Add QR Product
					</a>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<?php if ($this->session->flashdata('qr_success')) { ?>
				<div class="alert alert-success"><?= html_escape($this->session->flashdata('qr_success')) ?></div>
			<?php } ?>
			<div class="card">
				<div class="card-body">
					<table id="qr_product_tbl" class="table table-bordered datatable">
						<thead>
							<tr>
								<th>#</th>
								<th>Image</th>
								<th>QR</th>
								<th>Product</th>
								<th>Type</th>
								<th>Batch No.</th>
								<th>MFG Date</th>
								<th>EXP Date</th>
								<th>Status</th>
								<th style="width: 18%">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php $i = 1;
							foreach ($all_value as $value) {
								$qr_url = $this->QrProduct_model->qr_url($value);
								$qr_img = $this->QrProduct_model->qr_image_url($value, 120);
								$product_img = $this->QrProduct_model->product_image_url($value);
							?>
								<tr>
									<td><?= $i++ ?></td>
									<td class="text-center">
										<?php if (!empty($product_img)) { ?>
											<img src="<?= html_escape($product_img) ?>" alt="Product Image" style="width:58px;height:58px;object-fit:cover;border:1px solid #ddd;">
										<?php } else { ?>
											<span class="text-muted">N/A</span>
										<?php } ?>
									</td>
									<td class="text-center">
										<img src="<?= html_escape($qr_img) ?>" alt="QR Code" style="width:70px;height:70px;">
									</td>
									<td>
										<strong><?= html_escape($value->product_name) ?></strong><br>
										<small><?= html_escape($value->product_composition) ?></small>
									</td>
									<td><?= html_escape($value->product_type) ?></td>
									<td><?= html_escape($value->batch_no) ?></td>
									<td><?= !empty($value->manufacturing_date) ? date('d-m-Y', strtotime($value->manufacturing_date)) : 'N/A' ?></td>
									<td><?= !empty($value->expiry_date) ? date('d-m-Y', strtotime($value->expiry_date)) : 'N/A' ?></td>
									<td>
										<span class="btn btn-sm <?= $value->status == 1 ? 'btn-success' : 'btn-danger' ?>">
											<?= $value->status == 1 ? 'Active' : 'In-Active' ?>
										</span>
									</td>
									<td style="white-space: nowrap;">
										<a href="<?= html_escape($qr_url) ?>" target="_blank" class="btn btn-info btn-sm" title="Open Public Page"><i class="fa fa-eye"></i></a>
										<a href="<?= html_escape($qr_img) ?>" target="_blank" class="btn btn-secondary btn-sm" title="View QR"><i class="fa fa-qrcode"></i></a>
										<a href="<?= site_url('QrProduct/product_add?id=') . $value->qr_product_id ?>" class="btn btn-success btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
										<button class="btn btn-danger btn-sm delete-qr-product" data-value="<?= $value->qr_product_id ?>" title="Delete"><i class="fa fa-trash"></i></button>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>
</div>

<?php $this->view('Includes/footer') ?>
<?php $this->view('js/js_custom') ?>

<script>
	$("#qr_product_tbl").on("click", ".delete-qr-product", function() {
		const delete_id = $(this).data("value");
		if (!confirm("Delete this QR product?")) {
			return;
		}

		$.ajax({
			type: "POST",
			url: "<?= site_url('QrProduct/delete_product') ?>",
			data: {
				delete_id
			},
			dataType: "JSON",
			success: function(data) {
				if (data.status === "success") {
					location.reload();
				} else {
					swal(data.message || "Some problem occurred", {
						icon: "error",
						timer: 5000
					});
				}
			}
		});
	});
</script>
