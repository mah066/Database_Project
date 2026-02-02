<?php
require 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p class='error'>No employee selected.</p>";
    include 'footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT e.employee_id, e.first_name, e.last_name, e.salary, e.position_id, p.position_title
    FROM employee e
    LEFT JOIN position p ON e.position_id = p.position_id
    WHERE e.employee_id = ?
");
$stmt->execute([$id]);
$emp = $stmt->fetch();

if (!$emp) {
    echo "<p class='error'>Employee not found.</p>";
    include 'footer.php';
    exit;
}

$positions = $pdo->query("SELECT position_id, position_title FROM position ORDER BY position_title")->fetchAll();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $percent       = (float)($_POST['percent'] ?? 0);
    $newPositionId = $_POST['position_id'] ?? '';

    if ($percent <= 0) {
        $errors[] = "Percentage must be positive.";
    }
    if ($newPositionId === '') {
        $errors[] = "Please select a new position for this promotion.";
    }

    if (!$errors) {

        $newSalary = round($emp['salary'] * (1 + $percent / 100), 2);


        $upd = $pdo->prepare("UPDATE employee SET salary = ?, position_id = ? WHERE employee_id = ?");
        $upd->execute([$newSalary, $newPositionId, $emp['employee_id']]);

        $emp['salary']      = $newSalary;
        $emp['position_id'] = $newPositionId;
        foreach ($positions as $p) {
            if ($p['position_id'] == $newPositionId) {
                $emp['position_title'] = $p['position_title'];
                break;
            }
        }

        $success = "Promotion applied: salary updated and position changed to '{$emp['position_title']}'.";
    }
}
?>

<h2>Promotion / Pay Rise</h2>

<p>
    Employee:
    <strong><?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?></strong><br>
    Current position:
    <?php echo htmlspecialchars($emp['position_title'] ?? 'None'); ?><br>
    Current salary:
    £<?php echo number_format($emp['salary'], 2); ?>
</p>

<?php foreach ($errors as $e): ?>
    <p class="error"><?php echo htmlspecialchars($e); ?></p>
<?php endforeach; ?>

<?php if ($success): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="post">
    <label>
        Percentage increase (%):
        <input type="number" name="percent" step="0.01" required>
    </label>

    <label>
        New position:
        <select name="position_id" required>
            <option value="">-- Select position --</option>
            <?php foreach ($positions as $p): ?>
                <option value="<?php echo $p['position_id']; ?>"
                    <?php if ($emp['position_id'] == $p['position_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($p['position_title']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button type="submit">Apply Promotion</button>
</form>

<?php include 'footer.php'; ?>
