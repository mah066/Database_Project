<?php
require 'db.php';
include 'header.php';

$employees = $pdo->query("SELECT employee_id, first_name, last_name
                          FROM employee ORDER BY last_name, first_name")->fetchAll();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = (int)$_POST['employee_id'];
    $reason      = trim($_POST['reason']);
    $deleter_id  = (int)$_POST['deleted_by'];

    if (!$employee_id) $errors[] = "Employee to delete is required.";
    if ($reason === '') $errors[] = "Reason is required.";
    if (!$deleter_id) $errors[] = "ID of HR/manager deleting is required.";

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT * FROM employee WHERE employee_id = ? FOR UPDATE");
            $stmt->execute([$employee_id]);
            $emp = $stmt->fetch();

            if (!$emp) {
                $errors[] = "Employee not found.";
                $pdo->rollBack();
            } else {
                $insert = $pdo->prepare(
                    "INSERT INTO termination_audit
                    (employee_id, first_name, last_name, email, date_of_birth, home_address,
                     hired_date, contract_type, salary, department_id, position_id, office_id,
                     termination_reason, deleted_by_employee_id, termination_date, termination_time)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?, CURDATE(), CURTIME())"
                );
                $insert->execute([
                    $emp['employee_id'], $emp['first_name'], $emp['last_name'], $emp['email'],
                    $emp['date_of_birth'], $emp['home_address'],
                    $emp['hired_date'], $emp['contract_type'], $emp['salary'],
                    $emp['department_id'], $emp['position_id'], $emp['office_id'],
                    $reason, $deleter_id
                ]);

                $del = $pdo->prepare("DELETE FROM employee WHERE employee_id = ?");
                $del->execute([$employee_id]);

                $pdo->commit();
                $success = "Employee {$emp['first_name']} {$emp['last_name']} terminated and logged.";
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<h2>Contract Termination</h2>

<?php foreach ($errors as $e) echo "<p class='error'>".htmlspecialchars($e)."</p>"; ?>
<?php if ($success) echo "<p class='success'>".htmlspecialchars($success)."</p>"; ?>

<form method="post">
    <label>
        Employee to terminate:
        <select name="employee_id" required>
            <option value="">-- Select employee --</option>
            <?php foreach ($employees as $e): ?>
                <option value="<?php echo $e['employee_id']; ?>"
                    <?php if (!empty($_GET['employee_id']) && $_GET['employee_id']==$e['employee_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($e['last_name'].', '.$e['first_name'].' ('.$e['employee_id'].')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Reason:
        <textarea name="reason" rows="3" cols="50" required></textarea>
    </label>
    <label>
        Your employee ID (who is deleting):
        <input type="number" name="deleted_by" required>
    </label>
    <button type="submit">Process Termination</button>
</form>

<h3>GDPR clean-up</h3>
<p>To remove termination records older than 3 years, HR should run:</p>
<pre>DELETE FROM termination_audit
WHERE termination_date &lt; (CURDATE() - INTERVAL 3 YEAR);</pre>

<?php include 'footer.php'; ?>
