<?php $this->view('Includes/header'); ?>

<?php $roll_id = $this->session->userdata('roll_id');
$logged_user_type = $this->session->userdata('user_type'); ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-4">
					<h3><?= $pagename ?></h3>
				</div>
				<div class="col-sm-8">
					<?php if ($logged_user_type == 1 || has_perm($roll_id, 'FNC', 'EMPSLR', 'Filter')) { ?>

						<form method="post" action="<?php echo site_url('HrDept/employe_list') ?>">
							<div class="row">
								<div class="col-sm-4">
									<label class="form-check-label">Reporting Person</label>
									<select name="emp_reporting" id="emp_reporting" class="form-control" onchange="this.form.submit()">
										<option value="">All data</option>
										<?php if (!empty($Remp_list)) {
											foreach ($Remp_list as $key) {
												if ($emp_reporting == $key->m_emp_id) {
													$op = 'selected';
												} else {
													$op = '';
												}
												echo '<option value="' . $key->m_emp_id . '" ' . $op . '>' . $key->m_emp_name . '</option>';
											}
										} ?>

									</select>
								</div>
								<div class="col-sm-4">
									<label class="form-check-label">Roll</label>
									<select name="emp_roll" id="emp_roll" class="form-control" onchange="this.form.submit()">
										<option value="">All Rolls</option>
										<?php if (!empty($rank_value)) {
											foreach ($rank_value as $key) {
												if ($emp_roll == $key->m_dept_id) {
													$op = 'selected';
												} else {
													$op = '';
												}
												echo '<option value="' . $key->m_dept_id . '" ' . $op . '>' . $key->m_dept_name . '</option>';
											}
										} ?>

									</select>
								</div>

								<div class="col-sm-4 mt-4">
									<a href="<?php echo site_url('HrDept/employe_list') ?>" class="btn btn-danger btn-sm"><i class="fa fa-redo"></i></a>
									<?php if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'Add')) {  ?>
										<a href="<?php echo site_url('HrDept/add_employe') ?>" class="btn btn-sm btn-info btn-vsm"><i class="fa fa-plus-circle"></i> Add New</a>
									<?php } ?>
								</div>
							</div>
						</form>
					<?php }
					else if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'Add')) {  ?>
						<a href="<?php echo site_url('HrDept/add_employe') ?>" class="btn btn-sm btn-info btn-vsm"><i class="fa fa-plus-circle"></i> Add New Employee</a>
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
							<table id="employe_tbl" class="table table-bordered datatable  ">
								<thead>
									<tr>
										<th>Sno.</th>
										<th>EmpName</th>
										<th>Mobile No</th>
										<th>DOJ</th>
										<th>Email</th>
										<th>Roll</th>
										<th>Reporting To</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i = 1;
									if (!empty($emp_value)) {
										foreach ($emp_value as $value) {

									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php if ($logged_user_type == 1) { ?><button type="button" class="employee-sales-trigger" data-employee-id="<?= (int)$value->m_emp_id ?>" aria-label="Sales summary for <?= html_escape($value->m_emp_name) ?>"><?= html_escape($value->m_emp_name) ?></button><?php } else { echo html_escape($value->m_emp_name); } ?></td>
												<td><?php echo $value->m_emp_mobile; ?></td>
												<td><?= date('d-m-Y', strtotime($value->m_emp_doj)); ?></td>
												<td><?php echo $value->m_emp_email; ?></td>
												<td><?php echo $value->roll_name; ?></td>
												<td><?php echo $value->reported_to; ?></td>

												<td><?php if ($value->m_emp_status == 1) echo "Active";
													else {
														echo "In-Active";
													} ?></td>

												<td class="wd-30">
													<button type="button" onclick="empviewdetailmodal('<?= $value->m_emp_id ?>')" title="View" class="btn btn-info btn-sm "> <i class="fa fa-eye"></i></button>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'Edit')) { ?>
														<a href="<?php echo base_url('HrDept/add_employe?id=') . $value->m_emp_id; ?>" class="btn btn-info btn-sm" title="Edit" data-toggle="tooltip"><i class="fa fa-edit"></i></a>
													<?php } ?>
													<?php if ($logged_user_type == 1 || has_perm($roll_id, 'HR', 'EMP', 'Delete')) { ?>
														<button class="btn btn-danger btn-sm delete-employe" data-value="<?php echo $value->m_emp_id; ?>" title="Delete" data-toggle="tooltip"><i class="fa fa-trash"></i></button>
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

			</div>
			<!-- /.row -->

		</div><!-- /.container-fluid -->
	</section>
	<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Modal Structure -->
<div class="modal fade" id="employee_detail_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h4 class="modal-title">Employee Details</h4>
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
				<hr>
				<h5>Banking Details</h5>
				<div class="row g-4" id="accountdetaildiv">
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

<?php if ($logged_user_type == 1) { ?>
<style>
	.employee-sales-trigger { background: none; border: 0; padding: 4px 0; color: #17639b; text-align: left; text-decoration: underline; cursor: pointer; }
	.employee-sales-popover { max-width: min(420px, calc(100vw - 24px)); width: 420px; }
	.employee-sales-popover .popover-body { color: #27384b; max-height: min(60vh, 460px); overflow-y: auto; scrollbar-width: none; -ms-overflow-style: none; }
	.employee-sales-popover .popover-body::-webkit-scrollbar { display: none; }
	.employee-sales-metrics { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0; }
	.employee-sales-metrics > div { background: #eef5fa; border-radius: 4px; padding: 8px; flex: 1 1 100px; }
	.employee-sales-metrics strong { display: block; font-size: 16px; }
	.employee-sales-table { width: 100%; }
	.employee-sales-table td, .employee-sales-table th { border-top: 1px solid #e4e9ef; padding: 6px 3px; }
	.employee-sales-table td:nth-child(n+2), .employee-sales-table th:nth-child(n+2) { text-align: right; }
</style>
<script>
$(function () {
	var active = null, closeTimer = null;
	function closeSummary() {
		if (active) { active.attr('aria-expanded', 'false').popover('dispose'); active = null; }
	}
	function openSummary(button) {
		clearTimeout(closeTimer);
		if (active && active[0] === button[0]) return;
		closeSummary();
		active = button;
		button.attr('aria-expanded', 'true').popover({
			container: 'body', placement: 'auto', trigger: 'manual', html: true,
			template: '<div class="popover employee-sales-popover" role="dialog"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>',
			title: 'Team sales', content: '<div class="sales-content" aria-live="polite">Loading…</div>'
		}).popover('show');
		var popover = $('#' + button.attr('aria-describedby'));
		popover.on('mouseenter focusin', function () { clearTimeout(closeTimer); });
		popover.on('mouseleave focusout', function () { if (!button.data('pinned')) closeTimer = setTimeout(closeSummary, 500); });
		$.getJSON(<?= json_encode(site_url('HrDept/employee_sales_summary')) ?>, { id: button.data('employee-id') })
		.done(function (data) {
			if (!active || active[0] !== button[0]) return;
			var body = popover.find('.sales-content').empty();
			var title = $('<strong>').text(button.text());
			var metrics = $('<div class="employee-sales-metrics">');
			var todayKits = $('<div>'), monthKits = $('<div>');
			metrics.append(todayKits, monthKits);
			var heading = $('<strong>').text('Direct reports');
			var table = $('<table class="employee-sales-table"><thead><tr><th>Name</th><th>Today</th><th>Monthly</th></tr></thead><tbody></tbody></table>');
			body.append(title, metrics, heading, table);
			todayKits.append($('<small>').text('Today’s sale'), $('<strong>').text('₹' + Number(data.today_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })));
			monthKits.append($('<small>').text('Monthly sale'), $('<strong>').text('₹' + Number(data.monthly_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })));
			var rows = table.find('tbody');
			data.reports.forEach(function (report) { rows.append($('<tr>').append($('<td>').text(report.name), $('<td>').text('₹' + Number(report.today_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })), $('<td>').text('₹' + Number(report.monthly_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })))); });
			if (!data.reports.length) rows.append($('<tr>').append($('<td colspan="3">').text('No direct reports')));
			button.popover('update');
		}).fail(function () { if (active && active[0] === button[0]) popover.find('.sales-content').text('Unable to load sales. Please try again.'); });
	}
	$(document).on('mouseenter', '.employee-sales-trigger', function () { openSummary($(this)); });
	$(document).on('mouseleave', '.employee-sales-trigger', function () { if (!$(this).data('pinned')) closeTimer = setTimeout(closeSummary, 500); });
	$(document).on('click', '.employee-sales-trigger', function () { var button = $(this); if (active && active[0] === this && button.data('pinned')) { button.data('pinned', false); closeSummary(); } else { if (active) active.data('pinned', false); button.data('pinned', true); openSummary(button); } });
	$(document).on('click', function (event) { if (!$(event.target).closest('.employee-sales-trigger, .employee-sales-popover').length) { if (active) active.data('pinned', false); closeSummary(); } });
	$(document).on('keydown', function (event) { if (event.key === 'Escape') { if (active) active.data('pinned', false); closeSummary(); } });
});
</script>
<?php } ?>

<script>
	function empviewdetailmodal(empid) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('HrDept/get_emp_details'); ?>",
			data: {
				empid
			},
			dataType: "JSON",
			success: function(data) {
				if (data) {

					$('#personaldetaildiv').html(`
						<div class="col-sm-3">
							<img class="w-100" src="<?= base_url('uploads/emp/'); ?>${data.m_emp_pic || 'default.png'}" alt="Employee Profile">
						</div>
						<div class="col-sm-9">
							<div class="row">
								<div class="col-sm-4">
									<strong>Name:</strong> <span id="empname">${data.m_emp_name || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Mobile:</strong> <span id="empaltemail">${data.m_emp_mobile || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Alt Mobile:</strong> <span id="empaltemail">${data.m_emp_altmobile || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>Email:</strong> <span id="empmail">${data.m_emp_email || 'N/A'}</span>
								</div>
								<div class="col-sm-4">
									<strong>DOB:</strong> <span id="empdob">${data.m_emp_dob || 'N/A'}</span>
								</div>
								<div class="col-sm-12">
									<strong>Permanent Address:</strong> <span id="empaddress">${data.m_emp_paddress || 'N/A'}</span>
								</div>
							</div>
						</div>
					`);

					$('#officialdtldiv').html(`
						<div class="col-sm-4">
							<strong>DOJ:</strong> <span id="empdoj">${data.m_emp_doj || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Reporting to:</strong> <span id="empreport">${data.reported_to || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Roll:</strong> <span id="emproll">${data.roll_name || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Salary Mode:</strong> <span id="empsalmod">${data.m_emp_salmode ==1 ? 'CASH':'Bank Account'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Fixed Salary:</strong> <span id="empsal">${data.m_emp_salary || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Total Leave: </strong> <span id="empleave">${data.m_emp_yearly || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Login id :</strong> <span id="emplogin">${data.m_emp_email || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Password :</strong> <span id="emppass">${data.m_emp_password || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Status :</strong> <span id="emppass">${data.m_emp_status == 1?'Active':'In-Active'}</span>
						</div>
					`);

					$('#accountdetaildiv').html(`
						
						<div class="col-sm-4">
							<strong>Adhar Number :</strong> <span id="empadhr">${data.m_emp_adharno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Pan Number :</strong> <span id="emppan">${data.m_emp_panno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Id Proof Document :</strong> ${data.m_emp_docs != ''?`<a class="btn btn-sm btn-info" id="empdocs" target="_blank" href="<?= base_url('uploads/emp/'); ?>${data.m_emp_docs}">View</a>`:`<span>N/A<span>`}
						</div>
						<div class="col-sm-4">
							<strong>Bank Account No. :</strong> <span id="empaccno">${data.m_emp_accno || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>IFSC Code. :</strong> <span id="empifsc">${data.m_emp_ifsc || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Security Deposit Amount :</strong> <span id="empdepamt">${data.m_emp_deptamt || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>PDC Cheque Number :</strong> <span id="empchq">${data.m_emp_cheque || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>PDC Submission Date :</strong> <span id="emppdc">${data.m_emp_pdc || 'N/A'}</span>
						</div>
						<div class="col-sm-4">
							<strong>Bank Name (for PDC) :</strong> <span id="empbank">${data.m_emp_bankname || 'N/A'}</span>
						</div>
										
					`);

					$('#employee_detail_modal').modal('show');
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
