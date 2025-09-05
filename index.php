<?php
$page = 'attendance';
require_once 'header.php';
require_once 'database.php';
require_once 'Attendance.php';
require_once 'Student.php';   

$db = (new Database())->getConnection();
$student = new Student($db);
$attendance = new Attendance($db);

$date = $_GET['date'] ?? date('Y-m-d');
$message = "";

if ($_POST) {
    foreach ($_POST['status'] as $student_id => $status) {
        $attendance->student_id = $student_id;
        $attendance->date = $date;
        $attendance->status = $status;
        $attendance->mark();
    }
    $message = "Attendance saved successfully!";
}

$results = $student->getActive();
?>

<h2>Mark Attendance</h2>
<p><strong>Date:</strong> <?= $date ?></p>

<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post">
    <table>
        <tr>
            <th>Student Name</th>
            <th>Present</th>
            <th>Absent</th>
        </tr>
        <?php while ($row = $results->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>
                <input type="radio" name="status[<?= $row['student_id'] ?>]" 
                       value="present" <?= $row['status'] == 'present' ? 'checked' : '' ?>>
            </td>
            <td>
                <input type="radio" name="status[<?= $row['student_id'] ?>]" 
                       value="absent" <?= $row['status'] == 'absent' || !$row['status'] ? 'checked' : '' ?>>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <button type="submit" class="btn btn-primary">Save Attendance</button>
</form>

<?php require_once 'footer.php'; ?>