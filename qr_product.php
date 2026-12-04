<?php
define('BASEPATH', __DIR__);
defined('ENVIRONMENT') || define('ENVIRONMENT', 'production');
require __DIR__ . '/admin/application/config/database.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$config = $db['default'];
$mysqli = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database']);

if ($mysqli->connect_errno) {
	http_response_code(500);
	echo 'Database connection failed.';
	exit;
}

$mysqli->set_charset('utf8mb4');
$stmt = $mysqli->prepare('SELECT * FROM qr_products WHERE (public_slug = ? OR qr_token = ?) AND status = 1 LIMIT 1');
$stmt->bind_param('ss', $slug, $slug);
$stmt->execute();
$product = $stmt->get_result()->fetch_object();

if (!$product) {
	http_response_code(404);
	echo '<!doctype html><html><head><title>Product Not Found</title><meta name="viewport" content="width=device-width, initial-scale=1"></head><body style="font-family:Arial,sans-serif;background:#f5f7f2;display:grid;place-items:center;min-height:100vh;margin:0;"><div style="background:#fff;border:1px solid #dfe7df;border-radius:8px;max-width:520px;padding:28px;text-align:center;"><h1 style="color:#126338;margin-top:0;">Product Not Found</h1><p>This QR product is not available or the link has expired.</p></div></body></html>';
	exit;
}

function h($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function public_url()
{
	$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
	return $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

function base_path_url($path = '')
{
	$script_dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
	return $script_dir . '/' . ltrim($path, '/');
}

function decode_items($json)
{
	$items = json_decode((string) $json, true);
	return is_array($items) ? $items : array();
}

$benefits = decode_items($product->benefit_items);
if (empty($benefits)) {
	$benefits = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $product->benefits)));
}

$compositions = decode_items($product->composition_items);
if (empty($compositions) && !empty($product->product_composition)) {
	$compositions[] = array('label' => $product->product_composition, 'value' => '');
}

$product_image = '';
if (!empty($product->product_image) && file_exists(__DIR__ . '/admin/uploads/qr_products/' . $product->product_image)) {
	$product_image = base_path_url('admin/uploads/qr_products/' . $product->product_image);
}

$logo = '';
if (file_exists(__DIR__ . '/admin/uploads/user/evergreen_logo.png')) {
	$logo = base_path_url('admin/uploads/user/evergreen_logo.png');
}

