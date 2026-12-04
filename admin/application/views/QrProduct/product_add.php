<?php $this->view('Includes/header') ?>
<?php
if (!empty($edit_value)) {
	$id = $edit_value->qr_product_id;
	$product_type = $edit_value->product_type;
	$product_name = $edit_value->product_name;
	$product_image = $edit_value->product_image;
	$product_composition = $edit_value->product_composition;
	$batch_no = $edit_value->batch_no;
	$manufacturing_date = $edit_value->manufacturing_date;
	$expiry_date = $edit_value->expiry_date;
	$crop_name = $edit_value->crop_name;
	$dose = $edit_value->dose;
	$benefits = $edit_value->benefits;
	$manufacturer_address = $edit_value->manufacturer_address;
	$label_pdf_page = $edit_value->label_pdf_page;
	$status = $edit_value->status;
	$composition_items = $this->QrProduct_model->composition_items($edit_value);
	$benefit_items = $this->QrProduct_model->benefit_items($edit_value);
} else {
	$id = '';
	$product_type = 'Bio Stimulant';
	$product_name = '';
	$product_image = '';
	$product_composition = '';
	$batch_no = '';
	$manufacturing_date = '';
	$expiry_date = '';
	$crop_name = '';
	$dose = '';
	$benefits = '';
	$manufacturer_address = 'Near Fataka Badi, Borai Road, Village Borai, Dist - Durg (C.G) 491001';
	$label_pdf_page = '';
	$status = 1;
	$composition_items = array(array('label' => '', 'value' => ''));
	$benefit_items = array('');
}
?>

