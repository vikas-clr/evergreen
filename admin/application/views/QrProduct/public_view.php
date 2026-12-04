<?php
$app_logo = get_settings('m_app_logo');
$benefits = $this->QrProduct_model->benefit_items($product);
$compositions = $this->QrProduct_model->composition_items($product);
$product_image = $this->QrProduct_model->product_image_url($product);
$qr_image = $this->QrProduct_model->qr_image_url($product, 140);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($product->product_name) ?> | Evergreen Bio Crop Science</title>
	<link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
	<style>
		:root {
			--green: #126338;
			--leaf: #6cae37;
			--gold: #f2b705;
			--ink: #1e2d24;
			--muted: #65766b;
			--line: #dfe7df;
		}

		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			font-family: Arial, Helvetica, sans-serif;
			color: var(--ink);
			background: #f5f7f2;
		}

		.page {
			min-height: 100vh;
			padding: 24px 14px;
		}

		.label {
			max-width: 980px;
			margin: 0 auto;
			background: #fff;
			border: 1px solid var(--line);
			border-radius: 8px;
			overflow: hidden;
			box-shadow: 0 12px 32px rgba(20, 42, 28, .12);
		}

		.header {
			display: flex;
			align-items: center;
			gap: 18px;
			padding: 18px 22px;
			background: linear-gradient(90deg, var(--green), #1f7d43);
			color: #fff;
		}

		.header img {
			width: 132px;
			max-height: 72px;
			object-fit: contain;
			background: #fff;
			padding: 6px;
			border-radius: 4px;
		}

		.brand h1 {
			margin: 0;
			font-size: 24px;
			line-height: 1.15;
		}

		.brand p {
			margin: 5px 0 0;
			font-size: 13px;
			opacity: .95;
		}

		.hero {
			display: grid;
			grid-template-columns: .85fr 1.15fr .9fr;
			gap: 20px;
			padding: 26px 22px;
			border-bottom: 1px solid var(--line);
		}

		.product-photo {
			width: 100%;
			aspect-ratio: 1 / 1;
			border: 1px solid var(--line);
			border-radius: 8px;
			object-fit: cover;
			background: #f8faf6;
		}

		.photo-placeholder {
			display: grid;
			place-items: center;
			width: 100%;
			aspect-ratio: 1 / 1;
			border: 1px dashed var(--line);
			border-radius: 8px;
			color: var(--muted);
			background: #f8faf6;
			text-align: center;
			padding: 14px;
		}

		.product-name {
			margin: 0;
			font-size: 40px;
			line-height: 1;
			color: var(--green);
			text-transform: uppercase;
		}

		.type {
			display: inline-block;
			margin-bottom: 10px;
			padding: 5px 10px;
			border-radius: 4px;
			background: #eaf5e7;
			color: var(--green);
			font-weight: 700;
			font-size: 13px;
			text-transform: uppercase;
		}

		.composition {
			margin: 14px 0 0;
			font-size: 18px;
			color: var(--muted);
			line-height: 1.45;
		}

		.meta-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}

		.meta {
			border: 1px solid var(--line);
			border-radius: 6px;
			padding: 11px;
			background: #fbfcfa;
		}

		.meta small {
			display: block;
			color: var(--muted);
			font-size: 12px;
			text-transform: uppercase;
			font-weight: 700;
		}

		.meta strong {
			display: block;
			margin-top: 4px;
			font-size: 17px;
		}

		.content {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
			padding: 22px;
		}

		.panel {
			border: 1px solid var(--line);
			border-radius: 8px;
			padding: 18px;
			background: #fff;
		}

		.panel h2 {
			margin: 0 0 14px;
			font-size: 18px;
			color: var(--green);
			text-transform: uppercase;
		}

		.panel p {
			margin: 0;
			line-height: 1.55;
		}

		.benefits {
			margin: 0;
			padding-left: 19px;
		}

		.benefits li {
			margin-bottom: 8px;
			line-height: 1.45;
		}

		.footer {
			padding: 18px 22px;
			background: #f8faf6;
			border-top: 1px solid var(--line);
			display: flex;
			justify-content: space-between;
			gap: 16px;
			align-items: center;
			color: var(--muted);
			font-size: 13px;
		}

		.composition-table {
			width: 100%;
			border-collapse: collapse;
		}

		.composition-table th,
		.composition-table td {
			padding: 10px;
			border: 1px solid var(--line);
			text-align: left;
			vertical-align: top;
		}

		.composition-table th {
			background: #eaf5e7;
			color: var(--green);
			font-size: 13px;
			text-transform: uppercase;
		}

		.qr-card {
			display: flex;
			align-items: center;
			gap: 12px;
			margin-top: 16px;
			padding: 12px;
			border: 1px solid var(--line);
			border-radius: 8px;
			background: #fbfcfa;
		}

		.qr-card img {
			width: 82px;
			height: 82px;
		}

		.qr-card span {
			font-size: 12px;
			color: var(--muted);
			word-break: break-all;
		}

		.footer strong {
			color: var(--green);
		}

		@media (max-width: 760px) {
			.header,
			.footer {
				display: block;
				text-align: center;
			}

			.header img {
				margin-bottom: 12px;
			}

			.hero,
			.content {
				grid-template-columns: 1fr;
			}

			.product-name {
				font-size: 32px;
			}
		}
	</style>
