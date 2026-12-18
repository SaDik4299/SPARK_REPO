<?php
session_start();
include'h.php';
?>
<body>
	<?php include 'navbar.php'; ?>
	<h1><center>Spark Reset Password</center></h1>
	<div class="fline">
		<div class="sline">

		</div>
	</div>
	<div style="margin-bottom: 15px; min-height: 450px;">
	<form method="post" action="mdpassword.php" onclick="return fvalidate();">
		<div class="m-3">
			<label for="name" class="form-label">Student ID</label>
			<input type="text" class="form-control" id="sid" name="uname">
		</div>
		<div class="m-3">
			<label for="password" class="form-label">Phone</label>
			<input type="text" class="form-control" id="sphone" name="uphone">
		</div>
		<div class="m-3">
			<label for="password" class="form-label">New password</label>
			<input type="text" class="form-control" id="npassword" name="npassword">
		</div>
		<div class="m-3">
			<button type="submit" name="change" class="btn btn-primary"\>Reset password</button>
		</div>
	</form>
	<div style="margin-left:15px;">
		Not Registered Yet? <a href="mlogin.php">Click here</a><br>
		Login here?<a href="mlogin.php">Click here</a>
	</div>
	</div>
		<?php include'footer.php'; ?>

		<script type="text/javascript" src="sk.js">

		<!-- ✅ Bootstrap 5 CSS -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

		<!-- ✅ Bootstrap 5 Bundle JS (includes Popper, no jQuery required) -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

		<!-- ✅ Your custom JS (must come AFTER Bootstrap if it uses Bootstrap components) -->
		<script type="text/javascript" src="mscript.js"></script>
</body>
</html>