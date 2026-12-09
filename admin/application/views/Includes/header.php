<!DOCTYPE html>
<html lang="en">

<head>
	<?php 
	$app_name = get_settings('m_app_name');
	$app_title = get_settings('m_app_title');
	$app_icon = get_settings('m_app_icon');
	$app_logo = get_settings('m_app_logo');
	 ?>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="format-detection" content="telephone=no" />
	<meta name="HandheldFriendly" content="true" />
	<meta name="robots" content="index, follow" />
	<meta http-equiv="Cache-Control" content="no-cache" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />

	<!-- SEO Meta Tags -->
	<meta name="title" content="<?= $app_title ?>" />
	<meta name="keywords"
		content="bio crop science, agriculture technology, evergreen biotech, organic farming solutions, crop protection, seed enhancement, sustainable agriculture, Indian agritech company" />
	<meta name="description"
		content="Evergreen Bio Crop Science specializes in innovative solutions for organic farming, crop protection, and seed enhancement in India, providing sustainable agriculture technologies." />
	<meta name="author" content="Evergreen Bio Crop Science" />
	<meta name="copyright" content="Evergreen Bio Crop Science" />
	<meta name="distribution" content="global" />
	<meta name="revisit-after" content="Daily" />
	<meta name="rating" content="general" />
	<meta name="abstract" content="Evergreen Bio Crop Science - Bio technology and agriculture solutions" />
	<meta name="classification"
		content="Evergreen Bio Crop Science, bio technology, organic farming, crop protection, sustainable agriculture" />
	<meta name="alexa" content="100" />

	<!-- Open Graph Meta Tags (for social sharing) -->
	<meta property="og:locale" content="en_US" />
	<meta property="og:site_name" content="Evergreen Bio Crop Science" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="Evergreen Bio Crop Science" />
	<meta property="og:description"
		content="Evergreen Bio Crop Science specializes in organic farming solutions, crop protection, and sustainable agriculture in India." />
	<meta property="og:image" content="<?php echo base_url('uploads/user/'.$app_icon); ?>" />
	<meta property="og:url" content="https://www.evergreenbioscience.com/" />

	<!-- Twitter Meta Tags -->
	<meta name="twitter:card" content="summary" />
	<meta name="twitter:site" content="https://www.evergreenbioscience.com/" />
	<meta name="twitter:title" content="Evergreen Bio Crop Science" />
	<meta name="twitter:description"
		content="Evergreen Bio Crop Science provides bio technology and agriculture solutions for sustainable farming in India." />
	<meta name="twitter:image" content="<?php echo base_url('uploads/user/'.$app_icon); ?>" />
	<meta name="twitter:url" content="https://www.evergreenbioscience.com/" />
	<title><?= $app_title ?></title>

	<!-- Google Font: Source Sans Pro -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/fontawesome-free/css/all.min.css") ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css") ?>">
	<!-- iCheck -->
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css") ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/dist/css/adminlte.min.css") ?>">
	<!-- overlayScrollbars -->
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css") ?>">
	<!-- datatable -->
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css") ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css") ?>">
	<link rel="stylesheet" href="<?php echo base_url("assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css") ?>">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>
<style>
	.select2-selection.select2-selection--single {
		height: calc(2.25rem + 2px);
	}

	input[type=number]::-webkit-outer-spin-button,
	input[type=number]::-webkit-inner-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	input[type=number] {
		-moz-appearance: textfield;
	}
</style>