$qr_url = public_url();
$qr_image = 'https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=' . rawurlencode($qr_url);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= h($product->product_name) ?> | Evergreen Bio Crop Science</title>
	<style>
		:root { --green:#126338; --ink:#1e2d24; --muted:#65766b; --line:#dfe7df; }
		* { box-sizing:border-box; }
		body { margin:0; font-family:Arial, Helvetica, sans-serif; color:var(--ink); background:#f5f7f2; }
		.page { min-height:100vh; padding:24px 14px; }
		.label { max-width:980px; margin:0 auto; background:#fff; border:1px solid var(--line); border-radius:8px; overflow:hidden; box-shadow:0 12px 32px rgba(20,42,28,.12); }
		.header { display:flex; align-items:center; gap:18px; padding:18px 22px; background:linear-gradient(90deg,var(--green),#1f7d43); color:#fff; }
		.header img { width:132px; max-height:72px; object-fit:contain; background:#fff; padding:6px; border-radius:4px; }
		.brand h1 { margin:0; font-size:24px; line-height:1.15; }
		.brand p { margin:5px 0 0; font-size:13px; opacity:.95; }
		.hero { display:grid; grid-template-columns:.85fr 1.15fr .9fr; gap:20px; padding:26px 22px; border-bottom:1px solid var(--line); }
		.product-photo, .photo-placeholder { width:100%; aspect-ratio:1/1; border:1px solid var(--line); border-radius:8px; background:#f8faf6; }
		.product-photo { object-fit:cover; }
		.photo-placeholder { display:grid; place-items:center; color:var(--muted); text-align:center; padding:14px; border-style:dashed; }
		.type { display:inline-block; margin-bottom:10px; padding:5px 10px; border-radius:4px; background:#eaf5e7; color:var(--green); font-weight:700; font-size:13px; text-transform:uppercase; }
		.product-name { margin:0; font-size:40px; line-height:1; color:var(--green); text-transform:uppercase; }
		.composition { margin:14px 0 0; font-size:18px; color:var(--muted); line-height:1.45; }
		.meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
		.meta { border:1px solid var(--line); border-radius:6px; padding:11px; background:#fbfcfa; }
		.meta small { display:block; color:var(--muted); font-size:12px; text-transform:uppercase; font-weight:700; }
		.meta strong { display:block; margin-top:4px; font-size:17px; }
		.content { display:grid; grid-template-columns:1fr 1fr; gap:20px; padding:22px; }
		.panel { border:1px solid var(--line); border-radius:8px; padding:18px; background:#fff; }
		.panel h2 { margin:0 0 14px; font-size:18px; color:var(--green); text-transform:uppercase; }
		.panel p { margin:0; line-height:1.55; }
		.benefits { margin:0; padding-left:19px; }
		.benefits li { margin-bottom:8px; line-height:1.45; }
		.composition-table { width:100%; border-collapse:collapse; }
		.composition-table th, .composition-table td { padding:10px; border:1px solid var(--line); text-align:left; vertical-align:top; }
		.composition-table th { background:#eaf5e7; color:var(--green); font-size:13px; text-transform:uppercase; }
		.qr-card { display:flex; align-items:center; gap:12px; margin-top:16px; padding:12px; border:1px solid var(--line); border-radius:8px; background:#fbfcfa; }
		.qr-card img { width:82px; height:82px; }
		.qr-card span { font-size:12px; color:var(--muted); word-break:break-all; }
		.footer { padding:18px 22px; background:#f8faf6; border-top:1px solid var(--line); display:flex; justify-content:space-between; gap:16px; align-items:center; color:var(--muted); font-size:13px; }
		.footer strong { color:var(--green); }
		@media (max-width:760px) { .header,.footer{display:block;text-align:center;} .header img{margin-bottom:12px;} .hero,.content{grid-template-columns:1fr;} .product-name{font-size:32px;} }
	</style>
</head>

<body>
	<main class="page">
		<article class="label">
			<header class="header">
				<?php if ($logo) { ?><img src="<?= h($logo) ?>" alt="Evergreen Bio Crop Science"><?php } ?>
				<div class="brand">
					<h1>Evergreen Bio Crop Science</h1>
					<p>MFG. &amp; MKT. BY - <?= h($product->manufacturer_address) ?></p>
				</div>
			</header>
			<section class="hero">
				<div>
					<?php if ($product_image) { ?><img class="product-photo" src="<?= h($product_image) ?>" alt="<?= h($product->product_name) ?>"><?php } else { ?><div class="photo-placeholder">Product Image</div><?php } ?>
				</div>
				<div>
					<span class="type"><?= h($product->product_type) ?></span>
					<h2 class="product-name"><?= h($product->product_name) ?></h2>
					<p class="composition"><?= nl2br(h($product->product_composition)) ?></p>
					<div class="qr-card">
						<img src="<?= h($qr_image) ?>" alt="Product QR Code">
						<span><?= h($qr_url) ?></span>
					</div>
				</div>
				<div class="meta-grid">
					<div class="meta"><small>Expiry Date</small><strong><?= !empty($product->expiry_date) ? date('d-m-Y', strtotime($product->expiry_date)) : 'N/A' ?></strong></div>
				</div>
			</section>
			<section class="content">
				<div class="panel">
					<h2>Crop & Dose</h2>
					<p><strong>Name of crop:</strong> <?= !empty($product->crop_name) ? h($product->crop_name) : 'As per product label' ?></p>
					<p style="margin-top:10px;"><strong>Dose:</strong> <?= !empty($product->dose) ? nl2br(h($product->dose)) : 'As per product label' ?></p>
				</div>
				<div class="panel">
					<h2>Benefits</h2>
					<?php if (!empty($benefits)) { ?>
						<ul class="benefits"><?php foreach ($benefits as $benefit) { ?><li><?= h($benefit) ?></li><?php } ?></ul>
					<?php } else { ?><p>As per product label.</p><?php } ?>
				</div>
				<div class="panel" style="grid-column:1/-1;">
					<h2>Composition</h2>
					<?php if (!empty($compositions)) { ?>
						<table class="composition-table">
							<thead><tr><th>Composition</th><th>Value</th></tr></thead>
							<tbody><?php foreach ($compositions as $composition) { ?><tr><td><?= h(isset($composition['label']) ? $composition['label'] : '') ?></td><td><?= !empty($composition['value']) ? h($composition['value']) : '-' ?></td></tr><?php } ?></tbody>
						</table>
					<?php } else { ?><p>As per product label.</p><?php } ?>
				</div>
			</section>
			<footer class="footer">
				<div><strong>Verified QR Product</strong> - Dynamic product and batch information</div>
				<div><?= h($qr_url) ?></div>
			</footer>
		</article>
	</main>
</body>

</html>
