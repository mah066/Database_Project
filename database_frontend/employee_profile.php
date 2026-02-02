<?php
require 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p class='error'>No employee selected.</p>";
    include 'footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT e.*, d.department_name, p.position_title, o.office_name
                       FROM employee e
                       LEFT JOIN department d ON e.department_id = d.department_id
                       LEFT JOIN position   p ON e.position_id   = p.position_id
                       LEFT JOIN office_location o ON e.office_id = o.office_id
                       WHERE e.employee_id = ?");
$stmt->execute([$id]);
$emp = $stmt->fetch();

if (!$emp) {
    echo "<p class='error'>Employee not found.</p>";
    include 'footer.php';
    exit;
}

$contacts = $pdo->prepare("SELECT * FROM emergency_contact WHERE employee_id = ?");
$contacts->execute([$id]);
$contacts = $contacts->fetchAll();
?>

<h2>Employee Profile</h2>

<p><strong><?php echo htmlspecialchars($emp['first_name'].' '.$emp['last_name']); ?></strong></p>
<ul>
    <li>Employee ID: <?php echo $emp['employee_id']; ?></li>
    <li>Position: <?php echo htmlspecialchars($emp['position_title']); ?></li>
    <li>Department: <?php echo htmlspecialchars($emp['department_name']); ?></li>
    <li>Office: <?php echo htmlspecialchars($emp['office_name']); ?></li>
    <li>Email: <?php echo htmlspecialchars($emp['email']); ?></li>
    <li>Date of birth: <?php echo htmlspecialchars($emp['date_of_birth']); ?></li>
    <li>Home address: <?php echo htmlspecialchars($emp['home_address']); ?></li>
    <li>Contract: <?php echo htmlspecialchars($emp['contract_type']); ?></li>
    <li>Salary: £<?php echo number_format($emp['salary'], 2); ?></li>
    <li>Hired date: <?php echo htmlspecialchars($emp['hired_date']); ?></li>
</ul>

<h3>Emergency Contacts</h3>
<?php if (!$contacts): ?>
    <p>None recorded.</p>
<?php else: ?>
    <ul>
    <?php foreach ($contacts as $c): ?>
        <li>
            <?php echo htmlspecialchars($c['emergency_name']); ?>
            (<?php echo htmlspecialchars($c['emergency_relationship']); ?>) -
            <?php echo htmlspecialchars($c['emergency_phone']); ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>
    <a href="employee_form.php?id=<?php echo $emp['employee_id']; ?>">Edit details</a> |
    <a href="promote.php?id=<?php echo $emp['employee_id']; ?>">Promote / Pay rise</a> |
    <a href="terminate.php?employee_id=<?php echo $emp['employee_id']; ?>">Terminate contract</a>
</p>

<?php include 'footer.php'; ?>
