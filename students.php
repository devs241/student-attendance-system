<?php
$page = 'students';
require_once 'header.php';
require_once 'database.php';
require_once 'Student.php';

$db = (new Database())->getConnection();
$student = new Student($db);
$message = "";

if ($_POST) {
    if (isset($_POST['update_status'])) {
        $student_id = $_POST['student_id'];
        $new_status = $_POST['new_status'];

        $query = "UPDATE students SET status = :status WHERE student_id = :student_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':student_id', $student_id);

        if ($stmt->execute()) {
            $message = "Status updated successfully!";
        } else {
            $message = "Error updating status.";
        }
    } 
    elseif (isset($_POST['name'])) {
        $student->name = $_POST['name'];
        $student->student_id = $_POST['student_id'];
        $student->status = $_POST['status'] ?? 'Active';
        
        if (!empty($student->name) && !empty($student->student_id)) {
            if ($student->add()) {
                $message = "Student added successfully!";
            } else {
                $message = "Error: Student ID already exists.";
            }
        } else {
            $message = "Name and Student ID are required.";
        }
    }
}

$students = $student->getAll();
?>

<h2>Manage Students</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <h5>Add New Student</h5>
        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Juan Dela Cruz">
            </div>
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" name="student_id" class="form-control" placeholder="S001">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Transferred">Transferred</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Student</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Student List (Update Status)</h5>
        <table>
            <tr>
                <th>Name</th>
                <th>Student ID</th>
                <th>Status</th>
            </tr>
            <?php while ($s = $students->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['student_id']) ?></td>
                <td>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="student_id" value="<?= $s['student_id'] ?>">
                        <select 
                            name="new_status" 
                            onchange="this.form.submit()"
                            class="form-control"
                        >
                            <option value="Active" <?= $s['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= $s['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                            <option value="Transferred" <?= $s['status'] == 'Transferred' ? 'selected' : '' ?>>Transferred</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>