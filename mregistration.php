<?php include'h.php'; ?>
<body>
	<?php include 'navbar.php'; ?>
	<h1 style="margin-top:80px;"><center>Spark Registration</center></h1>
	<div class="fline">
		<div class="sline">

		</div>
	</div>
	<div style="margin-bottom:15px">
	<form method="post" action="mhome.php" onsubmit="return validate();" class="form">
		<div class="m-3">
			<label for="name" class="form-label">Sid</label>
			<input type="text" class="form-control" id="sid" name="uid" required>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">Name</label>
			<input type="text" class="form-control" id="sname" name="uname" required>
		</div>
		<div class="m-3">
			<label for="password" class="form-label">Password</label>
			<input type="password" class="form-control" id="spassword" name="upassword" required>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">email</label>
			<input type="email" class="form-control" name="uemail">
		</div>
		<div class="m-3">
			<label for="name" class="form-label">Phone number</label>
			<input type="text" class="form-control" name="unumber" placeholder="Used for forgot password" id="sphone" required>
		</div>
		<div class="m-3">
			<button type="submit" name="signup" class="btn btn-primary">Sign Up</button>
		</div>
	</form>
	<div style="margin-left:15px;">
		Are you already Registered? <a href="mlogin.php">Click Here</a>
	</div>
	</div>

	<?php include'footer.php'; ?>

		<!-- ✅ Bootstrap 5 CSS -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

		<!-- ✅ Bootstrap 5 Bundle JS (includes Popper, no jQuery required) -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

		<!-- ✅ Your custom JS (must come AFTER Bootstrap if it uses Bootstrap components) -->
		<script type="text/javascript" src="mscript.js"></script>

</body>
</html>