<?php

require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);
$errors = [];

if ($id <= 0) {
    exit("Invalid ID. <a href='index.php'>Back</a>");
}

$stmt = $pdo->prepare("SELECT * FROM employee WHERE emply_id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    exit("Employee not found. <a href='index.php'>Back</a>");
}

if (isset($_POST['update_employee'])) {
    $name  = trim($_POST['name'] ?? '');
    $skill = trim($_POST['skill'] ?? '');

    if ($name === '') {
        $errors[] = "Employee name is required.";
    }
    if ($skill === '') {
        $errors[] = "Employee skill is required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE employee
             SET emply_name = :name, emply_skill = :skill
             WHERE emply_id = :id"
        );
        $stmt->execute([
            'name'  => $name,
            'skill' => $skill,
            'id'    => $id
        ]);

        header("Location: index.php?updated=1");
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Employee</h2>

<?php foreach ($errors as $err) { ?>
    <p><?php echo htmlspecialchars($err); ?></p>
<?php } ?>

<form method="POST">
    <label>Employee name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $employee['emply_name']); ?>">
    <br><br>

    <label>Employee skill:</label><br>
    <input type="text" name="skill" value="<?php echo htmlspecialchars($_POST['skill'] ?? $employee['emply_skill']); ?>">
    <br><br>

    <button type="submit" name="update_employee">Update Employee</button>
</form>

<a href="index.php">Back</a>

</body>
</html>