<?php
require 'db.php';
include 'header.php';

$departments = $pdo->query("SELECT department_id, department_name FROM department ORDER BY department_name")->fetchAll();
$positions   = $pdo->query("SELECT position_id, position_title FROM position ORDER BY position_title")->fetchAll();
$offices     = $pdo->query("SELECT office_id, office_name FROM office_location ORDER BY office_name")->fetchAll();

$name = trim($_GET['name'] ?? '');
$department_id = $_GET['department_id'] ?? '';
$position_id   = $_GET['position_id'] ?? '';
$office_id     = $_GET['office_id'] ?? '';
$start_from    = $_GET['start_from'] ?? '';
$start_to      = $_GET['start_to'] ?? '';

$sql = "SELECT e.*, d.department_name, p.position_title, o.office_name
        FROM employee e
        LEFT JOIN department d ON e.department_id = d.department_id
        LEFT JOIN position   p ON e.position_id   = p.position_id
        LEFT JOIN office_location o ON e.office_id = o.office_id
        WHERE 1=1";
$params = [];

if ($name !== ''){
    $words = preg_split('/\s+/', strtolower($name));
    $words = array_filter($words);
    foreach ($words as $w){
        $sql .= " AND (LOWER(e.first_name) LIKE ? OR LOWER(e.last_name) LIKE ?)";
        $params[] = "%$w%";
        $params[] = "%$w%";
    }
}
if ($department_id !== ''){
    $sql .= " AND e.department_id = ?";
    $params[] = $department_id;
}
if ($position_id !== ''){
    $sql .= " AND e.position_id = ?";
    $params[] = $position_id;
}
if ($office_id !== ''){
    $sql .= " AND e.office_id = ?";
    $params[] = $office_id;
}
if ($start_from !== ''){
    $sql .= " AND e.hired_date >= ?";
    $params[] = $start_from;
}
if ($start_to !== ''){
    $sql .= " AND e.hired_date <= ?";
    $params[] = $start_to;
}

$sql .= " ORDER BY e.last_name, e.first_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();
?>

<h2>Employee Directory</h2>

<form method="get">
    <label>
        Search by name:
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    </label>
    <label>
        Department:
        <select name="department_id">
            <option value="">-- Any --</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?php echo $d['department_id']; ?>"
                    <?php if ($department_id == $d['department_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($d['department_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Position:
        <select name="position_id">
            <option value="">-- Any --</option>
            <?php foreach ($positions as $p): ?>
                <option value="<?php echo $p['position_id']; ?>"
                    <?php if ($position_id == $p['position_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($p['position_title']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Office:
        <select name="office_id">
            <option value="">-- Any --</option>
            <?php foreach ($offices as $o): ?>
                <option value="<?php echo $o['office_id']; ?>"
                    <?php if ($office_id == $o['office_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($o['office_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Hired from:
        <input type="date" name="start_from" value="<?php echo htmlspecialchars($start_from); ?>">
    </label>
    <label>
        Hired to:
        <input type="date" name="start_to" value="<?php echo htmlspecialchars($start_to); ?>">
    </label>
    <button type="submit">Search / Filter</button>
</form>

<h3>Results (<?php echo count($employees); ?>)</h3>

<?php foreach ($employees as $e): ?>
    <div class="employee-card">
        <strong><?php echo htmlspecialchars($e['first_name'] . ' ' . $e['last_name']); ?></strong><br>
        <?php echo htmlspecialchars($e['position_title'] ?? ''); ?>,
        <?php echo htmlspecialchars($e['department_name'] ?? ''); ?><br>
        Office: <?php echo htmlspecialchars($e['office_name'] ?? ''); ?><br>
        <a href="employee_profile.php?id=<?php echo $e['employee_id']; ?>">View profile</a>
    </div>
<?php endforeach; ?>

<?php include 'footer.php'; ?>