<body class="hold-transition sidebar-mini layout-fixed">
	<div class="wrapper">

		<!-- Preloader -->
		<div class="preloader flex-column justify-content-center align-items-center">
			<img class="animation__shake" src="<?php echo base_url('assets/dist/img/loader.png'); ?>" alt="AdminLTELogo" height="100" width="100">
		</div>

		<!-- Navbar -->
		<nav class="main-header navbar navbar-expand navbar-white navbar-light">
			<!-- Left navbar links -->
			<ul class="navbar-nav">
				<li class="nav-item">
					<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
				</li>
				<li class="nav-item d-none d-sm-inline-block">
					<!-- <h3 class="m-0">Dashboard</h3> -->
					<!-- <a href="#" class="nav-link">Dashboard</a> -->
				</li>
				<!-- <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> -->
			</ul>

			<!-- Right navbar links -->
			<ul class="navbar-nav ml-auto">
				<?php if (!empty($log_user_dtl[0])) {
					$header_user = $log_user_dtl[0];
					$header_role = $this->session->userdata('user_type') == 1 ? 'Administrator' : ($header_user->login_role_name ?? '');
				?>
				<li class="nav-item d-flex align-items-center text-right mr-2" aria-label="Signed-in user">
					<span class="small"><strong><?= html_escape($header_user->m_emp_name) ?></strong><?php if ($header_role !== '') { ?><br><?= html_escape($header_role) ?><?php } ?></span>
				</li>
				<?php } ?>
				<!-- Navbar Search -->
				<li class="nav-item">
					<!-- <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a> -->
					<div class="navbar-search-block">
						<form class="form-inline">
							<div class="input-group input-group-sm">
								<input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
								<div class="input-group-append">
									<button class="btn btn-navbar" type="submit">
										<i class="fas fa-search"></i>
									</button>
									<button class="btn btn-navbar" type="button" data-widget="navbar-search">
										<i class="fas fa-times"></i>
									</button>
								</div>
							</div>
						</form>
					</div>
				</li>

				<!-- Messages Dropdown Menu -->

				<!-- 	<button class="btn btn-sm btn-primary" id="clockInBtn" type="button">
					Clock In <i class="fas fa-clock"></i>
				</button>
				<button class="btn btn-sm btn-danger" id="clockOutBtn" type="button" style="display: none;">
					Clock Out <i class="fas fa-clock"></i>
				</button> -->

				<!-- <li class="nav-item dropdown">

					<a class="nav-link" data-toggle="dropdown" href="#">
						<i class="far fa-comments"></i>
						<span class="badge badge-danger navbar-badge">3</span>
					</a>
					<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
						<a href="#" class="dropdown-item">
							<div class="media">
								<img src="<?php //echo base_url(); 
											?>assets/dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
								<div class="media-body">
									<h3 class="dropdown-item-title">
										Brad Diesel
										<span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
									</h3>
									<p class="text-sm">Call me whenever you can...</p>
									<p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
								</div>
							</div>
						</a>
						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
					</div>
				</li> -->
				<!-- Notifications Dropdown Menu -->
				<!-- <li class="nav-item dropdown">
					<a class="nav-link" data-toggle="dropdown" href="#">
						<i class="far fa-bell"></i>
						<span class="badge badge-warning navbar-badge">15</span>
					</a>
					<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
						<span class="dropdown-item dropdown-header">15 Notifications</span>
						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item">
							<i class="fas fa-envelope mr-2"></i> 4 new messages
							<span class="float-right text-muted text-sm">3 mins</span>
						</a>
						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item">
							<i class="fas fa-users mr-2"></i> 8 friend requests
							<span class="float-right text-muted text-sm">12 hours</span>
						</a>
						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item">
							<i class="fas fa-file mr-2"></i> 3 new reports
							<span class="float-right text-muted text-sm">2 days</span>
						</a>
						<div class="dropdown-divider"></div>
						<a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
					</div>
				</li> -->
				<!-- <li class="nav-item">
					<a class="nav-link" data-widget="fullscreen" href="#" role="button">
						<i class="fas fa-expand-arrows-alt"></i>
					</a>
				</li> -->
				<li class="nav-item">
					<a href="<?php echo base_url('Logout'); ?>" class="nav-link"><i class="fas fa-power-off" style="color: red;"> </i></a>
				</li>
			</ul>
		</nav>
		<!-- /.navbar -->
		<?php $this->view('Includes/sidebar') ?>
