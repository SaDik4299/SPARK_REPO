<?php
session_start();
include'h.php';
?>
<body>
	<?php include 'navbar.php'; ?>
	<h1><center style="margin-top:100px">Spark Login</center></h1>
	<div class="fline">
		<div class="sline">

		</div>
	</div>
	<div style="margin-bottom:15px; min-height: 450px;">
	<form method="post" action="mlhome.php" onsubmit="return lvalidate();" class="form">
		<div class="m-3">
			<label for="name" class="form-label">Student ID</label>
			<input type="text" class="form-control" id="sid" name="uname" value="<?php 
			if(isset($_COOKIE['uname'])){
			echo $_COOKIE['uname'];
		}?>">
		</div>
		<div class="m-3">
			<label for="password" class="form-label">Password</label>
			<input type="password" class="form-control" id="spassword" name="upassword" value="<?php 
			if(isset($_COOKIE['upassword'])){
			echo $_COOKIE['upassword'];
		}?>">
		</div>
		<div class="m-3 form-check">
			<input type="checkbox" class="form-check-input" name="c">
			<label for="remember me" class="form-label-label">Remember Me</label>
		</div>
		<div class="m-3">
			<button type="submit" name="login" class="btn btn-primary">Login</button>
		</div>
	</form>
	<div style="margin-left:15px;">
		Not Registered Yet? <a href="mregistration.php">Click here</a><br>
		Forgot password?<a href="mforgot.php">Click here</a>
	</div>
</div>
		<?php include'footer.php'; ?>
    <script type="text/javascript" src="sk.js"></script>



		<!-- ✅ Bootstrap 5 CSS -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

		<!-- ✅ Bootstrap 5 Bundle JS (includes Popper, no jQuery required) -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

		<!-- ✅ Your custom JS (must come AFTER Bootstrap if it uses Bootstrap components) -->
		<script type="text/javascript" src="mscript.js"></script>
</body>
</html>