<?php
require 'db.php';
include 'header.php';

$sql = "SELECT e.*, d.department_name, p.position_title, o.office_name
        FROM employee e
        LEFT JOIN department d ON e.department_id = d.department_id
        LEFT JOIN position   p ON e.position_id   = p.position_id
        LEFT JOIN office_location o ON e.office_id = o.office_id
        WHERE MONTH(e.date_of_birth) = MONTH(CURDATE())
        ORDER BY DAY(e.date_of_birth), e.last_name, e.first_name";
$list = $pdo->query($sql)->fetchAll();
?>

<h2>Birthdays This Month</h2>

<?php if (!$list): ?>
    <p>No birthdays this month.</p>
<?php else: ?>
    <table border="1" cellpadding="4" cellspacing="0">
        <tr>
            <th>Name</th><th>Birthday</th><th>Department</th><th>Position</th><th>Office</th>
        </tr>
        <?php foreach ($list as $e): ?>
        <tr>
            <td><?php echo htmlspecialchars($e['first_name'].' '.$e['last_name']); ?></td>
            <td><?php echo htmlspecialchars($e['date_of_birth']); ?></td>
            <td><?php echo htmlspecialchars($e['department_name']); ?></td>
            <td><?php echo htmlspecialchars($e['position_title']); ?></td>
            <td><?php echo htmlspecialchars($e['office_name']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php include 'footer.php'; ?>
