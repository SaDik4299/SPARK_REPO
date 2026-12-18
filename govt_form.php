<?php include'h.php'; ?>
<body>
	<?php include 'navbar.php'; ?>
	<h1 style="margin-top:80px;"><center>Marks System</center></h1>
	<div class="fline">
		<div class="sline">

		</div>
	</div>
	<div style="margin-bottom:15px">
	<form method="post" action="connect_gov_form.php" onsubmit="return gvalidate();">
		<div class="m-3">
			<label for="name" class="form-label">Sid</label>
			<input type="text" class="form-control" id="sid" name="uid" required>
		</div>
		<div class="m-3">
			<label for="name" class="form-label">Name</label>
			<input type="text" class="form-control" id="sname" name="uname" required>
		</div>
		<div class="m-3">
			<label for="mid1" class="form-label">Mid I</label>
			<input type="text" class="form-control" id="mid1" name="umid1" required>
		</div>
		<div class="m-3">
			<label for="mid2" class="form-label">Mid II</label>
			<input type="text" class="form-control" id="mid2" name="umid2" required>
		</div><div class="m-3">
			<label for="mid3" class="form-label">Mid III</label>
			<input type="text" class="form-control" id="mid3" name="umid3" required>
		</div>
		<div class="m-3">
			<label for="sem" class="form-label">Sem Marks</label>
			<input type="text" class="form-control" id="sem" name="usem" required>
		</div>
		<div class="m-3">
			<button type="submit" name="submit" class="btn btn-primary">Submit</button>
		</div>
	</form>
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