<?php
require 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
$is_edit = $id !== null;

$departments = $pdo->query("SELECT * FROM department ORDER BY department_name")->fetchAll();
$positions   = $pdo->query("SELECT * FROM position ORDER BY position_title")->fetchAll();
$offices     = $pdo->query("SELECT * FROM office_location ORDER BY office_name")->fetchAll();

$errors = [];
$success = '';


$employee = [
    'employee_id' => '',
    'national_insurance_number' => '',
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'date_of_birth' => '',
    'home_address' => '',
    'hired_date' => '',
    'contract_type' => 'Full-Time',
    'salary' => '',
    'department_id' => '',
    'position_id' => '',
    'office_id' => '',
];

$contact = [
    'emergency_name' => '',
    'emergency_relationship' => '',
    'emergency_phone' => ''
];

if ($is_edit && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM employee WHERE employee_id = ?");
    $stmt->execute([$id]);
    $employee = $stmt->fetch();

    if (!$employee) {
        echo "<p class='error'>Employee not found.</p>";
        include 'footer.php';
        exit;
    }

    $c = $pdo->prepare("SELECT * FROM emergency_contact WHERE employee_id = ?");
    $c->execute([$id]);
    $contact = $c->fetch() ?: $contact;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_id = (int)$_POST['employee_id'];
    $nin         = trim($_POST['nin']);
    $first_name  = trim($_POST['first_name']);
    $last_name   = trim($_POST['last_name']);
    $email       = trim($_POST['email']);
    $dob         = $_POST['date_of_birth'];
    $home        = trim($_POST['home_address']);
    $hired       = $_POST['hired_date'];
    $contract    = $_POST['contract_type'];
    $salary      = $_POST['salary'] !== '' ? (float)$_POST['salary'] : null;
    $department_id = $_POST['department_id'] ?: null;
    $position_id   = $_POST['position_id'] ?: null;
    $office_id     = $_POST['office_id'] ?: null;

    $em_name   = trim($_POST['emergency_name']);
    $em_rel    = trim($_POST['emergency_relationship']);
    $em_phone  = trim($_POST['emergency_phone']);

    if (!$employee_id) $errors[] = "Employee ID is required.";
    if ($nin === '')   $errors[] = "NIN is required.";
    if ($first_name === '' || $last_name === '') $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email address.";
    if ($dob === '')   $errors[] = "Date of birth is required.";
    if ($hired === '') $errors[] = "Hired date is required.";

    if ($em_name === '') $errors[] = "Emergency contact name is required.";
    if ($em_phone === '') $errors[] = "Emergency contact phone is required.";

    if (!$errors) {
        try {
            if ($is_edit) {
                $sql = "UPDATE employee SET
                        national_insurance_number = ?, first_name = ?, last_name = ?, email = ?,
                        date_of_birth = ?, home_address = ?, hired_date = ?, contract_type = ?,
                        salary = ?, department_id = ?, position_id = ?, office_id = ?
                        WHERE employee_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nin, $first_name, $last_name, $email,
                    $dob, $home, $hired, $contract,
                    $salary, $department_id, $position_id, $office_id,
                    $employee_id
                ]);
                $exists = $pdo->prepare("SELECT contact_id FROM emergency_contact WHERE employee_id = ?");
                $exists->execute([$employee_id]);

                if ($exists->fetch()) {

                    $csql = "UPDATE emergency_contact
                             SET emergency_name=?, emergency_relationship=?, emergency_phone=?
                             WHERE employee_id=?";
                    $cstmt = $pdo->prepare($csql);
                    $cstmt->execute([$em_name, $em_rel, $em_phone, $employee_id]);
                } else {
                    $csql = "INSERT INTO emergency_contact
                             (employee_id, emergency_name, emergency_relationship, emergency_phone)
                             VALUES (?, ?, ?, ?)";
                    $cstmt = $pdo->prepare($csql);
                    $cstmt->execute([$employee_id, $em_name, $em_rel, $em_phone]);
                }

                $success = "Employee updated successfully.";

            } else {
                $sql = "INSERT INTO employee
                        (employee_id, national_insurance_number, first_name, last_name, email,
                         date_of_birth, home_address, hired_date, contract_type, salary,
                         department_id, position_id, office_id)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $employee_id, $nin, $first_name, $last_name, $email,
                    $dob, $home, $hired, $contract, $salary,
                    $department_id, $position_id, $office_id
                ]);
                $csql = "INSERT INTO emergency_contact
                         (employee_id, emergency_name, emergency_relationship, emergency_phone)
                         VALUES (?, ?, ?, ?)";
                $cstmt = $pdo->prepare($csql);
                $cstmt->execute([$employee_id, $em_name, $em_rel, $em_phone]);

                $success = "Employee created successfully.";
                $is_edit = true;
                $id = $employee_id;
            }

        } catch (PDOException $e) {
            $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
    $employee = array_merge($employee, [
        'employee_id' => $employee_id,
        'national_insurance_number' => $nin,
        'first_name' => $first_name,
        'last_lastname' => $last_name,
        'email' => $email,
        'date_of_birth' => $dob,
        'home_address' => $home,
        'hired_date' => $hired,
        'contract_type' => $contract,
        'salary' => $salary,
        'department_id' => $department_id,
        'position_id' => $position_id,
        'office_id' => $office_id
    ]);

    $contact = [
        'emergency_name' => $em_name,
        'emergency_relationship' => $em_rel,
        'emergency_phone' => $em_phone
    ];
}