</head>

<body>
	<main class="page">
		<article class="label">
			<header class="header">
				<?php if (!empty($app_logo)) { ?>
					<img src="<?= base_url('uploads/user/' . $app_logo) ?>" alt="Evergreen Bio Crop Science">
				<?php } ?>
				<div class="brand">
					<h1>Evergreen Bio Crop Science</h1>
					<p>MFG. &amp; MKT. BY - <?= html_escape($product->manufacturer_address) ?></p>
				</div>
			</header>

			<section class="hero">
				<div>
					<?php if (!empty($product_image)) { ?>
						<img class="product-photo" src="<?= html_escape($product_image) ?>" alt="<?= html_escape($product->product_name) ?>">
					<?php } else { ?>
						<div class="photo-placeholder">Product Image</div>
					<?php } ?>
				</div>
				<div>
					<span class="type"><?= html_escape($product->product_type) ?></span>
					<h2 class="product-name"><?= html_escape($product->product_name) ?></h2>
					<p class="composition"><?= nl2br(html_escape($product->product_composition)) ?></p>
					<div class="qr-card">
						<img src="<?= html_escape($qr_image) ?>" alt="Product QR Code">
						<span><?= html_escape($qr_url) ?></span>
					</div>
				</div>
				<div class="meta-grid">
					<div class="meta">
						<small>Expiry Date</small>
						<strong><?= !empty($product->expiry_date) ? date('d-m-Y', strtotime($product->expiry_date)) : 'N/A' ?></strong>
					</div>
				</div>
			</section>

			<section class="content">
				<div class="panel">
					<h2>Crop & Dose</h2>
					<p><strong>Name of crop:</strong> <?= !empty($product->crop_name) ? html_escape($product->crop_name) : 'As per product label' ?></p>
					<p style="margin-top:10px;"><strong>Dose:</strong> <?= !empty($product->dose) ? nl2br(html_escape($product->dose)) : 'As per product label' ?></p>
				</div>
				<div class="panel">
					<h2>Benefits</h2>
					<?php if (!empty($benefits)) { ?>
						<ul class="benefits">
							<?php foreach ($benefits as $benefit) { ?>
								<li><?= html_escape($benefit) ?></li>
							<?php } ?>
						</ul>
					<?php } else { ?>
						<p>As per product label.</p>
					<?php } ?>
				</div>
				<div class="panel" style="grid-column: 1 / -1;">
					<h2>Composition</h2>
					<?php if (!empty($compositions)) { ?>
						<table class="composition-table">
							<thead>
								<tr>
									<th>Composition</th>
									<th>Value</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($compositions as $composition) { ?>
									<tr>
										<td><?= html_escape($composition['label']) ?></td>
										<td><?= !empty($composition['value']) ? html_escape($composition['value']) : '-' ?></td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					<?php } else { ?>
						<p>As per product label.</p>
					<?php } ?>
				</div>
			</section>

			<footer class="footer">
				<div><strong>Verified QR Product</strong> - Dynamic product and batch information</div>
				<div><?= html_escape($qr_url) ?></div>
			</footer>
		</article>
	</main>
</body>

</html>
