
<?php
session_start();
include 'mdb.php';
include 'h.php';

if (!isset($_SESSION['sid']) || !isset($_SESSION['stype']) || $_SESSION['stype'] != 'faculty') {
    header("Location: mlogin.php");
    exit();
}

// Check faculty login
if (!isset($_SESSION['stype']) || $_SESSION['stype'] != 'faculty') {
    header('Location: mlogin.php');
    exit();
}

// Get student ID
if (!isset($_GET['s'])) {
    die("Student ID not found");
}

$sid = mysqli_real_escape_string($con, $_GET['s']);

// Fetch student details
$sql = "SELECT `sid`, `sname` FROM `students` WHERE `sid`='$sid'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Student not found");
}

$row = mysqli_fetch_assoc($result);
$sname = $row['sname'];

$message = "";

// Save marks
if (isset($_POST['save'])) {

    $mid1 = $_POST['mid1'];
    $mid2 = $_POST['mid2'];
    $mid3 = $_POST['mid3'];
    $sem = $_POST['sem'];

    if (
        !is_numeric($mid1) || !is_numeric($mid2) ||
        !is_numeric($mid3) || !is_numeric($sem) ||
        $mid1 < 0 || $mid1 > 20 ||
        $mid2 < 0 || $mid2 > 20 ||
        $mid3 < 0 || $mid3 > 20 ||
        $sem < 0 || $sem > 60
    ) {
        $message = "Please enter valid marks.";
    } else {

        // Calculate best two mids
        $mids = [(float)$mid1, (float)$mid2, (float)$mid3];
        rsort($mids);

        $total = $mids[0] + $mids[1] + (float)$sem;
        
        // Calculate grade
if ($total >= 90) {
    $grade = "EX";
}
elseif ($total >= 80) {
    $grade = "A";
}
elseif ($total >= 70) {
    $grade = "B";
}
elseif ($total >= 60) {
    $grade = "C";
}
elseif ($total >= 50) {
    $grade = "D";
}
elseif ($total >= 40) {
    $grade = "E";
}
else {
    $grade = "F";
}

        // Check whether marks already exist
        $check = "SELECT `sid` FROM `marks` WHERE `sid`='$sid'";
        $checkResult = mysqli_query($con, $check);

        if (mysqli_num_rows($checkResult) > 0) {

            $sql = "UPDATE `marks` SET
                    `sname`='$sname',
                    `mid1`='$mid1',
                    `mid2`='$mid2',
                    `mid3`='$mid3',
                    `sem`='$sem',
                    `grade`='$grade'
                    WHERE `sid`='$sid'";

        } else {

            $sql = "INSERT INTO `marks`
        			(`sid`,`sname`,`mid1`,`mid2`,`mid3`,`sem`,`grade`)
        			VALUES
        			('$sid','$sname','$mid1','$mid2','$mid3','$sem','$grade')";
        }

        if (mysqli_query($con, $sql)) {
            $message = "Marks saved successfully. Total: " . $total . "/100";
        } else {
            $message = "Error: " . mysqli_error($con);
        }
    }
}

// Fetch existing marks
$msql = "SELECT `mid1`,`mid2`,`mid3`,`sem`
         FROM `marks` WHERE `sid`='$sid'";
$mresult = mysqli_query($con, $msql);

$marks = [
    'mid1' => '',
    'mid2' => '',
    'mid3' => '',
    'sem' => ''
];

if (mysqli_num_rows($mresult) > 0) {
    $marks = mysqli_fetch_assoc($mresult);
}
?>

<?php include 'h.php'; ?>
<body>

<?php include 'navbar.php'; ?>

<h1 style="margin-top:80px;">
    <center>Spark Marks Update</center>
</h1>

<div class="fline">
    <div class="sline"></div>
</div>

<div style="margin-bottom:15px">

    <h5 class="text-center">
        Student ID: <?php echo htmlspecialchars($sid); ?><br>
        Name: <?php echo htmlspecialchars($sname); ?>
    </h5>

    <?php if ($message != "") { ?>
        <div class="alert alert-info text-center m-3">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="post" action="">

        <div class="m-3">
            <label class="form-label">MID 1 (Out of 20)</label>
            <input type="number" class="form-control"
                   name="mid1" min="0" max="20" step="0.01"
                   value="<?php echo htmlspecialchars((string)$marks['mid1']); ?>"
                   required>
        </div>

        <div class="m-3">
            <label class="form-label">MID 2 (Out of 20)</label>
            <input type="number" class="form-control"
                   name="mid2" min="0" max="20" step="0.01"
                   value="<?php echo htmlspecialchars((string)$marks['mid2']); ?>"
                   required>
        </div>

        <div class="m-3">
            <label class="form-label">MID 3 (Out of 20)</label>
            <input type="number" class="form-control"
                   name="mid3" min="0" max="20" step="0.01"
                   value="<?php echo htmlspecialchars((string)$marks['mid3']); ?>"
                   required>
        </div>

        <div class="m-3">
            <label class="form-label">Semester (Out of 60)</label>
            <input type="number" class="form-control"
                   name="sem" min="0" max="60" step="0.01"
                   value="<?php echo htmlspecialchars((string)$marks['sem']); ?>"
                   required>
        </div>

        <div class="m-3">
            <button type="submit" name="save" class="btn btn-primary">
                Save Marks
            </button>

            <a href="mfpage.php" class="btn btn-secondary">
                Back
            </a>
        </div>

    </form>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="mscript.js"></script>

</body>
</html>