?>

<h2><?php echo $is_edit ? "Edit Employee" : "Add New Employee"; ?></h2>

<?php foreach ($errors as $e) echo "<p class='error'>$e</p>"; ?>
<?php if ($success) echo "<p class='success'>$success</p>"; ?>

<form method="post">

    <label>Employee ID:
        <input type="number" name="employee_id" value="<?php echo $employee['employee_id']; ?>" <?php if ($is_edit) echo "readonly"; ?>>
    </label>

    <label>NIN:
        <input type="text" name="nin" value="<?php echo $employee['national_insurance_number']; ?>">
    </label>

    <label>First Name:
        <input type="text" name="first_name" value="<?php echo $employee['first_name']; ?>">
    </label>

    <label>Last Name:
        <input type="text" name="last_name" value="<?php echo $employee['last_name']; ?>">
    </label>

    <label>Email:
        <input type="email" name="email" value="<?php echo $employee['email']; ?>">
    </label>

    <label>Date of Birth:
        <input type="date" name="date_of_birth" value="<?php echo $employee['date_of_birth']; ?>">
    </label>

    <label>Home Address:
        <input type="text" name="home_address" value="<?php echo $employee['home_address']; ?>">
    </label>

    <label>Hired Date:
        <input type="date" name="hired_date" value="<?php echo $employee['hired_date']; ?>">
    </label>

    <label>Contract Type:
        <select name="contract_type">
            <?php
            foreach (['Full-Time','Part-Time','Freelance','Internship'] as $c) {
                $sel = ($employee['contract_type'] === $c) ? 'selected' : '';
                echo "<option value='$c' $sel>$c</option>";
            }
            ?>
        </select>
    </label>

    <label>Salary:
        <input type="number" step="0.01" name="salary" value="<?php echo $employee['salary']; ?>">
    </label>

    <label>Department:
        <select name="department_id">
            <option value="">-- None --</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?php echo $d['department_id']; ?>" <?php if ($employee['department_id']==$d['department_id']) echo "selected"; ?>>
                    <?php echo $d['department_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Position:
        <select name="position_id">
            <option value="">-- None --</option>
            <?php foreach ($positions as $p): ?>
                <option value="<?php echo $p['position_id']; ?>" <?php if ($employee['position_id']==$p['position_id']) echo "selected"; ?>>
                    <?php echo $p['position_title']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Office:
        <select name="office_id">
            <option value="">-- None --</option>
            <?php foreach ($offices as $o): ?>
                <option value="<?php echo $o['office_id']; ?>" <?php if ($employee['office_id']==$o['office_id']) echo "selected"; ?>>
                    <?php echo $o['office_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <hr>

    <h3>Emergency Contact</h3>

    <label>Emergency Contact Name:
        <input type="text" name="emergency_name" value="<?php echo $contact['emergency_name']; ?>">
    </label>

    <label>Relationship:
        <input type="text" name="emergency_relationship" value="<?php echo $contact['emergency_relationship']; ?>">
    </label>

    <label>Emergency Phone:
        <input type="text" name="emergency_phone" value="<?php echo $contact['emergency_phone']; ?>">
    </label>

    <button type="submit"><?php echo $is_edit ? "Update" : "Create"; ?></button>
</form>

<?php include 'footer.php'; ?>