<div class="content-wrapper">
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-8">
					<h3><?= html_escape($pagename) ?></h3>
				</div>
				<div class="col-sm-4 text-right">
					<a href="<?= site_url('QrProduct/product_list') ?>" class="btn btn-sm btn-info">QR Product List</a>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<div class="card">
				<div class="card-body">
					<form method="post" action="<?= site_url('QrProduct/save_product') ?>" enctype="multipart/form-data">
						<input type="hidden" name="qr_product_id" value="<?= html_escape($id) ?>">

						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Type of Product<span class="text-danger">*</span></label>
									<input type="text" name="product_type" value="<?= html_escape($product_type) ?>" required class="form-control">
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Product Name<span class="text-danger">*</span></label>
									<input type="text" name="product_name" value="<?= html_escape($product_name) ?>" required class="form-control">
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Batch No.<span class="text-danger">*</span></label>
									<input type="text" name="batch_no" value="<?= html_escape($batch_no) ?>" required class="form-control">
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status</label>
									<select name="status" class="form-control">
										<option value="1" <?= $status == 1 ? 'selected' : '' ?>>Active</option>
										<option value="0" <?= $status == 0 ? 'selected' : '' ?>>In-Active</option>
									</select>
								</div>
							</div>

							<div class="col-sm-6">
								<div class="form-group">
									<label>Product Composition Summary / Label Name</label>
									<textarea name="product_composition" class="form-control" rows="2"><?= html_escape($product_composition) ?></textarea>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Manufacturing Date</label>
									<input type="date" name="manufacturing_date" value="<?= html_escape($manufacturing_date) ?>" class="form-control">
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Expiry Date</label>
									<input type="date" name="expiry_date" value="<?= html_escape($expiry_date) ?>" class="form-control">
								</div>
							</div>

							<div class="col-sm-4">
								<div class="form-group">
									<label>Crop Name</label>
									<input type="text" name="crop_name" value="<?= html_escape($crop_name) ?>" class="form-control">
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Label PDF Page</label>
									<input type="number" name="label_pdf_page" value="<?= html_escape($label_pdf_page) ?>" min="1" class="form-control">
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Manufacturer Address</label>
									<textarea name="manufacturer_address" class="form-control" rows="2"><?= html_escape($manufacturer_address) ?></textarea>
								</div>
							</div>

							<div class="col-sm-4">
								<div class="form-group">
									<label>Product Image</label>
									<input type="file" name="product_image" class="form-control" accept="image/*">
									<?php if (!empty($product_image)) { ?>
										<div class="mt-2">
											<img src="<?= base_url('uploads/qr_products/' . $product_image) ?>" alt="Product Image" style="width:90px;height:90px;object-fit:cover;border:1px solid #ddd;">
										</div>
									<?php } ?>
								</div>
							</div>

							<div class="col-sm-8">
								<div class="form-group">
									<label>Composition Fields</label>
									<div id="composition-items">
										<?php foreach ($composition_items as $item) { ?>
											<div class="row composition-item mb-2">
												<div class="col-sm-7">
													<input type="text" name="composition_label[]" value="<?= html_escape($item['label']) ?>" class="form-control" placeholder="Composition name">
												</div>
												<div class="col-sm-4">
													<input type="text" name="composition_value[]" value="<?= html_escape($item['value']) ?>" class="form-control" placeholder="Value, e.g. 6%">
												</div>
												<div class="col-sm-1">
													<button type="button" class="btn btn-danger btn-block remove-line"><i class="fa fa-times"></i></button>
												</div>
											</div>
										<?php } ?>
									</div>
									<button type="button" id="add-composition" class="btn btn-sm btn-secondary"><i class="fa fa-plus"></i> Add Composition</button>
								</div>
							</div>

							<div class="col-sm-6">
								<div class="form-group">
									<label>Dose</label>
									<textarea name="dose" class="form-control" rows="4"><?= html_escape($dose) ?></textarea>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<label>Benefits</label>
									<div id="benefit-items">
										<?php foreach ($benefit_items as $benefit) { ?>
											<div class="input-group benefit-item mb-2">
												<input type="text" name="benefit_items[]" value="<?= html_escape($benefit) ?>" class="form-control" placeholder="Benefit line item">
												<div class="input-group-append">
													<button type="button" class="btn btn-danger remove-line"><i class="fa fa-times"></i></button>
												</div>
											</div>
										<?php } ?>
									</div>
									<button type="button" id="add-benefit" class="btn btn-sm btn-secondary"><i class="fa fa-plus"></i> Add Benefit</button>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<button type="submit" class="btn btn-block btn-info">Submit</button>
							</div>
							<div class="col-md-3">
								<a href="<?= site_url('QrProduct/product_list') ?>" class="btn btn-block btn-danger">Cancel</a>
							</div>
							<?php if (!empty($edit_value)) { ?>
								<div class="col-md-3">
									<a href="<?= html_escape($this->QrProduct_model->qr_url($edit_value)) ?>" target="_blank" class="btn btn-block btn-secondary">Open Public Page</a>
								</div>
							<?php } ?>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
</div>

<?php $this->view('Includes/footer') ?>
<?php $this->view('js/js_custom') ?>

<script>
	function compositionRow(label = "", value = "") {
		return `<div class="row composition-item mb-2">
			<div class="col-sm-7">
				<input type="text" name="composition_label[]" value="${label}" class="form-control" placeholder="Composition name">
			</div>
			<div class="col-sm-4">
				<input type="text" name="composition_value[]" value="${value}" class="form-control" placeholder="Value, e.g. 6%">
			</div>
			<div class="col-sm-1">
				<button type="button" class="btn btn-danger btn-block remove-line"><i class="fa fa-times"></i></button>
			</div>
		</div>`;
	}

	function benefitRow(value = "") {
		return `<div class="input-group benefit-item mb-2">
			<input type="text" name="benefit_items[]" value="${value}" class="form-control" placeholder="Benefit line item">
			<div class="input-group-append">
				<button type="button" class="btn btn-danger remove-line"><i class="fa fa-times"></i></button>
			</div>
		</div>`;
	}

	$("#add-composition").on("click", function() {
		$("#composition-items").append(compositionRow());
	});

	$("#add-benefit").on("click", function() {
		$("#benefit-items").append(benefitRow());
	});

	$(document).on("click", ".remove-line", function() {
		const group = $(this).closest(".composition-item, .benefit-item");
		const parent = group.parent();
		if (parent.children().length > 1) {
			group.remove();
		} else {
			group.find("input").val("");
		}
	});
</script>
