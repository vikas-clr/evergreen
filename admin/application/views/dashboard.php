 <?php $this->view('Includes/header');
	$roll_id = $this->session->userdata('roll_id');
	$user_type = $this->session->userdata('user_type');
	?>
 <style>
 	.small-box {
 		margin-bottom: 0px;
 	}
 </style>
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
 	<!-- Content Header (Page header) -->
 	<div class="content-header">
 		<div class="container-fluid">
 			<div class="row mb-2">
 				<div class="col-sm-6">
 					<!-- <h1 class="m-0">Dashboard</h1> -->
 				</div><!-- /.col -->
 				<div class="col-sm-6">
 					<ol class="breadcrumb float-sm-right">
 						<!-- <li class="breadcrumb-item"><a href="#">Home</a></li> -->
 						<!-- <li class="breadcrumb-item active">Dashboard v1</li> -->
 					</ol>
 				</div><!-- /.col -->
 			</div><!-- /.row -->
 		</div><!-- /.container-fluid -->
 	</div>
 	<!-- /.content-header -->

 	<!-- Main content -->
 	<section class="content">
 		<div class="container-fluid">
 			<div class="row mb-3">
 				<?php if ($user_type == 1 || $roll_id == 4) { ?>
					<div class="col-4 col-md-2">
						<?php if ($user_type == 1) { ?>
 						<a href="<?= site_url('HrDept/add_employe') ?>" class="btn btn-sm btn-info btn-block"><i class="fa fa-plus-circle"></i> Add New Employee</a>
						<?php } ?>
 						<a href="<?= site_url('General/farmer_add') ?>" class="btn btn-sm btn-primary btn-block"><i class="fa fa-plus-circle"></i> Add New Farmer</a>
 						<a href="<?= site_url('Invoice/invoice_add') ?>" class="btn btn-sm btn-success btn-block"><i class="fa fa-plus-circle"></i> Add New Invoice</a>
 					</div>
 					<?php }
					$colors = ['bg-info', 'bg-success', 'bg-warning', 'bg-danger', 'bg-primary', 'bg-secondary'];
					$icons = ['fas fa-users', 'fas fa-briefcase', 'fas fa-industry', 'fas fa-user-tie', 'fas fa-building', 'fas fa-user-cog'];
					if (!empty($alldata) && !empty($alldata->Members)) {
						foreach ($alldata->Members as $i => $mem) {
							$color = $colors[$i % count($colors)];
							$icon = $icons[$i % count($icons)];
						?>
 						<div class="col-4 col-md-2">
 							<div class="small-box <?= $color ?>" onclick="location.href='<?= base_url('HrDept/employe_list?roll=' . $mem->m_dept_id) ?>'">
 								<div class="inner">
 									<h3><?= $mem->emp_count ?></h3>

 									<p><?= $mem->m_dept_name ?></p>
 								</div>
 								<div class="icon">
 									<i class="<?= $icon ?>"></i>
 								</div>
 								<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 							</div>
 						</div>
 					<?php } ?>
 				<?php } ?>
 			</div>
 			<form action="<?= site_url('Welcome') ?>" method="post">
 				<div class="row mb-3" style="align-items: center;">

 					<div class="col-3 col-md-1">
 						<label for="monthIn">Month</label>
 					</div>

 					<div class="col-7 col-md-2">
 						<input type="month" class="form-control" name="for_month" id="monthIn" value="<?= $for_month; ?>" onchange="this.form.submit()">
 					</div>
 					<div class="col-2 col-md-1">
 						<a href="<?php echo site_url('Welcome') ?>" class="btn btn-danger btn-sm"><i class="fa fa-redo"></i></a>
 					</div>
 				</div>
 			</form>
 			<?php if (!empty($alldata) && isset($alldata->Earning->total_sale)) { ?>
 				<div class="row mb-3">
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-primary">
 							<div class="inner">
 								<h3><?= $alldata->Earning->total_sale ?></h3>

 								<p>Total Products Sale</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-secondary">
 							<div class="inner">
 								<h3><?= $alldata->Earning->total_kit_sale ?></h3>

 								<p>Total Kits Sale</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-success">
 							<div class="inner">
 								<h3><?= $alldata->Earning->total_comm_amt ?></h3>

 								<p>Total Earning</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-primary">
 							<div class="inner">
 								<h3><?= $alldata->Earning->monthly_sale ?></h3>

 								<p>Monthly Products Sale</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-secondary">
 							<div class="inner">
 								<h3><?= $alldata->Earning->monthly_kit_sale ?></h3>

 								<p>Monthly Kits Sale</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 					<div class="col-4 col-md-2">
 						<div class="small-box bg-success">
 							<div class="inner">
 								<h3><?= $alldata->Earning->monthly_comm_amt ?></h3>

 								<p>Monthly Earning</p>
 							</div>
 							<div class="icon">
 								<i class="fas fa-briefcase"></i>
 							</div>
 							<!-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> -->
 						</div>
 					</div>
 				</div>
 			<?php } ?>
 			<div class="row mb-3">
 				<?php if (!empty($alldata->product_chart_data)) {
						echo '<div class="col-md-4 card p-3">
						<h4>Total Product Wise Sale</h4>
 								<canvas id="productPieChart"></canvas>
 							</div>';
					}
					if (!empty($alldata->monthly_product_chart_data)) {
						echo '<div class="col-md-4 card p-3">
						<h4>Monthly Product Wise Sale</h4>
 								<canvas id="productmonthlyPieChart"></canvas>
 							</div>';
					}
					if ($user_type == 1 && !empty($alldata->product_stock_labels)) {
						echo '<div class="col-md-4 card p-3">
						<h4>Product Available Stock</h4>
 								<canvas id="stockDonutChart"></canvas>
 							</div>';
					} ?>
 			</div>
 			<!-- /.row -->
 			<!-- Main row -->

 			<!-- /.row (main row) -->
 		</div><!-- /.container-fluid -->
 	</section>
 	<!-- /.content -->
 </div>
 <!-- /.content-wrapper -->

 <?php $this->view('Includes/footer') ?>

 <?php $this->view('js/js_custom') ?>

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
 <script>
 	const ctx = document.getElementById('productPieChart').getContext('2d');
 	const productPieChart = new Chart(ctx, {
 		type: 'pie',
 		data: {
 			labels: <?php echo $alldata->product_chart_labels; ?>,
 			datasets: [{
 				label: 'Total Product Sales',
 				data: <?php echo $alldata->product_chart_data; ?>,
 				backgroundColor: [
 					'#FF6384', '#36A2EB', '#FFCE56',
 					'#4BC0C0', '#9966FF', '#FF9F40',
 					'#66ff66', '#cc99ff', '#ff6666'
 				],
 				borderWidth: 1
 			}]
 		},
 		options: {
 			responsive: true,
 			plugins: {
 				datalabels: {
 					color: '#000',
 					font: {
 						weight: 'bold',
 						size: 14
 					},
 					formatter: (value) => value // Just show the value
 				}
 			}
 		},
 		plugins: [ChartDataLabels]
 	});

 	const mctx = document.getElementById('productmonthlyPieChart').getContext('2d');
 	const productmonthlyPieChart = new Chart(mctx, {
 		type: 'pie',
 		data: {
 			labels: <?php echo $alldata->monthly_product_chart_labels; ?>,
 			datasets: [{
 				label: 'Monthly Product Sales',
 				data: <?php echo $alldata->monthly_product_chart_data; ?>,
 				backgroundColor: [
 					'#FF6384', '#36A2EB', '#FFCE56',
 					'#4BC0C0', '#9966FF', '#FF9F40',
 					'#66ff66', '#cc99ff', '#ff6666'
 				],
 				borderWidth: 1
 			}]
 		},
 		options: {
 			responsive: true,
 			plugins: {
 				datalabels: {
 					color: '#000',
 					font: {
 						weight: 'bold',
 						size: 14
 					},
 					formatter: (value) => value // Just show the value
 				}
 			}
 		},
 		plugins: [ChartDataLabels]
 	});

	<?php if ($user_type == 1 && !empty($alldata->product_stock_labels)) { ?>
 	const productstock = document.getElementById('stockDonutChart').getContext('2d');

 	const stockDonutChart = new Chart(productstock, {
 		type: 'doughnut', // changed from 'pie' to 'doughnut'
 		data: {
 			labels: <?php echo $alldata->product_stock_labels; ?>,
 			datasets: [{
 				label: 'Product Stock Available',
 				data: <?php echo $alldata->product_stock_data; ?>,
 				backgroundColor: [
 					'#FF6384', '#36A2EB', '#FFCE56',
 					'#4BC0C0', '#9966FF', '#FF9F40',
 					'#66ff66', '#cc99ff', '#ff6666'
 				],
 				borderWidth: 1
 			}]
 		},
 		options: {
 			responsive: true,
 			plugins: {
 				datalabels: {
 					color: '#000',
 					font: {
 						weight: 'bold',
 						size: 14
 					},
 					formatter: (value) => value // Just show the value
 				}
 			}
 		},
 		plugins: [ChartDataLabels] // enable datalabels plugin
 	});
	<?php } ?>
 </script>
