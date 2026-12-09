<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo (!empty($pagename)) ? $pagename : 'Login'; ?></title>

	<!-- Google Font: Source Sans Pro -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
	<!-- icheck bootstrap -->
	<link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
</head>

<body style="background: url('<?php echo base_url('uploads/user/logo42e.jpg'); ?>') no-repeat center center; background-size: cover;" class="hold-transition login-page">

	<div class="login-box">
		<div class="login-logo">
			<?php $app_logo = get_settings('m_app_logo'); ?>
			<img src="<?= base_url('uploads/user/' . $app_logo); ?>" alt="User Image">
		</div>
		<!-- /.login-logo -->
		<div class="container">
			<div class="card">
				<div class="card-body login-card-body">
					<div class="row">
						<div class="col-sm-12">
							<p class="login-box-msg">Sign in</p>
							<form action='<?php echo base_url('Login') ?>' id="formAuthentication" method="post" novalidate>
								<div class="input-group mb-3">
									<input type="text" class="form-control" id="login_email" name="login_email" required value="<?php echo set_value('login_email'); ?>" autofocus placeholder="Email ID or mobile number" aria-label="Email ID or mobile number" autocomplete="username">
									<div class="input-group-append">
										<div class="input-group-text">
											<span class="fas fa-envelope"></span>
										</div>
									</div>
								</div>
								<div class="input-group mb-2">
									<input type="password" class="form-control" required autocomplete="current-password"
										name="login_pass" id="login_pass" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
										aria-describedby="password">
									<div class="input-group-append">
										<div class="input-group-text">
											<span>
												<i class='fa fa-eye input-icon' id="togglePassword" aria-hidden='true'
													data-change0='fa fa-eye' data-change='fa fa-eye-slash' title="Click here"></i>
											</span>
										</div>
									</div>
								</div>
								<div class="row">
									<!-- <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div> -->
									<!-- /.col -->
									<div class="col-4 text-right">
										<button type="submit" id="btn-login" class="btn btn-primary btn-block">Login</button>
									</div>
									<!-- /.col -->
								</div>
								<?php if ($this->session->flashdata('status')) echo $this->session->flashdata('status'); ?>
								<?php if (validation_errors()) { ?><div class="alert alert-danger" role="alert"><?= validation_errors() ?></div><?php } ?>
								<?php if (!empty($login_error)) { ?><div class="alert alert-danger" role="alert"><?= html_escape($login_error) ?></div><?php } ?>
								<div id="login-validation-error" class="alert alert-danger" role="alert" hidden></div>
							</form>
							<p id="error-message"></p>
						</div>
					</div>



					<!-- <p class="mb-1">
        <a href="forgot-password.html">I forgot my password</a>
      </p>
      <p class="mb-0">
        <a href="register.html" class="text-center">Register a new membership</a>
      </p> -->
				</div>
				<!-- /.login-card-body -->
			</div>
		</div>
	</div>
	<!-- /.login-box -->

	<!-- jQuery -->
	<script src="assets/plugins/jquery/jquery.min.js"></script>
	<!-- Bootstrap 4 -->
	<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
	<!-- AdminLTE App -->
	<script src="assets/dist/js/adminlte.min.js"></script>
</body>

</html>


<style>
	#error-message {
		font-size: 14px;
		background-color: #ffe0db;
		border-color: #ffc5bb;
		color: #ff3e1d;
		margin-top: 10px;
		padding: 0px 8px;
		font-weight: bold;
	}

	.alert.alert-danger {
		margin-top: 10px !important;
		font-size: 14px !important;
		padding: 5px !important;
	}
</style>


<script>
	(function () {
		var form = document.getElementById('formAuthentication');
		var identifier = document.getElementById('login_email');
		var password = document.getElementById('login_pass');
		var error = document.getElementById('login-validation-error');
		form.addEventListener('submit', function (event) {
			var value = identifier.value.trim();
			var email = document.createElement('input');
			email.type = 'email';
			email.value = value;
			var message = '';
			if (!value) message = 'Email or mobile number is required.';
			else if (!(/^[0-9]{10}$/.test(value) || (value.indexOf('@') !== -1 && email.validity.valid))) message = 'Enter a valid email address or a 10-digit mobile number.';
			else if (!password.value) message = 'Password is required.';
			if (message) {
				event.preventDefault();
				form.querySelectorAll('.alert-danger:not(#login-validation-error)').forEach(function (alert) { alert.hidden = true; });
				error.textContent = message;
				error.hidden = false;
				(message === 'Password is required.' ? password : identifier).focus();
			} else {
				error.hidden = true;
			}
		});
	})();
	document.getElementById("togglePassword").addEventListener("click", function() {
		var passwordField = document.getElementById("login_pass");
		var icon = this;

		if (passwordField.type === "password") {
			passwordField.type = "text";
			icon.classList.remove("fa-eye");
			icon.classList.add("fa-eye-slash");
		} else {
			passwordField.type = "password";
			icon.classList.remove("fa-eye-slash");
			icon.classList.add("fa-eye");
		}
	});
</script>
