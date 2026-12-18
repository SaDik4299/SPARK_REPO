
<?php
session_start();

// Check whether the student is logged in
if (!isset($_SESSION['sid']) || !isset($_SESSION['stype']) || $_SESSION['stype'] != 'student') {
    header("Location: mlogin.php");
    exit();
}

include 'mdb.php';
include 'h.php';
include 'navbar.php';

// Get the logged-in student's ID
$sid = $_SESSION['sid'];

// Fetch only this student's result
$stmt = mysqli_prepare(
    $con,
    "SELECT sid, sname, mid1, mid2, mid3, sem, grade
     FROM marks
     WHERE sid = ?"
);

if (!$stmt) {
    die("Query preparation failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $sid);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<div class="container mt-5 mb-5" style=" padding-top: 60px;">

    <h2 class="text-center mb-4">My Academic Results</h2>

    <?php if ($row = mysqli_fetch_assoc($result)) {

        // Get the three MID marks
        $mids = [
            (float)$row['mid1'],
            (float)$row['mid2'],
            (float)$row['mid3']
        ];

        // Sort marks in descending order
        rsort($mids);

        // Best two MID marks
        $bestTwo = $mids[0] + $mids[1];

        // Calculate total out of 100
        $total = $bestTwo + (float)$row['sem'];
    ?>

        <div class="card shadow-sm p-4">

            <h4 class="mb-3">Student Details</h4>

            <p>
                <strong>Student ID:</strong>
                <?php echo htmlspecialchars($row['sid']); ?>
            </p>

            <p>
                <strong>Student Name:</strong>
                <?php echo htmlspecialchars($row['sname']); ?>
            </p>

            <hr>

            <h4 class="mb-3">Marks Details</h4>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">

                    <thead class="table-primary">
                        <tr>
                            <th>Examination</th>
                            <th>Marks</th>
                            <th>Maximum Marks</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>MID 1</td>
                            <td><?php echo $row['mid1']; ?></td>
                            <td>20</td>
                        </tr>

                        <tr>
                            <td>MID 2</td>
                            <td><?php echo $row['mid2']; ?></td>
                            <td>20</td>
                        </tr>

                        <tr>
                            <td>MID 3</td>
                            <td><?php echo $row['mid3']; ?></td>
                            <td>20</td>
                        </tr>

                        <tr class="table-info">
                            <td><strong>Best Two MIDs</strong></td>
                            <td><strong><?php echo $bestTwo; ?></strong></td>
                            <td>40</td>
                        </tr>

                        <tr>
                            <td>Semester Examination</td>
                            <td><?php echo $row['sem']; ?></td>
                            <td>60</td>
                        </tr>

                        <tr class="table-success">
                            <td><strong>Total</strong></td>
                            <td colspan="2">
                                <strong><?php echo $total; ?> / 100</strong>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Grade</strong></td>
                            <td colspan="2">
                                <strong>
                                    <?php echo $row['grade']; ?>
                                </strong>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

    <?php } else { ?>

        <div class="alert alert-info text-center">
            Your results have not been published yet.
        </div>

    <?php } 
    include 'mgallery.php'; 
    ?>
    <div class="text-center mt-4">
        <a href="mlogout.php" class="btn btn-primary">Logout</a>
    </div>

</div>

<?php
mysqli_stmt_close($stmt);
include 'footer.php';
?>
