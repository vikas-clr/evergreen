  <!-- Main Sidebar Container -->
  <?php
	$user_id = $this->session->userdata('user_id');
	$user_type = $this->session->userdata('user_type');
	$roll_id = $this->session->userdata('roll_id');
	$app_logo = get_settings('m_app_logo');


	?>
  <style>
  	.user-panel img {
  		height: auto;
  		width: 13.1rem;
  	}
  </style>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
  	<!-- Sidebar -->
  	<div class="sidebar">
  		<!-- Sidebar user panel (optional) -->
  		<div class="user-panel mt-3 pb-3 mb-3">
  			<div class="image">
  				<a href="<?= base_url('Welcome'); ?>" class="d-block">
  					<img src="<?php echo base_url('uploads/user/' . $app_logo); ?>" alt="Evergreen Bio Crop Science">
  				</a>
  			</div>
  		</div>

  		<!-- Sidebar Menu -->
  		<nav class="mt-2">
  			<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

  				<li class="nav-item nav-base">
  					<a class="nav-link" href="<?php echo base_url('Welcome'); ?>">
  						<i class="nav-icon fas fa-tachometer-alt"></i>
  						<p> Dashboard </p>
  					</a>
  				</li>
  				<?php if ($user_type == 1 || has_perm($roll_id, 'INV')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fas fa-box"></i>
  							<p>
  								Billing & Invoices
  								<i class="fas fa-angle-left right"></i>
  							</p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php if ($user_type == 1 || has_perm($roll_id, 'INV', 'INV', 'Add')) { ?>
  								<li class="nav-item">
  									<a href="<?php echo base_url('Invoice/invoice_add'); ?>" class="nav-link">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Add New Invoice </p>
  									</a>
  								</li>
  							<?php }
								if ($user_type == 1 || has_perm($roll_id, 'INV', 'INV', 'List')) { ?>
  								<li class="nav-item">
  									<a href="<?php echo base_url('Invoice/invoice_list'); ?>" class="nav-link">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Invoice_list </p>
  									</a>
  								</li>
  							<?php } ?>

  						</ul>
  					</li>
  					<!-- <?PHP // } if ($user_type == 1 || has_perm($roll_id, 'RPT')) { 
							?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fas fa-box"></i>
  							<p>Report<i class="fas fa-angle-left right"></i></p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php //if ($user_type == 1 || has_perm($roll_id, 'RPT', 'STKRPT', 'List')) { 
								?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php //echo base_url('Report/store_wise_stock'); 
																?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Stock Report</p>
  									</a>
  								</li>
  							<?php //} 
								?>
  						</ul>
  					</li> -->
  				<?php }
					if ($user_type == 1 || has_perm($roll_id, 'HR')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fa fa-user"></i>
  							<p> HR <i class="fas fa-angle-left right"></i> </p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php // if ($user_type == 1 || has_perm($roll_id, 'HR', 'DPT', 'List')) { 
								?>
  							<!-- <li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/department_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Department</p>
  									</a>
  								</li> -->
  							<?PHP //}
								if ($user_type == 1 || has_perm($roll_id, 'HR', 'RKS', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/rank_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Ranks</p>
  									</a>
  								</li>
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'HR', 'CMSN', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/commission_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Incentive</p>
  									</a>
  								</li>

  								<?PHP // }
									//if ($user_type == 1 || has_perm($roll_id, 'HR', 'LVS', 'List')) { 
									?>
  								<!-- 	<li class="nav-item">
  									<a class="nav-link" href="<?php //echo base_url('HrDept/leave_list'); 
																?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Leaves</p>
  									</a>
  								</li> -->
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/employe_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Employees</p>
  									</a>
  								</li>
  								<?PHP // }
									// if ($user_type == 1 || has_perm($roll_id, 'HR', 'HLD', 'List')) { 
									?>
  								<!-- <li class="nav-item">
  									<a class="nav-link" href="<?php //echo base_url('HrDept/holiday_list'); 
																?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Holidays</p>
  									</a>
  								</li> -->
  							<?PHP } ?>
  						</ul>
  					</li>
  				<?PHP }
					if ($user_type == 1 || has_perm($roll_id, 'PDT')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fas fa-box"></i>
  							<p>Product<i class="fas fa-angle-left right"></i>
  							</p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php
								if ($user_type == 1 || has_perm($roll_id, 'PDT', 'PDT', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Product/product_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Product</p>
  									</a>
  								</li>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('QrProduct/product_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>QR Products</p>
  									</a>
  								</li>
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'PDT', 'STK', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Product/stock_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Add Stock</p>
  									</a>
  								</li>
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'PDT', 'CTG', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Product/category_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Category</p>
  									</a>
  								</li>
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'PDT', 'UNT', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Product/unit_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Unit</p>
  									</a>
  								</li>
  							<?PHP }
								if ($user_type == 1 || has_perm($roll_id, 'PDT', 'Crop', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Product/crop_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Crops</p>
  									</a>
  								</li>
  							<?PHP } ?>

  						</ul>
  					</li>

  				<?PHP }
					if ($user_type == 1 || has_perm($roll_id, 'FNC')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent ">
  							<i class="nav-icon fas fa-boxes"></i>
  							<p>Finance<i class="fas fa-angle-left right"></i>
  							</p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php if ($user_type == 1 || has_perm($roll_id, 'FNC', 'ASLR', 'Add')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/emp_add_salary'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Add Salary</p>
  									</a>
  								</li>
  							<?php }
								if ($user_type == 1 || has_perm($roll_id, 'FNC', 'EMPSLR', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/emp_salary_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Employees Salary</p>
  									</a>
  								</li>
  								<?php // }
									// if ($user_type == 1 || has_perm($roll_id, 'FNC', 'EMPAR', 'List')) { 
									?>
  								<!-- <li class="nav-item">
  									<a class="nav-link" href="<?php //echo base_url('Report/emp_attd_report'); 
																?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>EMP Attendance Report</p>
  									</a>
  								</li> -->
  							<?php } ?>
  						</ul>
  					</li>
  				<?php }
					if ($user_type == 1 || has_perm($roll_id, 'GEN')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fas fa-box"></i>
  							<p>
  								General
  								<i class="fas fa-angle-left right"></i>
  							</p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php if ($user_type == 1 || has_perm($roll_id, 'GEN', 'FMR', 'List')) { ?>
  								<li class="nav-item">
  									<a href="<?php echo base_url('General/farmer_list'); ?>" class="nav-link">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Farmer </p>
  									</a>
  								</li>

  							<?PHP } ?>

  						</ul>
  					</li>
  				<?php }
					if ($user_type == 1 || has_perm($roll_id, 'MST')) { ?>
  					<li class="nav-item nav-base">
  						<a href="#" class="nav-link nav-parent">
  							<i class="nav-icon fas fa-database"></i>
  							<p>
  								Master
  								<i class="fas fa-angle-left right"></i>
  							</p>
  						</a>
  						<ul class="nav nav-treeview">
  							<?php if ($user_type == 1 || has_perm($roll_id, 'MST', 'SBRK', 'List')) { ?>
  								<!-- <li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('HrDept/salaryBreakup_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Salary Breakup</p>
  									</a>
  								</li> -->
  							<?php }
								if ($user_type == 1 || has_perm($roll_id, 'MST', 'ST', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Master/state_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>State</p>
  									</a>
  								</li>
  							<?php }
								if ($user_type == 1 || has_perm($roll_id, 'MST', 'CT', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Master/city_list'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>City</p>
  									</a>
  								</li>
  							<?php }
								if ($user_type == 1 || has_perm($roll_id, 'MST', 'PRM', 'List')) { ?>
  								<li class="nav-item">
  									<a class="nav-link" href="<?php echo base_url('Master/rolls_permission'); ?>">
  										<i class="far fa-circle nav-icon"></i>
  										<p>Roles & Permission</p>
  									</a>
  								</li>
  							<?php } ?>

  						</ul>
  					</li>

  				<?php } ?>

  				<li class="nav-item nav-base">
  					<a href="#" class="nav-link nav-parent">
  						<i class="nav-icon fas fa-box"></i>
  						<p>
  							Setting
  							<i class="fas fa-angle-left right"></i>
  						</p>
  					</a>
  					<ul class="nav nav-treeview">
  						<?php if ($user_type == 1) { ?>
  							<li class="nav-item">
  								<a href="<?php echo base_url('Setting/app_setting'); ?>" class="nav-link">
  									<i class="far fa-circle nav-icon"></i>
  									<p>Application Setting</p>
  								</a>
  							</li>
  						<?php } ?>
  						<li class="nav-item">
  							<a href="<?php echo base_url('Setting'); ?>" class="nav-link">
  								<i class="far fa-circle nav-icon"></i>
  								<p>Profile</p>
  							</a>
  						</li>

  						<li class="nav-item">
  							<a href="<?php echo base_url('Logout'); ?>" class="nav-link">
  								<i class="far fa-circle nav-icon"></i>
  								<p>Logout</p>
  							</a>
  						</li>
  					</ul>
  				</li>
  			</ul>
  		</nav>
  		<!-- /.sidebar-menu -->
  	</div>
  	<!-- /.sidebar -->
  </aside>
